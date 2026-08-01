<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioConversation;
use Twilio\Models\TwilioMessage;

/**
 * Factory for generating TwilioMessage test data.
 *
 * @extends Factory<TwilioMessage>
 */
final class TwilioMessageFactory extends Factory
{
    protected $model = TwilioMessage::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $direction = fake()->randomElement(['inbound', 'outbound-api', 'outbound-call', 'outbound-reply']);
        $from = '+1'.fake()->numerify('##########');
        $to = '+1'.fake()->numerify('##########');

        return [
            'twilio_conversation_id' => TwilioConversation::factory(),
            'twilio_sid' => fake()->optional(0.9)->regexify('SM[a-f0-9]{32}'),
            'account_sid' => fake()->optional(0.9)->regexify('AC[a-f0-9]{32}'),
            'message_service_sid' => fake()->optional(0.3)->regexify('MG[a-f0-9]{32}'),
            'channel' => fake()->randomElement(['sms', 'mms']),
            'from' => $from,
            'to' => $to,
            'body' => fake()->sentence(),
            'num_segments' => fake()->numberBetween(1, 3),
            'num_media' => 0,
            'direction' => $direction,
            'status' => fake()->randomElement(['queued', 'sending', 'sent', 'delivered', 'failed', 'undelivered']),
            'price' => fake()->optional(0.6)->randomFloat(4, 0.001, 0.05),
            'price_unit' => fake()->optional(0.6)->randomElement(['CAD', 'USD']),
            'api_version' => '2010-04-01',
            'error_code' => null,
            'error_message' => null,
            'sent_at' => fake()->optional(0.8)->dateTimeBetween('-30 days', 'now'),
            'delivered_at' => fake()->optional(0.6)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * State for an inbound message.
     */
    public function inbound(): static
    {
        return $this->state(fn (array $attributes): array => [
            'direction' => 'inbound',
            'status' => 'received',
        ]);
    }

    /**
     * State for a successfully delivered outbound message.
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes): array => [
            'direction' => 'outbound-api',
            'status' => 'delivered',
            'sent_at' => now()->subMinutes(5),
            'delivered_at' => now()->subMinutes(1),
        ]);
    }

    /**
     * State for a failed message with an error code.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'failed',
            'error_code' => fake()->randomElement([30003, 30004, 30005, 30006, 30007]),
            'error_message' => fake()->sentence(),
        ]);
    }

    /**
     * State for a message without a linked conversation.
     */
    public function withoutConversation(): static
    {
        return $this->state(fn (array $attributes): array => [
            'twilio_conversation_id' => null,
        ]);
    }
}
