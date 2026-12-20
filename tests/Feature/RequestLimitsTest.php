<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class RequestLimitsTest extends TestCase
{
	use RefreshDatabase;

	protected function setUp(): void
	{
		parent::setUp();

		config(['bytez.api_key' => 'test-key', 'bytez.api_model' => 'test/model']);
		Http::preventStrayRequests();
		Http::fake(['api.bytez.com/*' => Http::response(['output' => ['content' => 'A reply']])]);
	}

	public function test_a_failed_upload_does_not_reveal_the_exception()
	{
		Excel::shouldReceive('import')->andThrow(new \RuntimeException('SQLSTATE secret detail'));

		$this->postJson('/api/wells/upload', [
			'name' => 'Alpha',
			'file' => UploadedFile::fake()->createWithContent('well.csv', "DEPTH\n1"),
		])->assertStatus(500)->assertDontSee('secret detail');

		$this->assertDatabaseCount('wells', 0);
	}

	public function test_large_uploads_and_long_messages_are_rejected()
	{
		$this->postJson('/api/wells/upload', [
			'name' => 'Alpha',
			'file' => UploadedFile::fake()->create('well.csv', 10241, 'text/csv'),
		])->assertJsonValidationErrorFor('file');

		$this->postJson('/api/chat', ['message' => str_repeat('a', 2001)])->assertJsonValidationErrorFor('message');
	}

	public function test_chat_is_rate_limited()
	{
		foreach (range(1, 20) as $i) {
			$this->postJson('/api/chat', ['message' => 'Hi'])->assertOk();
		}

		$this->postJson('/api/chat', ['message' => 'Hi'])->assertTooManyRequests();
	}
}
