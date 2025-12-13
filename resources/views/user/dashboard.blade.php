@extends('layouts.admin')

@section('title', 'Dashboard Penyewa')

@section('container')

    <nav class="navbar navbar-light bg-white shadow-sm rounded px-3 mb-4">
        <span class="navbar-brand mb-0 h5">Dashboard Penyewa</span>
        <span class="text-secondary">Selamat datang, {{ auth()->user()->name }}!</span>
    </nav>

    <div class="row g-3">

        {{-- KOST FAVORIT --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title">Kost Favorit</h6>
                    <h3>{{ $totalFavorit ?? 0 }}</h3>
                    <a href="/favorit" class="text-primary small">Lihat selengkapnya</a>
                </div>
            </div>
        </div>

        {{-- PESANAN SAYA --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title">Pesanan Kost</h6>
                    <h3>{{ $totalPesanan ?? 0 }}</h3>
                    <a href="/pesanan-saya" class="text-primary small">Lihat pesanan</a>
                </div>
            </div>
        </div>

        {{-- STATUS PESANAN TERBARU --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title">Status Pesanan Terbaru</h6>
                    <h3>{{ $statusPesanan ?? 'Tidak ada' }}</h3>
                    <a href="/pesanan-saya" class="text-primary small">Detail pesanan</a>
                </div>
            </div>
        </div>
    </div>

    {{-- REKOMENDASI KOST (OPSIONAL) --}}
    <div class="mt-4">
        <h5>Rekomendasi Kost untuk Anda</h5>
        <div class="row">
           @forelse ($rekomendasi ?? [] as $kos)
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 mb-3">
                        <img src="{{ asset('storage/' . $kos->foto_utama) }}" class="card-img-top" alt="Foto Kost">
                        <div class="card-body">
                            <h6 class="card-title">{{ $kos->nama_kos }}</h6>
                            <p class="text-muted small">{{ $kos->lokasi }}</p>
                            <span class="fw-bold">Rp {{ number_format($kos->harga) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada rekomendasi tersedia.</p>
            @endforelse

        </div>
    </div>

@endsection
