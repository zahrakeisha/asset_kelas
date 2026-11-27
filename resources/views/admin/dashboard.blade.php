
@extends('admin.template.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Header Dashboard --}}
    <div class="mb-6">

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Dashboard
        </h1>

        <p class="text-xs sm:text-sm text-gray-500 mt-1">
            Selamat datang di sistem manajemen Asset Kelas.
        </p>

    </div>


    {{-- Cards Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">

        {{-- Total User --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-5">

            <div class="flex items-center justify-between gap-3">

                <div class="min-w-0">
                    <p class="text-sm text-gray-500">
                        Total User
                    </p>

                    <h3 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">
                        0
                    </h3>
                </div>

                <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="ph ph-users text-2xl text-blue-600"></i>
                </div>

            </div>

        </div>


        {{-- Total Barang --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-5">

            <div class="flex items-center justify-between gap-3">

                <div class="min-w-0">
                    <p class="text-sm text-gray-500">
                        Total Barang
                    </p>

                    <h3 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">
                        0
                    </h3>
                </div>

                <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-green-50 flex items-center justify-center">
                    <i class="ph ph-package text-2xl text-green-600"></i>
                </div>

            </div>

        </div>


        {{-- Total Ruangan --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-5">

            <div class="flex items-center justify-between gap-3">

                <div class="min-w-0">
                    <p class="text-sm text-gray-500">
                        Total Ruangan
                    </p>

                    <h3 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">
                        0
                    </h3>
                </div>

                <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="ph ph-buildings text-2xl text-purple-600"></i>
                </div>

            </div>

        </div>


        {{-- Total Pengajuan --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-5">

            <div class="flex items-center justify-between gap-3">

                <div class="min-w-0">
                    <p class="text-sm text-gray-500">
                        Total Pengajuan
                    </p>

                    <h3 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-2">
                        0
                    </h3>
                </div>

                <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="ph ph-clipboard-text text-2xl text-orange-600"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- Pengajuan Terbaru --}}
    <div class="mt-5 sm:mt-6 bg-white border border-gray-200 rounded-2xl overflow-hidden">

        {{-- Header Tabel --}}
        <div class="p-4 sm:p-5 border-b border-gray-200">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h2 class="font-semibold text-gray-800 text-sm sm:text-base">
                        Pengajuan Barang Terbaru
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Daftar pengajuan barang terbaru
                    </p>
                </div>

                <a href="{{ route('admin.pengajuan_barang.index') }}"
                   class="inline-flex items-center justify-center gap-1
                          w-full sm:w-auto px-3 py-2
                          rounded-lg bg-indigo-50 text-indigo-600
                          text-xs sm:text-sm font-medium
                          hover:bg-indigo-100 transition">

                    Lihat semua
                    <i class="ph ph-arrow-right"></i>

                </a>

            </div>

        </div>


        {{-- Tabel --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left px-4 sm:px-5 py-4 font-medium text-gray-500">
                            No
                        </th>

                        <th class="text-left px-4 sm:px-5 py-4 font-medium text-gray-500">
                            Peminjam
                        </th>

                        <th class="text-left px-4 sm:px-5 py-4 font-medium text-gray-500">
                            Barang
                        </th>

                        <th class="text-left px-4 sm:px-5 py-4 font-medium text-gray-500">
                            Jumlah
                        </th>

                        <th class="text-left px-4 sm:px-5 py-4 font-medium text-gray-500">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr class="border-t border-gray-100">

                        <td class="px-4 sm:px-5 py-4 text-gray-600">
                            1
                        </td>

                        <td class="px-4 sm:px-5 py-4 text-gray-600">
                            -
                        </td>

                        <td class="px-4 sm:px-5 py-4 text-gray-600">
                            -
                        </td>

                        <td class="px-4 sm:px-5 py-4 text-gray-600">
                            -
                        </td>

                        <td class="px-4 sm:px-5 py-4">

                            <span class="inline-flex whitespace-nowrap px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-medium">
                                Belum ada data
                            </span>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection
