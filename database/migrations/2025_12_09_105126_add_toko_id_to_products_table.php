<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('toko_id')->nullable()->after('id'); // tambah kolom toko_id
            $table->foreign('toko_id')->references('id')->on('tokos')->onDelete('set null'); // relasi ke tabel tokos
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['toko_id']); // hapus foreign key
            $table->dropColumn('toko_id');    // hapus kolom toko_id
        });
    }
};