<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioConfig;

/**
 * Factory for generating TwilioConfig test data.
 *
 * @extends Factory<TwilioConfig>
 */
final class TwilioConfigFactory extends Factory
{
    protected $model = TwilioConfig::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'account_sid' => 'AC'.fake()->regexify('[a-f0-9]{32}'),
            'auth_token' => fake()->regexify('[a-f0-9]{32}'),
            'from_number' => '+1'.fake()->numerify('##########'),
            'messaging_service_sid' => fake()->optional(0.5)->regexify('MG[a-f0-9]{32}'),
            'webhook_base_url' => fake()->url(),
            'validate_signature' => fake()->boolean(80),
            'default_voice_locale' => 'fr-CA',
            'default_voice_message' => fake()->sentence(),
            'inbound_voice_message' => fake()->sentence(),
            'enable_recording' => fake()->boolean(30),
            'recording_mode' => fake()->randomElement(['do-not-record', 'record-from-answer', 'record-from-ringing']),
            'enable_conference' => fake()->boolean(20),
            'default_agent_phone' => fake()->boolean(40) ? '+1'.fake()->numerify('##########') : null,
            'totp_length' => fake()->numberBetween(4, 10),
            'totp_expires_in_minutes' => fake()->numberBetween(5, 30),
            'is_active' => true,
        ];
    }

    /**
     * State for an inactive configuration.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    /**
     * State for a configuration with recording enabled.
     */
    public function withRecording(): static
    {
        return $this->state(fn (array $attributes): array => [
            'enable_recording' => true,
            'recording_mode' => 'record-from-answer',
        ]);
    }
}
