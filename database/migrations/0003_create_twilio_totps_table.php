<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_totps', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            $table->foreignUuid('twilio_config_id')
                ->constrained('twilio_configs')
                ->cascadeOnDelete();

            $table->string('phone', 20)->comment('E.164 format recipient');
            $table->string('code_hash')->comment('bcrypt/argon2 hash of the OTP code');
            $table->unsignedTinyInteger('length')->default(6)->comment('Code digit length');
            $table->string('channel', 20)->default('sms')->comment('sms|whatsapp');
            $table->string('status', 20)->default('pending')->comment('pending|sent|verified|expired');

            $table->timestamp('expires_at');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['phone', 'status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_totps');
    }
};
