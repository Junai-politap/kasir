<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Tambah Produk</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/data-produk') }}">Data Produk</a></li>
                        <li class="breadcrumb-item active">Tambah Data</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Form Tambah Produk</h3></div>
                <form action="{{ url('admin/data-produk') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.data-produk._form')
                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ url('admin/data-produk') }}" class="btn btn-default mr-2">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-admin>
