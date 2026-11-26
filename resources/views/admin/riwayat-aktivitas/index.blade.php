<x-admin>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h1 class="mb-1">Riwayat Aktivitas</h1>
                    <p class="text-muted mb-0">Lihat dan kelola catatan aktivitas sistem.</p>
                </div>
                <x-button.create-button url="admin/riwayat-aktivitas/create" />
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
                    <h3 class="card-title">Daftar Riwayat Aktivitas</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 150px;">Aksi</th>
                                    <th>Pengguna</th>
                                    <th>Modul</th>
                                    <th>Aktivitas</th>
                                    <th style="width: 170px;">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($list_riwayat_aktivitas as $riwayat)
                                    <tr>
                                        <td>{{ $list_riwayat_aktivitas->firstItem() + $loop->index }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <x-button.show-button url="admin/riwayat-aktivitas"
                                                    id="{{ $riwayat->id }}" />
                                                <x-button.edit-button url="admin/riwayat-aktivitas"
                                                    id="{{ $riwayat->id }}" />
                                                <x-button.delete-button url="admin/riwayat-aktivitas"
                                                    id="{{ $riwayat->id }}" />
                                            </div>
                                        </td>
                                        <td>{{ $riwayat->pengguna?->nama_pengguna ?? 'Sistem' }}</td>
                                        <td>{{ $riwayat->modul }}</td>
                                        <td>
                                            <span class="font-weight-bold">{{ $riwayat->aksi }}</span>
                                            <div class="text-muted text-sm">
                                                {{ \Illuminate\Support\Str::limit($riwayat->deskripsi, 100) }}</div>
                                        </td>
                                        <td>{{ $riwayat->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada riwayat aktivitas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($list_riwayat_aktivitas->hasPages())
                    <div class="card-footer">{{ $list_riwayat_aktivitas->links() }}</div>
                @endif
            </div>
        </div>
    </section>
</x-admin>
