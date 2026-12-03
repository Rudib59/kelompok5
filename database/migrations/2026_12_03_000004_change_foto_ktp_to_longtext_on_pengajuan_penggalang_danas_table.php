<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_penggalang_danas', function (Blueprint $table) {
            $table->longText('foto_ktp')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_penggalang_danas', function (Blueprint $table) {
            $table->string('foto_ktp')->nullable()->change();
        });
    }
};
