<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Plot 1 Suites | Luxury Hotel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        /* GLOBAL STYLES */
        body {
            font-family: 'Poppins', sans-serif;
            /* Applied new font */
        }

        .text-gold {
            color: #d4af37;
            /* Consistent gold color */
        }

        /* NAVBAR STYLES */
        .navbar {
            background-color: #fff;
            /* White background */
            transition: background-color 0.3s ease;
        }

        /* New: Target the list to ensure links are left-aligned inside the container on desktop */
        @media (min-width: 992px) {
            .navbar-nav {
                margin-left: 2rem;
                /* Add some space between logo group and links on large screens */
            }
        }

        .nav-link {
            font-weight: 600;
            margin: 0 0.5rem;
            color: #333 !important;
            transition: color 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #d4af37 !important;
            /* Gold on hover/active */
        }


        /* BUTTON STYLES (Updated to Gold Gradient) */
        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f2d06b 100%);
            border: none;
            color: #000;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
            color: #000;
            background: linear-gradient(135deg, #f2d06b 0%, #d4af37 100%);
        }

        /* Hero section - using the same gold gradient for the book now button */
        .book-now-btn {
            /* Removed old blue gradient */
            background: linear-gradient(135deg, #d4af37 0%, #f2d06b 100%) !important;
            color: #000 !important;
        }

        /* Hero section (kept original) */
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

        /* Responsiveness adjustments for floating CTA on mobile */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            /* Center the nav links on mobile when expanded */
            .navbar-collapse {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-fluid px-4 d-flex">

            <div class="d-flex align-items-center">
                <img src="images/plot1logo.png" width="50px" class="rounded-circle me-2" alt="Plot 1 Suites Logo">
                <a class="navbar-brand fw-bold text-dark mb-0" href="#">Plot 1 <span class="text-gold">Suites</span></a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#rooms">Rooms</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="bookings.php">Booking</a></li> -->
                    <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
                </ul>
            </div>

            <div class="d-none d-lg-block ms-auto">
                <a href="bookings.php" class="btn btn-gold px-4 py-2">Book Now</a>
            </div>

        </div>
    </nav>