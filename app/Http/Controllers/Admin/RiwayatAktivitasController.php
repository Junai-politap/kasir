<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\RiwayatAktivitas;
use Illuminate\Http\Request;

class RiwayatAktivitasController extends Controller
{
    public function index()
    {
        $data['list_riwayat_aktivitas'] = RiwayatAktivitas::with('pengguna')
            ->latest()
            ->paginate(15);

        return view('admin.riwayat-aktivitas.index', $data);
    }

    public function create()
    {
        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();

        return view('admin.riwayat-aktivitas.create', $data);
    }

    public function store(Request $request)
    {
        $riwayat_aktivitas = new RiwayatAktivitas();
        $riwayat_aktivitas->pengguna_id = $request->pengguna_id;
        $riwayat_aktivitas->aksi = $request->aksi;
        $riwayat_aktivitas->modul = $request->modul;
        $riwayat_aktivitas->deskripsi = $request->deskripsi;
        $riwayat_aktivitas->save();

        return redirect('admin/riwayat-aktivitas')
            ->with('success', 'Riwayat aktivitas berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $data['riwayat_aktivitas'] = RiwayatAktivitas::with('pengguna')->find($id);

        return view('admin.riwayat-aktivitas.show', $data);
    }

    public function edit(string $id)
    {
        $data['riwayat_aktivitas'] = RiwayatAktivitas::find($id);
        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();

        return view('admin.riwayat-aktivitas.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $riwayat_aktivitas = RiwayatAktivitas::find($id);
        $riwayat_aktivitas->pengguna_id = $request->pengguna_id;
        $riwayat_aktivitas->aksi = $request->aksi;
        $riwayat_aktivitas->modul = $request->modul;
        $riwayat_aktivitas->deskripsi = $request->deskripsi;
        $riwayat_aktivitas->save();

        return redirect('admin/riwayat-aktivitas')
            ->with('success', 'Riwayat aktivitas berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        RiwayatAktivitas::findOrFail($id)->delete();

        return redirect('admin/riwayat-aktivitas')
            ->with('success', 'Riwayat aktivitas berhasil dihapus.');
    }
}
