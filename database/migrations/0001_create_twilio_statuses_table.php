<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_statuses', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('code')->unique();
            $table->string('label_fr');
            $table->string('label_en');
            $table->string('label_es')->nullable();
            $table->text('description')->nullable();
            $table->string('color', 20)->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_system')->default(false);

            // Twilio-specific fields
            $table->string('type', 20)->nullable()->comment('message|call|totp');
            $table->string('label_key')->nullable()->comment('Translation key for label');
            $table->boolean('is_terminal')->default(false)->comment('No further status changes expected');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'sort_order']);
            $table->index(['type', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_statuses');
    }
};
