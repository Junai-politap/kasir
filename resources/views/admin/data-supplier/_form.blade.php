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
        <label for="kode">Kode Supplier</label>
        <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode"
            value="{{ old('kode', $supplier->kode ?? '') }}" maxlength="30" placeholder="Contoh: SUP-001" required>
        @error('kode')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="nama">Nama Supplier</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
            value="{{ old('nama', $supplier->nama ?? '') }}" maxlength="150" placeholder="Masukkan nama supplier" required>
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="nama_kontak">Nama Kontak</label>
        <input type="text" class="form-control @error('nama_kontak') is-invalid @enderror" id="nama_kontak" name="nama_kontak"
            value="{{ old('nama_kontak', $supplier->nama_kontak ?? '') }}" maxlength="100" placeholder="Nama narahubung supplier">
        @error('nama_kontak')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="telepon">Telepon</label>
        <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon"
            value="{{ old('telepon', $supplier->telepon ?? '') }}" maxlength="20" placeholder="Nomor telepon supplier">
        @error('telepon')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
            value="{{ old('email', $supplier->email ?? '') }}" maxlength="100" placeholder="supplier@contoh.com">
        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="alamat">Alamat</label>
        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
            placeholder="Alamat supplier">{{ old('alamat', $supplier->alamat ?? '') }}</textarea>
        @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group mb-0">
        <label for="status_aktif">Status</label>
        <select class="form-control @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif" required>
            <option value="1" @selected((string) old('status_aktif', isset($supplier) ? (int) $supplier->status_aktif : 1) === '1')>Aktif</option>
            <option value="0" @selected((string) old('status_aktif', isset($supplier) ? (int) $supplier->status_aktif : 1) === '0')>Nonaktif</option>
        </select>
        @error('status_aktif')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>
