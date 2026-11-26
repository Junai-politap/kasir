<x-admin>
    <style>
        .dashboard-page { padding-bottom: 24px; }
        .dashboard-welcome {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(120deg, #123b53 0%, #176b70 60%, #36a38a 100%);
            box-shadow: 0 10px 28px rgba(17, 71, 82, .16);
        }
        .dashboard-welcome::after {
            content: '';
            position: absolute;
            width: 270px;
            height: 270px;
            top: -135px;
            right: 8%;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(255,255,255,.04), 0 0 0 68px rgba(255,255,255,.035);
        }
        .dashboard-welcome-content { position: relative; z-index: 1; }
        .dashboard-welcome h1 { font-size: 1.65rem; font-weight: 700; }
        .dashboard-welcome p { max-width: 620px; color: rgba(255,255,255,.78); }
        .dashboard-welcome .btn { border-radius: 7px; font-weight: 600; }
        .dashboard-stat {
            position: relative;
            min-height: 138px;
            overflow: hidden;
            padding: 20px;
            border: 1px solid #edf0f3;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(24, 39, 56, .045);
        }
        .dashboard-stat .stat-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 17px;
        }
        .dashboard-stat .stat-value { margin: 14px 0 2px; color: #182b3a; font-size: 1.55rem; font-weight: 700; line-height: 1.2; }
        .dashboard-stat .stat-label { color: #718090; font-size: .88rem; }
        .stat-teal .stat-icon { color: #16827c; background: #e5f6f2; }
        .stat-blue .stat-icon { color: #3978c5; background: #eaf2ff; }
        .stat-amber .stat-icon { color: #b7791f; background: #fff5dc; }
        .stat-rose .stat-icon { color: #c45560; background: #fff0f0; }
        .dashboard-card { height: 100%; border: 1px solid #edf0f3; border-radius: 12px; box-shadow: 0 5px 16px rgba(24, 39, 56, .045); }
        .dashboard-card .card-header { padding: 17px 20px; border-bottom: 1px solid #f0f2f4; background: #fff; }
        .dashboard-card .card-title { color: #213344; font-weight: 700; }
        .dashboard-card .card-body { padding: 18px 20px; }
        .dashboard-table th { border-top: 0; color: #8693a0; font-size: .75rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
        .dashboard-table td { vertical-align: middle; color: #40505f; }
        .dashboard-link { color: #27827c; font-weight: 600; }
        .dashboard-link:hover { color: #155c5b; }
        .dashboard-empty { padding: 24px 10px; color: #8794a0; text-align: center; }
        .dashboard-empty i { display: block; margin-bottom: 8px; color: #aebbc5; font-size: 1.7rem; }
        .dashboard-shortcut { display: flex; min-height: 84px; align-items: center; padding: 14px; border: 1px solid #edf0f3; border-radius: 10px; color: #34485a; background: #fff; transition: .16s ease; }
        .dashboard-shortcut:hover { transform: translateY(-2px); border-color: #b9ddd6; color: #14756f; box-shadow: 0 7px 16px rgba(24,39,56,.06); }
        .dashboard-shortcut i { display: inline-flex; width: 40px; height: 40px; align-items: center; justify-content: center; margin-right: 12px; border-radius: 10px; color: #19847d; background: #e7f6f2; }
        .dashboard-shortcut strong { display: block; font-size: .9rem; }
        .dashboard-shortcut small { color: #84919d; }
        @media (max-width: 767.98px) {
            .dashboard-welcome h1 { font-size: 1.35rem; }
            .dashboard-welcome .btn { margin-top: 8px; }
            .dashboard-stat { min-height: 126px; padding: 16px; }
        }
    </style>

    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h1 class="mb-1">Dashboard</h1>
                    <div class="text-muted">Ringkasan operasional Politap Mart</div>
                </div>
                <div class="text-muted mt-2 mt-sm-0"><i class="far fa-calendar-alt mr-1"></i> {{ now()->format('d/m/Y') }}</div>
            </div>
        </div>
    </section>

    <section class="content dashboard-page">
        <div class="container-fluid">
            <div class="card dashboard-welcome mb-4">
                <div class="card-body p-4 p-lg-5 dashboard-welcome-content">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <span class="text-uppercase small font-weight-bold" style="letter-spacing:.12em;color:#bce8dc;">Politap Mart</span>
                            <h1 class="mt-2 mb-2">Selamat datang di pusat operasional toko</h1>
                            <p class="mb-lg-0">Pantau penjualan, persediaan, dan aktivitas toko dalam satu tampilan.</p>
                        </div>
                        <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                            <a href="{{ url('admin/transaksi/penjualan/create') }}" class="btn btn-light mr-2"><i class="fas fa-cash-register mr-1"></i> Penjualan</a>
                            <a href="{{ url('admin/transaksi/pembelian/create') }}" class="btn btn-outline-light"><i class="fas fa-truck-loading mr-1"></i> Pembelian</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="dashboard-stat stat-teal">
                        <span class="stat-icon"><i class="fas fa-wallet"></i></span>
                        <div class="stat-value">Rp {{ number_format((float) $total_penjualan_hari_ini, 0, ',', '.') }}</div>
                        <div class="stat-label">Penjualan hari ini</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="dashboard-stat stat-blue">
                        <span class="stat-icon"><i class="fas fa-receipt"></i></span>
                        <div class="stat-value">{{ number_format($jumlah_transaksi_hari_ini, 0, ',', '.') }}</div>
                        <div class="stat-label">Transaksi selesai hari ini</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="dashboard-stat stat-amber">
                        <span class="stat-icon"><i class="fas fa-boxes"></i></span>
                        <div class="stat-value">{{ number_format($jumlah_produk, 0, ',', '.') }}</div>
                        <div class="stat-label">Produk aktif</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="dashboard-stat stat-rose">
                        <span class="stat-icon"><i class="fas fa-exclamation-triangle"></i></span>
                        <div class="stat-value">{{ number_format($jumlah_stok_menipis, 0, ',', '.') }}</div>
                        <div class="stat-label">Produk perlu restok</div>
                    </div>
                </div>
            </div>

            <div class="row mt-1">
                <div class="col-lg-7 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Tren penjualan</h3>
                            <span class="text-muted text-sm">7 hari terakhir</span>
                        </div>
                        <div class="card-body"><div style="height:280px"><canvas id="sales-chart"></canvas></div></div>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Penjualan terbaru</h3>
                            <a href="{{ url('admin/transaksi/penjualan') }}" class="dashboard-link text-sm">Lihat semua</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table dashboard-table mb-0">
                                    <thead><tr><th class="pl-3">Nota</th><th>Kasir</th><th class="text-right pr-3">Total</th></tr></thead>
                                    <tbody>
                                        @forelse ($penjualan_terbaru as $penjualan)
                                            <tr>
                                                <td class="pl-3"><a class="dashboard-link" href="{{ url('admin/transaksi/penjualan/' . $penjualan->id) }}">{{ $penjualan->nomor_nota }}</a><small class="d-block text-muted">{{ $penjualan->tanggal_penjualan?->format('d/m H:i') }}</small></td>
                                                <td>{{ $penjualan->pengguna?->nama_pengguna ?? '-' }}</td>
                                                <td class="text-right pr-3 font-weight-bold">Rp {{ number_format((float) $penjualan->total, 0, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3"><div class="dashboard-empty"><i class="fas fa-receipt"></i>Belum ada transaksi penjualan.</div></td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-7 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Perlu restok</h3>
                            <a href="{{ url('admin/transaksi/manajemen-stok') }}" class="dashboard-link text-sm">Manajemen stok</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table dashboard-table mb-0">
                                    <thead><tr><th class="pl-3">Produk</th><th>Kategori</th><th>Stok sekarang</th><th class="text-right pr-3">Minimum</th></tr></thead>
                                    <tbody>
                                        @forelse ($produk_stok_menipis as $produk)
                                            <tr>
                                                <td class="pl-3"><strong>{{ $produk->nama }}</strong><small class="d-block text-muted">{{ $produk->kode_produk }}</small></td>
                                                <td>{{ $produk->kategoriProduk?->nama ?? '-' }}</td>
                                                <td><span class="badge badge-warning">{{ number_format((float) $produk->stok, 3, ',', '.') }} {{ $produk->satuanProduk?->singkatan }}</span></td>
                                                <td class="text-right pr-3">{{ number_format((float) $produk->stok_minimum, 3, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4"><div class="dashboard-empty"><i class="fas fa-check-circle"></i>Semua stok berada di atas batas minimum.</div></td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-header"><h3 class="card-title mb-0">Akses cepat</h3></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 mb-2"><a href="{{ url('admin/data-produk') }}" class="dashboard-shortcut"><i class="fas fa-box"></i><span><strong>Data produk</strong><small>Kelola katalog</small></span></a></div>
                                <div class="col-sm-6 mb-2"><a href="{{ url('admin/data-supplier') }}" class="dashboard-shortcut"><i class="fas fa-truck"></i><span><strong>Supplier</strong><small>Kelola pemasok</small></span></a></div>
                                <div class="col-sm-6 mb-2"><a href="{{ url('admin/transaksi/manajemen-stok') }}" class="dashboard-shortcut"><i class="fas fa-boxes"></i><span><strong>Manajemen stok</strong><small>Catat pergerakan</small></span></a></div>
                                <div class="col-sm-6 mb-2"><a href="{{ url('admin/transaksi/pembelian') }}" class="dashboard-shortcut"><i class="fas fa-file-invoice"></i><span><strong>Pembelian</strong><small>{{ $jumlah_pembelian_draf }} draf menunggu</small></span></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.addEventListener('load', function () {
            const canvas = document.getElementById('sales-chart');
            if (!canvas || typeof Chart === 'undefined') return;

            const context = canvas.getContext('2d');
            const gradient = context.createLinearGradient(0, 0, 0, 280);
            gradient.addColorStop(0, 'rgba(40, 150, 135, .22)');
            gradient.addColorStop(1, 'rgba(40, 150, 135, 0)');

            new Chart(context, {
                type: 'line',
                data: {
                    labels: @json($label_grafik),
                    datasets: [{
                        label: 'Penjualan',
                        data: @json($nilai_grafik),
                        borderColor: '#238b80',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#238b80',
                        fill: true,
                        lineTension: .35
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    tooltips: {
                        callbacks: {
                            label: function (item) {
                                return ' Rp ' + Number(item.yLabel).toLocaleString('id-ID');
                            }
                        }
                    },
                    scales: {
                        yAxes: [{ ticks: { beginAtZero: true, callback: value => 'Rp ' + Number(value).toLocaleString('id-ID') }, gridLines: { color: '#edf1f4', zeroLineColor: '#edf1f4' } }],
                        xAxes: [{ gridLines: { display: false } }]
                    }
                }
            });
        });
    </script>
</x-admin>
