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
            // Кто мягко удалил объект (чтобы администратор видел, кто и что удалил)
            $table->foreignId('deleted_by')->nullable()->after('deleted_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cup_winners', function (Blueprint $table) {
            $table->dropConstrainedForeignId('deleted_by');
        });
    }
};