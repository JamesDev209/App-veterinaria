<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class AuthenticatedSessionController extends Controller
{
    /**
     * Muestra la vista de login (GET /login)
     */
    public function create()
    {
        return Inertia::render('Auth/Login');
    }

    /**
     * Procesa el login (POST /login)
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Autentica al usuario
        $request->authenticate();
        $request->session()->regenerate();

        // 🔹 Redirige al dashboard de mascotas (no al genérico)
        return redirect()->intended(route('pets.dashboard'));
    }

    /**
     * Cierra sesión (POST /logout)
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 🔹 Redirige al login de Inertia
        return redirect()->route('login');
    }
}
