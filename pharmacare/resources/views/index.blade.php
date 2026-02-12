<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PharmaCare | Pharmacy Management System</title>

    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Catamaran:600,700,800" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Lato', sans-serif; font-weight: 600; }
        .navbar { background: #002f6c; }
        .hero {
            padding: 9rem 0;
            background: linear-gradient(135deg, #002f6c, #002f6c);
            color: #fff;
            font-weight: 600;
        }
        .hero h1, .hero p { font-weight: 700; }
        .get-started-btn {
            padding: 1rem 3rem;
            font-size: 1.2rem;
            font-weight: 700;
        }
        .section-padding { padding: 5rem 0; }
        section h2, section p { font-weight: 600; }
        footer { background: #001f4d; font-weight: 600; }
        .bg-light { background-color: #e9ecef !important; }
        .text-muted { font-weight: 500; }
    </style>
</head>

<body id="page-top">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
    <div class="container px-5">
        <a class="navbar-brand fw-bold" href="#page-top">
            <i class="fas fa-prescription-bottle-medical me-2"></i>PharmaCare
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link px-3" href="#page-top">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#about">About Pharmacy</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#contact">Contact</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#address">Address</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="hero">
    <div class="container px-5">
        <div class="row align-items-center">
            <div class="col-lg-6 text-start">
                <h1 class="mb-4">Welcome to PharmaCare</h1>
                <p class="lead mb-4">
                    A modern pharmacy management system designed to ensure accuracy, safety,
                    and efficiency in medicine handling and patient care.
                </p>
                <a href="{{ url('/started') }}"
                   class="btn btn-light btn-lg rounded-pill get-started-btn">
                    Get Started
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="{{ asset('images/image1.jpg') }}"
                     class="img-fluid rounded-circle shadow"
                     alt="Pharmacy">
            </div>
        </div>
    </div>
</header>

<!-- ABOUT -->
<section id="about" class="section-padding">
    <div class="container px-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="{{ asset('images/image2.jpg') }}"
                     class="img-fluid rounded-circle"
                     alt="About Pharmacy">
            </div>
            <div class="col-lg-6">
                <h2 class="display-6">About Our Pharmacy</h2>
                <p>
                    PharmaCare is dedicated to delivering safe, reliable, and affordable medicines to every patient. Our intelligent system streamlines inventory management, sales processing, and prescription handling, ensuring efficiency, accuracy, and the highest standards of healthcare service.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="section-padding bg-light">
    <div class="container px-5">
        <div class="text-center mb-5">
            <h2 class="display-6">Our Pharmacy Services</h2>
            <p class="text-muted">Trusted healthcare solutions</p>
        </div>
        <div class="row text-center">
            <div class="col-md-4">
                <i class="fas fa-pills fa-3x text-primary mb-3"></i>
                <h5>Medicine Management</h5>
                <p>Accurate tracking of stock and expiry dates.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-cash-register fa-3x text-primary mb-3"></i>
                <h5>Billing & Sales</h5>
                <p>Fast and secure billing for customers.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                <h5>Patient Safety</h5>
                <p>Ensuring correct medicines and dosages.</p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section-padding">
    <div class="container px-5 text-center">
        <h2 class="display-6 mb-4">Contact Us</h2>
        <p>Email: rawalpindi@pharmacare.com</p>
        <p>Phone: +92 300 1234567</p>
    </div>
</section>

<!-- ADDRESS -->
<section id="address" class="section-padding bg-light">
    <div class="container px-5 text-center">
        <h2 class="display-6 mb-3">Our Address</h2>
        <p>Main Medical Street<br>Rawalpindi, Pakistan</p>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-4">
    <div class="container text-center text-white">
        <small>© 2025 PharmaCare Pharmacy Management System</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
