<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class FreeTipsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "date" => $this->faker->dateTimeBetween("-3 days", "now")->format("Y-m-d"),
            "time" => $this->faker->time(),
            "league" => "Bahrain Kings Cup",
            "fixture" => "Arsenal vs chelsea",
            "tips" => "over 1.5"
            //
        ];
    }
}
