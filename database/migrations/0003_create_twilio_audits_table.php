<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('twilio_audits', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            $table->string('event', 80)->comment('e.g. message.sent, call.failed, webhook.received');
            $table->string('level', 20)->default('info')->comment('info|warning|error');
            $table->string('source', 40)->default('application')->comment('twilio|application|webhook');

            // Polymorphic subject (optional)
            $table->string('auditable_type')->nullable();
            $table->string('auditable_id')->nullable()->comment('UUID of the audited model');

            $table->string('twilio_sid', 34)->nullable()->index();
            $table->string('status', 30)->nullable();

            // HTTP request context
            $table->string('request_method', 10)->nullable();
            $table->string('request_path')->nullable();
            $table->string('ip_address', 45)->nullable();

            // Payload and response (sensitive fields are redacted before storage)
            $table->json('payload')->nullable();
            $table->json('response')->nullable();

            // Exception info
            $table->string('exception_class')->nullable();
            $table->text('exception_message')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['event', 'created_at']);
            $table->index(['auditable_type', 'auditable_id']);
            $table->index('level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twilio_audits');
    }
};
