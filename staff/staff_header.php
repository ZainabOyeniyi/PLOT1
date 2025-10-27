<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Plot 1 Suites | Luxury Hotel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .text-gold {
            color: #bfa76f;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.8);
            transition: background-color 0.3s ease;
        }

        .btn-gold {
            background-color: #bfa76f;
            color: white;
            border: none;
            transition: 0.3s;
        }

        .btn-gold:hover {
            background-color: #a9904d;
        }

        /* Hero section */
        .hero {
            height: 100vh;
            background: url('images/outside.jpg') center center/cover no-repeat;
            position: relative;
        }

        .hero .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero .content {
            position: relative;
            z-index: 2;
        }

        .hero h1,
        .hero p {
            animation: fadeInUp 1s ease-in-out;
        }

        /* Simple animation */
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

        .luxury-carousel .swiper-slide {
            padding: 10px;
        }

        .luxury-carousel {
            background-color: #f5f5f5;
        }

        .luxury-carousel img {
            transition: transform 0.5s ease;
            border-radius: 20px;
            max-height: 350px;
            object-fit: cover;
        }

        .luxury-carousel img:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #000;
        }

        .hero h1,
        .room-section h2 {
            font-family: 'Playfair Display', serif;
        }

        .room-section {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
            padding: 40px;
        }

        .room-section img:hover {
            transform: scale(1.02);
            transition: transform 0.3s ease;
        }

        .book-now-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            border-radius: 50px;
            padding: 15px 25px;
            background: linear-gradient(135deg, #007cf0 0%, #00dfd8 100%);
            color: white;
            border: none;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .book-now-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
            <!-- Left-aligned logo + brand -->
            <div class="d-flex align-items-center">
                <img src="../images/plot1logo.png" width="50px" class="rounded-circle me-2">
                <a class="navbar-brand fw-bold text-dark mb-0" href="#">Plot 1 <span class="text-gold">Suites</span></a>
            </div>

            <!-- Navbar toggler (for mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Right-aligned nav links -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="bookings.php">Booking</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>