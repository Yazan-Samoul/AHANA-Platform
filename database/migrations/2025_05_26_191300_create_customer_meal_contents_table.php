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
        Schema::create('customer_meal_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_id')->constrained('customer_meals')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('meal_items')->cascadeOnDelete();
            $table->integer('ammount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_meal_contents');
    }
};
