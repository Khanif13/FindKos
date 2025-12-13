@extends('layouts.admin')

@section('title', 'Upload Bukti Pembayaran')

@section('container')
<div class="container py-4">

    <h3 class="mb-4">Upload Bukti Pembayaran</h3>

    <div class="card">
        <div class="card-body">

            <p><strong>Kode Booking:</strong> {{ $booking->kode_booking }}</p>
            <p><strong>Kos:</strong> {{ $booking->kos->nama_kos }}</p>
            <p><strong>Total Harga:</strong> Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>

            <form action="{{ route('booking.upload.store', $booking->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Upload Bukti Pembayaran</label>
                    <input type="file" name="bukti" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Kirim Bukti</button>
            </form>

        </div>
    </div>

</div>
@endsection
