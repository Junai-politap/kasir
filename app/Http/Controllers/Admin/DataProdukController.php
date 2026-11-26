<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataProduk;
use App\Models\KategoriProduk;
use App\Models\SatuanProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DataProdukController extends Controller
{
    private array $importColumns = [
        'kategori_produk_id',
        'satuan_produk_id',
        'kode_produk',
        'barcode',
        'nama',
        'keterangan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'gambar',
        'status_aktif',
    ];

    public function index()
    {
        $data['list_produk'] = DataProduk::with(['kategoriProduk', 'satuanProduk'])->get();

        return view('admin.data-produk.index', $data);
    }

    public function create()
    {
        $data['list_kategori_produk'] = KategoriProduk::orderBy('nama')->get();
        $data['list_satuan_produk'] = SatuanProduk::orderBy('nama')->get();

        return view('admin.data-produk.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $produk = new DataProduk();
        $produk->kategori_produk_id = $request->kategori_produk_id;
        $produk->satuan_produk_id = $request->satuan_produk_id;
        $produk->kode_produk = $request->kode_produk;
        $produk->barcode = $request->barcode;
        $produk->nama = $request->nama;
        $produk->keterangan = $request->keterangan;
        $produk->harga_beli = $request->harga_beli;
        $produk->harga_jual = $request->harga_jual;
        $produk->stok = $request->stok;
        $produk->stok_minimum = $request->stok_minimum;
        $produk->status_aktif = $request->status_aktif;
        $produk->handleUploadPoto($request->file('gambar'));
        $produk->save();

        return redirect('admin/data-produk')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $data['produk'] = DataProduk::with(['kategoriProduk', 'satuanProduk'])->find($id);

        return view('admin.data-produk.show', $data);
    }

    public function edit(string $id)
    {
        $data['produk'] = DataProduk::find($id);
        $data['list_kategori_produk'] = KategoriProduk::orderBy('nama')->get();
        $data['list_satuan_produk'] = SatuanProduk::orderBy('nama')->get();

        return view('admin.data-produk.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $produk = DataProduk::find($id);
        $produk->kategori_produk_id = $request->kategori_produk_id;
        $produk->satuan_produk_id = $request->satuan_produk_id;
        $produk->kode_produk = $request->kode_produk;
        $produk->barcode = $request->barcode;
        $produk->nama = $request->nama;
        $produk->keterangan = $request->keterangan;
        $produk->harga_beli = $request->harga_beli;
        $produk->harga_jual = $request->harga_jual;
        $produk->stok = $request->stok;
        $produk->stok_minimum = $request->stok_minimum;
        $produk->status_aktif = $request->status_aktif;
        $produk->handleUploadPoto($request->file('gambar'));
        $produk->save();

        return redirect('admin/data-produk')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $produk = DataProduk::findOrFail($id);
        $produk->handleDeletePoto();
        $produk->delete();

        return redirect('admin/data-produk')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    public function templateImport()
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $this->importColumns);
            fclose($handle);
        }, 'template-data-produk.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = fgetcsv($handle, null, ',', '"', '\\');

        if (!$headers) {
            fclose($handle);

            return redirect('admin/data-produk')->withErrors(['file' => 'File CSV kosong atau tidak memiliki judul kolom.']);
        }

        $headers = array_map(static fn ($header) => trim((string) $header), $headers);
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $missingHeaders = array_diff($this->importColumns, $headers);

        if ($missingHeaders) {
            fclose($handle);

            return redirect('admin/data-produk')->withErrors([
                'file' => 'Kolom CSV tidak lengkap. Kolom yang belum ada: '.implode(', ', $missingHeaders).'.',
            ]);
        }

        $rules = [
            'kategori_produk_id' => ['required', 'exists:kategori_produk,id'],
            'satuan_produk_id' => ['required', 'exists:satuan_produk,id'],
            'kode_produk' => ['required', 'string', 'max:50', 'unique:data_produk,kode_produk'],
            'barcode' => ['nullable', 'string', 'max:100'],
            'nama' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'status_aktif' => ['required', 'boolean'],
        ];

        $rows = [];
        $errors = [];
        $kodeTerpakai = [];
        $line = 1;

        while (($values = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
            $line++;
            if ($values === [null] || count(array_filter($values, static fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($this->importColumns as $column) {
                $index = array_search($column, $headers, true);
                $value = $index !== false ? ($values[$index] ?? null) : null;
                $row[$column] = is_string($value) ? trim($value) : $value;
            }

            $validator = Validator::make($row, $rules);
            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$line}: {$message}";
                }
                continue;
            }

            $kode = mb_strtolower($row['kode_produk']);
            if (isset($kodeTerpakai[$kode])) {
                $errors[] = "Baris {$line}: kode produk '{$row['kode_produk']}' duplikat di dalam file.";
                continue;
            }

            $kodeTerpakai[$kode] = true;
            $rows[] = $validator->validated();
        }

        fclose($handle);

        if ($errors) {
            return redirect('admin/data-produk')->withErrors(['file' => $errors]);
        }

        if (!$rows) {
            return redirect('admin/data-produk')->withErrors(['file' => 'Tidak ada baris produk untuk diimpor.']);
        }

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                DataProduk::create($row);
            }
        });

        return redirect('admin/data-produk')
            ->with('success', count($rows).' data produk berhasil diimpor.');
    }

}
