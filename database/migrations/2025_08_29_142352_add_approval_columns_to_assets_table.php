<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // kolom persetujuan admin
            $table->boolean('admin_approved')->default(false);

            // kolom persetujuan pimcab
            $table->boolean('pimcab_approved')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['admin_approved', 'pimcab_approved']);
        });
    }
};
