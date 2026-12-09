<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_capacities', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('capacity_max')->default(0);
            $table->unsignedInteger('reserved_units')->default(0);
            $table->timestamps();

            $table->unique(['date', 'category_id']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_capacities');
    }
};
