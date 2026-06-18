<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->decimal('harga', 12, 2);                              // harga produk
            $table->foreignId('varian_id')->constrained('varians')        // idvarian
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('jenis_id')->constrained('jenis')           // idjenis
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
