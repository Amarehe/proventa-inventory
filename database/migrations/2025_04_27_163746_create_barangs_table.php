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
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained(
                table: 'kategori', 
                indexName: 'barang_kategori_id'
            );
            $table->string('nm_barang')->unique();
            $table->foreignId('satuan_id')->constrained(
                table: 'satuan', 
                indexName: 'barang_satuan_id'
            );
            $table->foreignId('supplier_id')->constrained(
                table: 'supplier', 
                indexName: 'barang_supplier_id'
            );
            $table->integer('stok')->default(0);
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
