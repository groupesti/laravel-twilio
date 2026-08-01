<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_configs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('account_sid', 34)->nullable()->comment('Format: ^AC[0-9a-fA-F]{32}$');
            $table->text('auth_token')->nullable()->comment('Encrypted at rest');
            $table->string('from_number', 20)->nullable()->comment('E.164 format');
            $table->string('messaging_service_sid', 34)->nullable()->comment('Format: ^MG[0-9a-fA-F]{32}$');
            $table->string('webhook_base_url')->nullable();
            $table->boolean('validate_signature')->default(true);

            // Voice settings
            $table->string('default_voice_locale', 10)->default('fr-CA');
            $table->text('default_voice_message')->nullable();
            $table->text('inbound_voice_message')->nullable();
            $table->boolean('enable_recording')->default(false);
            $table->string('recording_mode')->nullable()->comment('record-from-answer|record-from-answer-dual|record-from-ringing|record-from-ringing-dual');
            $table->boolean('enable_conference')->default(false);
            $table->string('default_agent_phone', 20)->nullable();

            // TOTP settings
            $table->unsignedTinyInteger('totp_length')->default(6)->comment('4-10 digits');
            $table->unsignedSmallInteger('totp_expires_in_minutes')->default(10);

            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_configs');
    }
};
