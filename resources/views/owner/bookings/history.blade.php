@extends('layouts.admin')

@section('title', 'Riwayat Penyewa')

@section('container')
<div class="container py-4">
    <h3 class="mb-4">Riwayat Penyewa</h3>

    @if ($bookings->isEmpty())
        <div class="alert alert-info">
            Belum ada riwayat penyewa.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Nama Penyewa</th>
                        <th>Nama Kos</th>
                        <th>Tanggal Masuk</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->kode_booking }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->kos->nama_kos }}</td>
                            <td>{{ $booking->tanggal_masuk }}</td>
                            <td>{{ $booking->durasi_sewa }}</td>
                            <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($booking->status === 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
