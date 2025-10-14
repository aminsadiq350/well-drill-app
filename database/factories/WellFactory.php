<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class WellFactory extends Factory
{
	protected $model = \App\Models\Well::class;

	public function definition(): array
	{
		return [
			'name' => $this->faker->company() . ' Well',
		];
	}
}
