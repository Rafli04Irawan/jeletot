<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // asset, koperasi, tunjangan
            $table->unsignedBigInteger('referensi_id'); // ID dari tabel asal
            $table->json('data'); // simpan data dalam bentuk JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};
