<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jasa Penjahit Profesional') - Wildan Tailor</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #121212;
            --secondary-dark: #1e1e1e;
            --accent-gold: #d4af37;
            --light-gray: #f5f5f5;
            --text-dark: #222;
            --text-light: #666;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: var(--primary-dark) !important;
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent-gold) !important;
            font-family: 'Playfair Display', serif;
        }

        .navbar-brand span {
            color: white;
        }

        .navbar-nav .nav-link {
            color: #ccc !important;
            margin: 0 0.5rem;
            position: relative;
            transition: 0.3s;
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover {
            color: var(--accent-gold) !important;
        }

        .navbar-nav .nav-link.active {
            color: var(--accent-gold) !important;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-gold);
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            overflow: hidden;
            margin-top: 80px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(18, 18, 18, 0.6);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            padding: 2rem;
            animation: fadeInUp 1s ease;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            color: #ddd;
        }

        .btn-cta {
            background: var(--accent-gold);
            border: none;
            color: var(--primary-dark);
            padding: 12px 40px;
            font-weight: 600;
            border-radius: 50px;
            transition: 0.3s;
            display: inline-block;
            text-decoration: none;
        }

        .btn-cta:hover {
            background: #ffd966;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
            color: var(--primary-dark);
        }

        /* Section */
        section {
            padding: 80px 0;
            position: relative;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            color: var(--primary-dark);
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--accent-gold);
        }

        .section-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 3rem;
        }

        /* Card */
        .card-service {
            background: white;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: 100%;
        }

        .card-service:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
        }

        .card-service .card-img-top {
            height: 200px;
            object-fit: cover;
            background: var(--secondary-dark);
        }

        .card-service .card-body {
            padding: 2rem;
        }

        .card-service .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--primary-dark);
        }

        .card-service .card-text {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Button styles */
        .btn {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary {
            background: var(--accent-gold);
            border: none;
            color: var(--primary-dark);
        }

        .btn-primary:hover {
            background: #ffd966;
            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            color: var(--primary-dark);
            border-color: var(--primary-dark);
            border: 2px solid var(--primary-dark);
        }

        .btn-outline-secondary:hover {
            background: var(--primary-dark);
            color: white;
            border-color: var(--primary-dark);
        }

        /* Form */
        .form-control,
        .form-select {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
            color: var(--primary-dark);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        /* Footer */
        footer {
            background: var(--primary-dark);
            color: #ccc;
            padding: 60px 0 20px;
            border-top: 2px solid var(--accent-gold);
        }

        footer h5 {
            color: var(--accent-gold);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        footer a {
            color: #ccc;
            text-decoration: none;
            transition: 0.3s;
        }

        footer a:hover {
            color: var(--accent-gold);
        }

        footer p {
            color: #999;
            font-size: 0.9rem;
        }

        .footer-bottom {
            border-top: 1px solid var(--secondary-dark);
            padding-top: 2rem;
            margin-top: 2rem;
            text-align: center;
            color: #666;
        }

        /* WhatsApp Button */
        .whatsapp-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            transition: 0.3s;
            text-decoration: none;
            z-index: 1000;
        }

        .whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(37, 211, 102, 0.6);
        }

        /* Accordion */
        .accordion-button {
            background: white;
            color: var(--primary-dark);
            font-weight: 600;
            border: 2px solid #ddd !important;
            text-decoration: none;
        }

        .accordion-button:not(.collapsed) {
            background: var(--secondary-dark) !important;
            color: var(--accent-gold) !important;
            box-shadow: none;
        }

        .accordion-button:focus {
            border-color: var(--accent-gold);
            box-shadow: none;
        }

        .accordion-body {
            background: #f9f9f9;
            color: var(--text-light);
            border-top: 2px solid #ddd;
        }

        /* Table */
        .table {
            border-collapse: collapse;
        }

        .table thead {
            background: var(--primary-dark);
            color: var(--accent-gold);
        }

        .table thead th {
            border: none;
            font-weight: 700;
            padding: 1.5rem;
        }

        .table tbody td {
            padding: 1rem 1.5rem;
            border-color: #ddd;
        }

        .table tbody tr:hover {
            background: #f5f5f5;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease;
        }

        /* Alert */
        .alert-success {
            background: #d4edda;
            border: 2px solid #28a745;
            color: #155724;
            border-radius: 8px;
        }

        .alert-warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
            border-radius: 8px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                min-height: 70vh;
                margin-top: 60px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .navbar-nav {
                text-align: center;
                padding-top: 1rem;
            }

            .navbar-nav .nav-link {
                margin: 0.5rem 0;
            }

            .whatsapp-btn {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-gold);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #ffd966;
        }
    </style>

    @yield('extra-css')
</head>
<body>
    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- WhatsApp Button -->
    <a href="https://wa.me/628123456789?text=Halo%20Wildan%20Tailor%2C%20saya%20ingin%20memesan%20jasa%20penjahit" 
       class="whatsapp-btn" target="_blank" title="Chat WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar active link
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active');
            }
        });

        // Hide alert after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        });
    </script>

    @yield('extra-js')
</body>
</html>
