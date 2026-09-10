@extends('siswa.template.app')

@section('title', 'Ajukan Barang')

@section('page-title', 'Ajukan Barang')

@section('content')

<div class="container-fluid">

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    Form Pengajuan Barang
                </h5>
            </div>

            <form action="{{ route('siswa.pengajuan_barang.store') }}" method="POST">

                @csrf

                <div class="card-body">

                    {{-- Barang --}}
                    <div class="mb-3">

                        <label for="barang_id" class="form-label">
                            Barang
                        </label>

                        <select name="barang_id"
                                id="barang_id"
                                class="form-select @error('barang_id') is-invalid @enderror"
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
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Tanggal Pengajuan --}}
                    <div class="mb-3">

                        <label for="tanggal_pengajuan" class="form-label">
                            Tanggal Pengajuan
                        </label>

                        <input type="date"
                               name="tanggal_pengajuan"
                               id="tanggal_pengajuan"
                               class="form-control @error('tanggal_pengajuan') is-invalid @enderror"
                               value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                               required>

                        @error('tanggal_pengajuan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Jenis Pengajuan --}}
                    <div class="mb-3">

                        <label for="jenis_pengajuan" class="form-label">
                            Jenis Pengajuan
                        </label>

                        <select name="jenis_pengajuan"
                                id="jenis_pengajuan"
                                class="form-select @error('jenis_pengajuan') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Jenis Pengajuan --</option>

                            <option value="Perbaikan"
                                {{ old('jenis_pengajuan') == 'Perbaikan' ? 'selected' : '' }}>
                                Perbaikan
                            </option>

                            <option value="Penggantian"
                                {{ old('jenis_pengajuan') == 'Penggantian' ? 'selected' : '' }}>
                                Penggantian
                            </option>

                            <option value="Penambahan"
                                {{ old('jenis_pengajuan') == 'Penambahan' ? 'selected' : '' }}>
                                Penambahan
                            </option>

                        </select>

                        @error('jenis_pengajuan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Alasan --}}
                    <div class="mb-3">

                        <label for="alasan" class="form-label">
                            Alasan Pengajuan
                        </label>

                        <textarea name="alasan"
                                  id="alasan"
                                  rows="4"
                                  class="form-control @error('alasan') is-invalid @enderror"
                                  placeholder="Masukkan alasan pengajuan barang..."
                                  required>{{ old('alasan') }}</textarea>

                        @error('alasan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Status informasi --}}
                    <div class="alert alert-info">
                        <strong>Informasi:</strong>
                        Pengajuan yang dikirim akan memiliki status
                        <strong>Menunggu</strong> dan akan diproses oleh admin.
                    </div>

                </div>


                <div class="card-footer d-flex justify-content-between">

                    <a href="{{ route('siswa.pengajuan_barang.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Ajukan Barang
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</div>

@endsection
