<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(10);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $folder = public_path('images/galeri');

        File::ensureDirectoryExists($folder);

        $gambar = $request->file('gambar');
        $namaGambar = Str::uuid() . '.' . $gambar->extension();

        $gambar->move($folder, $namaGambar);

        Galeri::create([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar' => $namaGambar,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.galeris.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/galeri');

            File::ensureDirectoryExists($folder);

            $gambarBaru = $request->file('gambar');
            $namaGambarBaru = Str::uuid() . '.' . $gambarBaru->extension();

            $gambarBaru->move($folder, $namaGambarBaru);

            $gambarLama = $folder . '/' . $galeri->gambar;

            if (File::exists($gambarLama)) {
                File::delete($gambarLama);
            }

            $validated['gambar'] = $namaGambarBaru;
        }

        $galeri->update($validated);

        return redirect()
            ->route('admin.galeris.index')
            ->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $gambar = public_path('images/galeri/' . $galeri->gambar);

        if (File::exists($gambar)) {
            File::delete($gambar);
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeris.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
