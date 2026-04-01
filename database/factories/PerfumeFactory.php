<?php

namespace Database\Factories;

use App\Models\Perfume;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;


/**
 * @extends Factory<Perfume>
 */
class PerfumeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'             => User::factory(),
            'name'                => $this->faker->words(2, true) . ' ' . $this->faker->randomElement(['Eau de Parfum', 'Cologne', 'Parfum', 'Mist']),
            'price'               => $this->faker->numberBetween(10, 500),
            'tags'                => implode(',', $this->faker->words(3)),
            'season'              => $this->faker->randomElement(['winter', 'summer', 'neutral']),
            'discount'            => $this->faker->randomFloat(2, 0, 50),
            'ingreadiants'        => $this->faker->sentence(10),
            'company_name'        => $this->faker->company(),
            'address'             => $this->faker->streetAddress(),
            'city'                => $this->faker->city(),
            'state'               => $this->faker->state(),
            'zipcode'             => $this->faker->postcode(),
            'contact_email'       => $this->faker->companyEmail(),
            'contact_phone'       => $this->faker->phoneNumber(),
            'company_description' => $this->faker->paragraph(3),
            'company_logo'        => $this->faker->imageUrl(200, 200, 'business', true, 'logo'),
            'description'         => $this->faker->paragraph(2),
        ];
    }
}
