@extends('layouts.admin')

@section('title', 'Edit Kost')

@section('container')
<h3>Edit Kost</h3>

<form action="{{ route('owner.kost.update', $kost) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('owner.kost.form', ['kost' => $kost])

    <button class="btn btn-success">Update</button>
</form>
@endsection
