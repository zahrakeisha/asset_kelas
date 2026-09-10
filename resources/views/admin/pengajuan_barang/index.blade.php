@extends('admin.template.app')

@section('title', 'Pengajuan Barang')
@section('page-title', 'Data Pengajuan Barang')

@section('content')

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ph ph-check-circle text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Table Container --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">

        <div class="p-5 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">
                    Pengajuan Barang
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Kelola dan kelola status pengajuan barang dari siswa/pengguna.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Barang</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Alasan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Catatan Admin</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuan as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-5 py-4 text-gray-500 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 font-semibold text-gray-800">{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}
                            </td>
                            <td class="px-5 py-4 text-gray-600">{{ $item->jenis_pengajuan }}</td>
                            <td class="px-5 py-4 text-gray-600 max-w-xs truncate" title="{{ $item->alasan }}">
                                {{ $item->alasan }}
                            </td>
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
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-50 text-gray-600 border border-gray-200 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        {{ $item->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-gray-500 italic max-w-xs truncate">
                                {{ $item->catatan ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.pengajuan_barang.show', $item->pengajuan_id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs font-medium transition"
                                       title="Detail">
                                        <i class="ph ph-eye text-base"></i>
                                    </a>

                                    <a href="{{ route('admin.pengajuan_barang.edit', $item->pengajuan_id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-medium transition"
                                       title="Edit">
                                        <i class="ph ph-pencil-simple text-base"></i>
                                    </a>

                                    <form action="{{ route('admin.pengajuan_barang.destroy', $item->pengajuan_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-medium transition"
                                                title="Hapus">
                                            <i class="ph ph-trash text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                                Belum ada data pengajuan barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection