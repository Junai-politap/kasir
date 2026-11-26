<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Detail Produk</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/data-produk') }}">Data Produk</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-box mr-1"></i> {{ $produk->nama }}</h3>
                    <div class="card-tools">
                        <x-button.edit-button url="admin/data-produk" id="{{ $produk->id }}" />
                        <x-button.back-button url="admin/data-produk" />
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if ($produk->gambar)
                            <div class="col-md-3 text-center mb-3">
                                <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama }}" class="img-fluid img-thumbnail" style="max-height: 240px; object-fit: cover;">
                            </div>
                        @endif
                        <div class="{{ $produk->gambar ? 'col-md-9' : 'col-12' }}">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr><th style="width: 30%;">ID</th><td>{{ $produk->id }}</td></tr>
                                    <tr><th>Kategori</th><td>{{ $produk->kategoriProduk?->nama ?? '-' }}</td></tr>
                                    <tr><th>Satuan</th><td>{{ $produk->satuanProduk?->nama ?? '-' }}</td></tr>
                                    <tr><th>Kode Produk</th><td>{{ $produk->kode_produk }}</td></tr>
                                    <tr><th>Barcode</th><td>{{ $produk->barcode ?: '-' }}</td></tr>
                                    <tr><th>Nama Produk</th><td class="font-weight-bold">{{ $produk->nama }}</td></tr>
                                    <tr><th>Keterangan</th><td style="white-space: pre-line;">{{ $produk->keterangan ?: '-' }}</td></tr>
                                    <tr><th>Harga Beli</th><td>Rp {{ number_format((float) $produk->harga_beli, 2, ',', '.') }}</td></tr>
                                    <tr><th>Harga Jual</th><td>Rp {{ number_format((float) $produk->harga_jual, 2, ',', '.') }}</td></tr>
                                    <tr><th>Stok</th><td>{{ number_format((float) $produk->stok, 3, ',', '.') }}</td></tr>
                                    <tr><th>Stok Minimum</th><td>{{ number_format((float) $produk->stok_minimum, 3, ',', '.') }}</td></tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if ($produk->status_aktif)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr><th>Dibuat</th><td>{{ $produk->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                                    <tr><th>Terakhir Diperbarui</th><td>{{ $produk->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <x-button.back-button url="admin/data-produk" />
                    <x-button.edit-button url="admin/data-produk" id="{{ $produk->id }}" />
                </div>
            </div>
        </div>
    </section>
</x-admin>
