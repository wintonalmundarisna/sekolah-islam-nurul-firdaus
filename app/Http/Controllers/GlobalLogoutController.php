<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalLogoutController extends Controller
{

    public function __invoke(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Untuk Livewire (tombol bawaan Filament)
        if ($request->expectsJson()) {
            return response()->noContent();
        }

        // Kalau request biasa (misalnya form manual)
        return redirect()->route('filament.admin.auth.login');
    }
}
