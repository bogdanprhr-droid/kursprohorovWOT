<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()
                ->orderByDesc('is_admin')
                ->orderBy('name')
                ->paginate(20),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Не можна змінювати власну роль адміністратора.');
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        return back()->with(
            'status',
            $user->is_admin
                ? 'Користувача '.$user->name.' призначено адміністратором.'
                : 'Права адміністратора для '.$user->name.' знято.'
        );
    }
}
