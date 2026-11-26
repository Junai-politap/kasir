<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <h1>Manajemen Stok</h1>
            <p class="text-muted mb-0">Catat penyesuaian stok dan lihat seluruh pergerakan persediaan.</p>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Penyesuaian Stok</h3>
                </div>
                <form action="{{ url('admin/transaksi/manajemen-stok') }}" method="POST">@csrf
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4"><label>Produk</label><select class="form-control"
                                    name="produk_id" required>
                                    <option value="">Pilih produk</option>
                                    @foreach ($list_produk as $produk)
                                        <option value="{{ $produk->id }}">{{ $produk->kode_produk }} —
                                            {{ $produk->nama }} (stok
                                            {{ number_format((float) $produk->stok, 3, ',', '.') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3"><label>Dicatat oleh</label><select class="form-control"
                                    name="pengguna_id" required>
                                    <option value="">Pilih pengguna</option>
                                    @foreach ($list_pengguna as $pengguna)
                                        <option value="{{ $pengguna->id }}">{{ $pengguna->nama_pengguna }}</option>
                                    @endforeach
                                </select></div>
                            <div class="form-group col-md-2"><label>Pergerakan</label><select class="form-control"
                                    name="jenis_pergerakan" required>
                                    <option value="penyesuaian_masuk">Stok masuk</option>
                                    <option value="penyesuaian_keluar">Stok keluar</option>
                                </select></div>
                            <div class="form-group col-md-3"><label>Jumlah</label><input type="number"
                                    class="form-control" name="jumlah" min="0.001" step="0.001" required></div>
                        </div>
                        <div class="form-group mb-0"><label>Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="card-footer text-right"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>
                            Simpan Penyesuaian</button></div>
                </form>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Riwayat Pergerakan Stok</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Produk</th>
                                    <th>Jenis</th>
                                    <th>Referensi</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                    <th>Sebelum</th>
                                    <th>Sesudah</th>
                                    <th>Pengguna</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($list_riwayat_stok as $riwayat)
                                    <tr>
                                        <td>{{ $riwayat->dibuat_pada?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $riwayat->produk?->kode_produk }} — {{ $riwayat->produk?->nama }}</td>
                                        <td>{{ str_replace('_', ' ', ucfirst($riwayat->jenis_pergerakan)) }}</td>
                                        <td>{{ $riwayat->jenis_referensi ? ucfirst($riwayat->jenis_referensi) : '-' }}
                                        </td>
                                        <td>{{ number_format((float) $riwayat->jumlah_masuk, 3, ',', '.') }}</td>
                                        <td>{{ number_format((float) $riwayat->jumlah_keluar, 3, ',', '.') }}</td>
                                        <td>{{ number_format((float) $riwayat->stok_sebelum, 3, ',', '.') }}</td>
                                        <td>{{ number_format((float) $riwayat->stok_sesudah, 3, ',', '.') }}</td>
                                        <td>{{ $riwayat->pengguna?->nama_pengguna }}</td>
                                        <td>{{ $riwayat->keterangan ?: '-' }}</td>
                                </tr>@empty<tr>
                                        <td colspan="10" class="text-center text-muted">Belum ada pergerakan stok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">{{ $list_riwayat_stok->links() }}</div>
            </div>
        </div>
    </section>
</x-admin>
