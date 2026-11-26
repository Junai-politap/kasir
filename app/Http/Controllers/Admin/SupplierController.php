<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $data['list_supplier'] = Supplier::all();

        return view('admin.data-supplier.index', $data);
    }

    public function create()
    {
        return view('admin.data-supplier.create');
    }

    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->kode = $request->kode;
        $supplier->nama = $request->nama;
        $supplier->nama_kontak = $request->nama_kontak;
        $supplier->telepon = $request->telepon;
        $supplier->email = $request->email;
        $supplier->alamat = $request->alamat;
        $supplier->status_aktif = $request->status_aktif;
        $supplier->save();

        return redirect('admin/data-supplier')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $data['supplier'] = Supplier::find($id);

        return view('admin.data-supplier.show', $data);
    }

    public function edit(string $id)
    {
        $data['supplier'] = Supplier::find($id);

        return view('admin.data-supplier.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::find($id);
        $supplier->kode = $request->kode;
        $supplier->nama = $request->nama;
        $supplier->nama_kontak = $request->nama_kontak;
        $supplier->telepon = $request->telepon;
        $supplier->email = $request->email;
        $supplier->alamat = $request->alamat;
        $supplier->status_aktif = $request->status_aktif;
        $supplier->save();

        return redirect('admin/data-supplier')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Supplier::findOrFail($id)->delete();

        return redirect('admin/data-supplier')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
