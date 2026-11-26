<x-admin>
    <section class="content-header"><div class="container-fluid"><h1>Edit Draf Pembelian</h1></div></section>
    <section class="content"><div class="container-fluid">
        <form action="{{ url('admin/transaksi/pembelian/' . $pembelian->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="card card-warning"><div class="card-header"><h3 class="card-title">{{ $pembelian->nomor_pembelian }}</h3></div>
                @include('admin.transaksi.pembelian._form')
                <div class="card-footer d-flex justify-content-end"><a href="{{ url('admin/transaksi/pembelian/' . $pembelian->id) }}" class="btn btn-default mr-2">Batal</a><button class="btn btn-warning"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button></div>
            </div>
        </form>
    </div></section>
</x-admin>
