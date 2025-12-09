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
        Schema::create('detail_brg_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brg_keluar_id')->constrained(
                table: 'brg_keluar',
                indexName: 'detail_brg_keluar_brg_keluar_id'
            )->onDelete('cascade');
            $table->foreignId('barang_id')->constrained(
                table: 'barang',
                indexName: 'detail_brg_keluar_barang_id'
            );
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2);
            $table->decimal('total', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_brg_keluar');
    }
};
