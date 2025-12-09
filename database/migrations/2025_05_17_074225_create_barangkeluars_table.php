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
        Schema::create('brg_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('no_po')->unique();
            $table->string('no_do')->unique();
            $table->date('tgl_keluar');
            $table->decimal('total', 15, 2)->default(0);
            $table->string('keterangan')->nullable();
            $table->foreignId('customer_id')->constrained(
                table: 'customers', 
                indexName: 'brg_keluar_customer_id'
            );
            $table->foreignId('author_id')->nullable()->constrained(
                table: 'users', 
                indexName: 'brg_keluar_author_id'
            );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brg_keluar');
    }
};
