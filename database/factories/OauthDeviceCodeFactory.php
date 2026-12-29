<?php

declare(strict_types=1);

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Models\OauthClient;
use Modules\User\Models\OauthDeviceCode;
use Modules\User\Models\User;

/**
 * @extends Factory<OauthDeviceCode>
 */
class OauthDeviceCodeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = OauthDeviceCode::class;

    /**
     * Define the model's default state.
     */
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->sha256(),
            'user_id' => User::factory(),
            'client_id' => OauthClient::factory(),
            'user_code' => fake()->unique()->regexify('[A-Z]{8}'),
            'scopes' => ['read'],
            'revoked' => false,
            'expires_at' => now()->addMinutes(10),
        ];
    }
}
