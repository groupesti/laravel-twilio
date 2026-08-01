<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_conversations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('contact_phone', 20)->comment('E.164 format');
            $table->string('twilio_number', 20)->comment('E.164 format');
            $table->string('channel', 20)->default('sms')->comment('sms|mms|whatsapp');
            $table->timestamp('last_message_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['contact_phone', 'twilio_number', 'channel']);
            $table->index(['twilio_number', 'channel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_conversations');
    }
};
