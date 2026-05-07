<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); // PK

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->onDelete('cascade');

            // Payment gateway reference (like Razorpay link id)
            $table->string('payment_link_id')->nullable()->unique();

            // Manual entry by partner (like transaction id)
            $table->string('payment_id')->nullable()->unique();

            $table->decimal('amount', 10, 2);

            $table->enum('status', ['pending', 'paid', 'failed'])
                  ->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};