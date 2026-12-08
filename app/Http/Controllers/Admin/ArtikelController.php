<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    // Menampilkan artikel, pencarian, dan pagination
    public function index(Request $request)
    {
        $query = Artikel::query();

        // Pencarian berdasarkan judul dan kategori
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        // Pagination 10 artikel per halaman
        $artikels = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artikels.index', compact('artikels'));
    }

    // Form tambah artikel
    public function create()
    {
        return view('admin.artikels.create');
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'isi' => 'required|string',
            'status' => 'required|boolean',
        ]);

        // Membuat slug otomatis dan unik
        $validated['slug'] = $this->buatSlugUnik(
            $validated['judul']
        );

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $folder = public_path('images');

            if (!File::isDirectory($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('gambar');

            $namaGambar = now()->format('YmdHis') . '_'
                . Str::random(10) . '.' . $file->extension();

            $file->move($folder, $namaGambar);

            $validated['gambar'] = $namaGambar;
        }

        Artikel::create($validated);

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    // Menampilkan detail artikel
    public function show(Artikel $artikel)
    {
        return view('admin.artikels.show', compact('artikel'));
    }

    // Form edit artikel
    public function edit(Artikel $artikel)
    {
        return view('admin.artikels.edit', compact('artikel'));
    }

    // Memperbarui artikel
    public function update(Request $request, Artikel $artikel)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'isi' => 'required|string',
            'status' => 'required|boolean',
        ]);

        // Perbarui slug jika judul berubah
        if ($artikel->judul !== $validated['judul']) {
            $validated['slug'] = $this->buatSlugUnik(
                $validated['judul'],
                $artikel->id
            );
        }

        $gambarLama = $artikel->gambar;
        $gambarBaru = null;

        // Upload gambar pengganti
        if ($request->hasFile('gambar')) {
            $folder = public_path('images');

            if (!File::isDirectory($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('gambar');

            $gambarBaru = now()->format('YmdHis') . '_'
                . Str::random(10) . '.' . $file->extension();

            $file->move($folder, $gambarBaru);

            $validated['gambar'] = $gambarBaru;
        } else {
            unset($validated['gambar']);
        }

        $artikel->update($validated);

        // Hapus gambar lama jika berhasil diganti
        if (
            $gambarBaru &&
            $gambarLama &&
            File::exists(public_path('images/' . $gambarLama))
        ) {
            File::delete(public_path('images/' . $gambarLama));
        }

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    // Menghapus artikel
    public function destroy(Artikel $artikel)
    {
        if (
            $artikel->gambar &&
            File::exists(public_path('images/' . $artikel->gambar))
        ) {
            File::delete(public_path('images/' . $artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    // Membuat slug unik
    private function buatSlugUnik($judul, $ignoreId = null)
    {
        $slugDasar = Str::slug($judul);

        if (empty($slugDasar)) {
            $slugDasar = 'artikel';
        }

        $slug = $slugDasar;
        $counter = 2;

        while (
            Artikel::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
