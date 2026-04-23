@extends('layouts.app')

@section('title', 'Testimoni - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Testimoni Pelanggan</h1>
        <p>Kepuasan Pelanggan adalah Prioritas Kami</p>
    </div>
</section>

<!-- Testimonials Section -->
<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Apa Kata Pelanggan Kami?</h2>
            <p class="section-subtitle">Ribuan pelanggan puas telah merasakan kualitas layanan kami</p>
        </div>

        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60&h=60&fit=crop" 
                                 class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Siti">
                            <div>
                                <h6 class="fw-bold mb-0">Siti Nurhaliza</h6>
                                <small class="text-muted">Ibu Rumah Tangga</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                        </div>
                        <p class="text-muted">
                            "Pelayanan luar biasa! Jahitan yang rapi dan presisi. Sebelah mata saya tidak bisa membedakan 
                            hasil jahitan dengan jahitan pabrik. Sangat puas dan akan merekomendasikan ke teman-teman saya."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop" 
                                 class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Ahmad">
                            <div>
                                <h6 class="fw-bold mb-0">Ahmad Wijaya</h6>
                                <small class="text-muted">Karyawan Kantor</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                        </div>
                        <p class="text-muted">
                            "Jahit jas untuk acara penting berhasil tepat waktu dan hasilnya sempurna. Tim mereka profesional 
                            sekali. Waktu pengerjaan lebih cepat dari yang dijanjikan. Harga juga sangat bersahabat."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop" 
                                 class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Dewi">
                            <div>
                                <h6 class="fw-bold mb-0">Dewi Lestari</h6>
                                <small class="text-muted">Pengusaha Fashion</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                        </div>
                        <p class="text-muted">
                            "Saya rutin memesan konveksi untuk toko saya. Kualitas konsisten, harga kompetitif, dan tim 
                            responsif. Sangat amat puas menjadi langganan tetap mereka selama 3 tahun."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=60&h=60&fit=crop" 
                                 class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Budi">
                            <div>
                                <h6 class="fw-bold mb-0">Budi Santoso</h6>
                                <small class="text-muted">Kepala Sekolah</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                        </div>
                        <p class="text-muted">
                            "Pesanan seragam untuk 200 siswa selesai tepat waktu dengan kualitas yang bagus dan seragam. 
                            Mereka sangat profesional dalam menangani pesanan besar. Akan pesan lagi tahun depan."
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop" 
                                 class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Roni">
                            <div>
                                <h6 class="fw-bold mb-0">Roni Pratama</h6>
                                <small class="text-muted">Pelanggan Setia</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                        </div>
                        <p class="text-muted">
                            "Konsultasi desain mereka gratis tapi sangat membantu. Saya dapat banyak masukan dari ahli. 
                            Hasil akhir sesuai harapan dan bahkan melebihi ekspektasi saya. Recommended!"
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="card-service">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop" 
                                 class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Ani">
                            <div>
                                <h6 class="fw-bold mb-0">Ani Wijayanti</h6>
                                <small class="text-muted">Pengantin</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                            <i class="bi bi-star-fill" style="color: var(--accent-gold);"></i>
                        </div>
                        <p class="text-muted">
                            "Gaun pengantin saya dijahit oleh mereka dan hasilnya luar biasa cantik! Jaitan halus, detail 
                            sempurna, dan kenyamanan saat dipakai sangat baik. Terima kasih sudah membuat hari istimewa 
                            saya lebih berkesan."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Kepercayaan Pelanggan</h2>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4 text-center">
                <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">5000+</h3>
                <p class="text-muted">Pelanggan Puas</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">⭐ 4.9/5</h3>
                <p class="text-muted">Rating Kepuasan</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">98%</h3>
                <p class="text-muted">Rekomendasi</p>
            </div>
            <div class="col-md-3 mb-4 text-center">
                <h3 class="fw-bold" style="color: var(--accent-gold); font-size: 2.5rem;">10+</h3>
                <p class="text-muted">Tahun Pengalaman</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section>
    <div class="container text-center">
        <h2 class="section-title mb-3">Jadilah Bagian dari Pelanggan Kami yang Puas</h2>
        <p class="section-subtitle mb-4">Percayakan pakaian Anda kepada ahlinya. Hubungi kami sekarang untuk penawaran spesial!</p>
        <a href="/kontak" class="btn btn-primary btn-lg">Mulai Pesan Sekarang</a>
    </div>
</section>

@endsection
