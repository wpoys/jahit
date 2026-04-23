@extends('layouts.app')

@section('title', 'FAQ - Wildan Tailor')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(18, 18, 18, 0.6), rgba(18, 18, 18, 0.6)), rgb(30, 30, 30);">
    <div class="hero-content">
        <h1 class="fw-bold">FAQ</h1>
        <p>Pertanyaan yang Sering Diajukan</p>
    </div>
</section>

<!-- FAQ Section -->
<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Pertanyaan Umum</h2>
            <p class="section-subtitle">Temukan jawaban untuk pertanyaan Anda tentang layanan kami</p>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Accordion -->
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                Berapa lama estimasi waktu pengerjaan?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p>Estimasi waktu pengerjaan tergantung pada jenis layanan:</p>
                                <ul class="mb-0">
                                    <li><strong>Baju Standar:</strong> 3-5 hari</li>
                                    <li><strong>Dress/Gaun:</strong> 5-10 hari</li>
                                    <li><strong>Jas Formal:</strong> 7-14 hari</li>
                                    <li><strong>Custom Design:</strong> 10-21 hari (bisa lebih tergantung kompleksitas)</li>
                                    <li><strong>Permak:</strong> 2-3 hari</li>
                                </ul>
                                <p class="mt-3">Kami selalu berusaha untuk menyelesaikan lebih cepat jika memungkinkan!</p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                Berapa biaya minimum untuk jahit baju?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Biaya minimum tergantung jenis pakaian dan kompleksitas:
                                <ul class="mb-3">
                                    <li><strong>Baju Standar (Kemeja, Kaos):</strong> Rp 150.000 - Rp 250.000</li>
                                    <li><strong>Permak Pakaian:</strong> Rp 50.000 - Rp 100.000</li>
                                    <li><strong>Custom Design:</strong> Mulai dari Rp 200.000 (tergantung desain)</li>
                                </ul>
                                Untuk harga yang paling akurat, silakan hubungi kami dengan detail desain Anda!
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                Apakah ada potongan harga untuk pesanan grosir?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya! Kami menyediakan harga khusus untuk pesanan grosir (minimal 50 pcs). 
                                Semakin banyak jumlah pesanan, semakin besar potongan harga yang Anda dapatkan. 
                                Hubungi kami untuk mendiskusikan penawaran terbaik untuk kebutuhan Anda.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                Bagaimana cara pembayaran?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kami menerima beberapa metode pembayaran:
                                <ul class="mb-3">
                                    <li><strong>Transfer Bank:</strong> BCA, Mandiri, BNI</li>
                                    <li><strong>E-Wallet:</strong> GCash, Dana, OVO, LinkAja</li>
                                    <li><strong>Cash:</strong> Pembayaran tunai saat penjemput</li>
                                </ul>
                                <p class="mb-0"><strong>Mekanisme Pembayaran:</strong> DP 50% untuk mengkonfirmasi pesanan, 
                                sisanya dibayar saat pengambilan barang.</p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                Apakah tersedia layanan pengiriman?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, kami menyediakan beberapa pilihan pengiriman:
                                <ul class="mb-0">
                                    <li><strong>Pengambilan di Toko:</strong> Anda bisa mengambil langsung di lokasi kami</li>
                                    <li><strong>Pengiriman Lokal:</strong> Untuk area Jakarta dan sekitarnya</li>
                                    <li><strong>Pengiriman ke Seluruh Indonesia:</strong> Via kurir (ongkos kirim ditanggung pembeli)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
                                Bagaimana jika saya tidak puas dengan hasil jahitan?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kepuasan pelanggan adalah prioritas kami! Jika Anda tidak puas dengan hasil jahitan, 
                                kami akan melakukan revisi gratis sampai Anda puas. Kami menjamin kualitas dan komitmen 
                                kepada kepuasan pelanggan 100%.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq7" aria-expanded="false" aria-controls="faq7">
                                Apakah ada konsultasi gratis?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya! Kami menyediakan konsultasi desain gratis selama 30 menit. Tim desainer kami siap 
                                membantu Anda memilih desain, bahan, dan memberikan rekomendasi yang tepat untuk proyek 
                                Anda. Hubungi kami untuk menjadwalkan jadwal konsultasi.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq8" aria-expanded="false" aria-controls="faq8">
                                Bisakah saya mengubah desain setelah mulai produksi?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Perubahan desain bisa dilakukan jika proses produksi masih dalam tahap awal (belum 
                                memotong kain). Jika sudah memasuki proses lanjut, perubahan mungkin sulit atau akan 
                                menambah biaya. Sebaiknya diskusikan semua detail sebelum produksi dimulai untuk menghindari 
                                perubahan di kemudian hari.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 9 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq9" aria-expanded="false" aria-controls="faq9">
                                Apakah kalian bisa jahit dengan bahan yang saya sediakan?
                            </button>
                        </h2>
                        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Tentu bisa! Kami sangat fleksibel dengan permintaan pelanggan. Anda bisa membawa bahan 
                                sendiri atau kami bisa merekomendasikan supplier bahan berkualitas dengan harga terbaik. 
                                Hubungi kami untuk koordinasi lebih lanjut.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 10 -->
                    <div class="accordion-item mb-3 border-0 rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#faq10" aria-expanded="false" aria-controls="faq10">
                                Bagaimana cara memesan? Apa prosesnya?
                            </button>
                        </h2>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Proses pemesanan kami sangat mudah:
                                <ol class="mb-0">
                                    <li>Pilih jenis layanan yang Anda butuhkan</li>
                                    <li>Hubungi kami melalui WhatsApp, telepon, atau form kontak</li>
                                    <li>Diskusikan detail dan desain dengan tim kami</li>
                                    <li>Kami memberikan penawaran harga dan estimasi waktu</li>
                                    <li>Lakukan pembayaran DP 50% untuk mengkonfirmasi pesanan</li>
                                    <li>Proses produksi dimulai</li>
                                    <li>Bayar sisa dan ambil barang atau kiriman ke Anda</li>
                                </ol>
                                <p class="mt-3">Lihat halaman <a href="/cara-order">Cara Order</a> untuk penjelasan lebih detail!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-light">
    <div class="container text-center">
        <h2 class="section-title mb-3">Masih Ada Pertanyaan Lain?</h2>
        <p class="section-subtitle mb-4">Tim kami siap menjawab semua pertanyaan Anda. Hubungi kami sekarang!</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="https://wa.me/628123456789?text=Halo%20Wildan%20Tailor%2C%20saya%20punya%20pertanyaan" 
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
