<?php

namespace Tests\Unit;

use App\Imports\WellDataPointsImport;
use App\Models\Well;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WellDataPointsImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_import_well_data_points()
    {
        $well = Well::factory()->create();
        $importer = new WellDataPointsImport($well->id);

        $row = [
            'depth' => 1267,
            'sh' => 0.337,
            'ss' => 0.663,
            'ls' => 0,
            'dol' => 0,
            'anh' => 0,
            'coal' => 0,
            'salt' => 0,
            'dt' => 613.78,
            'gr' => 736.99,
        ];

        $model = $importer->model($row);

        $this->assertEquals($well->id, $model->well_id);
        $this->assertEquals(1267, $model->depth);
        $this->assertEquals(0.337, $model->percent_sh);
        $this->assertEquals(613.78, $model->dt);
    }
}