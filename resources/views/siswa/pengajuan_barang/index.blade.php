```blade
@extends('siswa.template.app')

@section('title', 'Pengajuan Barang')

@section('page-title', 'Pengajuan Barang')

@section('content')

<div class="container-fluid">

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Card --}}
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Data Pengajuan Barang
            </h5>

            <a href="{{ route('siswa.pengajuan_barang.create') }}"
               class="btn btn-primary">

                <i class="fas fa-plus"></i>
                Ajukan Barang

            </a>

        </div>

        {{-- Body --}}
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-primary">

                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Barang</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Jenis Pengajuan</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pengajuan as $item)

                            <tr>

                                {{-- No --}}
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Nama Barang --}}
                                <td>
                                    {{ $item->barang->nama_barang ?? '-' }}
                                </td>

                                {{-- Tanggal --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}
                                </td>

                                {{-- Jenis Pengajuan --}}
                                <td>
                                    {{ $item->jenis_pengajuan }}
                                </td>

                                {{-- Alasan --}}
                                <td>
                                    {{ $item->alasan }}
                                </td>

                                {{-- Status --}}
                                <td>

                                    @if($item->status == 'Menunggu')

                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>

                                    @elseif($item->status == 'Disetujui')

                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>

                                    @elseif($item->status == 'Ditolak')

                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            {{ $item->status }}
                                        </span>

                                    @endif

                                </td>

                                {{-- Aksi --}}
                                <td>

                                    <a href="{{ route('siswa.pengajuan_barang.show', $item->pengajuan_id) }}"
                                       class="btn btn-info btn-sm">

                                        <i class="fas fa-eye"></i>
                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-muted">

                                    Belum ada pengajuan barang.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
```
