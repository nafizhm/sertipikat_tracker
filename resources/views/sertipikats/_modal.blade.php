@php
    $isEdit = $formSertipikat !== null;
    $formContext = $isEdit ? 'sertipikat-edit' : 'sertipikat-create';
    $isFailedModal = old('form_context') === $formContext
        && (! $isEdit || (int) old('sertipikat_id') === $formSertipikat->id);
    $formAction = $isEdit ? route('data-sertipikat.update', $formSertipikat) : route('data-sertipikat.store');
    $fieldValue = fn (string $field, mixed $default = ''): mixed => $isFailedModal ? old($field) : $default;
    $jenisValue = (string) $fieldValue('jenis', $formSertipikat?->jenis);
@endphp

<div class='modal modal-blur fade' id='{{ $modalId }}' tabindex='-1' aria-labelledby='{{ $modalId }}-label' aria-hidden='true' @if ($isFailedModal) data-auto-open-modal @endif>
    <div class='modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable'>
        <form class='modal-content' action='{{ $formAction }}' method='post' enctype='multipart/form-data' data-loading>
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <input type='hidden' name='form_context' value='{{ $formContext }}'>
            @if ($isEdit) <input type='hidden' name='sertipikat_id' value='{{ $formSertipikat->id }}'> @endif

            <div class='modal-header'>
                <h2 class='modal-title' id='{{ $modalId }}-label'>
                    <i class='ti ti-{{ $isEdit ? 'certificate' : 'file-plus' }} me-2 text-primary'></i>
                    {{ $isEdit ? 'Edit Data Sertipikat' : 'Tambah Data Sertipikat' }}
                </h2>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Tutup'></button>
            </div>

            <div class='modal-body'>
                <div class='row g-3'>
                    <div class='col-md-6'>
                        <label class='form-label required'>Nomor Sertipikat</label>
                        <input name='nomor_sertipikat' value='{{ $fieldValue('nomor_sertipikat', $formSertipikat?->nomor_sertipikat) }}' class='form-control {{ $isFailedModal && $errors->has('nomor_sertipikat') ? 'is-invalid' : '' }}' required>
                        @if ($isFailedModal && $errors->has('nomor_sertipikat')) <div class='invalid-feedback'>{{ $errors->first('nomor_sertipikat') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Jenis</label>
                        <select name='jenis' class='form-select {{ $isFailedModal && $errors->has('jenis') ? 'is-invalid' : '' }}' required>
                            <option value=''>Pilih jenis sertipikat</option>
                            <option value='SHM' @selected($jenisValue === 'SHM')>SHM</option>
                            <option value='SHGB/HGB' @selected(in_array($jenisValue, ['SHGB/HGB', 'SHGB', 'HGB'], true))>SHGB/HGB</option>
                            <option value='SHP/HP' @selected(in_array($jenisValue, ['SHP/HP', 'SHP', 'HP'], true))>SHP/HP</option>
                            <option value='SHGU/HGU' @selected(in_array($jenisValue, ['SHGU/HGU', 'SHGU', 'HGU'], true))>SHGU/HGU</option>
                        </select>
                        @if ($isFailedModal && $errors->has('jenis')) <div class='invalid-feedback'>{{ $errors->first('jenis') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Atas Nama</label>
                        <input name='atas_nama' value='{{ $fieldValue('atas_nama', $formSertipikat?->atas_nama) }}' class='form-control {{ $isFailedModal && $errors->has('atas_nama') ? 'is-invalid' : '' }}' required>
                        @if ($isFailedModal && $errors->has('atas_nama')) <div class='invalid-feedback'>{{ $errors->first('atas_nama') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>Posisi Sertipikat</label>
                        <select name='lokasi_pihak_id' class='form-select {{ $isFailedModal && $errors->has('lokasi_pihak_id') ? 'is-invalid' : '' }}'>
                            <option value=''>Belum ditentukan</option>
                            @foreach ($lokasiPihaks as $lokasiPihak)
                                <option value='{{ $lokasiPihak->id }}' @selected((int) $fieldValue('lokasi_pihak_id', $formSertipikat?->lokasi_pihak_id) === $lokasiPihak->id)>{{ $lokasiPihak->nama }}</option>
                            @endforeach
                        </select>
                        @if ($isFailedModal && $errors->has('lokasi_pihak_id')) <div class='invalid-feedback'>{{ $errors->first('lokasi_pihak_id') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Luas</label>
                        <div class='input-group'>
                            <input type='number' name='luas' value='{{ $fieldValue('luas', $formSertipikat?->luas) }}' class='form-control {{ $isFailedModal && $errors->has('luas') ? 'is-invalid' : '' }}' min='0.01' step='0.01' required>
                            <span class='input-group-text'>m²</span>
                            @if ($isFailedModal && $errors->has('luas')) <div class='invalid-feedback'>{{ $errors->first('luas') }}</div> @endif
                        </div>
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>Nomor Kavling</label>
                        <input name='nomor_kavling' value='{{ $fieldValue('nomor_kavling', $formSertipikat?->nomor_kavling) }}' class='form-control {{ $isFailedModal && $errors->has('nomor_kavling') ? 'is-invalid' : '' }}'>
                        @if ($isFailedModal && $errors->has('nomor_kavling')) <div class='invalid-feedback'>{{ $errors->first('nomor_kavling') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>Cluster/Perumahan</label>
                        <input name='cluster_perumahan' value='{{ $fieldValue('cluster_perumahan', $formSertipikat?->cluster_perumahan) }}' class='form-control {{ $isFailedModal && $errors->has('cluster_perumahan') ? 'is-invalid' : '' }}'>
                        @if ($isFailedModal && $errors->has('cluster_perumahan')) <div class='invalid-feedback'>{{ $errors->first('cluster_perumahan') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Tanggal Terbit</label>
                        <input type='date' name='tanggal_terbit' value='{{ $fieldValue('tanggal_terbit', $formSertipikat?->tanggal_terbit?->format('Y-m-d')) }}' class='form-control {{ $isFailedModal && $errors->has('tanggal_terbit') ? 'is-invalid' : '' }}' required>
                        @if ($isFailedModal && $errors->has('tanggal_terbit')) <div class='invalid-feedback'>{{ $errors->first('tanggal_terbit') }}</div> @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label'>Lampiran Sertipikat</label>
                        <input type='file' name='scan_sertipikat' class='form-control {{ $isFailedModal && $errors->has('scan_sertipikat') ? 'is-invalid' : '' }}' accept='.pdf,.jpg,.jpeg,.png'>
                        <small class='form-hint'>PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.</small>
                        @if ($isEdit && $formSertipikat->scan_path)
                            <small class='form-hint text-success'><i class='ti ti-file-check me-1'></i>Lampiran saat ini sudah tersimpan. Kosongkan jika tidak ingin mengganti.</small>
                        @endif
                        @if ($isFailedModal && $errors->has('scan_sertipikat')) <div class='invalid-feedback'>{{ $errors->first('scan_sertipikat') }}</div> @endif
                    </div>

                    <div class='col-12'>
                        <label class='form-label'>Catatan</label>
                        <textarea name='catatan' rows='3' class='form-control {{ $isFailedModal && $errors->has('catatan') ? 'is-invalid' : '' }}'>{{ $fieldValue('catatan', $formSertipikat?->catatan) }}</textarea>
                        @if ($isFailedModal && $errors->has('catatan')) <div class='invalid-feedback'>{{ $errors->first('catatan') }}</div> @endif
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
