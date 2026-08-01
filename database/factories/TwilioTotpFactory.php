<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Twilio\Models\TwilioConfig;
use Twilio\Models\TwilioTotp;

/**
 * Factory for generating TwilioTotp test data.
 *
 * @extends Factory<TwilioTotp>
 */
final class TwilioTotpFactory extends Factory
{
    protected $model = TwilioTotp::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $length = 6;

        return [
            'twilio_config_id' => TwilioConfig::factory(),
            'phone' => '+1'.fake()->numerify('##########'),
            'code_hash' => Hash::make(fake()->numerify(str_repeat('#', $length))),
            'length' => $length,
            'channel' => 'sms',
            'status' => 'pending',
            'expires_at' => now()->addMinutes(10),
            'sent_at' => now(),
            'verified_at' => null,
        ];
    }

    /**
     * State for a verified TOTP code.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'verified',
            'verified_at' => now(),
        ]);
    }

    /**
     * State for an expired TOTP code.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'expired',
            'expires_at' => now()->subMinutes(5),
        ]);
    }

    /**
     * State for a failed TOTP code (too many attempts).
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'failed',
        ]);
    }

    /**
     * State for a pending TOTP that has not yet been sent.
     */
    public function unsent(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'pending',
            'sent_at' => null,
        ]);
    }
}
