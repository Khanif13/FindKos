@extends('layouts.admin')

@section('title', 'Pesanan Saya')

@section('container')

<div class="container py-4">

    <h3 class="mb-4">Pesanan Saya</h3>

    @if ($bookings->isEmpty())
        <div class="alert alert-info">
            Anda belum memiliki pesanan.
        </div>
    @else

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Nama Kos</th>
                        <th>Tanggal Masuk</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->kode_booking }}</td>
                            <td>{{ $booking->kos->nama_kos }}</td>
                            <td>{{ $booking->tanggal_masuk }}</td>
                            <td>{{ $booking->durasi_sewa }}</td>
                            <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>

                            <td>
                                @if ($booking->status == 'menunggu_konfirmasi')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif ($booking->status == 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                @if ($booking->bukti_pembayaran == null)
                                    <a href="{{ route('booking.upload.form', $booking->id) }}"
                                    class="btn btn-warning btn-sm">
                                    Upload Bukti
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $booking->bukti_pembayaran) }}"
                                    target="_blank"
                                    class="btn btn-success btn-sm">
                                    Lihat Bukti
                                    </a>
                                @endif

                                <a href="{{ route('detail.kos', $booking->kos->id) }}"
                                class="btn btn-primary btn-sm mt-1">
                                Detail Kos
                                </a>
                            </td>


                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
