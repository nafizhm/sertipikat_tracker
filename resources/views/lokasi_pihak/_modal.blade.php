@php
    $isEdit = $formLokasiPihak !== null;
    $formContext = $isEdit ? 'lokasi-pihak-edit' : 'lokasi-pihak-create';
    $isFailedModal = old('form_context') === $formContext
        && (! $isEdit || (int) old('lokasi_pihak_id') === $formLokasiPihak->id);
    $formAction = $isEdit ? route('lokasi-pihak.update', $formLokasiPihak) : route('lokasi-pihak.store');
    $fieldValue = fn (string $field, mixed $default = ''): mixed => $isFailedModal ? old($field) : $default;
@endphp

<div class='modal modal-blur fade' id='{{ $modalId }}' tabindex='-1' aria-labelledby='{{ $modalId }}-label' aria-hidden='true' @if ($isFailedModal) data-auto-open-modal @endif>
    <div class='modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable'>
        <form class='modal-content' action='{{ $formAction }}' method='post' data-loading>
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <input type='hidden' name='form_context' value='{{ $formContext }}'>
            @if ($isEdit) <input type='hidden' name='lokasi_pihak_id' value='{{ $formLokasiPihak->id }}'> @endif

            <div class='modal-header'>
                <h2 class='modal-title' id='{{ $modalId }}-label'>
                    <i class='ti ti-map-pin me-2 text-primary'></i>
                    {{ $isEdit ? 'Edit Lokasi / Pihak' : 'Tambah Lokasi / Pihak' }}
                </h2>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Tutup'></button>
            </div>

            <div class='modal-body'>
                <div class='row g-3'>
                    <div class='col-12'>
                        <label class='form-label required'>Lokasi / Pihak</label>
                        <input name='nama' value='{{ $fieldValue('nama', $formLokasiPihak?->nama) }}' class='form-control {{ $isFailedModal && $errors->has('nama') ? 'is-invalid' : '' }}' maxlength='255' required>
                        @if ($isFailedModal && $errors->has('nama')) <div class='invalid-feedback'>{{ $errors->first('nama') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>Nama PIC</label>
                        <input name='nama_pic' value='{{ $fieldValue('nama_pic', $formLokasiPihak?->nama_pic) }}' class='form-control {{ $isFailedModal && $errors->has('nama_pic') ? 'is-invalid' : '' }}' maxlength='255'>
                        @if ($isFailedModal && $errors->has('nama_pic')) <div class='invalid-feedback'>{{ $errors->first('nama_pic') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>No. Telp</label>
                        <input type='tel' name='no_telp' value='{{ $fieldValue('no_telp', $formLokasiPihak?->no_telp) }}' class='form-control {{ $isFailedModal && $errors->has('no_telp') ? 'is-invalid' : '' }}' maxlength='30' placeholder='Contoh: +62 812-3456-7890'>
                        @if ($isFailedModal && $errors->has('no_telp')) <div class='invalid-feedback'>{{ $errors->first('no_telp') }}</div> @endif
                    </div>

                    <div class='col-12'>
                        <label class='form-label'>Keterangan</label>
                        <textarea name='keterangan' rows='4' class='form-control {{ $isFailedModal && $errors->has('keterangan') ? 'is-invalid' : '' }}' maxlength='5000'>{{ $fieldValue('keterangan', $formLokasiPihak?->keterangan) }}</textarea>
                        @if ($isFailedModal && $errors->has('keterangan')) <div class='invalid-feedback'>{{ $errors->first('keterangan') }}</div> @endif
                    </div>
                </div>
            </div>

            <div class='modal-footer'>
                <button type='button' class='btn btn-link link-secondary' data-bs-dismiss='modal'>Batal</button>
                <button type='submit' class='btn btn-primary ms-auto'>
                    <span class='spinner-border spinner-border-sm me-2 d-none'></span>
                    <i class='ti ti-device-floppy me-1'></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
