@extends('layouts.app')

@section('title', 'Tracking Order - soapboyzzzzzzz | Laundry Shoes')
@section('description', 'Lacak status order laundry sepatu Anda di Soapboyzzzzzz.')

@section('content')
    <main class="container" style="padding-top: 3rem; padding-bottom: 4rem;">
        <section class="contact" style="max-width: 600px; margin: 0 auto;">
            <h2>Tracking Order</h2>
            <p class="section-desc">
                Masukkan nomor order atau nomor WhatsApp Anda untuk melacak status pesanan.
            </p>

            <div class="contact-form" style="margin-top: 2rem;">
                <form id="trackingForm">
                    <div class="form-group">
                        <label for="tracking_id">Nomor Order / WhatsApp</label>
                        <input type="text" id="tracking_id" name="tracking_id"
                            placeholder="Masukkan nomor order atau WhatsApp" required>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-search"></i> Lacak Order
                    </button>
                </form>

                <!-- Hasil Tracking -->
                <div id="trackingResult" style="display: none; margin-top: 2rem;">
                    <h3 style="color: var(--primary);">Hasil Pencarian</h3>
                    <div id="resultContent"
                        style="background: #f8f9fa; padding: 1.5rem; border-radius: 12px; margin-top: 1rem;">
                        <!-- Dynamic content -->
                    </div>
                </div>
            </div>

            <!-- Status Info -->
            <div style="margin-top: 3rem; text-align: left;">
                <h3 style="color: var(--primary);">Keterangan Status</h3>
                <div style="display: grid; gap: 1rem; margin-top: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span
                            style="background: #ffc107; color: #000; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Pending</span>
                        <span>Order diterima, menunggu pickup</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span
                            style="background: #17a2b8; color: #fff; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Proses</span>
                        <span>Sepatu sedang dicuci</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span
                            style="background: #28a745; color: #fff; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Selesai</span>
                        <span>Sepatu siap diambil / diantar</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span
                            style="background: #6c757d; color: #fff; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Delivered</span>
                        <span>Sepatu sudah diterima pelanggan</span>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#trackingForm').on('submit', function (e) {
                e.preventDefault();

                const trackingId = $('#tracking_id').val().trim();

                if (!trackingId) {
                    alert('Mohon masukkan nomor order atau WhatsApp');
                    return;
                }

                // Fetch dari API
                $.ajax({
                    url: 'http://localhost:3001/api/orders',
                    method: 'GET',
                    success: function (response) {
                        const orders = response.data || [];
                        const found = orders.filter(order =>
                            order.whatsapp.includes(trackingId) ||
                            order.id.toString() === trackingId
                        );

                        if (found.length > 0) {
                            let html = '';
                            found.forEach(order => {
                                const statusColor = order.status === 'pending' ? '#ffc107' :
                                    order.status === 'proses' ? '#17a2b8' :
                                        order.status === 'selesai' ? '#28a745' : '#6c757d';
                                html += `
                                <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #ddd;">
                                    <p><strong>ID Order:</strong> #${order.id}</p>
                                    <p><strong>Nama:</strong> ${order.nama}</p>
                                    <p><strong>Layanan:</strong> ${order.layanan}</p>
                                    <p><strong>Status:</strong> <span style="background: ${statusColor}; color: ${order.status === 'pending' ? '#000' : '#fff'}; padding: 0.2rem 0.6rem; border-radius: 15px; font-size: 0.85rem;">${order.status.toUpperCase()}</span></p>
                                    <p><strong>Tanggal Order:</strong> ${new Date(order.created_at).toLocaleDateString('id-ID')}</p>
                                </div>
                            `;
                            });
                            $('#resultContent').html(html);
                        } else {
                            $('#resultContent').html('<p style="color: #666;">Order tidak ditemukan. Pastikan nomor yang dimasukkan benar.</p>');
                        }

                        $('#trackingResult').show();
                    },
                    error: function () {
                        $('#resultContent').html('<p style="color: red;">Gagal mengambil data. Pastikan API server berjalan.</p>');
                        $('#trackingResult').show();
                    }
                });
            });
        });
    </script>
@endpush