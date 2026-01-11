@extends('layouts.app')

@section('title', 'soapboyzzzzzzz - Laundry Shoes Profesional Bandung')
@section('description', 'Solusi laundry sepatu cepat, bersih, dan aman di Bandung. Cuci manual tanpa mesin untuk hasil maksimal.')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-text">
                <h1>"Solusi Laundry Sepatu Cepat, Bersih, dan Aman!"</h1>
                <p>"Kami melayani cuci sepatu segala jenis dengan teknik khusus agar sepatu Anda kembali kinclong seperti
                    baru"</p>
                <div class="hero-actions">
                    <a href="https://wa.me/87742622661?text=Halo%20saya%20ingin%20order
" class="btn primary" target="_blank">Order Now</a>
                    <a href="{{ route('services') }}" class="btn outline">Layanan Kami</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('assets/img/home.jpg') }}" alt="Soapboyz Laundry">
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section class="container features">
        <h2>Keunggulan Kami</h2>
        <div class="features-grid">
            @forelse($features as $feature)
                <div class="feature-card">
                    <div class="icon">
                        <img src="{{ asset('assets/img/' . $feature['icon']) }}" alt="{{ $feature['title'] }}">
                    </div>
                    <h3>{{ $feature['title'] }}</h3>
                    <p>{{ $feature['description'] }}</p>
                </div>
            @empty
                <!-- Fallback jika API tidak tersedia -->
                <div class="feature-card">
                    <div class="icon">
                        <img src="{{ asset('assets/img/Manual.png') }}" alt="Cuci Manual">
                    </div>
                    <h3>Cuci Manual Tanpa Mesin</h3>
                    <p>Semua sepatu dicuci manual agar aman untuk bahan premium dan tidak merusak bentuk.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">
                        <img src="{{ asset('assets/img/FastDelivery.png') }}" alt="Pengerjaan Cepat">
                    </div>
                    <h3>Pengerjaan Cepat (1–2 Hari)</h3>
                    <p>Proses cepat tanpa mengorbankan kualitas hasil cuci.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">
                        <img src="{{ asset('assets/img/PickupService.png') }}" alt="Antar Jemput">
                    </div>
                    <h3>Antar Jemput Area Sekitar</h3>
                    <p>Kami melayani pickup & delivery gratis di area sekitar laundry.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">
                        <img src="{{ asset('assets/img/Suede.png') }}" alt="Aman untuk Bahan Suede">
                    </div>
                    <h3>Aman untuk Bahan Suede & Kulit</h3>
                    <p>Bahan pembersih lembut dan perawatan khusus untuk sepatu berbahan sensitif.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Layanan Populer Section -->
    <section class="container features">
        <h2>Layanan Populer</h2>
        <div class="features-grid">
            @forelse($services as $service)
                <div class="feature-card">
                    <div class="">
                        <img src="{{ asset('assets/img/' . $service['image']) }}" alt="{{ $service['name'] }}">
                    </div>
                    <h3>{{ $service['name'] }}</h3>
                    <p>{{ $service['description'] }}</p>
                </div>
            @empty
                <!-- Fallback -->
                <div class="feature-card">
                    <div class="">
                        <img src="{{ asset('assets/img/DeepClean.jpeg') }}" alt="Deep Clean Sneakers">
                    </div>
                    <h3>Deep Clean Sneakers</h3>
                    <p>Pembersihan menyeluruh hingga ke sela-sela terdalam, membuat sepatu tampak seperti baru kembali.</p>
                </div>

                <div class="feature-card">
                    <div class="advantages">
                        <img src="{{ asset('assets/img/CleanShoes.jpeg') }}" alt="Fast Cleaning">
                    </div>
                    <h3>Fast Cleaning</h3>
                    <p>Layanan cepat untuk membersihkan bagian luar sepatu, cocok untuk kebutuhan mendesak.</p>
                </div>

                <div class="feature-card">
                    <div class="advantages">
                        <img src="{{ asset('assets/img/Unyellowing.jpg') }}" alt="Unyellowing Midsole">
                    </div>
                    <h3>Unyellowing Midsole</h3>
                    <p>Mengembalikan warna putih pada midsole yang menguning agar tampak segar dan bersih kembali.</p>
                </div>

                <div class="feature-card">
                    <div class="advantages">
                        <img src="{{ asset('assets/img/Repaint.jpg') }}" alt="Repaint & Recolor">
                    </div>
                    <h3>Repaint & Recolor</h3>
                    <p>Memberi warna baru atau memperbaiki warna pudar agar sepatu tampil keren dan seperti baru.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- CTA Section -->
    <section class="container features" style="text-align: center; padding-bottom: 4rem;">
        <h2>Siap Membersihkan Sepatu Anda?</h2>
        <p class="section-desc">Hubungi kami sekarang dan dapatkan layanan laundry sepatu terbaik di Bandung!</p>
        <div style="margin-top: 1.5rem;">
            <a href="{{ route('contact') }}" class="btn primary">Hubungi Kami</a>
            <a href="{{ route('services') }}" class="btn outline">Lihat Semua Layanan</a>
        </div>
    </section>
@endsection