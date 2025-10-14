<?php

namespace Database\Factories;

use App\Models\Well;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WellDataPoint>
 */
class WellDataPointFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'well_id' => Well::factory(),
            'depth' => $this->faker->randomFloat(2, 1000, 5000),
            'percent_sh' => $this->faker->randomFloat(4, 0, 1),
            'percent_ss' => $this->faker->randomFloat(4, 0, 1),
            'percent_ls' => $this->faker->randomFloat(4, 0, 1),
            'percent_dol' => $this->faker->randomFloat(4, 0, 1),
            'percent_anh' => $this->faker->randomFloat(4, 0, 1),
            'percent_coal' => $this->faker->randomFloat(4, 0, 1),
            'percent_salt' => $this->faker->randomFloat(4, 0, 1),
            'dt' => $this->faker->randomFloat(2, 500, 1000),
            'gr' => $this->faker->randomFloat(2, 700, 1200),
        ];
    }
}