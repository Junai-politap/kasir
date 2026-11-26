<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Detail Riwayat Aktivitas</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/riwayat-aktivitas') }}">Riwayat Aktivitas</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i> Detail Aktivitas</h3>
                    <div class="card-tools">
                        <x-button.edit-button url="admin/riwayat-aktivitas" id="{{ $riwayat_aktivitas->id }}" />
                        <x-button.back-button url="admin/riwayat-aktivitas" />
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr><th style="width: 25%;">ID</th><td>{{ $riwayat_aktivitas->id }}</td></tr>
                            <tr><th>Pengguna</th><td>{{ $riwayat_aktivitas->pengguna?->nama_pengguna ?? 'Sistem / tidak terkait pengguna' }}</td></tr>
                            <tr><th>Aksi</th><td>{{ $riwayat_aktivitas->aksi }}</td></tr>
                            <tr><th>Modul</th><td>{{ $riwayat_aktivitas->modul }}</td></tr>
                            <tr><th>Deskripsi</th><td style="white-space: pre-line;">{{ $riwayat_aktivitas->deskripsi }}</td></tr>
                            <tr><th>Waktu Dibuat</th><td>{{ $riwayat_aktivitas->created_at?->translatedFormat('d F Y, H:i:s') ?? '-' }}</td></tr>
                            <tr><th>Terakhir Diperbarui</th><td>{{ $riwayat_aktivitas->updated_at?->translatedFormat('d F Y, H:i:s') ?? '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <x-button.back-button url="admin/riwayat-aktivitas" />
                    <x-button.edit-button url="admin/riwayat-aktivitas" id="{{ $riwayat_aktivitas->id }}" />
                </div>
            </div>
        </div>
    </section>
</x-admin>
