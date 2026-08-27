@extends('layouts.app')
@section('title','Tambah Pengguna')
@section('content')<div class="row justify-content-center"><div class="col-12 col-xl-9"><form class="card" action="{{ route('pengguna.store') }}" method="post" data-loading>@include('users._form')</form></div></div>@endsection
