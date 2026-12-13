<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id('id_menu');
            $table->string('gambar')->nullable();
            $table->string('nama_menu');
            $table->string('kategori');
            $table->unsignedInteger('harga');
            $table->text('deskripsi');
            $table->boolean('is_rekomendasi')->default(false);
            $table->unsignedTinyInteger('level_pedas')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
