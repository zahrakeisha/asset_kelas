@extends('petugas.template.app')
@section('title', 'Pengajuan Barang')
@section('page-title', 'Pengajuan Barang')

@section('content')

<div class="space-y-4">

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if($errors->any())
        <div class="p-4 bg-red-100 border border-red-200 text-red-700 rounded-xl">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Card --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="p-5 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-base font-semibold text-gray-800">
                Data Pengajuan Barang
            </h3>

            <a href="{{ route('siswa.pengajuan_barang.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition">
                <i class="ph ph-plus text-lg"></i>
                Ajukan Barang
            </a>
        </div>

        {{-- Body / Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Nama Barang</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Pengajuan</th>
                        <th class="py-3 px-4 font-semibold">Jenis Pengajuan</th>
                        <th class="py-3 px-4 font-semibold">Alasan</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($pengajuan as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-medium text-gray-800">{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $item->jenis_pengajuan }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $item->alasan }}</td>
                            <td class="py-3 px-4">
                                @if($item->status == 'Menunggu')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">
                                        Menunggu
                                    </span>
                                @elseif($item->status == 'Disetujui')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">
                                        Disetujui
                                    </span>
                                @elseif($item->status == 'Ditolak')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                        {{ $item->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('siswa.pengajuan_barang.show', $item->pengajuan_id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-sky-50 text-sky-600 hover:bg-sky-100 font-medium text-xs rounded-lg transition">
                                    <i class="ph ph-eye text-base"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-400">
                                Belum ada pengajuan barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection