<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('motorcycles', function (Blueprint $table) {
            // Hanya hapus jika kolomnya ada
            if (Schema::hasColumn('motorcycles', 'price')) {
                $table->dropColumn('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('motorcycles', function (Blueprint $table) {
            // Untuk jaga-jaga jika ingin mengembalikan
            $table->decimal('price', 15, 2)->default(0);
        });
    }
};