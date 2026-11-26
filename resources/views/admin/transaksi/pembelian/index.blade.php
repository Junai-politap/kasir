<x-admin>
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1">Pembelian</h1>
                <p class="text-muted mb-0">Catat pembelian produk dari supplier.</p>
            </div>
            <a href="{{ url('admin/transaksi/pembelian/create') }}" class="btn btn-primary"><i
                    class="fas fa-plus mr-1"></i> Buat Pembelian</a>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nomor Pembelian</th>
                                    <th>Supplier</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($list_pembelian as $pembelian)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pembelian->nomor_pembelian }}</td>
                                        <td>{{ $pembelian->pemasok?->nama ?? '-' }}</td>
                                        <td>{{ $pembelian->tanggal_pembelian?->format('d/m/Y H:i') }}</td>
                                        <td>Rp {{ number_format((float) $pembelian->total, 0, ',', '.') }}</td>
                                        <td><span
                                                class="badge badge-{{ $pembelian->status === 'diterima' ? 'success' : ($pembelian->status === 'dibatalkan' ? 'secondary' : 'warning') }}">{{ ucfirst($pembelian->status) }}</span>
                                        </td>
                                        <td><a href="{{ url('admin/transaksi/pembelian/' . $pembelian->id) }}"
                                                class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Detail</a></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada transaksi pembelian.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-admin>
