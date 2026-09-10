@extends('petugas.template.app')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')

@section('content')

    {{-- Banner Menyapa --}}
    <div class="mb-6 p-6 bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl text-white shadow-sm flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold">Halo, {{ auth()->user()->nama ?? auth()->user()->name }}! 👋</h1>
            <p class="text-xs text-indigo-100 mt-1">Selamat datang di Panel Operasional Petugas. Pantau dan kelola pengajuan barang dengan mudah.</p>
        </div>
        <a href="{{ route('petugas.pengajuan_barang.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-indigo-600 hover:bg-indigo-50 text-xs font-semibold rounded-xl transition shadow-sm">
            <i class="ph ph-plus text-base"></i>
            Buat Pengajuan
        </a>
    </div>

    {{-- Ringkasan Kartu Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        
        {{-- Total Pengajuan --}}
        <div class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Pengajuan</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalPengajuan ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="ph ph-clipboard-text text-2xl"></i>
            </div>
        </div>

        {{-- Menunggu Persetujuan --}}
        <div class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Menunggu</p>
                <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $totalMenunggu ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="ph ph-clock text-2xl"></i>
            </div>
        </div>

        {{-- Disetujui --}}
        <div class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Disetujui</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalDisetujui ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="ph ph-check-circle text-2xl"></i>
            </div>
        </div>

        {{-- Ditolak --}}
        <div class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Ditolak</p>
                <h3 class="text-2xl font-bold text-rose-600 mt-1">{{ $totalDitolak ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="ph ph-x-circle text-2xl"></i>
            </div>
        </div>

    </div>

    {{-- Tabel Pengajuan Terbaru --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="p-5 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">Pengajuan Terbaru</h2>
                <p class="text-xs text-gray-400 mt-0.5">Daftar pengajuan barang yang baru saja masuk.</p>
            </div>
            <a href="{{ route('petugas.pengajuan_barang.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Barang</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuanTerbaru ?? [] as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-5 py-4 text-gray-500 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-semibold text-gray-800">{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $item->jenis_pengajuan }}</td>
                            <td class="px-5 py-4">
                                @if($item->status == 'Menunggu')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                        Menunggu
                                    </span>
                                @elseif($item->status == 'Disetujui')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 border border-green-200 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Disetujui
                                    </span>
                                @elseif($item->status == 'Ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('petugas.pengajuan_barang.show', $item->pengajuan_id) }}" class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs font-medium transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada aktivitas pengajuan barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection