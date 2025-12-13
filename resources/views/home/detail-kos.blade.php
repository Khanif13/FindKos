@extends('layouts.admin')

@section('title', $kos->nama_kos)

@section('container')

<div class="container py-5">

    <div class="row">

        {{-- FOTO UTAMA --}}
        <div class="col-md-6 mb-4">
            @if ($kos->foto_utama)
                <img src="{{ asset('storage/' . $kos->foto_utama) }}"
                     class="img-fluid rounded shadow-sm"
                     style="object-fit: cover; width: 100%; height: 350px;">
            @else
                <img src="https://via.placeholder.com/600x350"
                     class="img-fluid rounded shadow-sm">
            @endif
        </div>

        {{-- INFORMASI KOS --}}
        <div class="col-md-6">

            <h2 class="fw-bold">{{ $kos->nama_kos }}</h2>
            <p class="text-muted">{{ $kos->lokasi }}</p>

            <h4 class="text-primary mb-3">
                Rp {{ number_format($kos->harga, 0, ',', '.') }} / bulan
            </h4>

            <p><strong>Alamat Lengkap:</strong><br>{{ $kos->alamat_lengkap }}</p>
            <p><strong>Deskripsi:</strong><br>{{ $kos->deskripsi }}</p>
            <p><strong>Fasilitas:</strong><br>{{ $kos->fasilitas }}</p>
            <p><strong>Tipe Kos:</strong> {{ ucfirst($kos->tipe_kos) }}</p>
            <p><strong>Sisa Kamar:</strong> {{ $kos->sisa_kamar }}</p>

            <hr>

            {{-- Tombol Pesan --}}
            @if(auth()->check() && auth()->user()->role === 'user')
                <a href="{{ route('booking.form', $kos->id) }}"
                   class="btn btn-primary w-100">
                    Pesan Sekarang
                </a>
            @else
                <a href="{{ route('login', ['role' => 'user']) }}?redirect={{ url()->current() }}"
                   class="btn btn-primary w-100">
                    Login untuk Memesan
                </a>
            @endif

        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- === BAGIAN REVIEW (TAMBAHKAN MULAI DARI SINI) =========== --}}
    {{-- ========================================================= --}}

    <div class="mt-5">

        <h3 class="mb-3">Review & Rating</h3>

        {{-- FORM REVIEW UNTUK USER --}}
        @if(auth()->check() && auth()->user()->role === 'user')
            <form action="{{ route('review.store', $kos->id) }}" method="POST" class="border p-3 rounded mb-4">
                @csrf

                <div class="mb-3">
                    <label for="rating" class="form-label">Rating (1–5)</label>
                    <select name="rating" class="form-select" required>
                        <option value="">Pilih Rating</option>
                        <option value="1">1 - Buruk</option>
                        <option value="2">2 - Kurang</option>
                        <option value="3">3 - Cukup</option>
                        <option value="4">4 - Bagus</option>
                        <option value="5">5 - Sangat Bagus</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="komentar" class="form-label">Komentar</label>
                    <textarea name="komentar" class="form-control" rows="3"></textarea>
                </div>

                <button class="btn btn-success w-100">Kirim Review</button>
            </form>
        @else
            <p class="text-muted">
                <a href="{{ route('login', ['role' => 'user']) }}">Login</a> untuk memberi ulasan.
            </p>
        @endif


        {{-- LIST ULASAN --}}
        <h4 class="mt-4 mb-3">Ulasan Pengguna</h4>

        @forelse ($kos->reviews as $rev)
            <div class="border rounded p-3 mb-2">
                <strong>{{ $rev->user->name }}</strong>
                <span class="text-warning">({{ $rev->rating }}/5)</span>
                <p class="mb-0">{{ $rev->komentar }}</p>
            </div>
        @empty
            <p class="text-muted">Belum ada ulasan.</p>
        @endforelse

    </div>

    {{-- ========================================================= --}}
    {{-- === BAGIAN REVIEW (SAMPAI SINI SAJA) ===================== --}}
    {{-- ========================================================= --}}

</div>

@endsection
