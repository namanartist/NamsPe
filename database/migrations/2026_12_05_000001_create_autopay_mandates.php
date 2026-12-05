<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('autopay_mandates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->uuid('request_id')->unique();
            $table->string('plan_id', 80);
            $table->string('provider_id', 80)->nullable()->unique();
            $table->string('status', 40)->default('creating');
            $table->unsignedInteger('amount_paise');
            $table->string('period', 20);
            $table->unsignedInteger('interval');
            $table->unsignedInteger('total_count');
            $table->unsignedInteger('paid_count')->default(0);
            $table->text('authorization_url')->nullable();
            $table->timestamp('provider_checked_at')->nullable();
            $table->timestamps();
            $table->index(['user_id','created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('autopay_mandates'); }
};