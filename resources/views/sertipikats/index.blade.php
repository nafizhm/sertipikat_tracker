@extends('layouts.app')

@section('title', 'Data Sertipikat')

@section('actions')
    <div class='col-auto ms-auto'>
        <button class='btn btn-primary' type='button' data-bs-toggle='modal' data-bs-target='#create-sertipikat-modal'>
            <i class='ti ti-plus me-1'></i>Tambah Sertipikat
        </button>
    </div>
@endsection

@section('content')
    <div class='card'>
        <div class='datatable-container'>
            <table id='sertipikats-table' class='table card-table table-vcenter text-nowrap'>
                <thead>
                <tr>
                    <th class='datatable-number-column'>No.</th>
                    <th>Nomor Sertipikat</th>
                    <th>Jenis</th>
                    <th>Atas Nama</th>
                    <th>Posisi</th>
                    <th>Cluster/Kavling</th>
                    <th>Luas</th>
                    <th class='text-center'>Lampiran</th>
                    <th class='text-center'>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sertipikats as $sertipikat)
                    <tr>
                        <td class='datatable-number-column'>{{ $loop->iteration }}</td>
                        <td data-order='{{ $sertipikat->nomor_sertipikat }}'>
                            <span class='fw-semibold'>{{ $sertipikat->nomor_sertipikat }}</span>
                            <div class='text-secondary small mt-1'>
                                <i class='ti ti-calendar-event me-1'></i>{{ $sertipikat->tanggal_terbit->locale('id')->translatedFormat('d F Y') }}
                            </div>
                        </td>
                        <td><span class='badge bg-azure-lt'>{{ $sertipikat->jenis }}</span></td>
                        <td>{{ $sertipikat->atas_nama }}</td>
                        <td>
                            @if ($sertipikat->lokasiPihak)
                                <span class='badge bg-teal-lt'><i class='ti ti-map-pin me-1'></i>{{ $sertipikat->lokasiPihak->nama }}</span>
                            @else
                                <span class='badge bg-secondary-lt'>Belum ditentukan</span>
                            @endif
                        </td>
                        <td>
                            <span>{{ $sertipikat->cluster_perumahan ?: '-' }}</span>
                            @if ($sertipikat->nomor_kavling)
                                <div class='text-secondary small mt-1'>Kavling: {{ $sertipikat->nomor_kavling }}</div>
                            @endif
                        </td>
                        <td data-order='{{ $sertipikat->luas }}'>{{ number_format((float) $sertipikat->luas, 2, ',', '.') }} m²</td>
                        <td class='text-center'>
                            @if ($sertipikat->scan_path)
                                <button class='btn btn-sm btn-outline-success' type='button' data-bs-toggle='modal' data-bs-target='#lampiran-sertipikat-{{ $sertipikat->id }}-modal' title='Lihat lampiran'>
                                    <i class='ti ti-paperclip me-1'></i>Lihat
                                </button>
                            @else
                                <span class='text-secondary'>-</span>
                            @endif
                        </td>
                        <td class='text-center'>
                            <div class='btn-list justify-content-center flex-nowrap'>
                                <button class='btn btn-sm btn-outline-primary' type='button' data-bs-toggle='modal' data-bs-target='#edit-sertipikat-{{ $sertipikat->id }}-modal'>
                                    <i class='ti ti-edit'></i><span class='d-none d-sm-inline ms-1'>Edit</span>
                                </button>
                                <form action='{{ route('data-sertipikat.destroy', $sertipikat) }}' method='post' onsubmit='return confirm(`Hapus data sertipikat ini?`)'>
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

    @include('sertipikats._modal', ['formSertipikat' => null, 'modalId' => 'create-sertipikat-modal'])

    @foreach ($sertipikats as $sertipikat)
        @include('sertipikats._modal', ['formSertipikat' => $sertipikat, 'modalId' => 'edit-sertipikat-'.$sertipikat->id.'-modal'])
        @if ($sertipikat->scan_path)
            @include('sertipikats._lampiran_modal', ['sertipikat' => $sertipikat])
        @endif
    @endforeach
@endsection
