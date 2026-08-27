@extends('layouts.app')
@section('title','Edit Pengguna')
@section('content')<div class="row justify-content-center"><div class="col-12 col-xl-9"><form class="card" action="{{ route('pengguna.update',$user) }}" method="post" data-loading>@include('users._form')</form></div></div>@endsection
