<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h1 class="mb-1">Kategori Produk</h1>
                    <p class="text-muted mb-0">Kelola kategori untuk mengelompokkan produk.</p>
                </div>
                <x-button.create-button url="admin/kategori-produk/create" />
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Kategori Produk</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 150px;">Aksi</th>
                                    <th>Nama Kategori</th>
                                    <th>Keterangan</th>
                                    <th style="width: 120px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($list_kategori_produk as $kategori)
                                    <tr>
                                        <td>{{ $list_kategori_produk->firstItem() + $loop->index }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <x-button.show-button url="admin/kategori-produk"
                                                    id="{{ $kategori->id }}" />
                                                <x-button.edit-button url="admin/kategori-produk"
                                                    id="{{ $kategori->id }}" />
                                                <x-button.delete-button url="admin/kategori-produk"
                                                    id="{{ $kategori->id }}" />
                                            </div>
                                        </td>
                                        <td class="font-weight-bold">{{ $kategori->nama }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($kategori->keterangan ?: '-', 120) }}</td>
                                        <td>
                                            @if ($kategori->status_aktif)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada kategori produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($list_kategori_produk->hasPages())
                    <div class="card-footer">{{ $list_kategori_produk->links() }}</div>
                @endif
            </div>
        </div>
    </section>
</x-admin>
