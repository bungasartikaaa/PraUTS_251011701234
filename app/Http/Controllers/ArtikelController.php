<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    // Menampilkan daftar artikel publik
    public function index()
    {
        $artikels = Artikel::where('status', 1)
            ->latest()
            ->paginate(9);

        return view('artikels.index', compact('artikels'));
    }

    // Menampilkan detail artikel publik
    public function show($slug)
    {
        $artikel = Artikel::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('artikels.show', compact('artikel'));
    }
}
