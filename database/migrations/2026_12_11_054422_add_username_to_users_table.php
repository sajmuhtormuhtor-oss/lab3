<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Логин для красивых ссылок: /users/anna вместо /users/3.
            // unique — двух одинаковых логинов быть не может.
            $table->string('username', 30)->nullable()->unique()->after('name');
        });

        // У уже зарегистрированных пользователей логина нет.
        // Берём часть email до «@»: anna@test.ru → anna. Если занят, добавляем id: anna3.
        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $username = Str::slug(Str::before($user->email, '@')) ?: 'user';

            if (DB::table('users')->where('username', $username)->exists()) {
                $username .= $user->id;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};