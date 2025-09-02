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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->boolean('disetujui_admin')->default(false);
            $table->boolean('disetujui_pimcab')->default(false);
            
            // Menggunakan foreignId untuk relasi ke tabel 'cabang'
            // Ini akan membuat kolom unsignedBigInteger secara otomatis.
            $table->foreignId('id_cabang')
                  ->constrained('cabang') // Menentukan tabel referensi
                  ->onUpdate('cascade')   // Aksi saat data di tabel referensi di-update
                  ->onDelete('cascade');   // Aksi saat data di tabel referensi di-hapus

            $table->string('inventaris');
            $table->date('tanggal_dibutuhkan');
            $table->timestamps(); // Menambahkan kolom created_at dan updated_at
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
        
    }
};
