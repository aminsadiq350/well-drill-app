<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Well extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Get the data points for the well.
     */
    public function wellDataPoints(): HasMany
    {
        return $this->hasMany(WellDataPoint::class);
    }
}