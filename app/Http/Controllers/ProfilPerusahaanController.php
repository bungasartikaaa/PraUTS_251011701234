<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;

class ProfilPerusahaanController extends Controller
{
    public function index()
    {
        $profil = ProfilPerusahaan::first();

        return view('profile', compact('profil'));
    }
}