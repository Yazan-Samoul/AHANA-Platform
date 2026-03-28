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
        Schema::create('meal_item_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('meal_items')->cascadeOnDelete();
            $table->foreignId('scale_id')->constrained('scales')->cascadeOnDelete();
            $table->integer('ammount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_item_scales');
    }
};
