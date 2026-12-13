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
        Schema::table('topup_orders', function (Blueprint $table) {
            $table->string('payment_status')->default('untracked')->after('status');
            $table->string('midtrans_snap_token')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('midtrans_payment_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topup_orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_status',
                'midtrans_snap_token',
                'midtrans_transaction_id',
                'midtrans_payment_type',
            ]);
        });
    }
};
