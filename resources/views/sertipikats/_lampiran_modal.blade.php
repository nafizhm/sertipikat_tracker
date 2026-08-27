@php
    $extension = strtolower(pathinfo($sertipikat->scan_path, PATHINFO_EXTENSION));
    $isPdf = $extension === 'pdf';
    $lampiranUrl = route('data-sertipikat.lampiran', $sertipikat);
@endphp

<div class='modal modal-blur fade' id='lampiran-sertipikat-{{ $sertipikat->id }}-modal' tabindex='-1' aria-labelledby='lampiran-sertipikat-{{ $sertipikat->id }}-label' aria-hidden='true' data-lampiran-modal>
    <div class='modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable'>
        <div class='modal-content'>
            <div class='modal-header'>
                <div>
                    <h2 class='modal-title' id='lampiran-sertipikat-{{ $sertipikat->id }}-label'>Lampiran Sertipikat</h2>
                    <div class='text-secondary small'>{{ $sertipikat->nomor_sertipikat }} · {{ strtoupper($extension) }}</div>
                </div>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Tutup'></button>
            </div>
            <div class='modal-body p-0 lampiran-preview-container'>
                @if ($isPdf)
                    <iframe class='lampiran-frame' title='PDF {{ $sertipikat->nomor_sertipikat }}' data-lampiran-preview data-src='{{ $lampiranUrl }}'></iframe>
                @else
                    <div class='p-3 text-center'>
                        <img class='lampiran-image' alt='Lampiran {{ $sertipikat->nomor_sertipikat }}' data-lampiran-preview data-src='{{ $lampiranUrl }}'>
                    </div>
                @endif
            </div>
            <div class='modal-footer'>
                <a href='{{ $lampiranUrl }}' target='_blank' rel='noopener' class='btn btn-outline-primary'>
                    <i class='ti ti-external-link me-1'></i>Buka di tab baru
                </a>
                <button type='button' class='btn btn-primary' data-bs-dismiss='modal'>Tutup</button>
            </div>
        </div>
    </div>
</div>
