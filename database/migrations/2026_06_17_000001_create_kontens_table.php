<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontens', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko');
            $table->string('gambar_hero')->nullable();      // path gambar hero
            $table->string('judul', 100);                   // judul konten (maks 100)
            $table->string('sub_judul', 255);               // sub judul (maks 255)
            $table->string('instagram')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('youtube')->nullable();
            $table->string('x')->nullable();
            $table->text('lokasi')->nullable();             // link / embed map
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontens');
    }
};
