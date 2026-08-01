<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioStatus;

/**
 * Factory for generating TwilioStatus reference model test data.
 *
 * @extends Factory<TwilioStatus>
 */
final class TwilioStatusFactory extends Factory
{
    protected $model = TwilioStatus::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = fake()->unique()->slug(2);

        return [
            'code' => $code,
            'label_fr' => fake()->words(2, true),
            'label_en' => fake()->words(2, true),
            'label_es' => fake()->optional(0.4)->words(2, true),
            'description' => fake()->optional(0.5)->sentence(),
            'color' => fake()->optional(0.6)->hexColor(),
            'icon' => fake()->optional(0.4)->word(),
            'sort_order' => fake()->numberBetween(10, 100),
            'is_active' => true,
            'is_system' => false,
            'type' => fake()->optional(0.7)->randomElement(['message', 'call', 'totp']),
            'label_key' => null,
            'is_terminal' => fake()->boolean(30),
        ];
    }

    /**
     * State for a message-type status.
     */
    public function forMessage(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'message',
        ]);
    }

    /**
     * State for a call-type status.
     */
    public function forCall(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'call',
        ]);
    }

    /**
     * State for a terminal status (no further transitions possible).
     */
    public function terminal(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_terminal' => true,
        ]);
    }

    /**
     * State for a system-protected status.
     */
    public function system(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_system' => true,
        ]);
    }
}
