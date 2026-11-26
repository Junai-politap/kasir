<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['list_pengguna'] = Pengguna::all();
        return view('admin.pengguna.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengguna.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        

        $request->validate([
            'poto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $pengguna = new Pengguna();
        $pengguna->nama_pengguna = $request->nama_pengguna;
        $pengguna->email = $request->email;
        $pengguna->password = bcrypt($request->password);
        $pengguna->alamat = $request->alamat;
        $pengguna->no_telp = $request->no_telp;
        $pengguna->handleUploadPoto($request->file('poto'));
        $pengguna->save();

        return redirect('admin/pengguna')->with('success', 'Pengguna berhasil ditambahkan.');            
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['pengguna'] = Pengguna::find($id);
        return view('admin.pengguna.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['pengguna'] = Pengguna::find($id);
        return view('admin.pengguna.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $request->validate([
            'poto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $pengguna = Pengguna::find($id);
        $pengguna->nama_pengguna = $request->nama_pengguna;
        $pengguna->email = $request->email;
        if ($request->password) {
            $pengguna->password = bcrypt($request->password);
        }
        $pengguna->alamat = $request->alamat;
        $pengguna->no_telp = $request->no_telp;
        $pengguna->handleUploadPoto($request->file('poto'));
        $pengguna->save();

        return redirect('admin/pengguna')->with('success', 'Pengguna berhasil diupdate.');   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $pengguna->handleDeletePoto();
        $pengguna->delete();

        return redirect('admin/pengguna')->with('success', 'Pengguna berhasil dihapus.');
    }
}
