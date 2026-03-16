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
        Schema::create('bayar_hutangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')
                  ->constrained('pelanggans')
                  ->restrictOnDelete();
            $table->enum('type',['lunas','menyicil']);
            $table->decimal('bayar', 12, 0);
            $table->date('tanggal_bayar');
            $table->decimal('sisa_hutang',12,0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bayar_hutangs');
    }
};
