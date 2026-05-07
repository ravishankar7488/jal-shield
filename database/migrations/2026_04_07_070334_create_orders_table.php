<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // PK

            $table->string('order_number')->unique();

            $table->foreignId('partner_id')
                  ->constrained('partners')
                  ->onDelete('cascade');

            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->onDelete('cascade');

            $table->string('product_type');

            $table->decimal('amount', 10, 2);

            $table->enum('status', [
                'created',
                'installation_started',
                'installation_completed',
                'payment_pending',
                'completed'
            ])->default('created');

            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed'
            ])->default('pending');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};