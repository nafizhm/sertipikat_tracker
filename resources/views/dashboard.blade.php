@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class='row row-cards'>
        <div class='col-12'>
            <div class='card dashboard-total-card'>
                <div class='card-body'>
                    <div class='d-flex align-items-center gap-3'>
                        <span class='avatar avatar-lg rounded-circle bg-white text-primary shadow-sm'>
                            <i class='ti ti-certificate fs-1'></i>
                        </span>
                        <div class='flex-fill'>
                            <div class='text-white-50 text-uppercase fw-semibold small'>Total Sertipikat</div>
                            <div class='display-5 fw-bold text-white lh-1 mt-1'>{{ number_format($totalSertipikat, 0, ',', '.') }}</div>
                            <div class='text-white-75 small mt-2'>Seluruh data sertipikat yang tercatat</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class='col-12'>
            <div class='d-flex align-items-end justify-content-between mb-2'>
                <div>
                    <h3 class='mb-1'>Posisi Sertipikat</h3>
                    <div class='text-secondary small'>Distribusi berdasarkan Lokasi / Pihak</div>
                </div>
                <span class='badge bg-primary-lt'>{{ $posisiSertipikat->count() }} lokasi</span>
            </div>
        </div>

        @foreach ($posisiSertipikat as $posisi)
            @php $persentase = $totalSertipikat > 0 ? round(($posisi->sertipikats_count / $totalSertipikat) * 100) : 0; @endphp
            <div class='col-6 col-md-4 col-xl-3'>
                <div class='card dashboard-position-card h-100'>
                    <div class='card-body'>
                        <div class='d-flex align-items-start justify-content-between gap-2'>
                            <span class='avatar avatar-sm bg-primary-lt text-primary rounded-circle flex-shrink-0'>
                                <i class='ti ti-map-pin'></i>
                            </span>
                            <span class='text-secondary small fw-semibold'>{{ $persentase }}%</span>
                        </div>
                        <div class='h1 mb-1 mt-3'>{{ number_format($posisi->sertipikats_count, 0, ',', '.') }}</div>
                        <div class='fw-semibold dashboard-position-name'>{{ $posisi->nama }}</div>
                        <div class='progress progress-sm mt-3'>
                            <div class='progress-bar' style='width: {{ $persentase }}%' role='progressbar' aria-valuenow='{{ $persentase }}' aria-valuemin='0' aria-valuemax='100'></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class='col-6 col-md-4 col-xl-3'>
            <div class='card dashboard-position-card dashboard-unassigned-card h-100'>
                <div class='card-body'>
                    <div class='d-flex align-items-start justify-content-between gap-2'>
                        <span class='avatar avatar-sm bg-warning-lt text-warning rounded-circle flex-shrink-0'>
                            <i class='ti ti-help'></i>
                        </span>
                        <span class='text-secondary small'>Perlu dicek</span>
                    </div>
                    <div class='h1 mb-1 mt-3'>{{ number_format($belumDitentukan, 0, ',', '.') }}</div>
                    <div class='fw-semibold dashboard-position-name'>Belum ditentukan</div>
                    <div class='text-secondary small mt-2'>Posisi belum dipilih</div>
                </div>
            </div>
        </div>
    </div>
@endsection
