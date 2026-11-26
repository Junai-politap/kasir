<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Detail Satuan Produk</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/satuan-produk') }}">Satuan Produk</a></li>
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
                    <h3 class="card-title"><i class="fas fa-balance-scale mr-1"></i> {{ $satuan_produk->nama }}</h3>
                    <div class="card-tools">
                        <x-button.edit-button url="admin/satuan-produk" id="{{ $satuan_produk->id }}" />
                        <x-button.back-button url="admin/satuan-produk" />
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr><th style="width: 25%;">ID</th><td>{{ $satuan_produk->id }}</td></tr>
                            <tr><th>Nama Satuan</th><td class="font-weight-bold">{{ $satuan_produk->nama }}</td></tr>
                            <tr><th>Singkatan</th><td style="white-space: pre-line;">{{ $satuan_produk->singkatan ?: '-' }}</td></tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($satuan_produk->status_aktif)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr><th>Dibuat</th><td>{{ $satuan_produk->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                            <tr><th>Terakhir Diperbarui</th><td>{{ $satuan_produk->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <x-button.back-button url="admin/satuan-produk" />
                    <x-button.edit-button url="admin/satuan-produk" id="{{ $satuan_produk->id }}" />
                </div>
            </div>
        </div>
    </section>
</x-admin>
