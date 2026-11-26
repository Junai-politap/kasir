<x-admin>
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1">Penjualan</h1>
                <p class="text-muted mb-0">Transaksi penjualan dan pembayaran.</p>
            </div><a href="{{ url('admin/transaksi/penjualan/create') }}" class="btn btn-primary"><i
                    class="fas fa-plus mr-1"></i> Transaksi Baru</a>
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
                                    <th>Nomor Nota</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Metode</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($list_penjualan as $penjualan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $penjualan->nomor_nota }}</td>
                                        <td>{{ $penjualan->tanggal_penjualan?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $penjualan->pengguna?->nama_pengguna }}</td>
                                        <td>{{ strtoupper($penjualan->metode_pembayaran) }}</td>
                                        <td>Rp {{ number_format((float) $penjualan->total, 0, ',', '.') }}</td>
                                        <td><span
                                                class="badge badge-{{ $penjualan->status === 'selesai' ? 'success' : 'secondary' }}">{{ ucfirst($penjualan->status) }}</span>
                                        </td>
                                        <td><a href="{{ url('admin/transaksi/penjualan/' . $penjualan->id) }}"
                                                class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Detail</a></td>
                                </tr>@empty<tr>
                                        <td colspan="8" class="text-center text-muted">Belum ada transaksi penjualan.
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
