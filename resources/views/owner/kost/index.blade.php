@extends('layouts.admin')

@section('title', 'Kost Saya')

@section('container')
<h3 class="mb-3">Kost Saya</h3>

<a href="{{ route('owner.kost.create') }}" class="btn btn-primary mb-3">Tambah Kost</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Kost</th>
            <th>Lokasi</th>
            <th>Harga</th>
            <th>Status</th>
            <th width="160px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kosts as $kost)
        <tr>
            <td>{{ $kost->nama_kos }}</td>
            <td>{{ $kost->lokasi }}</td>
            <td>Rp {{ number_format($kost->harga, 0, ',', '.') }}</td>
            <td>{{ ucfirst($kost->status) }}</td>
            <td>
                <a href="{{ route('owner.kost.edit', $kost->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('owner.kost.destroy', $kost->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus kost?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
