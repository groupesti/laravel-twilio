<?php

declare(strict_types=1);

namespace Twilio\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Twilio\Models\TwilioMedia;
use Twilio\Models\TwilioMessage;

/**
 * Factory for generating TwilioMedia test data.
 *
 * @extends Factory<TwilioMedia>
 */
final class TwilioMediaFactory extends Factory
{
    protected $model = TwilioMedia::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $contentType = fake()->randomElement(['image/jpeg', 'image/png', 'application/pdf']);
        $extension = match ($contentType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
        };

        return [
            'twilio_message_id' => TwilioMessage::factory(),
            'twilio_message_sid' => fake()->optional(0.8)->regexify('SM[a-f0-9]{32}'),
            'media_sid' => fake()->optional(0.9)->regexify('ME[a-f0-9]{32}'),
            'url' => fake()->url().'/media/'.fake()->uuid().'.'.$extension,
            'content_type' => $contentType,
            'disk' => fake()->optional(0.6)->randomElement(['local', 's3']),
            'local_path' => fake()->optional(0.6)->filePath(),
            'size' => fake()->optional(0.7)->numberBetween(1024, 5242880),
            'downloaded_at' => fake()->optional(0.5)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * State for a JPEG image media.
     */
    public function jpeg(): static
    {
        return $this->state(fn (array $attributes): array => [
            'content_type' => 'image/jpeg',
        ]);
    }

    /**
     * State for a PNG image media.
     */
    public function png(): static
    {
        return $this->state(fn (array $attributes): array => [
            'content_type' => 'image/png',
        ]);
    }

    /**
     * State for a PDF document media.
     */
    public function pdf(): static
    {
        return $this->state(fn (array $attributes): array => [
            'content_type' => 'application/pdf',
        ]);
    }

    /**
     * State for a downloaded media (already stored locally).
     */
    public function downloaded(): static
    {
        return $this->state(fn (array $attributes): array => [
            'disk' => 'local',
            'local_path' => 'twilio/media/'.fake()->uuid().'.jpg',
            'size' => fake()->numberBetween(10240, 2097152),
            'downloaded_at' => now()->subMinutes(fake()->numberBetween(1, 60)),
        ]);
    }
}
