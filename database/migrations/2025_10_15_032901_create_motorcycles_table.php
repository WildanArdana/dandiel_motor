<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('brand'); // Merk
            $table->string('model'); // Model
            $table->integer('year'); // Tahun
            $table->string('vin')->unique(); // Vehicle Identification Number / No. Rangka
            $table->string('engine_number')->unique(); // No. Mesin
            $table->decimal('price', 15, 2); // Harga
            $table->enum('status', ['Ready', 'Booked', 'Sold'])->default('Ready');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};