<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    public function index()
    {
        $data['list_kategori_produk'] = KategoriProduk::orderBy('nama')->paginate(15);

        return view('admin.kategori-produk.index', $data);
    }

    public function create()
    {
        return view('admin.kategori-produk.create');
    }

    public function store(Request $request)
    {
        $kategori_produk = new KategoriProduk();
        $kategori_produk->nama = $request->nama;
        $kategori_produk->keterangan = $request->keterangan;
        $kategori_produk->status_aktif = $request->status_aktif;
        $kategori_produk->save();

        return redirect('admin/kategori-produk')
            ->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $data['kategori_produk'] = KategoriProduk::find($id);

        return view('admin.kategori-produk.show', $data);
    }

    public function edit(string $id)
    {
        $data['kategori_produk'] = KategoriProduk::find($id);

        return view('admin.kategori-produk.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $kategori_produk = KategoriProduk::find($id);
        $kategori_produk->nama = $request->nama;
        $kategori_produk->keterangan = $request->keterangan;
        $kategori_produk->status_aktif = $request->status_aktif;
        $kategori_produk->save();

        return redirect('admin/kategori-produk')
            ->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        KategoriProduk::findOrFail($id)->delete();

        return redirect('admin/kategori-produk')
            ->with('success', 'Kategori produk berhasil dihapus.');
    }
}
