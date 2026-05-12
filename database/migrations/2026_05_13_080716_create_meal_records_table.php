<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('recorded_date');
            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner', 'snack']);
            $table->foreignId('food_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('food_name', 100);
            $table->decimal('quantity', 5, 1)->default(1.0);
            $table->unsignedInteger('calories');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_records');
    }
};