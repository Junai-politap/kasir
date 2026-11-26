<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Edit Kategori Produk</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/kategori-produk') }}">Kategori Produk</a></li>
                        <li class="breadcrumb-item active">Edit Data</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-warning">
                <div class="card-header"><h3 class="card-title">Form Edit Kategori</h3></div>
                <form action="{{ url('admin/kategori-produk/' . $kategori_produk->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.kategori-produk._form')
                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ url('admin/kategori-produk') }}" class="btn btn-default mr-2">Batal</a>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-admin>
