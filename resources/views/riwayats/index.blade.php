@extends('layouts.app')

@section('title', 'Riwayat')

@section('actions')
    <div class='col-auto ms-auto'>
        <button class='btn btn-primary' type='button' data-bs-toggle='modal' data-bs-target='#create-riwayat-modal' @disabled($sertipikats->isEmpty())>
            <i class='ti ti-plus me-1'></i>Tambah Riwayat
        </button>
    </div>
@endsection

@section('content')
    @if ($sertipikats->isEmpty())
        <div class='alert alert-warning' role='alert'>
            <div class='d-flex'>
                <div><i class='ti ti-alert-triangle me-2'></i></div>
                <div>Tambahkan data sertipikat terlebih dahulu sebelum membuat riwayat.</div>
            </div>
        </div>
    @endif

    <div class='card'>
        <div class='datatable-container'>
            <table id='riwayats-table' class='table card-table table-vcenter text-nowrap'>
                <thead>
                <tr>
                    <th class='datatable-number-column'>No.</th>
                    <th>Data Sertipikat</th>
                    <th>Yang Menyerahkan</th>
                    <th>Yang Menerima</th>
                    <th>Keperluan</th>
                    <th class='text-center'>Bukti</th>
                    <th class='text-center'>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($riwayats as $riwayat)
                    <tr>
                        <td class='datatable-number-column'>{{ $loop->iteration }}</td>
                        <td>
                            <span class='fw-semibold'>{{ $riwayat->sertipikat->nomor_sertipikat }}</span>
                            <div class='text-secondary small mt-1'>{{ $riwayat->sertipikat->atas_nama }}</div>
                        </td>
                        <td>{{ $riwayat->nama_menyerahkan }}</td>
                        <td>{{ $riwayat->nama_menerima }}</td>
                        <td data-order='{{ $riwayat->tanggal->format('Y-m-d') }}'>
                            <span>{{ $riwayat->keperluan }}</span>
                            <div class='text-secondary small mt-1'>
                                <i class='ti ti-calendar-event me-1'></i>{{ $riwayat->tanggal->locale('id')->translatedFormat('d F Y') }}
                            </div>
                        </td>
                        <td class='text-center'>
                            @if ($riwayat->bukti_path)
                                <button class='btn btn-sm btn-outline-success' type='button' data-bs-toggle='modal' data-bs-target='#bukti-riwayat-{{ $riwayat->id }}-modal'>
                                    <i class='ti ti-paperclip me-1'></i>Bukti
                                </button>
                            @else
                                <span class='text-secondary'>-</span>
                            @endif
                        </td>
                        <td class='text-center'>
                            <div class='btn-list justify-content-center flex-nowrap'>
                                <a class='btn btn-sm btn-outline-secondary' href='{{ route('riwayat.cetak', $riwayat) }}' target='_blank' rel='noopener'>
                                    <i class='ti ti-printer'></i><span class='d-none d-sm-inline ms-1'>Cetak</span>
                                </a>
                                <button class='btn btn-sm btn-outline-primary' type='button' data-bs-toggle='modal' data-bs-target='#edit-riwayat-{{ $riwayat->id }}-modal'>
                                    <i class='ti ti-edit'></i><span class='d-none d-sm-inline ms-1'>Edit</span>
                                </button>
                                <form action='{{ route('riwayat.destroy', $riwayat) }}' method='post' onsubmit='return confirm(`Hapus riwayat ini?`)'>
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

    @include('riwayats._modal', ['formRiwayat' => null, 'modalId' => 'create-riwayat-modal'])

    @foreach ($riwayats as $riwayat)
        @include('riwayats._modal', ['formRiwayat' => $riwayat, 'modalId' => 'edit-riwayat-'.$riwayat->id.'-modal'])
        @if ($riwayat->bukti_path)
            @include('riwayats._bukti_modal', ['riwayat' => $riwayat])
        @endif
    @endforeach
@endsection
