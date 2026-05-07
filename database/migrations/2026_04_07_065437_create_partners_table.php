<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            // Phone: unique + length control
            $table->string('phone', 10)->unique();

            // Email: unique constraint
            $table->string('email')->unique();

            // Aadhaar: optional + unique
            $table->string('aadhaar_number', 12)->nullable()->unique();

            $table->string('company_name')->nullable();

            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode', 6);

            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};