@extends('layouts.app')

@section('title', 'Kontak - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p>Kami Siap Membantu Anda</p>
    </div>
</section>

<!-- Contact Section -->
<section>
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-7 mb-4">
                <h2 class="section-title mb-4">Kirim Pesan</h2>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Oops!</strong> Ada kesalahan saat mengirim pesan:
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        Terima kasih! Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.
                    </div>
                @endif

                <form action="{{ route('kontak.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="nama" class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="telepon" class="form-label">No. Telepon / WhatsApp *</label>
                        <input type="tel" class="form-control @error('telepon') is-invalid @enderror" 
                               id="telepon" name="telepon" value="{{ old('telepon') }}" required 
                               placeholder="08123456789">
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="layanan" class="form-label">Pilih Layanan *</label>
                        <select class="form-select @error('layanan') is-invalid @enderror" 
                                id="layanan" name="layanan" required>
                            <option value="">-- Pilih Layanan --</option>
                            <option value="jahit_baju" {{ old('layanan') == 'jahit_baju' ? 'selected' : '' }}>Jahit Baju</option>
                            <option value="permak" {{ old('layanan') == 'permak' ? 'selected' : '' }}>Permak Pakaian</option>
                            <option value="seragam" {{ old('layanan') == 'seragam' ? 'selected' : '' }}>Seragam</option>
                            <option value="custom_design" {{ old('layanan') == 'custom_design' ? 'selected' : '' }}>Custom Design</option>
                            <option value="konveksi" {{ old('layanan') == 'konveksi' ? 'selected' : '' }}>Konveksi</option>
                            <option value="konsultasi" {{ old('layanan') == 'konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                            <option value="lainnya" {{ old('layanan') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('layanan')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="pesan" class="form-label">Pesan *</label>
                        <textarea class="form-control @error('pesan') is-invalid @enderror" 
                                  id="pesan" name="pesan" rows="5" required 
                                  placeholder="Jelaskan kebutuhan Anda secara detail...">{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-send me-2"></i> Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5">
                <h2 class="section-title mb-4">Informasi Kontak</h2>

                <div class="card-service bg-light border-0 mb-4 p-4">
                    <div class="mb-3">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-telephone-fill" style="color: var(--accent-gold);"></i> 
                            Telepon
                        </h5>
                        <p class="text-muted mb-0">
                            <a href="tel:+628123456789" class="text-decoration-none" style="color: var(--primary-dark);">
                                +628123456789
                            </a>
                        </p>
                    </div>

                    <div class="mb-3">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-envelope-fill" style="color: var(--accent-gold);"></i> 
                            Email
                        </h5>
                        <p class="text-muted mb-0">
                            <a href="mailto:info@wildantailor.com" class="text-decoration-none" style="color: var(--primary-dark);">
                                info@wildantailor.com
                            </a>
                        </p>
                    </div>

                    <div class="mb-3">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-geo-alt-fill" style="color: var(--accent-gold);"></i> 
                            Lokasi
                        </h5>
                        <p class="text-muted mb-0">
                            Jl. Merdeka No. 123<br>
                            Jakarta, Indonesia 12345
                        </p>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-clock-fill" style="color: var(--accent-gold);"></i> 
                            Jam Operasional
                        </h5>
                        <p class="text-muted mb-0">
                            Senin - Jumat: 09:00 - 17:00<br>
                            Sabtu: 09:00 - 15:00<br>
                            Minggu: Tutup
                        </p>
                    </div>
                </div>

                <!-- WhatsApp & Social -->
                <div class="mt-5">
                    <h5 class="fw-bold mb-3">Hubungi Melalui Media Sosial</h5>
                    <div class="d-flex gap-3">
                        <a href="https://wa.me/628123456789" target="_blank" 
                           class="btn btn-success btn-lg d-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://instagram.com" target="_blank" 
                           class="btn btn-danger btn-lg d-flex align-items-center gap-2">
                            <i class="bi bi-instagram"></i> Instagram
                        </a>
                    </div>
                </div>

                <!-- Map -->
                <div class="mt-5">
                    <h5 class="fw-bold mb-3">Lokasi Kami</h5>
                    <div style="border-radius: 8px; overflow: hidden; height: 300px;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.3701567254413!2d106.80666341408697!3d-6.175392995449662!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f599b7c8dc2b%3A0x2f30a6ee9c8f7d7b!2sJl%20Merdeka%2C%20Jakarta!5e0!3m2!1sid!2sid!4v1234567" 
                                width="100%" height="100%" style="border:0;" allowfullscreen="" 
                                loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
