<?php

namespace App\Imports;

use App\Models\WellDataPoint;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class WellDataPointsImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    private int $wellId;

    public function __construct(int $wellId)
    {
        $this->wellId = $wellId;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // The maatwebsite/excel package automatically converts header columns to snake_case.
        // e.g., '%SH' becomes 'sh', and 'DEPTH' becomes 'depth'.
        // We map these keys to the columns in our 'well_data_points' table.
        return new WellDataPoint([
            'well_id'        => $this->wellId,
            'depth'          => $row['depth'],
            'percent_sh'     => $row['sh'],
            'percent_ss'     => $row['ss'],
            'percent_ls'     => $row['ls'],
            'percent_dol'    => $row['dol'],
            'percent_anh'    => $row['anh'],
            'percent_coal'   => $row['coal'],
            'percent_salt'   => $row['salt'],
            'dt'             => $row['dt'],
            'gr'             => $row['gr'],
        ]);
    }

    public function batchSize(): int
    {
        return 1000; // Process 1000 records at a time.
    }

    public function chunkSize(): int
    {
        return 1000; // Read the file in chunks of 1000 rows.
    }
}