<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); // PK

            $table->string('name');

            // Phone (unique)
            $table->string('phone', 10)->unique();

            // Alternate phone (optional)
            $table->string('alternate_phone', 10)->nullable();

            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode', 6);

            // FK → partners table
            $table->foreignId('created_by_partner_id')
                  ->constrained('partners')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};