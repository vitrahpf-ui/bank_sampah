<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class HargaController extends Controller
{
    // Daftar harga
    public function index()
    {
        return view('admin.harga.index', [
            'daftar' => JenisSampah::orderBy('nama')->get(),
        ]);
    }

    // Form tambah jenis sampah
    public function create()
    {
        return view('admin.harga.create');
    }

    // Simpan jenis sampah baru
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:60|unique:jenis_sampahs,nama',
            'satuan' => 'required|in:kg,pcs,liter',
            'harga'  => 'required|integer|min:0',
        ]);

        JenisSampah::create([
            'nama'   => $request->nama,
            'satuan' => $request->satuan,
            'harga'  => $request->harga,
        ]);

        return redirect()->route('admin.harga.index')
            ->with('status', 'Jenis sampah berhasil ditambahkan.');
    }

    // Form ubah harga
    public function edit(JenisSampah $jenisSampah)
    {
        return view('admin.harga.edit', ['jenis' => $jenisSampah]);
    }

   // Simpan harga
    public function update(Request $request, JenisSampah $jenisSampah)
    {
    $request->validate([
        'satuan' => 'required|in:kg,pcs,liter',
        'harga'  => 'required|integer|min:0',
    ]);

        $jenisSampah->satuan = $request->satuan;
        $jenisSampah->harga = $request->harga;
        $jenisSampah->harga_diperbarui_at = now();
        $jenisSampah->save();

    return redirect()->route('admin.harga.index')
        ->with('status', 'Harga berhasil diperbarui.');
}
    // Aktif <-> Nonaktif
    public function toggle(JenisSampah $jenisSampah)
    {
        $jenisSampah->aktif = ! $jenisSampah->aktif;
        $jenisSampah->save();

        return back()->with('status', 'Status berhasil diubah.');
    }

    // Hapus
    public function destroy(JenisSampah $jenisSampah)
    {
        $jenisSampah->delete();

        return back()->with('status', 'Jenis sampah berhasil dihapus.');
    }
}