<?php

namespace Database\Factories;

use App\Enums\SupporterOfferInterest;
use App\Models\SupporterOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupporterOffer>
 */
class SupporterOfferFactory extends Factory
{
    protected $model = SupporterOffer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'contact_person' => fake()->name(),
            'phone' => '+389 70 000 000',
            'email' => fake()->safeEmail(),
            'interests' => [SupporterOfferInterest::Food->value],
            'message' => fake()->sentence(),
        ];
    }
}
