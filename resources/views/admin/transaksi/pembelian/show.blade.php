<x-admin>
    <section class="content-header"><div class="container-fluid d-flex justify-content-between"><h1>Detail Pembelian</h1><a href="{{ url('admin/transaksi/pembelian') }}" class="btn btn-secondary">Kembali</a></div></section>
    <section class="content"><div class="container-fluid">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title">{{ $pembelian->nomor_pembelian }}</h3><div class="card-tools"><span class="badge badge-{{ $pembelian->status === 'diterima' ? 'success' : ($pembelian->status === 'dibatalkan' ? 'secondary' : 'warning') }}">{{ ucfirst($pembelian->status) }}</span></div></div>
            <div class="card-body">
                <div class="row mb-3"><div class="col-md-6"><strong>Supplier:</strong> {{ $pembelian->pemasok?->nama }}</div><div class="col-md-6"><strong>Dicatat oleh:</strong> {{ $pembelian->pengguna?->nama_pengguna }}</div><div class="col-md-6"><strong>Faktur:</strong> {{ $pembelian->nomor_faktur_pemasok ?: '-' }}</div><div class="col-md-6"><strong>Tanggal:</strong> {{ $pembelian->tanggal_pembelian?->format('d/m/Y H:i') }}</div></div>
                <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Produk</th><th>Kode</th><th>Satuan</th><th>Jumlah</th><th>Harga Beli</th><th>Diskon</th><th>Subtotal</th></tr></thead><tbody>
                    @foreach ($pembelian->detailPembelian as $detail)<tr><td>{{ $detail->nama_produk }}</td><td>{{ $detail->kode_produk }}</td><td>{{ $detail->nama_satuan }}</td><td>{{ number_format((float) $detail->jumlah, 3, ',', '.') }}</td><td>Rp {{ number_format((float) $detail->harga_beli, 2, ',', '.') }}</td><td>Rp {{ number_format((float) $detail->diskon, 2, ',', '.') }}</td><td>Rp {{ number_format((float) $detail->subtotal, 2, ',', '.') }}</td></tr>@endforeach
                </tbody></table></div>
                <div class="row justify-content-end"><div class="col-md-4"><table class="table table-sm"><tr><th>Subtotal</th><td class="text-right">Rp {{ number_format((float) $pembelian->subtotal, 2, ',', '.') }}</td></tr><tr><th>Diskon</th><td class="text-right">Rp {{ number_format((float) $pembelian->diskon, 2, ',', '.') }}</td></tr><tr><th>Pengiriman</th><td class="text-right">Rp {{ number_format((float) $pembelian->biaya_pengiriman, 2, ',', '.') }}</td></tr><tr><th>Total</th><td class="text-right font-weight-bold">Rp {{ number_format((float) $pembelian->total, 2, ',', '.') }}</td></tr></table></div></div>
                @if ($pembelian->keterangan)<p><strong>Keterangan:</strong> {{ $pembelian->keterangan }}</p>@endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ url('admin/transaksi/pembelian') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                @if ($pembelian->status === 'draf')
                    <div class="d-flex">
                        <a href="{{ url('admin/transaksi/pembelian/' . $pembelian->id . '/edit') }}" class="btn btn-warning mr-2">Edit Draf</a>
                        <form action="{{ url('admin/transaksi/pembelian/' . $pembelian->id . '/terima') }}" method="POST" class="mr-2">@csrf<button class="btn btn-success" onclick="return confirm('Terima pembelian dan tambahkan stok?')">Terima Pembelian</button></form>
                        <form action="{{ url('admin/transaksi/pembelian/' . $pembelian->id . '/batalkan') }}" method="POST">@csrf<button class="btn btn-danger" onclick="return confirm('Batalkan draf pembelian?')">Batalkan</button></form>
                    </div>
                @endif
            </div>
        </div>
    </div></section>
</x-admin>
