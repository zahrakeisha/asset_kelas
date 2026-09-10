@extends('siswa.template.app')

@section('title', 'Detail Pengajuan Barang')

@section('page-title', 'Detail Pengajuan Barang')

@section('content')

<div class="container-fluid">

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    Detail Pengajuan Barang
                </h5>
            </div>

            <div class="card-body">

                {{-- Nama Barang --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Nama Barang
                    </label>

                    <div class="form-control bg-light">
                        {{ $pengajuan->barang->nama_barang ?? '-' }}
                    </div>
                </div>


                {{-- Tanggal Pengajuan --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Tanggal Pengajuan
                    </label>

                    <div class="form-control bg-light">
                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d-m-Y') }}
                    </div>
                </div>


                {{-- Jenis Pengajuan --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Jenis Pengajuan
                    </label>

                    <div class="form-control bg-light">
                        {{ $pengajuan->jenis_pengajuan }}
                    </div>
                </div>


                {{-- Alasan --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Alasan Pengajuan
                    </label>

                    <textarea class="form-control bg-light"
                              rows="4"
                              readonly>{{ $pengajuan->alasan }}</textarea>
                </div>


                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Status Pengajuan
                    </label>

                    <div>

                        @if($pengajuan->status == 'Menunggu')

                            <span class="badge bg-warning text-dark fs-6">
                                Menunggu
                            </span>

                        @elseif($pengajuan->status == 'Disetujui')

                            <span class="badge bg-success fs-6">
                                Disetujui
                            </span>

                        @elseif($pengajuan->status == 'Ditolak')

                            <span class="badge bg-danger fs-6">
                                Ditolak
                            </span>

                        @else

                            <span class="badge bg-secondary fs-6">
                                {{ $pengajuan->status }}
                            </span>

                        @endif

                    </div>
                </div>


                {{-- Catatan Admin --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Catatan Admin
                    </label>

                    <textarea class="form-control bg-light"
                              rows="4"
                              readonly>{{ $pengajuan->catatan ?? 'Belum ada catatan dari admin.' }}</textarea>
                </div>

            </div>


            <div class="card-footer">

                <a href="{{ route('siswa.pengajuan_barang.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
