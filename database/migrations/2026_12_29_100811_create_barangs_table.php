<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique(); //nama kolom kode dengan tipe data string dan panjang maksimal 50 karakter, serta memiliki constraint unique
            $table->string('nama'); //nama kolom nama dengan tipe data string
            $table->unsignedInteger('stok')->default(0); //nama kolom stok dengan tipe data integer tanpa tanda minus dan nilai default 0
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
