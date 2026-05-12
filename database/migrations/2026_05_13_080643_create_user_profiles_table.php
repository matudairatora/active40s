<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('gender', ['male', 'female']);
            $table->unsignedTinyInteger('age');
            $table->decimal('height', 5, 1);
            $table->decimal('weight', 5, 1);
            $table->decimal('goal_weight', 5, 1);
            $table->enum('activity_level', ['sedentary', 'light', 'moderate', 'active']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};