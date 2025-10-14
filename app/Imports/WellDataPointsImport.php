<?php

namespace App\Imports;

use App\Models\WellDataPoint;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class WellDataPointsImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading, SkipsEmptyRows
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

        // Skip rows where the 'depth' is not set or is null.
        // This prevents errors from empty rows at the end of the file.
        if (!isset($row['depth']) || is_null($row['depth'])) {
            return null;
        }

        return new WellDataPoint([
            'well_id'        => $this->wellId,
            'depth'          => $row['depth'],
            'percent_sh'     => $row['sh'] ?? 0,
            'percent_ss'     => $row['ss'] ?? 0,
            'percent_ls'     => $row['ls'] ?? 0,
            'percent_dol'    => $row['dol'] ?? 0,
            'percent_anh'    => $row['anh'] ?? 0,
            'percent_coal'   => $row['coal'] ?? 0,
            'percent_salt'   => $row['salt'] ?? 0,
            'dt'             => $row['dt'] ?? 0,
            'gr'             => $row['gr'] ?? 0,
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
