<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirecionamento baseado no tipo de utilizador
            return match ($user->user_type) {
                'admin' => redirect()->intended('/admin'),
                'aluno' => redirect()->intended('/aluno'),
                'empresa' => redirect()->intended('/empresa'),
                'orientador' => redirect()->intended('/orientador'),
                default => redirect()->intended('/dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'As credenciais não correspondem aos nossos registos.',
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
