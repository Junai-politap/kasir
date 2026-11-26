<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Detail Supplier</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/data-supplier') }}">Data Supplier</a></li>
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
                    <h3 class="card-title"><i class="fas fa-truck mr-1"></i> {{ $supplier->nama }}</h3>
                    <div class="card-tools">
                        <x-button.edit-button url="admin/data-supplier" id="{{ $supplier->id }}" />
                        <x-button.back-button url="admin/data-supplier" />
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr><th style="width: 25%;">ID</th><td>{{ $supplier->id }}</td></tr>
                            <tr><th>Kode Supplier</th><td>{{ $supplier->kode }}</td></tr>
                            <tr><th>Nama Supplier</th><td class="font-weight-bold">{{ $supplier->nama }}</td></tr>
                            <tr><th>Nama Kontak</th><td>{{ $supplier->nama_kontak ?: '-' }}</td></tr>
                            <tr><th>Telepon</th><td>{{ $supplier->telepon ?: '-' }}</td></tr>
                            <tr><th>Email</th><td>{{ $supplier->email ?: '-' }}</td></tr>
                            <tr><th>Alamat</th><td style="white-space: pre-line;">{{ $supplier->alamat ?: '-' }}</td></tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($supplier->status_aktif)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr><th>Dibuat</th><td>{{ $supplier->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                            <tr><th>Terakhir Diperbarui</th><td>{{ $supplier->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <x-button.back-button url="admin/data-supplier" />
                    <x-button.edit-button url="admin/data-supplier" id="{{ $supplier->id }}" />
                </div>
            </div>
        </div>
    </section>
</x-admin>
