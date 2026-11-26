<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PolitapDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $waktu = now();

            $daftarKategori = [
                ['Minuman', 'Air mineral, teh, kopi, dan minuman kemasan.'],
                ['Makanan Ringan', 'Keripik, biskuit, wafer, dan makanan ringan.'],
                ['Makanan Instan', 'Mi instan, bubur instan, dan makanan siap saji.'],
                ['Roti dan Kue', 'Roti, bolu, dan aneka kue kemasan.'],
                ['Susu dan Olahan', 'Susu UHT, susu bubuk, yogurt, dan produk olahan susu.'],
                ['Kebutuhan Rumah Tangga', 'Deterjen, sabun cuci, tisu, dan perlengkapan rumah.'],
                ['Perawatan Tubuh', 'Sampo, sabun mandi, pasta gigi, dan perawatan diri.'],
                ['Kesehatan', 'Masker, antiseptik, plester, dan kebutuhan kesehatan umum.'],
                ['Alat Tulis', 'Buku tulis, pulpen, pensil, dan perlengkapan sekolah.'],
                ['Bahan Pokok', 'Beras, gula, minyak goreng, tepung, dan bahan pokok.'],
                ['Bumbu dan Bahan Masak', 'Kecap, saus, garam, kaldu, dan bumbu dapur.'],
                ['Perlengkapan Bayi', 'Popok, tisu bayi, sabun bayi, dan kebutuhan bayi.'],
            ];

            $kategoriId = [];
            foreach ($daftarKategori as [$nama, $keterangan]) {
                $id = DB::table('kategori_produk')->where('nama', $nama)->value('id');
                if (!$id) {
                    $id = (string) Str::uuid();
                    DB::table('kategori_produk')->insert([
                        'id' => $id,
                        'nama' => $nama,
                        'keterangan' => $keterangan,
                        'status_aktif' => true,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }
                $kategoriId[$nama] = $id;
            }

            $daftarSatuan = [
                ['Pieces', 'pcs'], ['Botol', 'btl'], ['Kaleng', 'klg'], ['Dus', 'dus'],
                ['Pack', 'pack'], ['Sachet', 'sachet'], ['Bungkus', 'bungkus'], ['Kotak', 'kotak'],
                ['Liter', 'L'], ['Kilogram', 'kg'], ['Gram', 'gr'], ['Renteng', 'renteng'], ['Strip', 'strip'],
            ];

            $satuanId = [];
            foreach ($daftarSatuan as [$nama, $singkatan]) {
                $id = DB::table('satuan_produk')->where('singkatan', $singkatan)->value('id');
                if (!$id) {
                    $id = (string) Str::uuid();
                    DB::table('satuan_produk')->insert([
                        'id' => $id,
                        'nama' => $nama,
                        'singkatan' => $singkatan,
                        'status_aktif' => true,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }
                $satuanId[$singkatan] = $id;
            }

            $daftarPemasok = [
                ['PMS-001', 'CV Sumber Pangan Ketapang (Dummy)', 'Andi Saputra', '081200000101', 'pemasok01@example.test', 'Jl. Merdeka, Ketapang'],
                ['PMS-002', 'UD Berkah Niaga (Dummy)', 'Rina Amelia', '081200000102', 'pemasok02@example.test', 'Jl. R. Suprapto, Ketapang'],
                ['PMS-003', 'CV Mitra Minuman (Dummy)', 'Budi Santoso', '081200000103', 'pemasok03@example.test', 'Jl. MT Haryono, Ketapang'],
                ['PMS-004', 'PT Pangan Sejahtera (Dummy)', 'Dewi Lestari', '081200000104', 'pemasok04@example.test', 'Jl. DI Panjaitan, Ketapang'],
                ['PMS-005', 'UD Aneka Rasa (Dummy)', 'Rahmat Hidayat', '081200000105', 'pemasok05@example.test', 'Jl. Imam Bonjol, Ketapang'],
                ['PMS-006', 'CV Karya Bersih (Dummy)', 'Siti Aminah', '081200000106', 'pemasok06@example.test', 'Jl. S. Parman, Ketapang'],
                ['PMS-007', 'PT Sehat Sentosa (Dummy)', 'Agus Setiawan', '081200000107', 'pemasok07@example.test', 'Jl. Ahmad Yani, Ketapang'],
                ['PMS-008', 'UD Toko Alat Tulis (Dummy)', 'Maya Permata', '081200000108', 'pemasok08@example.test', 'Jl. Brigjen Katamso, Ketapang'],
                ['PMS-009', 'CV Sembako Makmur (Dummy)', 'Hendra Wijaya', '081200000109', 'pemasok09@example.test', 'Jl. Pawan, Ketapang'],
                ['PMS-010', 'PT Dapur Nusantara (Dummy)', 'Lina Marlina', '081200000110', 'pemasok10@example.test', 'Jl. Gatot Subroto, Ketapang'],
                ['PMS-011', 'CV Keluarga Bahagia (Dummy)', 'Fajar Maulana', '081200000111', 'pemasok11@example.test', 'Jl. Agus Salim, Ketapang'],
                ['PMS-012', 'UD Rasa Segar (Dummy)', 'Nur Aisyah', '081200000112', 'pemasok12@example.test', 'Jl. Diponegoro, Ketapang'],
                ['PMS-013', 'CV Mitra Grosir (Dummy)', 'Dedi Kurniawan', '081200000113', 'pemasok13@example.test', 'Jl. Jenderal Sudirman, Pontianak'],
                ['PMS-014', 'PT Distribusi Kalbar (Dummy)', 'Putri Handayani', '081200000114', 'pemasok14@example.test', 'Jl. Gajah Mada, Pontianak'],
                ['PMS-015', 'UD Sentra Niaga (Dummy)', 'Rizky Firmansyah', '081200000115', 'pemasok15@example.test', 'Jl. Rahadi Usman, Ketapang'],
            ];

            foreach ($daftarPemasok as [$kode, $nama, $kontak, $telepon, $email, $alamat]) {
                if (!DB::table('supplier')->where('kode', $kode)->exists()) {
                    DB::table('supplier')->insert([
                        'id' => (string) Str::uuid(),
                        'kode' => $kode,
                        'nama' => $nama,
                        'nama_kontak' => $kontak,
                        'telepon' => $telepon,
                        'email' => $email,
                        'alamat' => $alamat,
                        'status_aktif' => true,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }
            }

            $penggunaId = DB::table('pengguna')->value('id');
            if (!$penggunaId) {
                $penggunaId = (string) Str::uuid();
                DB::table('pengguna')->insert([
                    'id' => $penggunaId,
                    'nama_pengguna' => 'Administrator Demo',
                    'email' => 'admin@minimarket-politap.example.test',
                    'password' => Hash::make('GantiPassword123!'),
                    'alamat' => 'Politeknik Negeri Ketapang',
                    'no_telp' => '081200000000',
                    'poto' => null,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }

            $daftarProduk = [
                ['Air Mineral 600 ml', 'Minuman', 'btl', 2500, 3500, 48, 12],
                ['Air Mineral 1,5 Liter', 'Minuman', 'btl', 4500, 6000, 30, 8],
                ['Teh Manis Botol 350 ml', 'Minuman', 'btl', 3500, 5000, 36, 10],
                ['Teh Melati Kotak 250 ml', 'Minuman', 'kotak', 2500, 3500, 40, 10],
                ['Kopi Susu Siap Minum 200 ml', 'Minuman', 'btl', 4000, 5500, 24, 6],
                ['Keripik Kentang 68 gr', 'Makanan Ringan', 'bungkus', 7000, 9000, 25, 6],
                ['Biskuit Cokelat 120 gr', 'Makanan Ringan', 'bungkus', 6500, 8500, 28, 8],
                ['Wafer Vanila 130 gr', 'Makanan Ringan', 'bungkus', 6000, 8000, 30, 8],
                ['Kacang Panggang 100 gr', 'Makanan Ringan', 'bungkus', 5000, 7000, 20, 5],
                ['Kerupuk Udang 200 gr', 'Makanan Ringan', 'bungkus', 9000, 12000, 18, 5],
                ['Mi Goreng Instan 85 gr', 'Makanan Instan', 'bungkus', 2500, 3500, 60, 15],
                ['Mi Kuah Ayam 70 gr', 'Makanan Instan', 'bungkus', 2300, 3300, 55, 15],
                ['Mi Cup Ayam Bawang 75 gr', 'Makanan Instan', 'pcs', 4500, 6000, 24, 6],
                ['Pasta Instan 90 gr', 'Makanan Instan', 'bungkus', 5000, 7000, 20, 5],
                ['Bubur Instan 45 gr', 'Makanan Instan', 'bungkus', 3500, 5000, 22, 6],
                ['Roti Tawar 350 gr', 'Roti dan Kue', 'pack', 12000, 15000, 12, 4],
                ['Roti Cokelat Isi 1', 'Roti dan Kue', 'pcs', 3500, 5000, 20, 5],
                ['Roti Keju Isi 1', 'Roti dan Kue', 'pcs', 4000, 5500, 18, 5],
                ['Bolu Mini 5 pcs', 'Roti dan Kue', 'pack', 8000, 10500, 14, 4],
                ['Roti Pisang Isi 1', 'Roti dan Kue', 'pcs', 4000, 5500, 16, 4],
                ['Susu UHT Cokelat 1 Liter', 'Susu dan Olahan', 'kotak', 16000, 19000, 15, 4],
                ['Susu UHT Full Cream 250 ml', 'Susu dan Olahan', 'kotak', 4500, 6000, 30, 8],
                ['Susu Bubuk 400 gr', 'Susu dan Olahan', 'kotak', 38000, 43000, 8, 2],
                ['Yogurt Minum 180 ml', 'Susu dan Olahan', 'btl', 6500, 8500, 16, 4],
                ['Susu Kental Manis 370 gr', 'Susu dan Olahan', 'klg', 10500, 13000, 14, 4],
                ['Deterjen Bubuk 800 gr', 'Kebutuhan Rumah Tangga', 'bungkus', 15000, 18000, 18, 5],
                ['Sabun Cuci Piring 650 ml', 'Kebutuhan Rumah Tangga', 'btl', 11000, 14000, 20, 5],
                ['Pembersih Lantai 800 ml', 'Kebutuhan Rumah Tangga', 'btl', 13000, 16000, 15, 4],
                ['Pewangi Pakaian 900 ml', 'Kebutuhan Rumah Tangga', 'btl', 14000, 17500, 14, 4],
                ['Tisu Wajah 250 Lembar', 'Kebutuhan Rumah Tangga', 'pack', 9000, 12000, 25, 6],
                ['Sampo 170 ml', 'Perawatan Tubuh', 'btl', 18000, 22000, 12, 3],
                ['Sabun Mandi 76 gr', 'Perawatan Tubuh', 'pcs', 3500, 5000, 35, 10],
                ['Pasta Gigi 120 gr', 'Perawatan Tubuh', 'pcs', 11000, 14000, 18, 5],
                ['Sikat Gigi Dewasa', 'Perawatan Tubuh', 'pcs', 7000, 9500, 20, 5],
                ['Deodoran 50 ml', 'Perawatan Tubuh', 'btl', 16000, 20000, 10, 3],
                ['Masker Medis 1 Kotak', 'Kesehatan', 'kotak', 18000, 23000, 10, 3],
                ['Minyak Kayu Putih 60 ml', 'Kesehatan', 'btl', 17000, 21000, 12, 3],
                ['Plester Luka 10 pcs', 'Kesehatan', 'pack', 5000, 7000, 18, 5],
                ['Vitamin C 10 Tablet', 'Kesehatan', 'strip', 6000, 8500, 20, 5],
                ['Cairan Antiseptik 100 ml', 'Kesehatan', 'btl', 9000, 12000, 14, 4],
                ['Buku Tulis 38 Lembar', 'Alat Tulis', 'pcs', 3000, 4500, 40, 10],
                ['Pulpen Tinta Biru', 'Alat Tulis', 'pcs', 2500, 4000, 50, 12],
                ['Pensil 2B', 'Alat Tulis', 'pcs', 2000, 3500, 40, 10],
                ['Penghapus Putih', 'Alat Tulis', 'pcs', 1500, 2500, 30, 8],
                ['Kertas A4 1 Rim', 'Alat Tulis', 'pack', 48000, 55000, 8, 2],
                ['Beras Medium 5 kg', 'Bahan Pokok', 'pack', 68000, 75000, 15, 4],
                ['Gula Pasir 1 kg', 'Bahan Pokok', 'kg', 15500, 18000, 25, 6],
                ['Minyak Goreng 1 Liter', 'Bahan Pokok', 'L', 16000, 19000, 24, 6],
                ['Tepung Terigu 1 kg', 'Bahan Pokok', 'kg', 11000, 13500, 20, 5],
                ['Telur Ayam 1 kg', 'Bahan Pokok', 'kg', 27000, 31000, 12, 3],
                ['Kecap Manis 135 ml', 'Bumbu dan Bahan Masak', 'btl', 6500, 8500, 18, 5],
                ['Saus Sambal 135 ml', 'Bumbu dan Bahan Masak', 'btl', 6000, 8000, 18, 5],
                ['Garam Dapur 500 gr', 'Bumbu dan Bahan Masak', 'bungkus', 4000, 5500, 22, 6],
                ['Kaldu Ayam Bubuk 100 gr', 'Bumbu dan Bahan Masak', 'bungkus', 7500, 9500, 16, 4],
                ['Merica Bubuk 50 gr', 'Bumbu dan Bahan Masak', 'bungkus', 8500, 11000, 12, 3],
                ['Popok Bayi Ukuran S 20 pcs', 'Perlengkapan Bayi', 'pack', 28000, 34000, 10, 3],
                ['Tisu Basah Bayi 50 Lembar', 'Perlengkapan Bayi', 'pack', 9000, 12000, 16, 4],
                ['Sabun Bayi 200 ml', 'Perlengkapan Bayi', 'btl', 15000, 18500, 12, 3],
                ['Minyak Telon 60 ml', 'Perlengkapan Bayi', 'btl', 16000, 20000, 10, 3],
                ['Susu Formula 400 gr', 'Perlengkapan Bayi', 'kotak', 72000, 82000, 6, 2],
            ];

            $namaProdukUntukAktivitas = [];
            foreach ($daftarProduk as $index => $produk) {
                [$nama, $namaKategori, $singkatanSatuan, $hargaBeli, $hargaJual, $stok, $stokMinimum] = $produk;
                $kodeProduk = 'PRD-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
                $namaProdukUntukAktivitas[] = $nama;

                if (!DB::table('data_produk')->where('kode_produk', $kodeProduk)->exists()) {
                    DB::table('data_produk')->insert([
                        'id' => (string) Str::uuid(),
                        'kategori_produk_id' => $kategoriId[$namaKategori],
                        'satuan_produk_id' => $satuanId[$singkatanSatuan],
                        'kode_produk' => $kodeProduk,
                        'barcode' => '899100000'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                        'nama' => $nama,
                        'keterangan' => 'Data produk contoh untuk pengujian aplikasi kasir.',
                        'harga_beli' => $hargaBeli,
                        'harga_jual' => $hargaJual,
                        'stok' => $stok,
                        'stok_minimum' => $stokMinimum,
                        'gambar' => null,
                        'status_aktif' => true,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }
            }

            $templatAktivitas = [
                ['masuk', 'autentikasi', 'Pengguna masuk ke aplikasi kasir.'],
                ['tambah', 'produk', 'Menambahkan data produk ke master produk.'],
                ['ubah', 'produk', 'Memperbarui informasi produk.'],
                ['tambah', 'kategori_produk', 'Menambahkan kategori produk baru.'],
                ['ubah', 'kategori_produk', 'Memperbarui informasi kategori produk.'],
                ['tambah', 'satuan_produk', 'Menambahkan satuan produk baru.'],
                ['tambah', 'pemasok', 'Menambahkan data pemasok baru.'],
                ['ubah', 'pemasok', 'Memperbarui informasi pemasok.'],
                ['lihat', 'laporan', 'Membuka halaman laporan penjualan.'],
                ['lihat', 'stok', 'Memeriksa informasi persediaan produk.'],
                ['tambah', 'stok', 'Mencatat penyesuaian stok produk.'],
                ['lihat', 'penjualan', 'Membuka riwayat transaksi penjualan.'],
            ];

            for ($i = 1; $i <= 60; $i++) {
                $template = $templatAktivitas[($i - 1) % count($templatAktivitas)];
                $produkContoh = $namaProdukUntukAktivitas[($i - 1) % count($namaProdukUntukAktivitas)];
                $deskripsi = '[DUMMY] '.$template[2].' Contoh terkait: '.$produkContoh.'. Aktivitas ke-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT).'.';

                if (!DB::table('riwayat_aktivitas')->where('deskripsi', $deskripsi)->exists()) {
                    DB::table('riwayat_aktivitas')->insert([
                        'id' => (string) Str::uuid(),
                        'pengguna_id' => $penggunaId,
                        'aksi' => $template[0],
                        'modul' => $template[1],
                        'deskripsi' => $deskripsi,
                        'created_at' => now()->subDays(($i - 1) % 30)->subMinutes($i * 7),
                        'updated_at' => $waktu,
                    ]);
                }
            }
        });
    }
}
