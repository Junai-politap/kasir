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
        <label for="pengguna_id">Pengguna <span class="text-muted font-weight-normal">(opsional)</span></label>
        <select class="form-control @error('pengguna_id') is-invalid @enderror" id="pengguna_id" name="pengguna_id">
            <option value="">Sistem / tidak terkait pengguna</option>
            @foreach ($list_pengguna as $pengguna)
                <option value="{{ $pengguna->id }}" @selected(old('pengguna_id', $riwayat_aktivitas->pengguna_id ?? '') == $pengguna->id)>
                    {{ $pengguna->nama_pengguna }} ({{ $pengguna->email }})
                </option>
            @endforeach
        </select>
        @error('pengguna_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="aksi">Aksi</label>
        <input type="text" class="form-control @error('aksi') is-invalid @enderror" id="aksi" name="aksi"
            value="{{ old('aksi', $riwayat_aktivitas->aksi ?? '') }}" maxlength="50" placeholder="Contoh: Tambah data" required>
        @error('aksi')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="modul">Modul</label>
        <input type="text" class="form-control @error('modul') is-invalid @enderror" id="modul" name="modul"
            value="{{ old('modul', $riwayat_aktivitas->modul ?? '') }}" maxlength="50" placeholder="Contoh: Data Pengguna" required>
        @error('modul')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group mb-0">
        <label for="deskripsi">Deskripsi</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi"
            rows="5" placeholder="Jelaskan aktivitas yang dilakukan" required>{{ old('deskripsi', $riwayat_aktivitas->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>
