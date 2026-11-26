<x-admin>
    <section class="content-header"><div class="container-fluid"><h1>Transaksi Penjualan</h1></div></section>
    <section class="content"><div class="container-fluid"><form action="{{ url('admin/transaksi/penjualan') }}" method="POST">@csrf
        <div class="card card-primary"><div class="card-header"><h3 class="card-title">Form Penjualan</h3></div>
            @include('admin.transaksi.penjualan._form')
            <div class="card-footer d-flex justify-content-end"><a href="{{ url('admin/transaksi/penjualan') }}" class="btn btn-default mr-2">Batal</a><button class="btn btn-primary"><i class="fas fa-cash-register mr-1"></i> Simpan Transaksi</button></div>
        </div>
    </form></div></section>
</x-admin>
