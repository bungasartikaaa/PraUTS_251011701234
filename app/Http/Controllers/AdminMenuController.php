<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    // Menampilkan seluruh data menu
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('admin.menus.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menus.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        //
    }

    // Menampilkan form edit menu
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    // Memperbarui data menu
    public function update(Request $request, Menu $menu)
    {
        //
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        //
    }
}
