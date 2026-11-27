<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cup_winners', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->string('venue');
            $table->string('country');
            $table->string('winner');
            $table->string('winner_country');
            $table->string('logo')->nullable();
            $table->date('final_date');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cup_winners');
    }
};