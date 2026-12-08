
@extends('layouts.admin')

@section('title', 'Edit Artikel Bento Kopi')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold" style="color:#203D2D;">
            Edit Artikel
        </h2>
        <p class="text-secondary mb-0">
            Perbarui informasi artikel Bento Kopi.
        </p>
    </div>

    {{-- Notifikasi Error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#203D2D;">
                Form Edit Artikel
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.artikels.update', $artikel->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Judul Artikel *
                    </label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        value="{{ old('judul', $artikel->judul) }}"
                        required
                    >
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <input
                        type="text"
                        name="kategori"
                        class="form-control"
                        value="{{ old('kategori', $artikel->kategori) }}"
                        placeholder="Masukkan kategori artikel"
                    >
                </div>

                {{-- Gambar Lama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Gambar Saat Ini
                    </label>

                    <div class="mb-3">
                        @if($artikel->gambar && file_exists(public_path('images/'.$artikel->gambar)))
                            <img
                                src="{{ asset('images/'.$artikel->gambar) }}"
                                width="200"
                                height="140"
                                style="object-fit:cover; border-radius:10px;"
                                alt="{{ $artikel->judul }}"
                            >
                        @else
                            <p class="text-secondary">
                                Belum ada gambar.
                            </p>
                        @endif
                    </div>

                    <label class="form-label fw-semibold">
                        Ganti Gambar
                    </label>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-secondary">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    <div class="mt-3">
                        <img
                            id="previewGambar"
                            src=""
                            style="display:none; max-width:250px; max-height:180px; object-fit:cover; border-radius:10px;"
                            alt="Preview gambar baru"
                        >
                    </div>
                </div>

                {{-- Isi Artikel --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Isi Artikel *
                    </label>

                    <textarea
                        name="isi"
                        rows="8"
                        class="form-control"
                        required
                    >{{ old('isi', $artikel->isi) }}</textarea>
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Artikel *
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="1"
                            {{ old('status', (string) $artikel->status) == '1' ? 'selected' : '' }}>
                            Terbit
                        </option>

                        <option value="0"
                            {{ old('status', (string) $artikel->status) == '0' ? 'selected' : '' }}>
                            Draft
                        </option>

                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.artikels.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- Preview Gambar --}}
<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewGambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    });
</script>

@endsection
