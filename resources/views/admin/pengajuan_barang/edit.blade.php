@extends('admin.template.app')

@section('title', 'Edit Pengajuan Barang')
@section('page-title', 'Edit Pengajuan Barang')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="p-5 border-b border-gray-200 bg-white">
            <h3 class="text-base font-semibold text-gray-800">
                Edit Pengajuan Barang
            </h3>
            <p class="text-xs text-gray-400 mt-0.5">
                Perbarui detail data, persetujuan status, dan berikan catatan admin.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="p-4 mx-6 mt-6 bg-rose-50 border border-rose-200 rounded-xl">
                <strong class="text-xs font-semibold text-rose-700">Terjadi kesalahan!</strong>
                <ul class="mt-1 list-disc list-inside text-xs text-rose-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pengajuan_barang.update', $pengajuan->pengajuan_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 space-y-5">

                {{-- Pilih Barang --}}
                <div>
                    <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Barang <span class="text-rose-500">*</span>
                    </label>

                    <select name="barang_id" id="barang_id"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->barang_id }}" {{ $pengajuan->barang_id == $b->barang_id ? 'selected' : '' }}>
                                {{ $b->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Pengajuan --}}
                <div>
                    <label for="tanggal_pengajuan" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <input type="date"
                           name="tanggal_pengajuan"
                           id="tanggal_pengajuan"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition"
                           value="{{ $pengajuan->tanggal_pengajuan }}" required>
                </div>

                {{-- Jenis Pengajuan --}}
                <div>
                    <label for="jenis_pengajuan" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <select name="jenis_pengajuan" id="jenis_pengajuan"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition" required>
                        <option value="Perbaikan" {{ $pengajuan->jenis_pengajuan == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        <option value="Penggantian" {{ $pengajuan->jenis_pengajuan == 'Penggantian' ? 'selected' : '' }}>Penggantian</option>
                        <option value="Penambahan" {{ $pengajuan->jenis_pengajuan == 'Penambahan' ? 'selected' : '' }}>Penambahan</option>
                    </select>
                </div>

                {{-- Alasan --}}
                <div>
                    <label for="alasan" class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <textarea name="alasan" id="alasan" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition" required>{{ $pengajuan->alasan }}</textarea>
                </div>

                <hr class="border-gray-100 my-4" />

                {{-- Status Pengajuan --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <select name="status" id="status"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm font-medium outline-none transition" required>
                        <option value="Menunggu" {{ $pengajuan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Disetujui" {{ $pengajuan->status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="Ditolak" {{ $pengajuan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                {{-- Catatan Admin --}}
                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan Admin
                    </label>

                    <textarea name="catatan" id="catatan" rows="3"
                              placeholder="Tambahkan alasan persetujuan / penolakan..."
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition">{{ $pengajuan->catatan }}</textarea>
                </div>

            </div>

            {{-- Footer Card --}}
            <div class="p-5 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <a href="{{ route('admin.pengajuan_barang.index') }}"
                   class="px-5 py-2.5 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 text-sm font-medium rounded-xl transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                    <i class="ph ph-floppy-disk text-lg"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection