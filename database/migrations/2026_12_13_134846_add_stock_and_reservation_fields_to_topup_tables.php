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
        Schema::table('topup_packages', function (Blueprint $table) {
            $table->unsignedInteger('stock')->default(0);
        });

        Schema::table('topup_orders', function (Blueprint $table) {
            $table->boolean('stock_reserved')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topup_orders', function (Blueprint $table) {
            $table->dropColumn('stock_reserved');
        });

        Schema::table('topup_packages', function (Blueprint $table) {
            $table->dropColumn('stock');
        });
    }
};
