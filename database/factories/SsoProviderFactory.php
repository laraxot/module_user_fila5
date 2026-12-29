<?php

declare(strict_types=1);

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Models\SsoProvider;

/**
 * @extends Factory<SsoProvider>
 */
class SsoProviderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = SsoProvider::class;

    /**
     * Define the model's default state.
     */
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->slug(2),
            'display_name' => fake()->randomElement(['Provider di prova A', 'Provider di prova B']),
            'type' => 'oidc',
            'is_active' => false,
        ];
    }
}
