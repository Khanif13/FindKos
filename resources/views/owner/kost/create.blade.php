@extends('layouts.admin')

@section('title', 'Tambah Kost')

@section('container')
<h3>Tambah Kost</h3>

<form action="{{ route('owner.kost.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('owner.kost.form')

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
