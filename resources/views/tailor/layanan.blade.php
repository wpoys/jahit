@extends('layouts.app')

@section('title', 'Layanan Kami - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Layanan Kami</h1>
        <p>Berbagai Pilihan Layanan Jahit Berkualitas</p>
    </div>
</section>

<!-- Services Section -->
<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Jenis Layanan</h2>
            <p class="section-subtitle">Kami menyediakan berbagai layanan penjahitan untuk memenuhi kebutuhan Anda</p>
        </div>

        <div class="row g-4">
            <!-- Jahit Baju -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=250&fit=crop" 
                         class="card-img-top" alt="Jahit Baju">
                    <div class="card-body">
                        <h5 class="card-title">Jahit Baju</h5>
                        <p class="card-text">
                            Kami menyediakan layanan jahit baju custom untuk berbagai jenis bahan dan desain, 
                            mulai dari baju formal, casual, hingga baju adat.
                        </p>
                        <p class="text-warning fw-bold">Mulai dari Rp 150.000</p>
                    </div>
                </div>
            </div>

            <!-- Permak Pakaian -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <img src="https://images.unsplash.com/photo-1609007910968-4af27926ae3a?w=400&h=250&fit=crop" 
                         class="card-img-top" alt="Permak Pakaian">
                    <div class="card-body">
                        <h5 class="card-title">Permak Pakaian</h5>
                        <p class="card-text">
                            Layanan modifikasi dan perbaikan pakaian lama Anda agar terlihat baru dan sesuai dengan keinginan. 
                            Mulai dari perubahan ukuran, model, hingga perbaikan kecil.
                        </p>
                        <p class="text-warning fw-bold">Mulai dari Rp 75.000</p>
                    </div>
                </div>
            </div>

            <!-- Seragam -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=250&fit=crop" 
                         class="card-img-top" alt="Seragam">
                    <div class="card-body">
                        <h5 class="card-title">Seragam</h5>
                        <p class="card-text">
                            Kami menyediakan jasa jahit seragam untuk sekolah, organisasi, kantor, dan berbagai instansi 
                            dengan kualitas terjamin dan harga grosir.
                        </p>
                        <p class="text-warning fw-bold">Mulai dari Rp 120.000</p>
                    </div>
                </div>
            </div>

            <!-- Custom Design -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=400&h=250&fit=crop" 
                         class="card-img-top" alt="Custom Design">
                    <div class="card-body">
                        <h5 class="card-title">Custom Design</h5>
                        <p class="card-text">
                            Wujudkan desain pakaian impian Anda. Tim desainer kami siap membantu Anda dari konsep hingga 
                            menjadi pakaian yang sesuai keinginan.
                        </p>
                        <p class="text-warning fw-bold">Konsultasi Gratis</p>
                    </div>
                </div>
            </div>

            <!-- Konveksi -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=250&fit=crop" 
                         class="card-img-top" alt="Konveksi">
                    <div class="card-body">
                        <h5 class="card-title">Konveksi</h5>
                        <p class="card-text">
                            Layanan konveksi dalam jumlah besar untuk kebutuhan produksi pakaian. Kami siap melayani 
                            pesanan grosir dengan harga kompetitif.
                        </p>
                        <p class="text-warning fw-bold">Hubungi untuk Penawaran</p>
                    </div>
                </div>
            </div>

            <!-- Konsultasi -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=250&fit=crop" 
                         class="card-img-top" alt="Konsultasi">
                    <div class="card-body">
                        <h5 class="card-title">Konsultasi Desain</h5>
                        <p class="card-text">
                            Dapatkan konsultasi gratis dari tim ahli kami mengenai pemilihan bahan, desain, 
                            dan estimasi biaya untuk proyek penjahitan Anda.
                        </p>
                        <p class="text-warning fw-bold">Gratis</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-light">
    <div class="container text-center">
        <h2 class="section-title mb-3">Tertarik dengan Layanan Kami?</h2>
        <p class="section-subtitle mb-4">Hubungi kami sekarang untuk konsultasi gratis dan penawaran terbaik</p>
        <a href="/kontak" class="btn btn-primary btn-lg">Hubungi Kami</a>
    </div>
</section>

@endsection
