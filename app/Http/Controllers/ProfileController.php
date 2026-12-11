<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Профиль пользователя: данные для доступа к REST API (OAuth2-токены Passport)
class ProfileController extends Controller
{
    // Страница профиля со списком токенов
    public function show(Request $request): View
    {
        $user = $request->user();

        // Действующие (не отозванные) токены пользователя, сначала новые
        $tokens = $user->tokens()->where('revoked', false)->latest()->get();

        return view('profile.show', compact('user', 'tokens'));
    }

    // Создать новый токен
    public function storeToken(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
        ], [
            'name.required' => 'Введите название токена, например «Postman».',
        ]);

        // Passport создаёт персональный токен доступа (Personal Access Token)
        $result = $request->user()->createToken($data['name']);

        // Сам токен показываем один раз: в базе хранится только его id,
        // повторно его увидеть нельзя
        return redirect()->route('profile.show')
            ->with('new_token', $result->accessToken)
            ->with('status', 'Токен «' . $data['name'] . '» создан. Скопируйте его сейчас.');
    }

    // Отозвать токен: после этого запросы с ним вернут 401
    public function destroyToken(Request $request, string $tokenId): RedirectResponse
    {
        $token = $request->user()->tokens()->findOrFail($tokenId);
        $token->revoke();

        return redirect()->route('profile.show')
            ->with('status', 'Токен «' . $token->name . '» отозван.');
    }
}