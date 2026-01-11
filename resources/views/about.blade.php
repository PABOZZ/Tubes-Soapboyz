@extends('layouts.app')

@section('title', 'Tentang Kami - soapboyzzzzzzz | Laundry Shoes')
@section('description', 'Tentang Soapboyzzzzzz - Laundry sepatu profesional di Bandung sejak 2025.')

@section('content')
    <main>
        <section class="container about">
            <div class="about-content">
                <div class="about-text">
                    <h2>Tentang Kami – Soapboyzzzzzzz</h2>
                    <p>
                        soapboyzzzzzzz berdiri sejak <strong>2025</strong> di Bandung sebagai laundry sepatu profesional.
                        Kami berkomitmen memberikan layanan pembersihan sepatu terbaik dengan bahan yang aman,
                        teknik manual yang teliti, dan hasil maksimal agar setiap sepatu pelanggan kembali seperti baru.
                    </p>

                    <div class="vision-mission">
                        <h3>Visi</h3>
                        <p>Menjadi laundry sepatu terpercaya di Indonesia.</p>

                        <h3>Misi</h3>
                        <ul>
                            <li>Memberikan layanan cepat, aman, dan berkualitas tinggi untuk semua pelanggan.</li>
                            <li>Mengutamakan kepuasan dan kepercayaan pelanggan melalui hasil yang konsisten.</li>
                            <li>Menggunakan bahan ramah lingkungan untuk menjaga kualitas bahan sepatu.</li>
                        </ul>
                    </div>

                    <div class="team-info"
                        style="margin-top: 2rem; padding: 1.5rem; background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <h3 style="color: var(--primary); margin-bottom: 1rem;">Tim Pengembang</h3>
                        <p><strong>Nama:</strong> Dzaky Mushaddaq</p>
                        <p><strong>Mata Kuliah:</strong> Perancangan dan Pemrograman Web</p>
                        <p><strong>Teknologi:</strong> Laravel (PHP) + Node.js Express API</p>
                    </div>
                </div>

                <div class="about-image">
                    <img src="{{ asset('assets/img/about.jpg') }}" alt="Tentang Soapboyz">
                </div>
            </div>
        </section>

        <!-- Statistik Section -->
        <section class="container features" style="text-align: center;">
            <h2>Pencapaian Kami</h2>
            <div class="features-grid" style="max-width: 800px; margin: 0 auto;">
                <div class="feature-card">
                    <div class="icon" style="font-size: 2rem; background: none;">
                        👟
                    </div>
                    <h3>500+</h3>
                    <p>Sepatu Dicuci</p>
                </div>
                <div class="feature-card">
                    <div class="icon" style="font-size: 2rem; background: none;">
                        😊
                    </div>
                    <h3>300+</h3>
                    <p>Pelanggan Puas</p>
                </div>
                <div class="feature-card">
                    <div class="icon" style="font-size: 2rem; background: none;">
                        ⭐
                    </div>
                    <h3>4.9</h3>
                    <p>Rating Google</p>
                </div>
                <div class="feature-card">
                    <div class="icon" style="font-size: 2rem; background: none;">
                        🏆
                    </div>
                    <h3>1</h3>
                    <p>Tahun Pengalaman</p>
                </div>
            </div>
        </section>
    </main>
@endsection