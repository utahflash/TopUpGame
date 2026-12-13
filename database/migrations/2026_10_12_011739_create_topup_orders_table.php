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
        Schema::create('topup_orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_code')->unique();

            $table->foreignId('game_id')
                ->constrained('games')
                ->restrictOnDelete();

            $table->foreignId('topup_package_id')
                ->constrained('topup_packages')
                ->restrictOnDelete();

            $table->string('game_user_id', 100);
            $table->string('game_server_id', 100)->nullable();

            $table->string('package_name');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('total_price');

            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topup_orders');
    }
};
