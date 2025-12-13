@extends('layouts.admin')

@section('title', 'Pesanan Masuk')

@section('container')

<h3 class="mb-4">Pesanan Masuk</h3>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Penyewa</th>
            <th>Kost</th>
            <th>Tanggal Masuk</th>
            <th>Durasi</th>
            <th>Total Harga</th>
            <th>Bukti</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($bookings as $b)
        <tr>
            <td>{{ $b->kode_booking }}</td>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->kos->nama_kos }}</td>
            <td>{{ $b->tanggal_masuk }}</td>
            <td>{{ $b->durasi_sewa }}</td>
            <td>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>

            <td>
                @if ($b->bukti_pembayaran)
                    <a href="{{ asset('storage/' . $b->bukti_pembayaran) }}"
                       target="_blank"
                       class="btn btn-sm btn-info">Lihat</a>
                @else
                    <span class="text-danger">Belum Upload</span>
                @endif
            </td>

            <td>
                @if ($b->status === 'menunggu_konfirmasi')
                    <span class="badge bg-warning">Menunggu Konfirmasi</span>
                @elseif ($b->status === 'lunas')
                    <span class="badge bg-success">Lunas</span>
                @else
                    <span class="badge bg-danger">Dibatalkan</span>
                @endif
            </td>

            <td>
                @if ($b->status === 'menunggu_konfirmasi' && $b->bukti_pembayaran)
                    <form action="{{ route('owner.bookings.approve', $b->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-success btn-sm">Approve</button>
                    </form>

                    <form action="{{ route('owner.bookings.reject', $b->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger btn-sm">Tolak</button>
                    </form>
                @else
                    <span>-</span>
                @endif
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

@endsection
