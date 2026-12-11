<?php

namespace App\Http\Controllers;

use App\Models\CupWinner;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

// Страница «Удалённые» для администратора: что удалено, кем и когда
class TrashController extends Controller
{
    public function index(): View
    {
        // Смотреть удалённые может тот, кто может их восстанавливать, — только администратор
        Gate::authorize('restore-cup-winner');

        // onlyTrashed() — только мягко удалённые объекты, сначала недавно удалённые
        $winners = CupWinner::onlyTrashed()
            ->with(['user', 'deletedBy'])
            ->latest('deleted_at')
            ->get();

        return view('trash.index', compact('winners'));
    }
}