@extends('layouts.app')

@section('title', 'Lokasi / Pihak')

@section('actions')
    <div class='col-auto ms-auto'>
        <button class='btn btn-primary' type='button' data-bs-toggle='modal' data-bs-target='#create-lokasi-pihak-modal'>
            <i class='ti ti-plus me-1'></i>Tambah Lokasi / Pihak
        </button>
    </div>
@endsection

@section('content')
    <div class='card'>
        <div class='datatable-container'>
            <table id='lokasi-pihak-table' class='table card-table table-vcenter text-nowrap'>
                <thead>
                <tr>
                    <th class='datatable-number-column'>No.</th>
                    <th>Lokasi / Pihak</th>
                    <th>Keterangan</th>
                    <th>Nama PIC</th>
                    <th>No. Telp</th>
                    <th class='text-center'>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($lokasiPihaks as $lokasiPihak)
                    <tr>
                        <td class='datatable-number-column'>{{ $loop->iteration }}</td>
                        <td class='fw-semibold'>{{ $lokasiPihak->nama }}</td>
                        <td>{{ $lokasiPihak->keterangan ?: '-' }}</td>
                        <td>{{ $lokasiPihak->nama_pic ?: '-' }}</td>
                        <td>{{ $lokasiPihak->no_telp ?: '-' }}</td>
                        <td class='text-center'>
                            <div class='btn-list justify-content-center flex-nowrap'>
                                <button class='btn btn-sm btn-outline-primary' type='button' data-bs-toggle='modal' data-bs-target='#edit-lokasi-pihak-{{ $lokasiPihak->id }}-modal'>
                                    <i class='ti ti-edit'></i><span class='d-none d-sm-inline ms-1'>Edit</span>
                                </button>
                                <form action='{{ route('lokasi-pihak.destroy', $lokasiPihak) }}' method='post' onsubmit='return confirm(`Hapus lokasi / pihak ini?`)'>
                                    @csrf
                                    @method('DELETE')
                                    <button class='btn btn-sm btn-outline-danger'><i class='ti ti-trash'></i><span class='d-none d-sm-inline ms-1'>Hapus</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('lokasi_pihak._modal', ['formLokasiPihak' => null, 'modalId' => 'create-lokasi-pihak-modal'])

    @foreach ($lokasiPihaks as $lokasiPihak)
        @include('lokasi_pihak._modal', ['formLokasiPihak' => $lokasiPihak, 'modalId' => 'edit-lokasi-pihak-'.$lokasiPihak->id.'-modal'])
    @endforeach
@endsection
