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
        Schema::create('customer_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cus_id')->constrained('customers')->cascadeOnDelete();
            $table->integer('tall');
            $table->integer('weight');
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_updates');
    }
};
