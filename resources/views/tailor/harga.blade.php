@extends('layouts.app')

@section('title', 'Harga - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Daftar Harga</h1>
        <p>Harga Kompetitif dengan Kualitas Terbaik</p>
    </div>
</section>

<!-- Pricing Section -->
<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Paket Harga Kami</h2>
            <p class="section-subtitle">Harga yang kami tawarkan sangat kompetitif dan bisa disesuaikan dengan kebutuhan Anda</p>
        </div>

        <!-- Pricing Table -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Jenis Layanan</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Estimasi Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold">Jahit Baju</td>
                        <td>Jahit baju custom dari awal (kemeja, kaos, dll)</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 150.000 - Rp 400.000</td>
                        <td>3-5 hari</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Jahit Jas</td>
                        <td>Jahit jas formal dengan detail lengkap</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 300.000 - Rp 600.000</td>
                        <td>7-10 hari</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Jahit Gaun / Dress</td>
                        <td>Jahit gaun atau dress special occasions</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 250.000 - Rp 800.000</td>
                        <td>5-10 hari</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Permak Pakaian</td>
                        <td>Perubahan ukuran, model, atau perbaikan</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 50.000 - Rp 200.000</td>
                        <td>2-3 hari</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Seragam Sekolah</td>
                        <td>Jahit seragam sekolah (1 set)</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 120.000 - Rp 150.000</td>
                        <td>3-5 hari</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Seragam Grosir</td>
                        <td>Seragam dalam jumlah besar (per piece)</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 80.000 - Rp 120.000</td>
                        <td>Nego (min 50)</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Custom Design</td>
                        <td>Desain custom sesuai keinginan Anda</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 200.000 - Rp 1.000.000+</td>
                        <td>Nego</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Bordir & Jahitan Detail</td>
                        <td>Bordir, kancing, atau detail khusus lainnya</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">Rp 10.000 - Rp 50.000</td>
                        <td>1-2 hari</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Konsultasi Gratis</td>
                        <td>Konsultasi desain dan material dengan ahli</td>
                        <td style="color: var(--accent-gold); font-weight: bold;">GRATIS</td>
                        <td>30 menit</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Note -->
        <div class="alert alert-info mt-4" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Catatan:</strong> Harga di atas adalah standar. Harga akhir dapat berubah tergantung kompleksitas desain, 
            jenis bahan, dan jumlah pesanan. Hubungi kami untuk mendapatkan penawaran terbaik sesuai kebutuhan Anda.
        </div>
    </div>
</section>

<!-- Pricing Plans -->
<section class="bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Paket Populer</h2>
            <p class="section-subtitle">Pilih paket yang sesuai dengan kebutuhan Anda</p>
        </div>

        <div class="row g-4">
            <!-- Paket Basic -->
            <div class="col-md-6 col-lg-3">
                <div class="card-service border-3" style="border-color: #ddd;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Paket Basic</h5>
                        <h3 class="my-3" style="color: var(--accent-gold);">Rp 150.000</h3>
                        <p class="card-text text-muted mb-4">
                            <small>
                                ✓ Jahit 1 baju<br>
                                ✓ Desain standar<br>
                                ✓ Estimasi 3-5 hari
                            </small>
                        </p>
                        <a href="/kontak" class="btn btn-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Paket Standard -->
            <div class="col-md-6 col-lg-3">
                <div class="card-service border-3" style="border-color: var(--accent-gold); position: relative;">
                    <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: var(--accent-gold); color: var(--primary-dark); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                        POPULAR
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">Paket Standard</h5>
                        <h3 class="my-3" style="color: var(--accent-gold);">Rp 300.000</h3>
                        <p class="card-text text-muted mb-4">
                            <small>
                                ✓ Jahit 2 baju<br>
                                ✓ Desain custom<br>
                                ✓ Estimasi 5-7 hari
                            </small>
                        </p>
                        <a href="/kontak" class="btn btn-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Paket Premium -->
            <div class="col-md-6 col-lg-3">
                <div class="card-service border-3" style="border-color: #ddd;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Paket Premium</h5>
                        <h3 class="my-3" style="color: var(--accent-gold);">Rp 600.000</h3>
                        <p class="card-text text-muted mb-4">
                            <small>
                                ✓ Jahit gaun/jas<br>
                                ✓ Desain eksklusif<br>
                                ✓ Estimasi 7-10 hari
                            </small>
                        </p>
                        <a href="/kontak" class="btn btn-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Paket Grosir -->
            <div class="col-md-6 col-lg-3">
                <div class="card-service border-3" style="border-color: #ddd;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Paket Grosir</h5>
                        <h3 class="my-3" style="color: var(--accent-gold);">Nego</h3>
                        <p class="card-text text-muted mb-4">
                            <small>
                                ✓ Min. 50 pcs<br>
                                ✓ Harga spesial<br>
                                ✓ Hubungi kami
                            </small>
                        </p>
                        <a href="/kontak" class="btn btn-primary">Konsultasi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section>
    <div class="container text-center">
        <h2 class="section-title mb-3">Masih Ada Pertanyaan?</h2>
        <p class="section-subtitle mb-4">Hubungi kami untuk mendapatkan penawaran khusus dan demo produk</p>
        <a href="/kontak" class="btn btn-primary btn-lg">Hubungi Kami Sekarang</a>
    </div>
</section>

@endsection
