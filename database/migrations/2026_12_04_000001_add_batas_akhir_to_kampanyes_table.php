<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kampanyes', function (Blueprint $table) {
            $table->date('batas_akhir')->nullable()->after('tahun_mulai');
        });

        DB::table('kampanyes')
            ->whereNull('batas_akhir')
            ->update(['batas_akhir' => now()->addMonths(3)->toDateString()]);
    }

    public function down(): void
    {
        Schema::table('kampanyes', function (Blueprint $table) {
            $table->dropColumn('batas_akhir');
        });
    }
};
