<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        AuditLogger::record(
            modul: 'Auth',
            aksi: 'LOGIN',
            deskripsi: 'Pengguna ' . $request->user()->name . ' (' . ($request->user()->peran ?? 'pelapor') . ') berhasil masuk ke sistem.',
            actor: $request->user()
        );

        // === LOGIKA REDIRECT BERDASARKAN PERAN (STERIL DARI VERIFIKATOR) ===
        $peran = $request->user()->peran;

        if ($peran === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
        elseif ($peran === 'investigator') {
            return redirect()->route('investigator.dashboard');
        } 
        elseif ($peran === 'pelapor') {
            // REVISI: Menggunakan intended() agar bisa membaca "URL Tujuan Awal"
            // Jika ada tujuan awal (seperti form), lari ke form. Jika tidak, ke dashboard pelapor.
            return redirect()->intended(route('pelapor.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            AuditLogger::record(
                modul: 'Auth',
                aksi: 'LOGOUT',
                deskripsi: 'Pengguna ' . $user->name . ' (' . ($user->peran ?? 'pelapor') . ') keluar dari sistem.',
                actor: $user
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}