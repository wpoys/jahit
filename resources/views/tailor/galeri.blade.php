@extends('layouts.app')

@section('title', 'Galeri - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Galeri Kami</h1>
        <p>Lihat Hasil Karya dan Kreasi Kami</p>
    </div>
</section>

<!-- Gallery Section -->
<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Hasil Jahitan</h2>
            <p class="section-subtitle">Berikut adalah beberapa hasil karya dan kreasi dari Wildan Tailor</p>
        </div>

        <!-- Filter Buttons -->
        <div class="text-center mb-4">
            <button class="btn btn-outline-secondary me-2 mb-2 filter-btn" data-filter="all">Semua</button>
            <button class="btn btn-outline-secondary me-2 mb-2 filter-btn" data-filter="baju">Baju</button>
            <button class="btn btn-outline-secondary me-2 mb-2 filter-btn" data-filter="seragam">Seragam</button>
            <button class="btn btn-outline-secondary me-2 mb-2 filter-btn" data-filter="dress">Dress</button>
            <button class="btn btn-outline-secondary mb-2 filter-btn" data-filter="custom">Custom</button>
        </div>

        <!-- Gallery Grid -->
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 gallery-item" data-category="baju">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Baju Pria">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Baju Pria Casual</h6>
                <p class="text-muted small">Jahit Custom</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="dress">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1595777712802-75435f28e946?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Dress Bridal">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Dress Bridal</h6>
                <p class="text-muted small">Custom Design</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="seragam">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Seragam Sekolah">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Seragam Sekolah</h6>
                <p class="text-muted small">Produksi Grosir</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="custom">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Baju Adat">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Baju Adat Custom</h6>
                <p class="text-muted small">Desain Eksklusif</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="baju">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Baju Formal">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Baju Formal</h6>
                <p class="text-muted small">Jahit Premium</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="dress">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1595777712802-75435f28e946?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Evening Gown">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Evening Gown</h6>
                <p class="text-muted small">Custom Couture</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="seragam">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1595225684620-5f3f5d2e4f5f?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Seragam Kantor">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Seragam Kantor</h6>
                <p class="text-muted small">Grosir Murah</p>
            </div>

            <div class="col-md-6 col-lg-3 gallery-item" data-category="custom">
                <div class="position-relative overflow-hidden rounded" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=300&fit=crop" 
                         class="w-100 h-100" style="object-fit: cover;" alt="Permak Pakaian">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 transition" 
                         style="opacity: 0; transition: 0.3s;" 
                         onmouseover="this.style.opacity=0.7;" 
                         onmouseout="this.style.opacity=0;"></div>
                </div>
                <h6 class="mt-3 fw-bold">Permak Pakaian</h6>
                <p class="text-muted small">Modifikasi Desain</p>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('btn-primary'));
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.add('btn-outline-secondary'));
        this.classList.remove('btn-outline-secondary');
        this.classList.add('btn-primary');

        // Filter items
        const filter = this.getAttribute('data-filter');
        document.querySelectorAll('.gallery-item').forEach(item => {
            if (filter === 'all' || item.getAttribute('data-category') === filter) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>

@endsection
