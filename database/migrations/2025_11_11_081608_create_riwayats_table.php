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
        Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('harga_id')->constrained('hargas')->onDelete('cascade'); // referensi harga
            $table->float('harga_beli'); // harga beli saat itu
            $table->float('harga_jual'); // harga jual saat itu
            $table->date('tanggal'); // tanggal perubahan
            $table->integer('bulan'); // bulan perubahan
            $table->integer('tahun'); // tahun perubahan
            $table->timestamps(); // created_at & updated_at
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayats');
    }
};
