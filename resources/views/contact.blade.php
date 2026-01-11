@extends('layouts.app')

@section('title', 'Kontak - soapboyzzzzzzz | Laundry Shoes')
@section('description', 'Hubungi Soapboyzzzzzz untuk layanan laundry sepatu terbaik di Bandung.')

@section('content')
    <main class="container" style="padding-top:2rem">
        <section class="container contact">
            <h2>Hubungi Kami</h2>
            <p class="section-desc">
                Punya pertanyaan atau ingin melakukan order? Hubungi kami langsung melalui form di
                bawah ini atau WhatsApp untuk respon cepat.
            </p>
            <p class="section-desc" style="color: var(--primary); font-weight: 600; font-size: 0.9rem;">
                <i class="fas fa-server"></i> Form order dikirim ke Node.js API
            </p>

            <div class="contact-grid">

                <!-- Formulir Kontak -->
                <div class="contact-form">
                    <form action="{{ route('order.submit') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required value="{{ old('nama') }}">
                            @error('nama')
                                <span style="color: red; font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="whatsapp">Nomor WhatsApp</label>
                            <input type="text" id="whatsapp" name="whatsapp" placeholder="Contoh: 08123456789" required value="{{ old('whatsapp') }}">
                            @error('whatsapp')
                                <span style="color: red; font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jenis_sepatu">Jenis Sepatu</label>
                            <input type="text" id="jenis_sepatu" name="jenis_sepatu" placeholder="Contoh: Sneakers / Boots / Heels" value="{{ old('jenis_sepatu') }}">
                        </div>

                        <div class="form-group">
                            <label for="layanan">Pilihan Layanan</label>
                            <select id="layanan" name="layanan">
                                <option value="">-- Pilih Layanan --</option>
                                @forelse($services as $service)
                                    <option value="{{ $service['name'] }}" {{ old('layanan') == $service['name'] ? 'selected' : '' }}>
                                        {{ $service['name'] }} - {{ $service['priceFormatted'] }}
                                    </option>
                                @empty
                                    <option value="Fast Clean">Fast Clean</option>
                                    <option value="Deep Clean">Deep Clean</option>
                                    <option value="Unyellowing Treatment">Unyellowing Treatment</option>
                                    <option value="Repaint Sepatu">Repaint Sepatu</option>
                                    <option value="Laundry Sandal / Tas">Laundry Sandal / Tas</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="catatan">Catatan Tambahan</label>
                            <textarea id="catatan" name="catatan" rows="4"
                                placeholder="Tuliskan detail tambahan (opsional)">{{ old('catatan') }}</textarea>
                        </div>

                        <a  href="https://wa.me/6287742622661?text=Halo%20saya%20ingin%20order">
                            <button type="button" class="btn-submit">
                                <i class="fas fa-paper-plane"></i> Kirim Order
                            </button>
                        </a>
                        
                    </form>
                </div>

                <!-- Info Kontak -->
                <div class="contact-info">
                    <h3>Alamat & Jam Buka</h3>
                    <p>📍 <strong>Blok D No.22, Bojongsoang, Bandung Regency, West Java 40287</strong></p>
                    <p>🕐 <strong>Buka setiap hari, 08.00 – 20.00</strong></p>

                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.123456789!2d107.618!3d-6.917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6f00abcdef%3A0x123456789!2sBandung!5e0!3m2!1sid!2sid!4v0000000000000"
                            width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>

                    <div class="social-links">
                        <a href="https://www.instagram.com/soapboyzzzzzz/" class="social instagram" aria-label="Instagram" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social tiktok" aria-label="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="https://wa.me/6281234567890" class="social whatsapp" aria-label="WhatsApp" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="social facebook" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection

@push('styles')
<style>
    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
@endpush
