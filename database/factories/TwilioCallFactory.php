<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioCall;

/**
 * Factory for generating TwilioCall test data.
 *
 * @extends Factory<TwilioCall>
 */
final class TwilioCallFactory extends Factory
{
    protected $model = TwilioCall::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['queued', 'ringing', 'in-progress', 'completed', 'failed', 'busy', 'no-answer']);
        $completed = $status === 'completed';

        return [
            'twilio_sid' => fake()->optional(0.9)->regexify('CA[a-f0-9]{32}'),
            'direction' => fake()->randomElement(['inbound', 'outbound-api']),
            'from' => '+1'.fake()->numerify('##########'),
            'to' => '+1'.fake()->numerify('##########'),
            'status' => $status,
            'locale' => 'fr-CA',
            'voice_mode' => fake()->randomElement(['message', 'dial', 'conference', 'voicemail']),
            'agent_phone' => fake()->boolean(40) ? '+1'.fake()->numerify('##########') : null,
            'conference_name' => fake()->optional(0.2)->uuid(),
            'message' => fake()->optional(0.5)->sentence(),
            'answered_by' => fake()->optional(0.3)->randomElement(['human', 'machine_start', 'machine_end_beep', 'unknown']),
            'duration' => $completed ? fake()->numberBetween(5, 600) : null,
            'price' => $completed ? fake()->randomFloat(4, 0.01, 2.00) : null,
            'price_unit' => $completed ? fake()->randomElement(['CAD', 'USD']) : null,
            'recording_url' => fake()->optional(0.2)->url(),
            'started_at' => fake()->optional(0.8)->dateTimeBetween('-30 days', 'now'),
            'ended_at' => $completed ? fake()->dateTimeBetween('-30 days', 'now') : null,
        ];
    }

    /**
     * State for a completed inbound call.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'completed',
            'duration' => fake()->numberBetween(10, 600),
            'price' => fake()->randomFloat(4, 0.01, 2.00),
            'price_unit' => 'CAD',
            'started_at' => now()->subMinutes(fake()->numberBetween(5, 60)),
            'ended_at' => now()->subMinutes(fake()->numberBetween(1, 4)),
        ]);
    }

    /**
     * State for an inbound call.
     */
    public function inbound(): static
    {
        return $this->state(fn (array $attributes): array => [
            'direction' => 'inbound',
        ]);
    }

    /**
     * State for an outbound call.
     */
    public function outbound(): static
    {
        return $this->state(fn (array $attributes): array => [
            'direction' => 'outbound-api',
        ]);
    }

    /**
     * State for a failed call.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'failed',
            'duration' => null,
            'ended_at' => null,
        ]);
    }
}
