<?php

namespace Database\Factories;

use App\Models\CompetitionApplication;
use App\Models\CompetitionParticipant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompetitionParticipant>
 */
class CompetitionParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'competition_application_id' => CompetitionApplication::factory(),
            'position' => 1,
            'submitted_name' => $name,
            'name' => $name,
        ];
    }
}
