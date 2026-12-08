<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class MenuController extends Controller
{
    // Menampilkan semua menu
   
public function index(Request $request)
{
    $query = Menu::query();

    // Pencarian nama menu dan kategori
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nama_menu', 'like', "%{$search}%")
              ->orWhere('kategori', 'like', "%{$search}%");
        });
    }

    // Pagination 10 data per halaman
    $menus = $query->latest()
                   ->paginate(10)
                   ->withQueryString();

    return view('admin.menus.index', compact('menus'));
}


    // Form tambah menu
    public function create()
    {
        return view('admin.menus.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_tersedia' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $namaGambar = time() . '_' .
                $request->file('gambar')->getClientOriginalName();

            $request->file('gambar')->move(
                public_path('images'),
                $namaGambar
            );

            $validated['gambar'] = $namaGambar;
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Form edit menu
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    // Memperbarui menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_tersedia' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            if (
                $menu->gambar &&
                File::exists(public_path('images/' . $menu->gambar))
            ) {
                File::delete(public_path('images/' . $menu->gambar));
            }

            $namaGambar = time() . '_' .
                $request->file('gambar')->getClientOriginalName();

            $request->file('gambar')->move(
                public_path('images'),
                $namaGambar
            );

            $validated['gambar'] = $namaGambar;
        } else {
            unset($validated['gambar']);
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        if (
            $menu->gambar &&
            File::exists(public_path('images/' . $menu->gambar))
        ) {
            File::delete(public_path('images/' . $menu->gambar));
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    // Preview semua menu ke PDF
public function exportPdf()
{
    $menus = Menu::orderBy('kategori')
        ->orderBy('nama_menu')
        ->get();

    $pdf = Pdf::loadView('admin.menus.pdf', compact('menus'))
        ->setPaper('a4', 'landscape');

    return $pdf->stream('laporan-menu-bento-kopi.pdf');
}

// Preview satu produk ke PDF
public function exportSinglePdf(Menu $menu)
{
    $gambarPath = $menu->gambar
        ? public_path('images/' . $menu->gambar)
        : null;

    $pdf = Pdf::loadView(
        'admin.menus.pdf-single',
        compact('menu', 'gambarPath')
    )->setPaper('a4', 'portrait');

    return $pdf->stream('detail-menu-' . $menu->id . '.pdf');
}
}
