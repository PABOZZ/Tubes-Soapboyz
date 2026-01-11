@extends('layouts.app')

@section('title', 'Layanan Kami - soapboyzzzzzzz | Laundry Shoes')
@section('description', 'Daftar layanan laundry sepatu Soapboyzzzzzz - Fast Clean, Deep Clean, Unyellowing, Repaint, dan lainnya.')

@section('content')
    <main>
        <section class="container service-cards">
            <h2>Layanan Kami</h2>
            <p class="section-desc">
                Kami menyediakan berbagai layanan perawatan sepatu, sandal, dan tas dengan hasil maksimal
                dan harga terjangkau.
            </p>
            <p class="section-desc" style="color: var(--primary); font-weight: 600; font-size: 0.9rem;">
                <i class="fas fa-server"></i> Data layanan diambil dari Node.js API
            </p>

            <div class="service-grid">
                @forelse($services as $service)
                    <div class="service-card">
                        <div class="icon">
                            <img src="{{ asset('assets/img/' . $service['image']) }}" alt="{{ $service['name'] }}">
                        </div>
                        <h3>{{ $service['name'] }}</h3>
                        <p>{{ $service['description'] }}</p>
                        <div class="info">
                            <span class="estimasi">⏱️ {{ $service['duration'] }}</span>
                            <span class="harga">{{ $service['priceFormatted'] }}</span>
                        </div>
                    </div>
                @empty
                    <!-- Fallback jika API tidak tersedia -->
                    <div class="service-card">
                        <div class="icon">
                            <img src="{{ asset('assets/img/CleanShoes.jpeg') }}" alt="Fast Clean">
                        </div>
                        <h3>Fast Clean</h3>
                        <p>Cuci bagian luar sepatu (upper & midsole).</p>
                        <div class="info">
                            <span class="estimasi">⏱️ 1 Hari</span>
                            <span class="harga">Rp 35.000</span>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="icon">
                            <img src="{{ asset('assets/img/DeepClean.jpeg') }}" alt="Deep Clean">
                        </div>
                        <h3>Deep Clean</h3>
                        <p>Cuci menyeluruh (insole, outsole, tali).</p>
                        <div class="info">
                            <span class="estimasi">⏱️ 2 - 3 Hari</span>
                            <span class="harga">Rp 50.000</span>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="icon">
                            <img src="{{ asset('assets/img/Unyellowing.jpg') }}" alt="Unyellowing Treatment">
                        </div>
                        <h3>Unyellowing Treatment</h3>
                        <p>Mengembalikan warna putih midsole agar tampak segar kembali.</p>
                        <div class="info">
                            <span class="estimasi">⏱️ 3 Hari</span>
                            <span class="harga">Rp 70.000</span>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="icon">
                            <img src="{{ asset('assets/img/Repaint.jpg') }}" alt="Repaint Sepatu">
                        </div>
                        <h3>Repaint Sepatu</h3>
                        <p>Pewarnaan ulang bagian upper atau midsole agar tampak seperti baru.</p>
                        <div class="info">
                            <span class="estimasi">⏱️ 3 - 5 Hari</span>
                            <span class="harga">Mulai Rp 100.000</span>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="icon">
                            <img src="{{ asset('assets/img/Bag.jpg') }}" alt="Laundry Sandal / Tas">
                        </div>
                        <h3>Laundry Sandal / Tas</h3>
                        <p>Perawatan khusus untuk sandal dan tas agar tetap bersih dan awet.</p>
                        <div class="info">
                            <span class="estimasi">⏱️ 2 Hari</span>
                            <span class="harga">Rp 40.000</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- CTA -->
        <section class="container" style="text-align: center; padding: 3rem 1rem;">
            <h2 style="color: var(--primary);">Tertarik dengan Layanan Kami?</h2>
            <p class="section-desc">Hubungi kami sekarang untuk konsultasi gratis!</p>
            <a href="{{ route('contact') }}" class="btn primary">Hubungi Kami</a>
        </section>
    </main>
@endsection