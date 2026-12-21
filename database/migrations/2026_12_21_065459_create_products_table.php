<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->default('Outerwear');
            $table->unsignedBigInteger('harga');
            $table->unsignedInteger('stok')->default(10);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->default('noimage.svg');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
