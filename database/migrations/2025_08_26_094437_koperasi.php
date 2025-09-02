<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koperasi', function (Blueprint $table) {
            $table->id();
            $table->boolean('disetujui_admin')->default(false);
            $table->boolean('disetujui_pimcab')->default(false);
            $table->integer('nik');
            $table->string('nama');
            $table->string('keperluan');

            $table->foreignId('id_cabang')
                  ->constrained('cabang')
                  ->cascadeOnDelete();

            $table->integer('pinjaman');
            $table->integer('simpanan');
            $table->integer('lama_angsuran');
            $table->integer('angsuran_pokok');
            $table->integer('potongan');
            $table->string('rekening');
            $table->string('nama_rek');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koperasi');
    }
};
