<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('enrollment_id')
                ->constrained('enrollments')
                ->cascadeOnDelete();

            $table->string('order_id')->unique();

            $table->string('transaction_id')->nullable();

            $table->decimal('gross_amount', 12, 2);

            $table->string('payment_type')->nullable();

            $table->string('transaction_status')
                ->default('pending');

            $table->string('fraud_status')->nullable();

            $table->text('snap_token')->nullable();

            $table->text('snap_redirect_url')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('expired_at')->nullable();

            $table->json('response_data')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};