<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Well;

class WellControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test file upload and data processing.
     *
     * @return void
     */
    public function test_can_upload_well_data_file()
    {
        Storage::fake('local');

        $header = 'DEPTH,%SH,%SS,%LS,%DOL,%ANH,%Coal,%Salt,DT,GR';
        $row1 = '1267,0.337,0.663,0,0,0,0,0,613.78,736.99';
        $row2 = '1268,0.4452,0.5548,0,0,0,0,0,631.77,845.21';
        $content = implode("\n", [$header, $row1, $row2]);

        $file = UploadedFile::fake()->createWithContent('test_well.csv', $content);

        $response = $this->postJson('/api/wells/upload', [
            'name' => 'Test Well Alpha',
            'file' => $file,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'Test Well Alpha']);

        $this->assertDatabaseHas('wells', [
            'name' => 'Test Well Alpha'
        ]);

        $this->assertDatabaseCount('well_data_points', 2);
    }

    /**
     * Test fetching all wells.
     *
     * @return void
     */
    public function test_can_fetch_all_wells()
    {
        Well::factory()->count(3)->create();

        $response = $this->getJson('/api/wells');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /**
     * Test fetching a single well with its data.
     *
     * @return void
     */
    public function test_can_fetch_single_well_with_data()
    {
        $well = Well::factory()->create();
        \App\Models\WellDataPoint::factory()->count(10)->create(['well_id' => $well->id]);

        $response = $this->getJson("/api/wells/{$well->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => $well->name])
                 ->assertJsonCount(10, 'well_data_points');
    }
}