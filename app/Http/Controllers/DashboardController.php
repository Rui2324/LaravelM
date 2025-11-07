<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redireciona para o painel correto consoante o tipo
        switch ($user->user_type) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'aluno':
                return redirect()->route('aluno.dashboard');
            case 'empresa':
                return redirect()->route('empresa.dashboard');
            case 'orientador':
                return redirect()->route('orientador.dashboard');
            default:
                abort(403, 'Tipo de utilizador desconhecido.');
        }
    }
}
