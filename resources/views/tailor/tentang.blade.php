@extends('layouts.app')

@section('title', 'Tentang Kami - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Tentang Wildan Tailor</h1>
        <p>Kualitas, Kepercayaan, dan Dedikasi untuk Anda</p>
    </div>
</section>

<!-- About Section -->
<section>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <img src="https://images.unsplash.com/photo-1570629810787-a32f670534cb?w=500&h=400&fit=crop" 
                     class="img-fluid rounded shadow" alt="Wildan Tailor">
            </div>
            <div class="col-md-6">
                <h2 class="section-title mb-4">Profil Usaha</h2>
                <p class="text-muted mb-3">
                    Wildan Tailor adalah jasa penjahit profesional yang telah melayani masyarakat Jakarta dan sekitarnya lebih dari 10 tahun. 
                    Kami berkomitmen untuk memberikan layanan terbaik dengan harga yang kompetitif.
                </p>
                <p class="text-muted mb-3">
                    Dengan tim profesional yang terlatih dan berpengalaman, kami menggunakan teknik jahit modern 
                    untuk memastikan setiap produk yang dihasilkan berkualitas tinggi dan memenuhi ekspektasi pelanggan.
                </p>
                <p class="text-muted">
                    Kepuasan pelanggan adalah prioritas utama kami. Setiap detail diperhatikan dengan cermat 
                    untuk memastikan hasil yang sempurna sesuai dengan keinginan dan kebutuhan Anda.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Visi & Misi</h2>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card-service border-0 bg-white p-4">
                    <div style="font-size: 3rem; color: var(--accent-gold); margin-bottom: 1rem;">
                        <i class="bi bi-telescope"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Visi</h4>
                    <p class="text-muted">
                        Menjadi jasa penjahit terpercaya dan berkualitas tinggi yang dikenal luas di Jakarta 
                        dan mampu memenuhi kebutuhan pakaian custom berkualitas premium untuk semua kalangan.
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card-service border-0 bg-white p-4">
                    <div style="font-size: 3rem; color: var(--accent-gold); margin-bottom: 1rem;">
                        <i class="bi bi-target"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Misi</h4>
                    <p class="text-muted">
                        Memberikan layanan penjahitan profesional dengan hasil terbaik, harga kompetitif, 
                        dan waktu pengerjaan yang tepat untuk memenuhi kepuasan pelanggan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pengalaman -->
<section>
    <div class="container text-center">
        <h2 class="section-title mb-5">Pengalaman & Prestasi</h2>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="p-4">
                    <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">10+</h3>
                    <p class="text-muted">Tahun Pengalaman</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="p-4">
                    <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">5000+</h3>
                    <p class="text-muted">Pelanggan Puas</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="p-4">
                    <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">100%</h3>
                    <p class="text-muted">Kepuasan Klien</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="p-4">
                    <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">15+</h3>
                    <p class="text-muted">Pekerja Profesional</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
