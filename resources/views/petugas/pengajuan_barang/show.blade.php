@extends('petugas.template.app')

@section('title', 'Detail Pengajuan Barang')
@section('page-title', 'Detail Pengajuan Barang')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header Card --}}
        <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-white">
            <div>
                <h3 class="text-base font-semibold text-gray-800">
                    Detail Pengajuan Barang
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Informasi lengkap mengenai status dan data pengajuan barang.
                </p>
            </div>

            {{-- Badge Status --}}
            <div>
                @if($pengajuan->status == 'Menunggu')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                        Menunggu
                    </span>
                @elseif($pengajuan->status == 'Disetujui')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 border border-green-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                        Disetujui
                    </span>
                @elseif($pengajuan->status == 'Ditolak')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                        Ditolak
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-50 text-gray-600 border border-gray-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                        {{ $pengajuan->status }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Body Content --}}
        <div class="p-6 space-y-5">

            {{-- Grid Detail Barang & Tanggal --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">
                        Nama Barang
                    </label>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-sm font-semibold text-gray-800">
                        {{ $pengajuan->barang->nama_barang ?? '-' }}
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">
                        Tanggal Pengajuan
                    </label>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-sm font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d-m-Y') }}
                    </div>
                </div>
            </div>

            {{-- Jenis Pengajuan --}}
            <div>
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">
                    Jenis Pengajuan
                </label>
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-sm font-medium text-gray-700">
                    {{ $pengajuan->jenis_pengajuan }}
                </div>
            </div>

            {{-- Alasan Pengajuan --}}
            <div>
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">
                    Alasan Pengajuan
                </label>

                <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 text-sm text-gray-700 leading-relaxed min-h-[90px] whitespace-pre-line">
                    {{ $pengajuan->alasan }}
                </div>
            </div>

            {{-- Catatan Admin --}}
            <div>
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">
                    Catatan Admin
                </label>

                <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 text-sm text-gray-600 leading-relaxed min-h-[80px] italic">
                    {{ $pengajuan->catatan ?? 'Belum ada catatan dari admin.' }}
                </div>
            </div>

        </div>

        {{-- Footer Card --}}
        <div class="p-5 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
            <a href="{{ route('siswa.pengajuan_barang.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 text-sm font-medium rounded-xl transition">
                <i class="ph ph-arrow-left text-base"></i>
                Kembali
            </a>
        </div>

    </div>

</div>

@endsection