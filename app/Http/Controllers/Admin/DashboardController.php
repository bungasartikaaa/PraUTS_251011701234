<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Artikel;
use App\Models\Galeri;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan Menu
        $totalMenu = Menu::count();

        $menuTidakTersedia = Menu::where('status_tersedia', 0)->count();

        $menuTerbaru = Menu::latest()->take(5)->get();

        // Ringkasan Artikel
        $totalArtikel = Artikel::count();

        $artikelTerbaru = Artikel::latest()->take(5)->get();

        // Ringkasan Galeri
        $totalGaleri = Galeri::count();

        return view('admin.dashboard', compact(
            'totalMenu',
            'menuTidakTersedia',
            'menuTerbaru',
            'totalArtikel',
            'artikelTerbaru',
            'totalGaleri'
        ));
    }
}
