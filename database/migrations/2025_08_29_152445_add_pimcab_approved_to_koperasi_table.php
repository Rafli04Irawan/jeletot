<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('koperasi', function (Blueprint $table) {
            $table->boolean('korwil_approved')->default(false);
            $table->boolean('admin_approved')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('koperasi', function (Blueprint $table) {
            $table->dropColumn(['korwil_approved', 'admin_approved']);
        });
    }
};

