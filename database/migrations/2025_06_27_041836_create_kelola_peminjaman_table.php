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
      Schema::create('kelola_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('buku_id');
            $table->string('judul_buku');
            $table->unsignedBigInteger('anggota_id');
            $table->dateTime('tgl_pinjam');
            $table->dateTime('tgl_wajib_kembali');
            $table->dateTime('tgl_pengembalian')->nullable();
            $table->integer('denda')->default(0);
            $table->string('status', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelola_peminjaman');
    }
};
