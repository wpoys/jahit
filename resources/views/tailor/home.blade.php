@extends('layouts.app')

@section('title', 'Home - Jasa Penjahit Profesional')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), url('https://images.unsplash.com/photo-1570629810787-a32f670534cb?w=1200&h=600&fit=crop') center/cover;">
    <div class="hero-content">
        <h1 class="fw-bold mb-3">Jasa Penjahit Profesional</h1>
        <p class="mb-4">Rapi, Cepat, dan Terpercaya dengan Hasil yang Sempurna</p>
        <a href="/kontak" class="btn btn-cta btn-lg">Pesan Sekarang</a>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="p-4">
                    <i class="bi bi-lightning-fill" style="font-size: 3rem; color: var(--accent-gold);"></i>
                    <h4 class="mt-3 fw-bold">Cepat</h4>
                    <p class="text-muted">Penyelesaian cepat tanpa mengorbankan kualitas. Estimasi waktu yang jelas dan tepat waktu.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4">
                    <i class="bi bi-check-circle-fill" style="font-size: 3rem; color: var(--accent-gold);"></i>
                    <h4 class="mt-3 fw-bold">Rapi</h4>
                    <p class="text-muted">Hasil jahitan yang rapi, presisi, dan detail. Setiap jahitan dikerjakan oleh profesional berpengalaman.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4">
                    <i class="bi bi-shield-check" style="font-size: 3rem; color: var(--accent-gold);"></i>
                    <h4 class="mt-3 fw-bold">Terpercaya</h4>
                    <p class="text-muted">Dipercaya oleh ribuan pelanggan. Kami berkomitmen memberikan kepuasan maksimal kepada setiap klien.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
    <div class="container text-center text-white">
        <h2 class="section-title text-white mb-3">Percayakan Pakaian Anda Kepada Ahlinya</h2>
        <p class="mb-4" style="font-size: 1.1rem; color: #ddd;">Dengan pengalaman lebih dari 10 tahun, kami siap mewujudkan pakaian impian Anda dengan kualitas terbaik.</p>
        <a href="/tentang" class="btn btn-primary btn-lg">Pelajari Lebih Lanjut</a>
    </div>
</section>

@endsection
