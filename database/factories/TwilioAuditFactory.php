<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioAudit;

/**
 * Factory for generating TwilioAudit test data.
 *
 * @extends Factory<TwilioAudit>
 */
final class TwilioAuditFactory extends Factory
{
    protected $model = TwilioAudit::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event' => fake()->randomElement(['message.sent', 'message.received', 'call.initiated', 'call.completed', 'webhook.received', 'totp.sent', 'totp.verified']),
            'level' => fake()->randomElement(['info', 'warning', 'error']),
            'source' => 'twilio',
            'auditable_type' => null,
            'auditable_id' => null,
            'twilio_sid' => fake()->optional(0.7)->regexify('[A-Z]{2}[a-f0-9]{32}'),
            'status' => fake()->optional(0.6)->randomElement(['queued', 'sent', 'delivered', 'failed', 'completed']),
            'request_method' => fake()->optional(0.8)->randomElement(['GET', 'POST']),
            'request_path' => fake()->optional(0.8)->url(),
            'ip_address' => fake()->optional(0.6)->ipv4(),
            'payload' => fake()->boolean(70) ? [
                'MessageSid' => 'SM'.fake()->regexify('[a-f0-9]{32}'),
                'From' => '+1'.fake()->numerify('##########'),
                'To' => '+1'.fake()->numerify('##########'),
                'Body' => fake()->sentence(),
            ] : null,
            'response' => fake()->boolean(50) ? [
                'status' => 'success',
            ] : null,
            'exception_class' => null,
            'exception_message' => null,
        ];
    }

    /**
     * State for an error-level audit entry with exception details.
     */
    public function error(): static
    {
        return $this->state(fn (array $attributes): array => [
            'level' => 'error',
            'exception_class' => '\Twilio\Exceptions\RestException',
            'exception_message' => fake()->sentence(),
        ]);
    }

    /**
     * State for a warning-level audit entry.
     */
    public function warning(): static
    {
        return $this->state(fn (array $attributes): array => [
            'level' => 'warning',
        ]);
    }

    /**
     * State for an audit entry linked to an auditable model.
     */
    public function forModel(string $type, string $id): static
    {
        return $this->state(fn (array $attributes): array => [
            'auditable_type' => $type,
            'auditable_id' => $id,
        ]);
    }
}
