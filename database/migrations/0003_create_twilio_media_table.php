<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_media', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            $table->foreignUuid('twilio_message_id')
                ->constrained('twilio_messages')
                ->cascadeOnDelete();

            $table->string('twilio_message_sid', 34)->nullable()->comment('Parent message SID');
            $table->string('media_sid', 34)->nullable()->comment('Format: ^ME[0-9a-fA-F]{32}$');

            $table->string('url')->comment('Original Twilio media URL');
            $table->string('content_type', 80)->nullable()->comment('MIME type');

            // Local storage info (after download)
            $table->string('disk')->nullable()->comment('Laravel filesystem disk name');
            $table->string('local_path')->nullable();
            $table->timestamp('downloaded_at')->nullable();
            $table->unsignedBigInteger('size')->nullable()->comment('File size in bytes');

            $table->json('raw_payload')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('twilio_message_id');
            $table->index('media_sid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_media');
    }
};
