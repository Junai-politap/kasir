<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h1 class="mb-1">Data Produk</h1>
                    <p class="text-muted mb-0">Kelola produk Politap Mart.</p>
                </div>
                <div class="d-flex flex-wrap align-items-center">
                    <form id="form-import-produk" action="{{ url('admin/data-produk/import') }}" method="POST" enctype="multipart/form-data" class="mr-2">
                        @csrf
                        <input type="file" id="file-import-produk" name="file" accept=".csv,text/csv" class="d-none" required
                            onchange="document.getElementById('form-import-produk').submit()">
                        <button type="button" class="btn btn-success" onclick="document.getElementById('file-import-produk').click()">
                            <i class="fas fa-file-import mr-1"></i> Import CSV
                        </button>
                    </form>
                    <a href="{{ url('admin/data-produk/template-import') }}" class="btn btn-outline-secondary mr-2">
                        <i class="fas fa-download mr-1"></i> Template
                    </a>
                    <x-button.create-button url="admin/data-produk/create" />
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="text-muted text-sm mb-2">
                Import memakai CSV. Isi <code>kategori_produk_id</code> dan <code>satuan_produk_id</code> dengan ID kategori/satuan, serta <code>status_aktif</code> dengan 1 (aktif) atau 0 (nonaktif).
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
                    @if ($errors->any())
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header"><h3 class="card-title">Daftar Produk</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 220px;">Aksi</th>
                                    <th>Kode</th>
                                    <th>Barcode</th>
                                    <th>Nama Produk</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list_produk as $produk)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <x-button.show-button url="admin/data-produk" id="{{ $produk->id }}" />
                                                <x-button.edit-button url="admin/data-produk" id="{{ $produk->id }}" />
                                                <x-button.delete-button url="admin/data-produk" id="{{ $produk->id }}" />
                                            </div>
                                        </td>
                                        
                                        <td>{{ $produk->kode_produk }}</td>
                                        <td>{{ $produk->barcode ?: '-' }}</td>
                                        <td>{{ $produk->nama }}</td>
                                        
                                        <td>
                                            @if ($produk->status_aktif)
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
