<?php

namespace Database\Factories;

use App\Models\Well;
use Illuminate\Database\Eloquent\Factories\Factory;

class WellDataPointFactory extends Factory
{
	protected $model = \App\Models\WellDataPoint::class;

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
