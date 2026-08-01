<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioConversation;

/**
 * Factory for generating TwilioConversation test data.
 *
 * @extends Factory<TwilioConversation>
 */
final class TwilioConversationFactory extends Factory
{
    protected $model = TwilioConversation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contact_phone' => '+1'.fake()->numerify('##########'),
            'twilio_number' => '+1'.fake()->numerify('##########'),
            'channel' => fake()->randomElement(['sms', 'mms', 'whatsapp']),
            'last_message_at' => fake()->optional(0.7)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * State for a WhatsApp conversation.
     */
    public function whatsapp(): static
    {
        return $this->state(fn (array $attributes): array => [
            'channel' => 'whatsapp',
        ]);
    }

    /**
     * State for an SMS conversation with a recent message.
     */
    public function withRecentMessage(): static
    {
        return $this->state(fn (array $attributes): array => [
            'channel' => 'sms',
            'last_message_at' => now()->subMinutes(fake()->numberBetween(1, 60)),
        ]);
    }
}
