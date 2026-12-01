<?php

namespace Database\Factories;

use App\Models\CompetitionApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompetitionApplication>
 */
class CompetitionApplicationFactory extends Factory
{
    protected $model = CompetitionApplication::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'idea' => fake()->paragraph(),
            'team_name' => fake()->company(),
            'members' => [fake()->name(), fake()->name(), fake()->name()],
            'phone' => '+389 70 000 000',
            'email' => fake()->safeEmail(),
            'school' => fake()->company(),
            'has_minors' => false,
        ];
    }
}
