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
        Schema::create('hutangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')
                  ->constrained('pelanggans')
                  ->restrictOnDelete();
            $table->foreignId('produk_id')
                  ->constrained('produks')
                  ->restrictOnDelete();
            $table->enum('status',['lunas','belum_lunas'])->default('belum_lunas');
            $table->integer('quantity')->default(0);
            $table->string('nama_produk');
            $table->decimal('harga_produk', 12, 0);
            $table->decimal('total_hutang', 12, 0);
            $table->date('tanggal_hutang');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hutangs');
    }
};
