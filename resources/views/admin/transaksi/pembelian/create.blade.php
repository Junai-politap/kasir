<x-admin>
    <section class="content-header"><div class="container-fluid"><h1>Tambah Pembelian</h1></div></section>
    <section class="content"><div class="container-fluid">
        <form action="{{ url('admin/transaksi/pembelian') }}" method="POST">
            @csrf
            <div class="card card-primary"><div class="card-header"><h3 class="card-title">Form Pembelian</h3></div>
                @include('admin.transaksi.pembelian._form')
                <div class="card-footer d-flex justify-content-end"><a href="{{ url('admin/transaksi/pembelian') }}" class="btn btn-default mr-2">Batal</a><button class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Draf</button></div>
            </div>
        </form>
    </div></section>
</x-admin>
