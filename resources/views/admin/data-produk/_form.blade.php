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
        <label for="kategori_produk_id">Kategori Produk</label>
        <select class="form-control @error('kategori_produk_id') is-invalid @enderror" id="kategori_produk_id" name="kategori_produk_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($list_kategori_produk as $kategori)
                <option value="{{ $kategori->id }}" @selected(old('kategori_produk_id', $produk->kategori_produk_id ?? '') == $kategori->id)>{{ $kategori->nama }}</option>
            @endforeach
        </select>
        @error('kategori_produk_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="satuan_produk_id">Satuan Produk</label>
        <select class="form-control @error('satuan_produk_id') is-invalid @enderror" id="satuan_produk_id" name="satuan_produk_id" required>
            <option value="">Pilih satuan</option>
            @foreach ($list_satuan_produk as $satuan)
                <option value="{{ $satuan->id }}" @selected(old('satuan_produk_id', $produk->satuan_produk_id ?? '') == $satuan->id)>{{ $satuan->nama }}{{ $satuan->singkatan ? ' ('.$satuan->singkatan.')' : '' }}</option>
            @endforeach
        </select>
        @error('satuan_produk_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="kode_produk">Kode Produk</label>
        <input type="text" class="form-control @error('kode_produk') is-invalid @enderror" id="kode_produk" name="kode_produk"
            value="{{ old('kode_produk', $produk->kode_produk ?? '') }}" maxlength="50" required>
        @error('kode_produk')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="barcode">Barcode</label>
        <input type="text" class="form-control @error('barcode') is-invalid @enderror" id="barcode" name="barcode"
            value="{{ old('barcode', $produk->barcode ?? '') }}" maxlength="100">
        @error('barcode')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="nama">Nama Produk</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
            value="{{ old('nama', $produk->nama ?? '') }}" maxlength="150" required>
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $produk->keterangan ?? '') }}</textarea>
        @error('keterangan')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="harga_beli">Harga Beli</label>
            <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" id="harga_beli" name="harga_beli"
                value="{{ old('harga_beli', $produk->harga_beli ?? '0.00') }}" min="0" step="0.01" required>
            @error('harga_beli')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="form-group col-md-6">
            <label for="harga_jual">Harga Jual</label>
            <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual" name="harga_jual"
                value="{{ old('harga_jual', $produk->harga_jual ?? '0.00') }}" min="0" step="0.01" required>
            @error('harga_jual')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="stok">Stok</label>
            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok"
                value="{{ old('stok', $produk->stok ?? '0.000') }}" min="0" step="0.001" required>
            @error('stok')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="form-group col-md-6">
            <label for="stok_minimum">Stok Minimum</label>
            <input type="number" class="form-control @error('stok_minimum') is-invalid @enderror" id="stok_minimum" name="stok_minimum"
                value="{{ old('stok_minimum', $produk->stok_minimum ?? '0.000') }}" min="0" step="0.001" required>
            @error('stok_minimum')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="form-group">
        <label for="gambar">Gambar Produk</label>
        @if (!empty($produk?->gambar))
            <div class="mb-2"><img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama }}" style="max-width: 160px; max-height: 160px; object-fit: cover;"></div>
        @endif
        <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
        <small class="form-text text-muted">Opsional. JPG, PNG, atau WEBP, maksimal 5 MB. Kosongkan untuk mempertahankan gambar saat ini.</small>
        @error('gambar')<span class="text-danger text-sm">{{ $message }}</span>@enderror
    </div>

    <div class="form-group mb-0">
        <label for="status_aktif">Status</label>
        <select class="form-control @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif" required>
            <option value="1" @selected((string) old('status_aktif', isset($produk) ? (int) $produk->status_aktif : 1) === '1')>Aktif</option>
            <option value="0" @selected((string) old('status_aktif', isset($produk) ? (int) $produk->status_aktif : 1) === '0')>Nonaktif</option>
        </select>
        @error('status_aktif')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>
