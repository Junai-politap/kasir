<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Detail Kategori Produk</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/kategori-produk') }}">Kategori Produk</a></li>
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
                    <h3 class="card-title"><i class="fas fa-tags mr-1"></i> {{ $kategori_produk->nama }}</h3>
                    <div class="card-tools">
                        <x-button.edit-button url="admin/kategori-produk" id="{{ $kategori_produk->id }}" />
                        <x-button.back-button url="admin/kategori-produk" />
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr><th style="width: 25%;">ID</th><td>{{ $kategori_produk->id }}</td></tr>
                            <tr><th>Nama Kategori</th><td class="font-weight-bold">{{ $kategori_produk->nama }}</td></tr>
                            <tr><th>Keterangan</th><td style="white-space: pre-line;">{{ $kategori_produk->keterangan ?: '-' }}</td></tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($kategori_produk->status_aktif)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr><th>Dibuat</th><td>{{ $kategori_produk->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                            <tr><th>Terakhir Diperbarui</th><td>{{ $kategori_produk->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <x-button.back-button url="admin/kategori-produk" />
                    <x-button.edit-button url="admin/kategori-produk" id="{{ $kategori_produk->id }}" />
                </div>
            </div>
        </div>
    </section>
</x-admin>
