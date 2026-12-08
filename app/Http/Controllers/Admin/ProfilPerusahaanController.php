<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilPerusahaanController extends Controller
{
    
public function index(Request $request)
{
    $search = $request->input('search');

    $profils = ProfilPerusahaan::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(5)
        ->withQueryString();

    return view('admin.profil-perusahaan.index', compact('profils', 'search'));
}


    public function create()
    {
        return view('admin.profil-perusahaan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string',
            'jam_operasional' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('profil-perusahaan', 'public');
        }

        ProfilPerusahaan::create($validated);

        return redirect()
            ->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        abort(404);
    }

    public function edit(ProfilPerusahaan $profil_perusahaan)
    {
        return view('admin.profil-perusahaan.edit', [
            'profil' => $profil_perusahaan
        ]);
    }

    public function update(Request $request, ProfilPerusahaan $profil_perusahaan)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string',
            'jam_operasional' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($profil_perusahaan->foto) {
                Storage::disk('public')->delete($profil_perusahaan->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('profil-perusahaan', 'public');
        }

        $profil_perusahaan->update($validated);

        return redirect()
            ->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil_perusahaan)
    {
        if ($profil_perusahaan->foto) {
            Storage::disk('public')->delete($profil_perusahaan->foto);
        }

        $profil_perusahaan->delete();

        return redirect()
            ->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
