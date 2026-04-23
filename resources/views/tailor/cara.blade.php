@extends('layouts.app')

@section('title', 'Cara Order - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Cara Memesan</h1>
        <p>Proses Pemesanan yang Mudah dan Cepat</p>
    </div>
</section>

<!-- Steps Section -->
<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Langkah-Langkah Pemesanan</h2>
            <p class="section-subtitle">Ikuti langkah-langkah sederhana di bawah ini untuk memesan jasa penjahit kami</p>
        </div>

        <div class="row">
            <!-- Step 1 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; font-weight: 700; color: var(--primary-dark);">
                        1
                    </div>
                    <h4 class="fw-bold mb-3">Pilih Layanan</h4>
                    <p class="text-muted">
                        Tentukan jenis layanan yang Anda butuhkan. Apakah itu jahit baru, permak, atau design custom? 
                        Lihat semua pilihan di halaman layanan kami.
                    </p>
                    <a href="/layanan" class="text-decoration-none">Lihat Semua Layanan →</a>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; font-weight: 700; color: var(--primary-dark);">
                        2
                    </div>
                    <h4 class="fw-bold mb-3">Hubungi Kami</h4>
                    <p class="text-muted">
                        Hubungi kami melalui WhatsApp, telepon, atau isi form kontak kami. 
                        Tim kami siap membantu Anda mendiskusikan kebutuhan dan detail pemesanan.
                    </p>
                    <a href="/kontak" class="text-decoration-none">Hubungi Sekarang →</a>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; font-weight: 700; color: var(--primary-dark);">
                        3
                    </div>
                    <h4 class="fw-bold mb-3">Kirim Detail & Desain</h4>
                    <p class="text-muted">
                        Berikan detail lengkap mengenai desain, ukuran, jenis kain, dan preferensi lainnya. 
                        Sertakan foto atau sketsa desain jika ada.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; font-weight: 700; color: var(--primary-dark);">
                        4
                    </div>
                    <h4 class="fw-bold mb-3">Konfirmasi & Pembayaran</h4>
                    <p class="text-muted">
                        Tim kami akan memberikan penawaran akhir dan estimasi waktu. 
                        Lakukan pembayaran DP untuk mengkonfirmasi pemesanan Anda.
                    </p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; font-weight: 700; color: var(--primary-dark);">
                        5
                    </div>
                    <h4 class="fw-bold mb-3">Proses Jahit</h4>
                    <p class="text-muted">
                        Kami akan memproses pesanan Anda sesuai dengan estimasi waktu yang disepakati. 
                        Anda akan mendapat update berkala.
                    </p>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: var(--accent-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; font-weight: 700; color: var(--primary-dark);">
                        6
                    </div>
                    <h4 class="fw-bold mb-3">Selesai & Pengiriman</h4>
                    <p class="text-muted">
                        Pakaian Anda selesai! Lakukukan pembayaran sisa dan pakaian bisa diambil atau dikirim ke Anda. 
                        Garansi kepuasan berlaku.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Informasi Penting</h2>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-credit-card" style="color: var(--accent-gold);"></i> 
                            Metode Pembayaran
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Transfer Bank</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> E-Wallet (GCash, Dana, OVO)</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Cash (Jika Bertemu Langsung)</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> DP 50% + Sisa Saat Penjemputan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-clock" style="color: var(--accent-gold);"></i> 
                            Estimasi Waktu
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Baju Standar: 3-5 hari</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Dress/Gaun: 5-10 hari</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Jas Formal: 7-14 hari</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Custom Design: Nego (biasanya 10-21 hari)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-truck" style="color: var(--accent-gold);"></i> 
                            Pengiriman
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Pengambilan di Toko</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Pengiriman Lokal (Jakarta & Sekitarnya)</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Pengiriman ke Seluruh Indonesia (Ongkir Ditanggung Pembeli)</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Jaminan Pakaian Aman & Rapi</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-shield-check" style="color: var(--accent-gold);"></i> 
                            Jaminan Kualitas
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Garansi Kepuasan 100%</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Revisi Gratis Jika Tidak Puas</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Material Berkualitas Premium</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill" style="color: var(--accent-gold);"></i> Ahli Berpengalaman 10+ Tahun</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section>
    <div class="container text-center">
        <h2 class="section-title mb-3">Siap Memesan?</h2>
        <p class="section-subtitle mb-4">Hubungi kami sekarang melalui WhatsApp atau form kontak kami</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="https://wa.me/628123456789?text=Halo%20Wildan%20Tailor%2C%20saya%20ingin%20memesan%20jasa%20penjahit" 
               class="btn btn-primary btn-lg" target="_blank">
                <i class="bi bi-whatsapp"></i> Chat WhatsApp
            </a>
            <a href="/kontak" class="btn btn-outline-secondary btn-lg">
                Form Kontak
            </a>
        </div>
    </div>
</section>

@endsection
