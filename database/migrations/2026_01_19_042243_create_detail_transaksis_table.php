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
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')
                  ->constrained('transaksis')
                  ->restrictOnDelete();
            $table->foreignId('produk_id')
                  ->constrained('produks')
                  ->restrictOnDelete();
            $table->string('nama_produk');
            $table->decimal('harga', 12, 0);
            $table->integer('qty');
            $table->decimal('subtotal', 12, 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
