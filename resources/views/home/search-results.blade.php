@extends('layouts.admin')

@section('title', 'Hasil Pencarian Kos')

@section('container')
<div class="container py-4">

    <h3 class="mb-4">Hasil Pencarian Kos</h3>

    @if ($results->isEmpty())
        <div class="alert alert-warning">
            Tidak ada kos ditemukan berdasarkan filter pencarian Anda.
        </div>
    @else
        <div class="row g-4">
            @foreach ($results as $kos)
                <div class="col-md-4">
                    <div class="card shadow-sm">

                        @if ($kos->foto_utama)
                            <img src="{{ asset('storage/' . $kos->foto_utama) }}"
                                 class="card-img-top" height="180" style="object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x180"
                                 class="card-img-top">
                        @endif

                        <div class="card-body">
                            <h5>{{ $kos->nama_kos }}</h5>
                            <p class="text-muted">{{ $kos->lokasi }}</p>
                            <p>Rp {{ number_format($kos->harga, 0, ',', '.') }} / bulan</p>

                            <a href="{{ route('detail.kos', $kos->id) }}" class="btn btn-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
