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
        Schema::create('manajemen_keuangans', function (Blueprint $table) {
            $table->id();
            $table->decimal('uang', 12, 2);
            $table->enum('type', ['masuk', 'keluar']);
            $table->text('keterangan')->nullable();
            $table->foreignId('transaksi_id')
                  ->nullable()
                  ->constrained('transaksis')
                  ->nullOnDelete();
            $table->date('tanggal');
            $table->timestamps();
            $table->foreignId('stok_masuk_id')
                  ->nullable()
                  ->constrained('stok_masuks')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manajemen_keuangans');
    }
};
