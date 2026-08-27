@php
    $isEdit = $formRiwayat !== null;
    $formContext = $isEdit ? 'riwayat-edit' : 'riwayat-create';
    $isFailedModal = old('form_context') === $formContext
        && (! $isEdit || (int) old('riwayat_id') === $formRiwayat->id);
    $formAction = $isEdit ? route('riwayat.update', $formRiwayat) : route('riwayat.store');
    $fieldValue = fn (string $field, mixed $default = ''): mixed => $isFailedModal ? old($field) : $default;
    $sertipikatId = (int) $fieldValue('sertipikat_id', $formRiwayat?->sertipikat_id);
@endphp

<div class='modal modal-blur fade' id='{{ $modalId }}' tabindex='-1' aria-labelledby='{{ $modalId }}-label' aria-hidden='true' @if ($isFailedModal) data-auto-open-modal @endif>
    <div class='modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable'>
        <form class='modal-content' action='{{ $formAction }}' method='post' enctype='multipart/form-data' data-loading>
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <input type='hidden' name='form_context' value='{{ $formContext }}'>
            @if ($isEdit) <input type='hidden' name='riwayat_id' value='{{ $formRiwayat->id }}'> @endif

            <div class='modal-header'>
                <h2 class='modal-title' id='{{ $modalId }}-label'>
                    <i class='ti ti-history me-2 text-primary'></i>
                    {{ $isEdit ? 'Edit Riwayat' : 'Tambah Riwayat' }}
                </h2>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Tutup'></button>
            </div>

            <div class='modal-body'>
                <div class='row g-3'>
                    <div class='col-12'>
                        <label class='form-label required'>Data Sertipikat</label>
                        <select name='sertipikat_id' class='form-select {{ $isFailedModal && $errors->has('sertipikat_id') ? 'is-invalid' : '' }}' required>
                            <option value=''>Pilih data sertipikat</option>
                            @foreach ($sertipikats as $sertipikat)
                                <option value='{{ $sertipikat->id }}' @selected($sertipikatId === $sertipikat->id)>{{ $sertipikat->nomor_sertipikat }} — {{ $sertipikat->atas_nama }}</option>
                            @endforeach
                        </select>
                        @if ($isFailedModal && $errors->has('sertipikat_id')) <div class='invalid-feedback'>{{ $errors->first('sertipikat_id') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Nama yang Menyerahkan</label>
                        <input name='nama_menyerahkan' value='{{ $fieldValue('nama_menyerahkan', $formRiwayat?->nama_menyerahkan) }}' class='form-control {{ $isFailedModal && $errors->has('nama_menyerahkan') ? 'is-invalid' : '' }}' maxlength='255' required>
                        @if ($isFailedModal && $errors->has('nama_menyerahkan')) <div class='invalid-feedback'>{{ $errors->first('nama_menyerahkan') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Nama yang Menerima</label>
                        <input name='nama_menerima' value='{{ $fieldValue('nama_menerima', $formRiwayat?->nama_menerima) }}' class='form-control {{ $isFailedModal && $errors->has('nama_menerima') ? 'is-invalid' : '' }}' maxlength='255' required>
                        @if ($isFailedModal && $errors->has('nama_menerima')) <div class='invalid-feedback'>{{ $errors->first('nama_menerima') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Tanggal</label>
                        <input type='date' name='tanggal' value='{{ $fieldValue('tanggal', $formRiwayat?->tanggal?->format('Y-m-d')) }}' class='form-control {{ $isFailedModal && $errors->has('tanggal') ? 'is-invalid' : '' }}' required>
                        @if ($isFailedModal && $errors->has('tanggal')) <div class='invalid-feedback'>{{ $errors->first('tanggal') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>Upload Bukti</label>
                        <input type='file' name='bukti' class='form-control {{ $isFailedModal && $errors->has('bukti') ? 'is-invalid' : '' }}' accept='.pdf,.jpg,.jpeg,.png'>
                        <small class='form-hint'>PDF, JPG, JPEG, atau PNG. Maksimal 10 MB.</small>
                        @if ($isEdit && $formRiwayat->bukti_path)
                            <small class='form-hint text-success'><i class='ti ti-file-check me-1'></i>Bukti saat ini sudah tersimpan. Kosongkan jika tidak ingin mengganti.</small>
                        @endif
                        @if ($isFailedModal && $errors->has('bukti')) <div class='invalid-feedback'>{{ $errors->first('bukti') }}</div> @endif
                    </div>

                    <div class='col-12'>
                        <label class='form-label required'>Keperluan</label>
                        <textarea name='keperluan' rows='4' class='form-control {{ $isFailedModal && $errors->has('keperluan') ? 'is-invalid' : '' }}' maxlength='5000' required>{{ $fieldValue('keperluan', $formRiwayat?->keperluan) }}</textarea>
                        @if ($isFailedModal && $errors->has('keperluan')) <div class='invalid-feedback'>{{ $errors->first('keperluan') }}</div> @endif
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
