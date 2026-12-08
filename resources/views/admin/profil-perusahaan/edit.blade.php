
@extends('layouts.admin')

@section('title', 'Edit Profil Perusahaan')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold" style="color:#203d2d;">
            Edit Profil Perusahaan
        </h2>
        <p class="text-secondary mb-0">
            Perbarui informasi perusahaan Bento Kopi.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.profil-perusahaan.update', $profil->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Perusahaan *</label>
                    <input type="text"
                           name="nama_perusahaan"
                           class="form-control"
                           value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                           required>
                    @error('nama_perusahaan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="3">{{ old('deskripsi', $profil->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Sejarah Perusahaan</label>
                    <textarea name="sejarah"
                              class="form-control"
                              rows="4">{{ old('sejarah', $profil->sejarah) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Visi</label>
                    <textarea name="visi"
                              class="form-control"
                              rows="3">{{ old('visi', $profil->visi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Misi</label>
                    <textarea name="misi"
                              class="form-control"
                              rows="4">{{ old('misi', $profil->misi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="2">{{ old('alamat', $profil->alamat) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Operasional</label>
                        <input type="text"
                               name="jam_operasional"
                               class="form-control"
                               value="{{ old('jam_operasional', $profil->jam_operasional) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text"
                               name="telepon"
                               class="form-control"
                               value="{{ old('telepon', $profil->telepon) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $profil->email) }}">
                </div>

                <!-- Foto Perusahaan -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Perusahaan</label>

                    <div class="mb-3">
                        <p class="text-secondary small mb-2">
                            Preview foto saat ini / foto baru:
                        </p>

                        <img id="preview-foto"
                             src="{{ $profil->foto ? asset('storage/' . $profil->foto) : '#' }}"
                             alt="Preview Foto Perusahaan"
                             style="width:200px; height:150px; object-fit:cover; border-radius:10px; border:1px solid #ddd; {{ $profil->foto ? '' : 'display:none;' }}">
                    </div>

                    <input type="file"
                           name="foto"
                           id="foto"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">

                    <small class="text-secondary">
                        Pilih foto baru jika ingin mengganti foto lama.
                        Kosongkan jika tidak ingin mengganti.
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    @error('foto')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit"
                            class="btn text-white"
                            style="background:#203d2d;">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.profil-perusahaan.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('preview-foto');

    inputFoto.addEventListener('change', function () {

        const file = this.files[0];

        if (file && file.type.startsWith('image/')) {
            previewFoto.src = URL.createObjectURL(file);
            previewFoto.style.display = 'block';
        }

    });

});
</script>

@endsection
