<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motorcycle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->text('complaint'); // Keluhan pelanggan
            $table->text('mechanic_notes')->nullable(); // Catatan mekanik
            $table->decimal('service_fee', 15, 2)->default(0);
            $table->enum('status', ['Queue', 'Processing', 'Done', 'Paid'])->default('Queue');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};