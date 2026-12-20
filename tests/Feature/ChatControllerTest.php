<?php

namespace Tests\Feature;

use App\Models\Well;
use App\Models\WellDataPoint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
	use RefreshDatabase;

	private Well $well;

	protected function setUp(): void
	{
		parent::setUp();

		config(['bytez.api_key' => 'test-key', 'bytez.api_model' => 'test/model']);
		Http::preventStrayRequests();
		Http::fake(['api.bytez.com/*' => Http::response(['output' => ['content' => 'A reply']])]);

		$this->well = Well::factory()->create(['name' => 'Alpha']);

		// 600 m to 700 m, one reading per metre: shale, except sandstone at 610 m.
		foreach (range(600, 700) as $depth) {
			WellDataPoint::factory()->create([
				'well_id' => $this->well->id,
				'depth' => $depth,
				'percent_sh' => $depth === 610 ? 0.25 : 1,
				'percent_ss' => $depth === 610 ? 0.75 : 0,
				'percent_ls' => 0,
				'percent_dol' => 0,
				'percent_anh' => 0,
				'percent_coal' => 0,
				'percent_salt' => 0,
				'dt' => 600,
				'gr' => 800,
			]);
		}
	}

	/** Sends a question and returns the well data that reached the model. */
	private function contextFor(string $question): string
	{
		$this->postJson('/api/chat', ['message' => $question, 'well_id' => $this->well->id])
			->assertOk()
			->assertJson(['reply' => 'A reply']);

		$messages = Http::recorded()->last()[0]['messages'];
		$this->assertSame($question, $messages[2]['content']);

		return $messages[1]['content'];
	}

	public function test_summary_uses_the_same_units_as_the_charts()
	{
		$context = $this->contextFor('Describe this well');

		$this->assertStringContainsString('Depth records: 101, from 600 m to 700 m.', $context);
		$this->assertStringContainsString('GR: average 80, lowest 80, highest 80.', $context);
		$this->assertStringContainsString('highest 75% at 610 m', $context);
		$this->assertStringNotContainsString('Closest reading', $context);
	}

	#[DataProvider('singleDepthQuestions')]
	public function test_a_depth_question_includes_the_closest_reading(string $question)
	{
		$this->assertStringContainsString(
			'610 m: sandstone (SS) 75%, shale (SH) 25%, DT 60, GR 80',
			$this->contextFor($question)
		);
	}

	public static function singleDepthQuestions(): array
	{
		return [
			'metres' => ['What rock is at 610 m?'],
			'no unit' => ['What rock is at 610?'],
			'between readings' => ['What is at 610.3 metres?'],
			'feet with a comma' => ['What rock is at 2,001 ft?'],
			'bare number in range' => ['Tell me about 610'],
		];
	}

	#[DataProvider('rangeQuestions')]
	public function test_a_range_question_includes_the_readings_in_it(string $question)
	{
		$context = $this->contextFor($question);

		$this->assertStringContainsString('there are 5 readings', $context);
		$this->assertStringContainsString('shale (SH) 85%, sandstone (SS) 15%', $context);
		$this->assertStringContainsString('- 608 m:', $context);
		$this->assertStringContainsString('- 612 m:', $context);
		$this->assertStringNotContainsString('- 613 m:', $context);
	}

	public static function rangeQuestions(): array
	{
		return [
			'between' => ['What is between 608 and 612 m?'],
			'from to' => ['Composition from 608 to 612'],
			'dash' => ['Show 608-612 m'],
			'reversed' => ['From 612 m to 608 m'],
			'feet' => ['Between 1,994 and 2,008 ft'],
		];
	}

	public function test_a_wide_range_is_sampled_and_keeps_both_ends()
	{
		$context = $this->contextFor('What is between 600 and 700 m?');

		$this->assertStringContainsString('there are 101 readings', $context);
		$this->assertSame(40, preg_match_all('/^- \d+ m:/m', $context));
		$this->assertStringContainsString('- 600 m:', $context);
		$this->assertStringContainsString('- 700 m:', $context);
	}

	public function test_missing_depths_are_reported()
	{
		$this->assertStringContainsString('No reading exists at 5000 m', $this->contextFor('What is at 5000 m?'));
		$this->assertStringContainsString('No readings exist between 100 m and 200 m', $this->contextFor('Between 100 and 200 m?'));
	}

	public function test_numbers_that_are_not_depths_are_ignored()
	{
		$context = $this->contextFor('What are the top 3 rocks?');

		$this->assertStringNotContainsString('No reading', $context);
		$this->assertStringNotContainsString('Closest reading', $context);
	}

	public function test_chat_works_without_a_well_and_with_an_empty_well()
	{
		$this->postJson('/api/chat', ['message' => 'Hello'])->assertOk();
		$this->assertCount(2, Http::recorded()->last()[0]['messages']);

		$empty = Well::factory()->create(['name' => 'Empty']);
		$this->postJson('/api/chat', ['message' => 'Hello', 'well_id' => $empty->id])->assertOk();
		Http::assertSent(fn (Request $request) => str_contains($request->body(), 'has no data points'));
	}
}
