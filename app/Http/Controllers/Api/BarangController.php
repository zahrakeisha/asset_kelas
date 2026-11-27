<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with([
            'kategori',
            'ruangan',
            'masaEkonomis'
        ])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diambil',
            'data' => $barangs
        ], 200);
    }
}