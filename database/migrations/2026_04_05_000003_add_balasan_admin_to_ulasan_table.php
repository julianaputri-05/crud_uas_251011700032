<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->text('balasan_admin')->nullable()->after('is_tampil');
            $table->timestamp('dibalas_pada')->nullable()->after('balasan_admin');
        });
    }

    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->dropColumn(['balasan_admin', 'dibalas_pada']);
        });
    }
};
