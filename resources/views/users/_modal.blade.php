@php
    $isEdit = $formUser !== null;
    $formContext = $isEdit ? 'edit' : 'create';
    $isFailedModal = old('form_context') === $formContext
        && (! $isEdit || (int) old('user_id') === $formUser->id);
    $formAction = $isEdit ? route('pengguna.update', $formUser) : route('pengguna.store');
@endphp

<div
    class='modal modal-blur fade'
    id='{{ $modalId }}'
    tabindex='-1'
    aria-labelledby='{{ $modalId }}-label'
    aria-hidden='true'
    @if ($isFailedModal) data-auto-open-modal @endif
>
    <div class='modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable'>
        <form class='modal-content' action='{{ $formAction }}' method='post' data-loading>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <input type='hidden' name='form_context' value='{{ $formContext }}'>
            @if ($isEdit)
                <input type='hidden' name='user_id' value='{{ $formUser->id }}'>
            @endif

            <div class='modal-header'>
                <h2 class='modal-title' id='{{ $modalId }}-label'>
                    <i class='ti ti-{{ $isEdit ? 'user-edit' : 'user-plus' }} me-2 text-primary'></i>
                    {{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' }}
                </h2>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Tutup'></button>
            </div>

            <div class='modal-body'>
                <div class='row g-3'>
                    <div class='col-md-6'>
                        <label class='form-label required'>Nama</label>
                        <input
                            name='name'
                            value='{{ $isFailedModal ? old('name') : ($formUser?->name ?? '') }}'
                            class='form-control {{ $isFailedModal && $errors->has('name') ? 'is-invalid' : '' }}'
                            autocomplete='name'
                            required
                        >
                        @if ($isFailedModal && $errors->has('name'))
                            <div class='invalid-feedback'>{{ $errors->first('name') }}</div>
                        @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label required'>Username</label>
                        <input
                            name='username'
                            value='{{ $isFailedModal ? old('username') : ($formUser?->username ?? '') }}'
                            class='form-control {{ $isFailedModal && $errors->has('username') ? 'is-invalid' : '' }}'
                            autocomplete='username'
                            required
                        >
                        @if ($isFailedModal && $errors->has('username'))
                            <div class='invalid-feedback'>{{ $errors->first('username') }}</div>
                        @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label {{ $isEdit ? '' : 'required' }}'>Password</label>
                        <input
                            type='password'
                            name='password'
                            class='form-control {{ $isFailedModal && $errors->has('password') ? 'is-invalid' : '' }}'
                            autocomplete='new-password'
                            @if (! $isEdit) required @endif
                        >
                        @if ($isEdit)
                            <small class='form-hint'>Kosongkan jika tidak ingin mengubah password.</small>
                        @endif
                        @if ($isFailedModal && $errors->has('password'))
                            <div class='invalid-feedback'>{{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label {{ $isEdit ? '' : 'required' }}'>Konfirmasi Password</label>
                        <input type='password' name='password_confirmation' class='form-control' autocomplete='new-password' @if (! $isEdit) required @endif>
                    </div>
                </div>
            </div>

            <div class='modal-footer'>
                <button type='button' class='btn btn-link link-secondary' data-bs-dismiss='modal'>Batal</button>
                <button type='submit' class='btn btn-primary ms-auto'>
                    <span class='spinner-border spinner-border-sm me-2 d-none'></span>
                    <i class='ti ti-device-floppy me-1'></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
