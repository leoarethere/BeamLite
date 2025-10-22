<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Http\RedirectResponse;

class ThemeController extends Controller
{
    /**
     * Mengganti tema antara 'light' dan 'dark' dan menyimpannya di session.
     */
    public function toggle(): RedirectResponse
    {
        // Ambil tema saat ini dari session, defaultnya 'light'
        $currentTheme = session('theme', 'light');

        // Ganti tema
        $newTheme = ($currentTheme === 'light') ? 'dark' : 'light';

        // Simpan tema baru ke dalam session
        session(['theme' => $newTheme]);

        // Kembali ke halaman sebelumnya
        return back();
    }
}
