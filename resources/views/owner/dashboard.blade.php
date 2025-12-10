@extends('layouts.admin')

@section('title', 'Dashboard Pemilik Kost')

@section('container')

    <nav class="navbar navbar-light bg-white shadow-sm rounded px-3 mb-4">
        <span class="navbar-brand mb-0 h5">Dashboard Pemilik Kost</span>
        <span class="text-secondary">Selamat datang, {{ auth()->user()->name }}</span>
    </nav>

    <div class="row g-3">

        Total Kost
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-secondary">Total Kost</h6>
                    <h3 class="fw-bold">
                        {{ \App\Models\Kos::where('user_id', auth()->id())->count() }}
                    </h3>
                    <i class="bi bi-houses-fill text-primary fs-3"></i>
                </div>
            </div>
        </div>

        Total Kamar Tersedia
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-secondary">Total Kamar Tersedia</h6>
                    <h3 class="fw-bold">
                        {{ \App\Models\Kos::where('user_id', auth()->id())->sum('sisa_kamar') }}
                    </h3>
                    <i class="bi bi-door-open-fill text-success fs-3"></i>
                </div>
            </div>
        </div>

        {{-- CARD: Pesanan Masuk
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-secondary">Pesanan Masuk</h6>
                    <h3 class="fw-bold"> --}}
                        {{-- Jika ada tabel pesanan, ganti kode berikut --}}
                        {{-- {{ \App\Models\Order::where('owner_id', auth()->id())->where('status', 'pending')->count() ?? 0 }}
                    </h3>
                    <i class="bi bi-receipt-cutoff text-warning fs-3"></i>
                </div>
            </div>
        </div> --}}

        {{-- CARD: Ulasan --}}
        {{-- <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-secondary">Ulasan Baru</h6>
                    <h3 class="fw-bold">
                        {{-- Sesuaikan dengan table review jika ada --}}
                        {{-- {{ \App\Models\Review::where('owner_id', auth()->id())->count() ?? 0 }} --}}
                    {{-- </h3>
                    <i class="bi bi-star-fill text-info fs-3"></i>
                </div>
            </div>
        </div> --}}

    </div>

    {{-- SECTION: LIST Kost --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Kost Anda</h5>
        </div>
        <div class="card-body">

            @php
                $kostList = \App\Models\Kos::where('user_id', auth()->id())->get();
            @endphp

            @if($kostList->count() == 0)
                <p class="text-muted">Anda belum menambahkan kost.</p>
            @else
                <div class="row g-3">

                    @foreach($kostList as $kost)
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                @if($kost->foto_utama)
                                    <img src="{{ asset('storage/' . $kost->foto_utama) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex justify-content-center align-items-center" style="height: 180px;">
                                        <span class="text-muted">Tidak ada foto</span>
                                    </div>
                                @endif

                                <div class="card-body">
                                    <h5 class="card-title">{{ $kost->nama_kos }}</h5>
                                    <p class="card-text text-muted">{{ $kost->lokasi }}</p>

                                    <a href="{{ route('owner.kost.edit', $kost->id) }}" class="btn btn-primary btn-sm">
                                        Edit
                                    </a>
                                    <a href="{{ route('owner.kost.show', $kost->id) }}" class="btn btn-secondary btn-sm">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif

        </div>
    </div>

@endsection
