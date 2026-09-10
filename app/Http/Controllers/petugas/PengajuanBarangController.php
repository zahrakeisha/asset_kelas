<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Pengajuan_barang; // Sesuaikan dengan nama model pengajuan kamu
use App\Barang;           // Sesuaikan dengan nama model barang kamu

class PengajuanBarangController extends Controller
{
    public function index()
    {
        $pengajuan = Pengajuan_barang::with('barang')->latest()->get();
        return view('petugas.pengajuan_barang.index', compact('pengajuan'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('petugas.pengajuan_barang.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'         => 'required',
            'tanggal_pengajuan' => 'required|date',
            'jenis_pengajuan'   => 'required',
            'alasan'            => 'required|string',
        ]);

        Pengajuan_barang::create([
            'user_id'           => auth()->id(),
            'barang_id'         => $request->barang_id,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'jenis_pengajuan'   => $request->jenis_pengajuan,
            'alasan'            => $request->alasan,
            'status'            => 'Menunggu',
        ]);

        return redirect()->route('petugas.pengajuan_barang.index')
                         ->with('success', 'Pengajuan barang berhasil dikirim!');
    }

    // --- TAMBAHKAN METHOD SHOW DI SINI ---
    public function show($id)
    {
        // Cari pengajuan berdasarkan ID beserta relasi barangnya
        $pengajuan = Pengajuan_barang::with('barang')->findOrFail($id);

        return view('petugas.pengajuan_barang.show', compact('pengajuan'));
    }

    // --- METHOD EDIT & UPDATE (JIKA DIBUTUHKAN NANTI) ---
    public function edit($id)
    {
        $pengajuan = Pengajuan_barang::findOrFail($id);
        $barang = Barang::all();

        return view('petugas.pengajuan_barang.edit', compact('pengajuan', 'barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id'         => 'required',
            'tanggal_pengajuan' => 'required|date',
            'jenis_pengajuan'   => 'required',
            'alasan'            => 'required|string',
        ]);

        $pengajuan = Pengajuan_barang::findOrFail($id);
        $pengajuan->update([
            'barang_id'         => $request->barang_id,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'jenis_pengajuan'   => $request->jenis_pengajuan,
            'alasan'            => $request->alasan,
        ]);

        return redirect()->route('petugas.pengajuan_barang.index')
                         ->with('success', 'Pengajuan barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengajuan = Pengajuan_barang::findOrFail($id);
        $pengajuan->delete();

        return redirect()->route('petugas.pengajuan_barang.index')
                         ->with('success', 'Pengajuan barang berhasil dihapus!');
    }
}