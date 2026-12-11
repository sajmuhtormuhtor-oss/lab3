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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // К какому победителю кубка относится комментарий.
            // cascadeOnDelete: если объект удалят навсегда, его комментарии удалятся тоже.
            $table->foreignId('cup_winner_id')->constrained()->cascadeOnDelete();

            // Кто написал комментарий (без пользователя комментарий существовать не может)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};