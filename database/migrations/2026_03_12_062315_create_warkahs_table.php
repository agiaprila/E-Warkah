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
        Schema::create('warkahs', function (Blueprint $table) {
            $table->id();
            $table->string('unit_pinjaman');
            $table->string('nama_peminjam');
            $table->date('tanggal_peminjaman');
            $table->string('desa');
            $table->string('kecamatan');
            $table->string('nomor_hak');
            $table->date('tanggal_pengembalian')->nullable();
            $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warkahs');
    }
};
