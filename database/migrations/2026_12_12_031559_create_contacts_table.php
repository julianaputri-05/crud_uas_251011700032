<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp');
            $table->string('instagram');
            $table->text('google_maps');
            $table->text('alamat');
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->string('jam_buka_weekday')->nullable();
            $table->string('jam_buka_weekend')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};