<?php

namespace App\Http\Controllers;

use App\Models\CupWinner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CupWinnerController extends Controller
{
    // Список всех объектов из базы
    public function index(): View
    {
        $winners = CupWinner::orderBy('year')->get();

        return view('cup-winners.index', compact('winners'));
    }

    // Подробная информация об объекте.
    // Для запроса из модального окна (AJAX) отдаём только фрагмент,
    // при переходе по ссылке напрямую открывается полная страница.
    public function show(Request $request, CupWinner $cupWinner): View
    {
        $view = $request->ajax() ? 'cup-winners._details' : 'cup-winners.show';

        return view($view, ['winner' => $cupWinner]);
    }

    // Удаление: благодаря SoftDeletes запись помечается удалённой (deleted_at)
    public function destroy(CupWinner $cupWinner): RedirectResponse
    {
        $cupWinner->delete();

        return redirect()
            ->route('cup-winners.index')
            ->with('status', 'Объект «' . $cupWinner->winner . '» удалён.');
    }
}