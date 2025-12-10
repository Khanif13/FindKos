@extends('layouts.admin')

@section('title', 'Booking Kos')

@section('container')

<div class="container py-5">
    <h3>Booking: {{ $kos->nama_kos }}</h3>

    <div class="card p-4 mt-3">

        <form action="{{ route('booking.store', $kos->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Durasi Sewa</label>
                <select name="durasi_sewa" class="form-select" required>
                    <option value="bulanan">Bulanan</option>
                    <option value="tahunan">Tahunan</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Total Harga</label>
                <input type="text" class="form-control" value="Rp {{ number_format($kos->harga) }}" disabled>
            </div>

            <button class="btn btn-primary w-100">Konfirmasi Booking</button>

        </form>

    </div>

</div>

@endsection
