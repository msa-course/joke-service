<?php

namespace App\Models\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Joke;

class JokeFactory extends Factory
{
    protected $model = Joke::class;

    public function definition(): array
    {
        return [
            'joke' => $this->faker->text(),
            'category_id' => $this->faker->numberBetween(1, 1_000_000),
        ];
    }
}
