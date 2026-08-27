@extends('layouts.app')

@section('title', 'Pengguna')

@section('actions')
    <div class='col-auto ms-auto'>
        <button class='btn btn-primary' type='button' data-bs-toggle='modal' data-bs-target='#create-user-modal'>
            <i class='ti ti-plus me-1'></i>
            Tambah Pengguna
        </button>
    </div>
@endsection

@section('content')
    <div class='card'>
        <div class='datatable-container'>
            <table id='users-table' class='table card-table table-vcenter text-nowrap'>
                <thead>
                <tr>
                    <th class='datatable-number-column'>No.</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th class='text-center'>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class='datatable-number-column'>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td><span class='badge bg-blue-lt'>{{ $user->username }}</span></td>
                        <td class='text-center'>
                            <div class='btn-list justify-content-center flex-nowrap'>
                                <button class='btn btn-sm btn-outline-primary' type='button' data-bs-toggle='modal' data-bs-target='#edit-user-{{ $user->id }}-modal'>
                                    <i class='ti ti-edit'></i>
                                    <span class='d-none d-sm-inline ms-1'>Edit</span>
                                </button>
                                <form action='{{ route('pengguna.destroy', $user) }}' method='post' onsubmit='return confirm(`Hapus pengguna ini?`)'>
                                    @csrf
                                    @method('DELETE')
                                    <button class='btn btn-sm btn-outline-danger' @disabled($user->is(auth()->user()))>
                                        <i class='ti ti-trash'></i>
                                        <span class='d-none d-sm-inline ms-1'>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('users._modal', ['formUser' => null, 'modalId' => 'create-user-modal'])

    @foreach ($users as $user)
        @include('users._modal', ['formUser' => $user, 'modalId' => 'edit-user-'.$user->id.'-modal'])
    @endforeach
@endsection
