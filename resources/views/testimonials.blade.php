@extends('layouts.app')

@section('title', 'Testimoni - soapboyzzzzzzz | Laundry Shoes')
@section('description', 'Testimoni pelanggan Soapboyzzzzzz - Laundry sepatu terpercaya di Bandung.')

@section('content')
    <main>
        <section class="container features" style="padding-top: 3rem;">
            <h2>Testimoni Pelanggan</h2>
            <p class="section-desc">
                Apa kata pelanggan kami tentang layanan Soapboyzzzzzz
            </p>
            <p class="section-desc" style="color: var(--primary); font-weight: 600; font-size: 0.9rem;">
                <i class="fas fa-server"></i> Data testimoni diambil dari Node.js API
            </p>

            <div class="features-grid" style="max-width: 1000px; margin: 0 auto;">
                @forelse($testimonials as $testimonial)
                    <div class="feature-card" style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="margin: 0;">{{ $testimonial['name'] }}</h3>
                            <div style="color: #ffc107;">
                                @for($i = 0; $i < $testimonial['rating']; $i++)
                                    ⭐
                                @endfor
                            </div>
                        </div>
                        <p style="font-style: italic; color: #666;">"{{ $testimonial['comment'] }}"</p>
                        <p style="font-size: 0.85rem; color: #999; margin-top: 1rem;">
                            {{ \Carbon\Carbon::parse($testimonial['date'])->format('d M Y') }}
                        </p>
                    </div>
                @empty
                    <!-- Fallback jika API tidak tersedia -->
                    <div class="feature-card" style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="margin: 0;">Rina Wijaya</h3>
                            <div style="color: #ffc107;">⭐⭐⭐⭐⭐</div>
                        </div>
                        <p style="font-style: italic; color: #666;">"Sepatu saya jadi kinclong lagi! Pelayanan cepat dan hasil
                            maksimal."</p>
                        <p style="font-size: 0.85rem; color: #999; margin-top: 1rem;">10 Des 2025</p>
                    </div>

                    <div class="feature-card" style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="margin: 0;">Budi Santoso</h3>
                            <div style="color: #ffc107;">⭐⭐⭐⭐⭐</div>
                        </div>
                        <p style="font-style: italic; color: #666;">"Deep clean-nya luar biasa, seperti baru lagi sepatu Nike
                            saya."</p>
                        <p style="font-size: 0.85rem; color: #999; margin-top: 1rem;">08 Des 2025</p>
                    </div>

                    <div class="feature-card" style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="margin: 0;">Dewi Lestari</h3>
                            <div style="color: #ffc107;">⭐⭐⭐⭐</div>
                        </div>
                        <p style="font-style: italic; color: #666;">"Harga terjangkau dengan kualitas premium. Recommended!"</p>
                        <p style="font-size: 0.85rem; color: #999; margin-top: 1rem;">05 Des 2025</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- CTA -->
        <section class="container" style="text-align: center; padding: 3rem 1rem;">
            <h2 style="color: var(--primary);">Ingin Bergabung dengan Pelanggan Puas Kami?</h2>
            <p class="section-desc">Order sekarang dan rasakan layanan terbaik kami!</p>
            <a href="{{ route('contact') }}" class="btn primary">Order Sekarang</a>
        </section>
    </main>
@endsection