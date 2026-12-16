<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => $data['account_type'] === 'admin',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route($user->isAdmin() ? 'admin.dashboard' : 'home')
            ->with('status', 'Акаунт створено. Ласкаво просимо, '.$user->name.'!');
    }
}
