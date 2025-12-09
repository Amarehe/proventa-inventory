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
        Schema::create('brg_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('no_pib')->unique();
            $table->date('tgl_masuk');
            $table->decimal('total', 15);
            $table->string('keterangan')->nullable();
            $table->foreignId('author_id')->nullable()->constrained(
                table: 'users', 
                indexName: 'brg_masuk_author_id'
            );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brg_masuk');
    }
};
