<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WellDataPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'well_id',
        'depth',
        'percent_sh',
        'percent_ss',
        'percent_ls',
        'percent_dol',
        'percent_anh',
        'percent_coal',
        'percent_salt',
        'dt',
        'gr',
    ];

    /**
     * Get the well that owns the data point.
     */
    public function well(): BelongsTo
    {
        return $this->belongsTo(Well::class);
    }
}