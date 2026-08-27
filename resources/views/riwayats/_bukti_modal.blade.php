@php
    $extension = strtolower(pathinfo($riwayat->bukti_path, PATHINFO_EXTENSION));
    $isPdf = $extension === 'pdf';
    $buktiUrl = route('riwayat.bukti', $riwayat);
@endphp

<div class='modal modal-blur fade' id='bukti-riwayat-{{ $riwayat->id }}-modal' tabindex='-1' aria-labelledby='bukti-riwayat-{{ $riwayat->id }}-label' aria-hidden='true' data-lampiran-modal>
    <div class='modal-dialog modal-fullscreen'>
        <div class='modal-content attachment-fullscreen-content'>
            <div class='modal-header'>
                <div>
                    <h2 class='modal-title' id='bukti-riwayat-{{ $riwayat->id }}-label'>Bukti Serah Terima</h2>
                    <div class='text-secondary small'>{{ $riwayat->sertipikat->nomor_sertipikat }} · {{ strtoupper($extension) }}</div>
                </div>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Tutup'></button>
            </div>
            <div class='modal-body p-0 attachment-fullscreen-body'>
                @if ($isPdf)
                    <iframe class='attachment-fullscreen-frame' title='Bukti PDF {{ $riwayat->sertipikat->nomor_sertipikat }}' data-lampiran-preview data-src='{{ $buktiUrl }}'></iframe>
                @else
                    <div class='attachment-fullscreen-image-wrap'>
                        <img class='attachment-fullscreen-image' alt='Bukti {{ $riwayat->sertipikat->nomor_sertipikat }}' data-lampiran-preview data-src='{{ $buktiUrl }}'>
                    </div>
                @endif
            </div>
            <div class='modal-footer'>
                <a href='{{ $buktiUrl }}' target='_blank' rel='noopener' class='btn btn-outline-primary'>
                    <i class='ti ti-external-link me-1'></i>Buka di tab baru
                </a>
                <button type='button' class='btn btn-primary' data-bs-dismiss='modal'>Tutup</button>
            </div>
        </div>
    </div>
</div>
