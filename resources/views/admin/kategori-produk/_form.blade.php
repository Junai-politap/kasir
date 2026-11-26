<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-group">
        <label for="nama">Nama Kategori</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
            value="{{ old('nama', $kategori_produk->nama ?? '') }}" maxlength="255" placeholder="Contoh: Minuman" required>
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
            rows="4" placeholder="Keterangan kategori (opsional)">{{ old('keterangan', $kategori_produk->keterangan ?? '') }}</textarea>
        @error('keterangan')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group mb-0">
        <label for="status_aktif">Status</label>
        <select class="form-control @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif" required>
            <option value="1" @selected((string) old('status_aktif', isset($kategori_produk) ? (int) $kategori_produk->status_aktif : 1) === '1')>Aktif</option>
            <option value="0" @selected((string) old('status_aktif', isset($kategori_produk) ? (int) $kategori_produk->status_aktif : 1) === '0')>Nonaktif</option>
        </select>
        @error('status_aktif')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>
