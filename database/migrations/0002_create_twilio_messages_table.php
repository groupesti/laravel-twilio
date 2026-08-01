<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            $table->foreignUuid('twilio_conversation_id')
                ->constrained('twilio_conversations')
                ->cascadeOnDelete();

            // The unique, Twilio-provided string that identifies the Message resource.
            // Format: ^(SM|MM)[0-9a-fA-F]{32}$
            $table->string('twilio_sid', 34)->nullable()->index();

            $table->string('account_sid', 34)->nullable();
            $table->string('message_service_sid', 34)->nullable();

            // Channel: sms, mms, whatsapp
            $table->string('channel', 20)->default('sms');

            // E.164 format phone numbers
            $table->string('from', 20);
            $table->string('to', 20);

            $table->longText('body')->nullable();
            $table->integer('num_segments')->nullable();
            $table->integer('num_media')->nullable();

            $table->enum('direction', [
                'inbound',
                'outbound-api',
                'outbound-call',
                'outbound-reply',
            ]);

            $table->string('status', 30)->default('queued');

            $table->string('uri')->nullable();
            $table->json('subresource_uris')->nullable();

            $table->decimal('price', 15, 4)->nullable();
            $table->string('price_unit', 3)->nullable()->comment('ISO 4217 currency code');

            $table->string('api_version', 10)->nullable();
            $table->integer('error_code')->nullable();
            $table->longText('error_message')->nullable();

            $table->json('raw_payload')->nullable();

            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['twilio_conversation_id', 'direction']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_messages');
    }
};
