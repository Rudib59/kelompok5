<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donasis', function (Blueprint $table) {
            $table->string('order_id')->nullable()->unique()->after('nominal');
            $table->string('payment_method', 30)->nullable()->after('order_id');
            $table->string('payment_status', 20)->default('pending')->after('payment_method');
            $table->string('payment_reference', 64)->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('donasis', function (Blueprint $table) {
            $table->dropColumn([
                'order_id',
                'payment_method',
                'payment_status',
                'payment_reference',
                'paid_at',
            ]);
        });
    }
};
