
<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if ($httpMethod !== 'POST')
        @method($httpMethod)
    @endif

    <div class="mb-3">
        <label for="nama_menu" class="form-label">Nama Menu</label>
        <input
            type="text"
            id="nama_menu"
            name="nama_menu"
            value="{{ old('nama_menu', $menu?->nama_menu) }}"
            class="form-control @error('nama_menu') is-invalid @enderror"
            required
        >
        @error('nama_menu')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <input
            type="text"
            id="kategori"
            name="kategori"
            value="{{ old('kategori', $menu?->kategori) }}"
            class="form-control @error('kategori') is-invalid @enderror"
            required
        >
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror"
            required
        >{{ old('deskripsi', $menu?->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input
            type="number"
            id="harga"
            name="harga"
            min="0"
            value="{{ old('harga', $menu?->harga) }}"
            class="form-control @error('harga') is-invalid @enderror"
            required
        >
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="gambar" class="form-label">
            Gambar (JPG, PNG, atau WEBP, maksimal 2 MB)
        </label>

        <div
            id="gambar-preview-container"
            class="mb-2 @unless ($menu?->gambar) d-none @endunless"
            aria-live="polite"
        >
            <img
                id="gambar-preview"
                @if ($menu?->gambar)
                    src="{{ asset('images/' . $menu->gambar) }}"
                    alt="Preview gambar {{ $menu->nama_menu }}"
                @else
                    alt="Preview gambar menu"
                @endif
                class="img-thumbnail"
                style="max-width: 180px; max-height: 120px; object-fit: cover;"
            >
        </div>

        <input
            type="file"
            id="gambar"
            name="gambar"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('gambar') is-invalid @enderror"
        >

        <div class="form-text">
            Kosongkan jika tidak ingin mengganti gambar.
        </div>

        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="status_tersedia" class="form-label">Status Menu</label>
        <select
            id="status_tersedia"
            name="status_tersedia"
            class="form-select @error('status_tersedia') is-invalid @enderror"
        >
            <option value="1" {{ old('status_tersedia', $menu?->status_tersedia ?? 1) == 1 ? 'selected' : '' }}>
                Tersedia
            </option>
            <option value="0" {{ old('status_tersedia', $menu?->status_tersedia ?? 1) == 0 ? 'selected' : '' }}>
                Tidak Tersedia
            </option>
        </select>
        @error('status_tersedia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">
        {{ $submitLabel }}
    </button>

    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
        Batal
    </a>
</form>

@push('scripts')
<script>
    const gambarInput = document.getElementById('gambar');
    const gambarPreview = document.getElementById('gambar-preview');
    const gambarContainer = document.getElementById('gambar-preview-container');

    let previewUrl;

    gambarInput?.addEventListener('change', (event) => {
        const [file] = event.target.files;

        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Format gambar harus JPG, PNG, atau WEBP.');
            event.target.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            event.target.value = '';
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        gambarPreview.src = previewUrl;
        gambarPreview.alt = `Preview gambar ${file.name}`;
        gambarContainer.classList.remove('d-none');
    });

    window.addEventListener('pagehide', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });
</script>
@endpush
