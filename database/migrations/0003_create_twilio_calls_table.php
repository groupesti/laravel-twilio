<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_calls', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            // Format: ^CA[0-9a-fA-F]{32}$
            $table->string('twilio_sid', 34)->nullable()->index();

            $table->enum('direction', ['inbound', 'outbound-api'])->default('outbound-api');
            $table->string('from', 20);
            $table->string('to', 20);
            $table->string('status', 30)->default('queued');

            // Voice settings used for this call
            $table->string('locale', 10)->default('fr-CA');
            $table->enum('voice_mode', ['message', 'dial', 'conference', 'voicemail'])->default('message');
            $table->string('agent_phone', 20)->nullable();
            $table->string('conference_name')->nullable();
            $table->text('message')->nullable();

            $table->string('answered_by', 30)->nullable()->comment('human|machine|unknown');
            $table->unsignedInteger('duration')->nullable()->comment('Duration in seconds');
            $table->decimal('price', 15, 4)->nullable();
            $table->string('price_unit', 3)->nullable()->comment('ISO 4217 currency code');

            $table->string('recording_url')->nullable();
            $table->json('raw_payload')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['from', 'to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_calls');
    }
};
