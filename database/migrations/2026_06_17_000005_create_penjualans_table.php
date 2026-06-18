<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produks')        // id produk
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('jumlah_terjual')->default(0);
            $table->decimal('rate', 2, 1)->default(0);                    // bintang 1 - 5 (mis. 4.5)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
