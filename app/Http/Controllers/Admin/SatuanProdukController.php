<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SatuanProduk;
use Illuminate\Http\Request;

class SatuanProdukController extends Controller
{
    public function index()
    {
        $data['list_satuan_produk'] = SatuanProduk::orderBy('nama')->paginate(15);

        return view('admin.satuan-produk.index', $data);
    }

    public function create()
    {
        return view('admin.satuan-produk.create');
    }

    public function store(Request $request)
    {
        $satuan_produk = new SatuanProduk();
        $satuan_produk->nama = $request->nama;
        $satuan_produk->singkatan = $request->singkatan;
        $satuan_produk->status_aktif = $request->status_aktif;
        $satuan_produk->save();

        return redirect('admin/satuan-produk')
            ->with('success', 'Satuan produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $data['satuan_produk'] = SatuanProduk::find($id);

        return view('admin.satuan-produk.show', $data);
    }

    public function edit(string $id)
    {
        $data['satuan_produk'] = SatuanProduk::find($id);

        return view('admin.satuan-produk.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $satuan_produk = SatuanProduk::find($id);
        $satuan_produk->nama = $request->nama;
        $satuan_produk->singkatan = $request->singkatan;
        $satuan_produk->status_aktif = $request->status_aktif;
        $satuan_produk->save();

        return redirect('admin/satuan-produk')
            ->with('success', 'Satuan produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        SatuanProduk::findOrFail($id)->delete();

        return redirect('admin/satuan-produk')
            ->with('success', 'Satuan produk berhasil dihapus.');
    }
}
