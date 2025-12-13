@extends('layouts.app')

@section('container')
    <main class="main">

        <section id="travel-hero" class="travel-hero section dark-background">

            <div class="hero-background">
                <video autoplay="" muted="" loop="">
                    <source src="{{ asset('Tour/assets/img/travel/video-2.mp4') }}" type="video/mp4">
                </video>
                <div class="hero-overlay"></div>
            </div>

            <div class="container position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="hero-text" data-aos="fade-up" data-aos-delay="100">
                            <h1 class="hero-title">Temukan Kos Idamanmu Sekarang!</h1>
                            <p class="hero-subtitle">Ribuan pilihan kos nyaman, strategis, dan harga terbaik siap huni.</p>
                            
                            <div class="hero-buttons">
                                {{-- LOGIKA TOMBOL HERO --}}
                                @auth
                                    {{-- Jika Sudah Login --}}
                                    <a href="#featured-tours" class="btn btn-primary me-3">Jelajahi Kos</a>
                                @else
                                    {{-- Jika Belum Login (Guest) -> Arahkan ke Login --}}
                                    <a href="{{ route('login', ['role' => 'user']) }}" class="btn btn-primary me-3">Masuk Untuk Mencari</a>
                                @endauth

                                <a href="#" class="btn btn-outline">Sewakan Kos Anda</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="booking-form-wrapper" data-aos="fade-left" data-aos-delay="200">
                            <div class="booking-form">
                                <h3 class="form-title">Cari Kos</h3>
                                
                                <form action="{{ route('cari.kos') }}" method="GET">
                                    {{-- Lokasi / Area --}}
                                    <div class="form-group mb-3">
                                        <label for="destination">Lokasi / Kampus</label>
                                        <select name="destination" id="destination" class="form-select" required>
                                            <option value="">Pilih Area</option>
                                            @foreach ($lokasi as $item)
                                                <option value="{{ $item->lokasi }}">{{ ucwords(str_replace('_',' ', $item->lokasi)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Tanggal & Durasi --}}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="checkin">Tanggal Masuk</label>
                                                <input type="date" name="checkin" id="checkin" class="form-control" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="duration">Durasi Sewa</label>
                                                <select name="duration" id="duration" class="form-select">
                                                    <option value="bulanan">Bulanan</option>
                                                    <option value="tahunan">Tahunan</option>
                                                    <option value="harian">Harian</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Tipe Kos & Fasilitas --}}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="tipe_kos">Tipe Kos</label>
                                                <select name="tipe_kos" id="tipe_kos" class="form-select" required="">
                                                    <option value="campur">Campur</option>
                                                    <option value="putra">Putra</option>
                                                    <option value="putri">Putri</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="fasilitas">Fasilitas Utama</label>
                                                <select name="fasilitas" id="fasilitas" class="form-select">
                                                    <option value="">Semua</option>
                                                    <option value="ac">AC</option>
                                                    <option value="kmdalam">K. Mandi Dalam</option>
                                                    <option value="wifi">WiFi</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Rentang Harga --}}
                                    <div class="form-group mb-3">
                                        <label for="price_range">Rentang Harga</label>
                                        <select name="price_range" id="price_range" class="form-select" required="">
                                            <option value="">Semua Harga</option>
                                            <option value="under_500">Dibawah 500rb</option>
                                            <option value="500_1000">500rb - 1 Juta</option>
                                            <option value="above_1000">Diatas 1 Juta</option>
                                        </select>
                                    </div>

                                    {{-- LOGIKA TOMBOL FORM "TEMUKAN KOS" --}}
                                    @auth
                                        {{-- Jika Login: Tombol Submit Form --}}
                                        <button type="submit" class="btn btn-primary w-100">Temukan Kos</button>
                                    @else
                                        {{-- Jika Belum Login: Link ke Halaman Login --}}
                                        <a href="{{ route('login', ['role' => 'user']) }}" class="btn btn-primary w-100">
                                            Masuk untuk Mencari
                                        </a>
                                    @endauth
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <section id="why-us" class="why-us section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="why-choose-section">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 text-center mb-5" data-aos="fade-up" data-aos-delay="100">
                            <h3>Kenapa Cari di FindKos?</h3>
                            <p>Kami memastikan pengalaman pencarian tempat tinggal Anda menjadi mudah, aman, dan transparan.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="feature-card">
                                <div class="feature-icon"><i class="bi bi-clipboard-check"></i></div>
                                <h4>Data Terverifikasi</h4>
                                <p>Setiap kos yang terdaftar telah melalui proses verifikasi untuk memastikan keaslian data dan foto.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="250">
                            <div class="feature-card">
                                <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                                <h4>Transaksi Aman</h4>
                                <p>Pembayaran sewa kos lebih aman melalui sistem kami dengan bukti transaksi yang sah.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="feature-card">
                                <div class="feature-icon"><i class="bi bi-tag"></i></div>
                                <h4>Harga Transparan</h4>
                                <p>Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah harga yang Anda bayar.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="350">
                            <div class="feature-card">
                                <div class="feature-icon"><i class="bi bi-chat-dots"></i></div>
                                <h4>Chat Pemilik</h4>
                                <p>Hubungi pemilik kos secara langsung melalui fitur chat untuk negosiasi atau tanya jawab.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                            <div class="feature-card">
                                <div class="feature-icon"><i class="bi bi-geo-alt-fill"></i></div>
                                <h4>Lokasi Strategis</h4>
                                <p>Temukan kos yang dekat dengan kampus, kantor, atau pusat keramaian di kota Anda.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="450">
                            <div class="feature-card">
                                <div class="feature-icon"><i class="bi bi-star-fill"></i></div>
                                <h4>Ulasan Penghuni</h4>
                                <p>Baca ulasan jujur dari penghuni sebelumnya untuk memantapkan pilihan Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="featured-tours" class="featured-tours section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Rekomendasi Terbaik</h2>
                <div><span>Cek </span> <span class="description-title">Kos Terpopuler </span><span>berdasarkan rating & pesanan</span></div>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4">

                    {{-- LOOPING DATA DARI DATABASE (Variabel $rekomendasi dari Controller) --}}
                    @forelse($rekomendasi as $kos)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="tour-card h-100"> 
                            <div class="tour-image">
                                <img src="{{ $kos->foto_utama ? asset('storage/'.$kos->foto_utama) : 'https://placehold.co/600x400?text=No+Image' }}" 
                                     class="img-fluid w-100" 
                                     style="height: 250px; object-fit: cover;" 
                                     alt="{{ $kos->nama_kos }}">
                                
                                @php
                                    $badgeColor = match($kos->tipe_kos) {
                                        'putra' => '#0d6efd',   // Biru
                                        'putri' => '#d63384',   // Pink
                                        'campur' => '#198754',  // Hijau
                                        default => '#6c757d',
                                    };
                                @endphp
                                <div class="tour-badge" style="background-color: {{ $badgeColor }};">
                                    {{ strtoupper($kos->tipe_kos) }}
                                </div>
                                
                                <div class="tour-price">Rp {{ number_format($kos->harga, 0, ',', '.') }}</div>
                            </div>

                            <div class="tour-content">
                                <h4 class="text-truncate">{{ $kos->nama_kos }}</h4>
                                
                                <div class="tour-meta">
                                    <span class="duration"><i class="bi bi-geo-alt"></i> {{ Str::limit($kos->lokasi, 15) }}</span>
                                    <span class="group-size"><i class="bi bi-door-open"></i> Sisa {{ $kos->sisa_kamar }}</span>
                                </div>

                                <p class="small text-muted text-truncate">{{ Str::limit($kos->deskripsi, 80) }}</p>

                                <div class="tour-highlights">
                                    @foreach(array_slice(explode(',', $kos->fasilitas), 0, 3) as $fasilitas)
                                        <span>{{ trim(ucfirst($fasilitas)) }}</span>
                                    @endforeach
                                </div>

                                <div class="tour-action mt-3">
                                    {{-- LOGIKA TOMBOL BOOKING --}}
                                    @auth
                                        <a href="{{ route('booking.form', $kos->id) }}" class="btn-book">Ajukan Sewa</a>
                                    @else
                                        <a href="{{ route('login', ['role' => 'user']) }}" class="btn-book">Login Sewa</a>
                                    @endauth

                                    <div class="tour-rating">
                                        <i class="bi bi-star-fill text-warning"></i> 
                                        <span>{{ number_format($kos->avg_rating, 1) }} ({{ $kos->total_booking }})</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    {{-- TAMPILAN JIKA BELUM ADA DATA KOS --}}
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i> Belum ada data kos yang tersedia saat ini.
                        </div>
                    </div>
                    @endforelse

                </div>

                <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="500">
                    <a href="{{ route('cari.kos') }}" class="btn-view-all">Lihat Semua Kos</a>
                </div>

            </div>
        </section>

        </main>
@endsection