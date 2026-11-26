<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h1 class="mb-1">Data Supplier</h1>
                    <p class="text-muted mb-0">Kelola data supplier Politap Mart.</p>
                </div>
                <x-button.create-button url="admin/data-supplier/create" />
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header"><h3 class="card-title">Daftar Supplier</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 220px;">Aksi</th>
                                    <th>Kode</th>
                                    <th>Nama Supplier</th>
                                    <th>Nama Kontak</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list_supplier as $supplier)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <x-button.show-button url="admin/data-supplier" id="{{ $supplier->id }}" />
                                                <x-button.edit-button url="admin/data-supplier" id="{{ $supplier->id }}" />
                                                <x-button.delete-button url="admin/data-supplier" id="{{ $supplier->id }}" />
                                            </div>
                                        </td>
                                        <td>{{ $supplier->kode }}</td>
                                        <td>{{ $supplier->nama }}</td>
                                        <td>{{ $supplier->nama_kontak ?: '-' }}</td>
                                        <td>{{ $supplier->telepon ?: '-' }}</td>
                                        <td>{{ $supplier->email ?: '-' }}</td>
                                        <td>{{ $supplier->alamat ?: '-' }}</td>
                                        <td>
                                            @if ($supplier->status_aktif)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-admin>
