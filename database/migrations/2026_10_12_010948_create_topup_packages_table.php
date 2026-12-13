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
    Schema::create('topup_packages', function (Blueprint $table) {
        $table->id();

        $table->foreignId('game_id')
            ->constrained('games')
            ->cascadeOnDelete();

        $table->string('name');
        $table->unsignedInteger('quantity');
        $table->unsignedBigInteger('price');
        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('topup_packages');
}
};
