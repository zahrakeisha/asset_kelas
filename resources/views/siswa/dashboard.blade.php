```blade
@extends('siswa.template.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

    {{-- Header --}}
    <div class="mb-6">

        <h1 class="text-2xl font-bold text-gray-800">
            Dashboard
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Selamat datang di Sistem Manajemen Asset Kelas.
        </p>

    </div>


    {{-- Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2
                xl:grid-cols-4 gap-5">


        {{-- Total Pengajuan --}}
        <div class="bg-white border border-gray-200
                    rounded-2xl p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Total Pengajuan
                    </p>

                    <h3 class="text-3xl font-bold
                               text-gray-800 mt-2">

                        {{ $pengajuan->count() }}

                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl
                            bg-blue-50 flex items-center
                            justify-center">

                    <i class="ph ph-clipboard-text
                              text-2xl text-blue-600">
                    </i>

                </div>

            </div>

        </div>


        {{-- Menunggu --}}
        <div class="bg-white border border-gray-200
                    rounded-2xl p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Menunggu
                    </p>

                    <h3 class="text-3xl font-bold
                               text-gray-800 mt-2">

                        {{ $pengajuan->where('status', 'Menunggu')->count() }}

                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl
                            bg-yellow-50 flex items-center
                            justify-center">

                    <i class="ph ph-clock
                              text-2xl text-yellow-600">
                    </i>

                </div>

            </div>

        </div>


        {{-- Disetujui --}}
        <div class="bg-white border border-gray-200
                    rounded-2xl p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Disetujui
                    </p>

                    <h3 class="text-3xl font-bold
                               text-gray-800 mt-2">

                        {{ $pengajuan->where('status', 'Disetujui')->count() }}

                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl
                            bg-green-50 flex items-center
                            justify-center">

                    <i class="ph ph-check-circle
                              text-2xl text-green-600">
                    </i>

                </div>

            </div>

        </div>


        {{-- Ditolak --}}
        <div class="bg-white border border-gray-200
                    rounded-2xl p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Ditolak
                    </p>

                    <h3 class="text-3xl font-bold
                               text-gray-800 mt-2">

                        {{ $pengajuan->where('status', 'Ditolak')->count() }}

                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl
                            bg-red-50 flex items-center
                            justify-center">

                    <i class="ph ph-x-circle
                              text-2xl text-red-600">
                    </i>

                </div>

            </div>

        </div>

    </div>


    {{-- Pengajuan Terbaru --}}
    <div class="mt-6 bg-white border border-gray-200
                rounded-2xl">

        <div class="p-5 border-b border-gray-200
                    flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-gray-800">
                    Pengajuan Barang Terbaru
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Daftar pengajuan barang yang telah kamu ajukan
                </p>

            </div>

            <a href="{{ route('siswa.pengajuan_barang.create') }}"
               class="px-4 py-2 rounded-xl
                      bg-indigo-600 text-white
                      text-sm font-medium
                      hover:bg-indigo-700
                      transition">

                <i class="ph ph-plus"></i>
                Ajukan Barang

            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left px-5 py-4
                                   font-medium text-gray-500">
                            No
                        </th>

                        <th class="text-left px-5 py-4
                                   font-medium text-gray-500">
                            Barang
                        </th>

                        <th class="text-left px-5 py-4
                                   font-medium text-gray-500">
                            Tanggal
                        </th>

                        <th class="text-left px-5 py-4
                                   font-medium text-gray-500">
                            Jenis Pengajuan
                        </th>

                        <th class="text-left px-5 py-4
                                   font-medium text-gray-500">
                            Status
                        </th>

                        <th class="text-left px-5 py-4
                                   font-medium text-gray-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($pengajuan->take(5) as $item)

                        <tr class="border-t border-gray-100">

                            {{-- No --}}
                            <td class="px-5 py-4">
                                {{ $loop->iteration }}
                            </td>


                            {{-- Barang --}}
                            <td class="px-5 py-4">

                                {{ $item->barang->nama_barang ?? '-' }}

                            </td>


                            {{-- Tanggal --}}
                            <td class="px-5 py-4">

                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}

                            </td>


                            {{-- Jenis --}}
                            <td class="px-5 py-4">

                                {{ $item->jenis_pengajuan }}

                            </td>


                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if($item->status == 'Menunggu')

                                    <span class="px-3 py-1 rounded-full
                                                 bg-yellow-100 text-yellow-700
                                                 text-xs">

                                        Menunggu

                                    </span>

                                @elseif($item->status == 'Disetujui')

                                    <span class="px-3 py-1 rounded-full
                                                 bg-green-100 text-green-700
                                                 text-xs">

                                        Disetujui

                                    </span>

                                @elseif($item->status == 'Ditolak')

                                    <span class="px-3 py-1 rounded-full
                                                 bg-red-100 text-red-700
                                                 text-xs">

                                        Ditolak

                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full
                                                 bg-gray-100 text-gray-500
                                                 text-xs">

                                        {{ $item->status }}

                                    </span>

                                @endif

                            </td>


                            {{-- Aksi --}}
                            <td class="px-5 py-4">

                                <a href="{{ route('siswa.pengajuan_barang.show', $item->pengajuan_id) }}"
                                   class="text-indigo-600
                                          hover:text-indigo-800
                                          font-medium">

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="px-5 py-8 text-center
                                       text-gray-400">

                                Belum ada pengajuan barang.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
```
