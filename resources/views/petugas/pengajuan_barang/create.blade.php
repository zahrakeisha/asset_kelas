@extends('petugas.template.app')

@section('title', 'Ajukan Barang')
@section('page-title', 'Ajukan Barang')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header Card --}}
        <div class="p-5 border-b border-gray-200 bg-white">
            <h3 class="text-base font-semibold text-gray-800">
                Form Pengajuan Barang
            </h3>
            <p class="text-xs text-gray-400 mt-0.5">
                Isi formulir di bawah ini untuk mengajukan barang kebutuhan kelas.
            </p>
        </div>

        <form action="{{ route('petugas.pengajuan_barang.store') }}" method="POST">
            @csrf

            <div class="p-6 space-y-5">

                {{-- Barang --}}
                <div>
                    <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Barang <span class="text-rose-500">*</span>
                    </label>

                    <select name="barang_id"
                            id="barang_id"
                            class="w-full px-4 py-2.5 rounded-xl border @error('barang_id') border-rose-500 bg-rose-50/30 @else border-gray-300 @enderror focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition"
                            required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->barang_id }}"
                                {{ old('barang_id') == $item->barang_id ? 'selected' : '' }}>
                                {{ $item->nama_barang }}
                            </option>
                        @endforeach
                    </select>

                    @error('barang_id')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Tanggal Pengajuan --}}
                <div>
                    <label for="tanggal_pengajuan" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <input type="date"
                           name="tanggal_pengajuan"
                           id="tanggal_pengajuan"
                           class="w-full px-4 py-2.5 rounded-xl border @error('tanggal_pengajuan') border-rose-500 bg-rose-50/30 @else border-gray-300 @enderror focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition"
                           value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                           required>

                    @error('tanggal_pengajuan')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Jenis Pengajuan --}}
                <div>
                    <label for="jenis_pengajuan" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <select name="jenis_pengajuan"
                            id="jenis_pengajuan"
                            class="w-full px-4 py-2.5 rounded-xl border @error('jenis_pengajuan') border-rose-500 bg-rose-50/30 @else border-gray-300 @enderror focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition"
                            required>
                        <option value="">-- Pilih Jenis Pengajuan --</option>
                        <option value="Perbaikan" {{ old('jenis_pengajuan') == 'Perbaikan' ? 'selected' : '' }}>
                            Perbaikan
                        </option>
                        <option value="Penggantian" {{ old('jenis_pengajuan') == 'Penggantian' ? 'selected' : '' }}>
                            Penggantian
                        </option>
                        <option value="Penambahan" {{ old('jenis_pengajuan') == 'Penambahan' ? 'selected' : '' }}>
                            Penambahan
                        </option>
                    </select>

                    @error('jenis_pengajuan')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Alasan --}}
                <div>
                    <label for="alasan" class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan Pengajuan <span class="text-rose-500">*</span>
                    </label>

                    <textarea name="alasan"
                              id="alasan"
                              rows="4"
                              class="w-full px-4 py-2.5 rounded-xl border @error('alasan') border-rose-500 bg-rose-50/30 @else border-gray-300 @enderror focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm outline-none transition"
                              placeholder="Masukkan alasan pengajuan barang..."
                              required>{{ old('alasan') }}</textarea>

                    @error('alasan')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Status informasi --}}
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl flex items-start gap-3">
                    <i class="ph ph-info text-xl text-blue-600 mt-0.5"></i>
                    <div class="text-xs text-blue-700 leading-relaxed">
                        <strong class="font-semibold">Informasi:</strong>
                        Pengajuan yang dikirim akan memiliki status <span class="font-semibold underline">Menunggu</span> dan akan diproses terlebih dahulu oleh admin.
                    </div>
                </div>

            </div>


            {{-- Footer Card --}}
            <div class="p-5 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <a href="{{ route('petugas.pengajuan_barang.index') }}"
                   class="px-5 py-2.5 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 text-sm font-medium rounded-xl transition">
                    Kembali
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                    <i class="ph ph-paper-plane-right text-lg"></i>
                    Ajukan Barang
                </button>
            </div>

        </form>

    </div>

</div>

@endsection