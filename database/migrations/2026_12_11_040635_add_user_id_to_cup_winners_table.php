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
        Schema::table('cup_winners', function (Blueprint $table) {
            // Владелец объекта: ссылка на users.id.
            // nullable — у старых записей владельца пока нет.
            // nullOnDelete — если пользователя удалят, его объекты останутся без владельца.
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cup_winners', function (Blueprint $table) {
            // Убирает и связь с users, и сам столбец user_id
            $table->dropConstrainedForeignId('user_id');
        });
    }
};