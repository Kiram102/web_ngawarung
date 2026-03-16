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
    Schema::table('manajemen_keuangans', function (Blueprint $table) {
        $table->foreignId('hutang_id')
              ->nullable()
              ->constrained('hutangs')
              ->nullOnDelete();
        $table->foreignId('bayar_id')
              ->nullable()
              ->constrained('bayar_hutangs')
              ->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('manajemen_keuangans', function (Blueprint $table) {
        $table->dropForeign(['hutang_id']);
        $table->dropForeign(['bayar_id']);
        $table->dropColumn(['hutang_id', 'bayar_id']);
    });
}
};
