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
        Schema::create('barang_average_cost', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained(
                table: 'barang',
                indexName: 'barangaverage_barang_id'
            );
            $table->integer('tahun');
            $table->integer('bulan');
            $table->decimal('average_cost', 15, 2);
            $table->integer('total_qty');
            $table->decimal('total_value', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_average_costs');
    }
};
