<?php include 'header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<meta name="description"
    content="Luxury hotel in Ibadan, Nigeria. Book Super Deluxe, Royal Deluxe Plus, or Executive Suite at Plot 1 Suites for a comfortable and elegant stay.">
<meta name="keywords" content="luxury hotel Ibadan, Plot 1 Suites, hotel in Oyo State, book hotel Nigeria">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    /* 1. Apply Poppins Font and Global Styling */
    body {
        font-family: 'Poppins', sans-serif;
    }

    /* 2. Custom Gold Button Styling (ensure this is defined, or copied from your main CSS/Header) */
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

    /* 3. Floating CTA color update (was blue/primary) and responsiveness */
    .book-now-btn {
        background-color: #d4af37 !important;
        /* Gold Base */
        border-color: #d4af37 !important;
        color: #000 !important;
        font-weight: 600;
        width: 90%;
        /* Make it wider on small screens */
        left: 5%;
        padding: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Hero Section (if background image is set via CSS, ensure it's responsive) */
    .hero {
        min-height: 80vh;
        /* Adjust height for impact */
        background-size: cover;
        background-position: center;
        position: relative;
    }

    /* Back to Top button styling */
    #backToTop {
        position: fixed;
        bottom: 90px;
        /* Move up to avoid conflict with floating CTA on mobile */
        right: 20px;
        display: none;
        z-index: 998;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    @media (min-width: 768px) {
        #backToTop {
            bottom: 20px;
            /* Reset position on desktop */
        }
    }
</style>

<div class="hero d-flex align-items-center justify-content-center text-white text-center" data-aos="fade-in">
    <div class="overlay"></div>
    <div class="content">
        <h1 class="display-4 fw-bold">Welcome to Plot 1 Suites</h1>
        <p class="lead">Choose comfort. Choose class. Choose Plot 1 Suites in Ibadan.</p>
        <a href="bookings.php" class="btn btn-gold mt-3 px-4 py-2">Book Now</a>
    </div>
</div>

<a href="bookings.php" class="btn btn-gold book-now-btn fixed-bottom d-md-none" data-aos="zoom-in">Book Now</a>

<section class="luxury-carousel bg-light py-5" aria-label="Room gallery">
    <h3 class="text-center mb-4 fw-bold">Our Rooms</h3>
    <div class="container">
        <div class="swiper luxurySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="images/plot16.jpg" class="img-fluid rounded shadow"
                        alt="Super Deluxe Room at Plot 1 Suites" loading="lazy">
                </div>
                <div class="swiper-slide">
                    <img src="images/plot15.jpg" class="img-fluid rounded shadow"
                        alt="Royal Deluxe Plus Room at Plot 1 Suites" loading="lazy">
                </div>
                <div class="swiper-slide">
                    <img src="images/plot14.jpg" class="img-fluid rounded shadow" alt="Executive Suite at Plot 1 Suites"
                        loading="lazy">
                </div>
                <div class="swiper-slide">
                    <img src="images/plot13.jpg" class="img-fluid rounded shadow" alt="Luxury Room at Plot 1 Suites"
                        loading="lazy">
                </div>
                <div class="swiper-slide">
                    <img src="images/plot12.jpg" class="img-fluid rounded shadow" alt="Premium Room at Plot 1 Suites"
                        loading="lazy">
                </div>
                <div class="swiper-slide">
                    <img src="images/plot11.jpg" class="img-fluid rounded shadow" alt="Comfort Room at Plot 1 Suites"
                        loading="lazy">
                </div>
            </div>
            <div class="swiper-button-next" aria-label="Next slide"></div>
            <div class="swiper-button-prev" aria-label="Previous slide"></div>
        </div>
    </div>
</section>

<h2 class="mt-5 pt-4 h2-4 text-center fw-bold h-font" id="facilities">Our Facilities</h2>
<div class="container">
    <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
        <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="images/wifi.jpg" width="80px" alt="Free Wi-Fi at Plot 1 Suites" loading="lazy">
            <h5 class="mt-3">Wi-Fi</h5>
        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="images/restaurant.jpg" width="80px" alt="Restaurant at Plot 1 Suites" loading="lazy">
            <h5 class="mt-3">Restaurant</h5>
        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="images/bar.jpg" width="80px" alt="Bar at Plot 1 Suites" loading="lazy">
            <h5 class="mt-3">Bar</h5>
        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
            <img src="images/pool.jpg" width="80px" alt="Swimming Pool at Plot 1 Suites" loading="lazy">
            <h5 class="mt-3">Pool</h5>
        </div>
    </div>
</div>

<section id="about" class="py-5 bg-white" data-aos="fade-up">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="images/outside.jpg" alt="Exterior of Plot 1 Suites in Ibadan" class="img-fluid rounded shadow"
                    loading="lazy">
            </div>
            <div class="col-md-6">
                <h2>About Plot 1 Suites</h2>
                <p class="lead">Welcome to Plot 1 Suites — luxury and comfort in the heart of Ibadan, Nigeria.</p>
                <p>Our hotel offers a perfect blend of elegance, serenity, and convenience for business and leisure
                    travelers. Enjoy world-class services, beautifully furnished rooms, and attentive staff to make your
                    stay unforgettable.</p>
                <ul>
                    <li>🌟 <strong>Vision:</strong> Redefining hospitality in Oyo State.</li>
                    <li>💡 <strong>Values:</strong> Excellence, Warmth, Integrity, Comfort.</li>
                    <li>🏆 <strong>Why Us?</strong> Prime location, top-rated service, premium amenities.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<h3 class="text-center mb-4 fw-bold">Our Classes of Rooms</h3>

<section class="room-section py-5" id="rooms" data-aos="zoom-in">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="images/plot13.jpg" class="img-fluid rounded shadow" alt="Super Deluxe Room at Plot 1 Suites"
                    loading="lazy">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">Super Deluxe Room</h2>
                <p class="text-muted">A cozy room with all modern facilities for a relaxing stay.</p>
                <h4 class="text-gold mb-3">₦25,000 <small class="fs-6 text-muted">per night</small></h4>
                <h6>Facilities:</h6>
                <ul class="list-inline">
                    <li class="list-inline-item badge bg-light text-dark">Wi-Fi</li>
                    <li class="list-inline-item badge bg-light text-dark">Television</li>
                    <li class="list-inline-item badge bg-light text-dark">AC</li>
                    <li class="list-inline-item badge bg-light text-dark">Room Heater</li>
                    <li class="list-inline-item badge bg-light text-dark">Parking</li>
                    <li class="list-inline-item badge bg-light text-dark">Restaurant</li>
                    <li class="list-inline-item badge bg-light text-dark">Swimming Pool</li>
                </ul>
                <a href="bookings.php" class="btn btn-gold mt-3 px-4 py-2">Book Now</a>
            </div>
        </div>
    </div>
</section>

<section class="room-section py-5 bg-light" data-aos="fade-right">
    <div class="container">
        <div class="row align-items-center flex-md-row-reverse">
            <div class="col-md-6">
                <img src="images/plot12.jpg" class="img-fluid rounded shadow"
                    alt="Royal Deluxe Plus Room at Plot 1 Suites" loading="lazy">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">Royal Deluxe Plus</h2>
                <p class="text-muted">Spacious and comfortable with a stunning view.</p>
                <h4 class="text-gold mb-3">₦30,000 <small class="fs-6 text-muted">per night</small></h4>
                <h6>Facilities:</h6>
                <ul class="list-inline">
                    <li class="list-inline-item badge bg-light text-dark">Wi-Fi</li>
                    <li class="list-inline-item badge bg-light text-dark">Television</li>
                    <li class="list-inline-item badge bg-light text-dark">AC</li>
                    <li class="list-inline-item badge bg-light text-dark">Room Heater</li>
                    <li class="list-inline-item badge bg-light text-dark">Parking</li>
                    <li class="list-inline-item badge bg-light text-dark">Restaurant</li>
                    <li class="list-inline-item badge bg-light text-dark">Swimming Pool</li>
                </ul>
                <a href="bookings.php" class="btn btn-gold mt-3 px-4 py-2">Book Now</a>
            </div>
        </div>
    </div>
</section>

<section class="room-section py-5" data-aos="zoom-out">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="images/plot15.jpg" class="img-fluid rounded shadow" alt="Executive Suite at Plot 1 Suites"
                    loading="lazy">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">Executive Suite</h2>
                <p class="text-muted">Elegant suite with additional living space and premium comfort.</p>
                <h4 class="text-gold mb-3">₦40,000 <small class="fs-6 text-muted">per night</small></h4>
                <h6>Facilities:</h6>
                <ul class="list-inline">
                    <li class="list-inline-item badge bg-light text-dark">Wi-Fi</li>
                    <li class="list-inline-item badge bg-light text-dark">Television</li>
                    <li class="list-inline-item badge bg-light text-dark">AC</li>
                    <li class="list-inline-item badge bg-light text-dark">Room Heater</li>
                    <li class="list-inline-item badge bg-light text-dark">Parking</li>
                    <li class="list-inline-item badge bg-light text-dark">Fridge</li>
                    <li class="list-inline-item badge bg-light text-dark">Restaurant</li>
                    <li class="list-inline-item badge bg-light text-dark">Swimming Pool</li>
                    <li class="list-inline-item badge bg-light text-dark">Living Room Area</li>
                </ul>
                <a href="bookings.php" class="btn btn-gold mt-3 px-4 py-2">Book Now</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container text-center">
        <h3 class="mb-4">Why Choose Plot 1 Suites?</h3>
        <div class="row">
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3">
                    <i class="fas fa-award fa-3x text-gold mb-3"></i>
                    <h4 class="fw-bold">500+</h4>
                    <p class="text-muted">Happy Guests</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3">
                    <i class="fas fa-star fa-3x text-gold mb-3"></i>
                    <h4 class="fw-bold">4.8/5</h4>
                    <p class="text-muted">Average Rating</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3">
                    <i class="fas fa-clock fa-3x text-gold mb-3"></i>
                    <h4 class="fw-bold">24/7</h4>
                    <p class="text-muted">Customer Support</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3">
                    <i class="fas fa-shield-alt fa-3x text-gold mb-3"></i>
                    <h4 class="fw-bold">100%</h4>
                    <p class="text-muted">Secure Booking</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="location" class="py-5 bg-light" data-aos="fade-up">
    <div class="container">
        <h2 class="text-center mb-4">Find Us</h2>
        <h5 class="text-center"><i class="fas fa-map-marker-alt me-2"></i>Plot 1, Adjacent Road 3, Omolayo, Akobo, Oyo
            State, Nigeria</h5>
        <div class="row mt-4">
            <div class="col-12">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.123456789!2d3.933456!3d7.429123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sPlot%201%2C%20Akobo%2C%20Ibadan!5e0!3m2!1sen!2sng!4v1698765432100!5m2!1sen!2sng"
                    width="100%" height="450" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy"
                    aria-label="Map of Plot 1 Suites"></iframe>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-5 bg-white" data-aos="fade-up">
    <div class="container">
        <h2 class="text-center mb-4">Contact Us</h2>
        <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
                <h5><i class="fas fa-phone me-2"></i>Phone</h5>
                <p>+234 803 535 0939</p>
                <h5><i class="fas fa-envelope me-2"></i>Email</h5>
                <p>plot1suites@gmail.com</p>
            </div>
            <div class="col-md-6">
                <h5><i class="fas fa-paper-plane me-2"></i>Send Us a Message</h5>
                <div class="alert alert-success d-none" id="success-message">Message sent successfully!</div>
                <form id="contact-form">
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-user me-1"></i>Full Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label"><i class="fas fa-envelope me-1"></i>Email Address</label>
                        <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label"><i class="fas fa-comment-alt me-1"></i>Message</label>
                        <textarea class="form-control" id="message" rows="4" placeholder="Your Message..."
                            required></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold"><i class="fas fa-paper-plane me-1"></i>Send
                        Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="newsletter" class="py-5 bg-light text-center">
    <div class="container">
        <h2 class="mb-4">Stay Updated with Plot 1 Suites</h2>
        <p>Subscribe to our newsletter for exclusive offers and updates.</p>
        <form class="d-flex justify-content-center" id="newsletter-form">
            <input type="email" class="form-control w-50 me-2" placeholder="Enter your email" required>
            <button type="submit" class="btn btn-gold">Subscribe</button>
        </form>
        <div class="alert alert-success d-none mt-3" id="newsletter-success">Subscribed successfully!</div>
    </div>
</section>


<section id="testimonials" class="bg-white py-5" data-aos="fade-down">
    <div class="container">
        <h2 class="text-center mb-4">What Our Guests Say</h2>
        <div class="row">
            <div class="col-md-4">
                <blockquote class="border-start ps-3">
                    <span class="stars" style="color: #d4af37;">★★★★★</span>
                    <p>"Absolutely loved my stay at Plot 1 Suites!" – Sarah A.</p>
                </blockquote>
            </div>
            <div class="col-md-4">
                <blockquote class="border-start ps-3">
                    <span class="stars" style="color: #d4af37;">★★★★★</span>
                    <p>"Clean rooms, great service, 10/10!" – Michael B.</p>
                </blockquote>
            </div>
            <div class="col-md-4">
                <blockquote class="border-start ps-3">
                    <span class="stars" style="color: #d4af37;">★★★★★</span>
                    <p>"I’ll definitely come back again." – Lola O.</p>
                </blockquote>
            </div>
        </div>
        <div class="text-center mt-4">
            <p>Share your experience with us!</p>
            <a href="https://g.page/r/plot1suites/review" class="btn btn-gold" target="_blank">Leave a Review</a>
        </div>
        <div class="mt-4" id="google-reviews-widget">
        </div>
    </div>
</section>


<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        What are your check-in and check-out times?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Check-in is at **1:00 PM** and check-out is at **12:00 PM**. Early check-in and late check-out
                        may be
                        available upon request.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq2">
                        Do you offer airport shuttle service?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, we offer airport pickup and drop-off services at an additional cost. Please contact us to
                        arrange.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<a href="https://wa.me/2348035350939" class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<style>
    /* WhatsApp Float styling (kept original) */
    .whatsapp-float {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 80px;
        right: 20px;
        background-color: #25d366;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .whatsapp-float:hover {
        background-color: #128C7E;
        color: white;
        transform: scale(1.1);
    }
</style>


<div id="preloader">
    <div class="spinner"></div>
</div>

<style>
    /* Preloader styling (kept original) */
    #preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #d4af37;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

<script>
    /* Preloader script (kept original) */
    window.addEventListener('load', function () {
        document.getElementById('preloader').style.display = 'none';
    });
</script>

<button id="backToTop" class="btn btn-gold" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
    /* Back to Top script (kept original logic) */
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    });
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

<?php include 'footer.php'; ?>

<script>
    // Swiper Initialization
    var swiper = new Swiper(".luxurySwiper", {
        slidesPerView: 3,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            992: { // Added a breakpoint for better tablet viewing
                slidesPerView: 3,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            576: {
                slidesPerView: 1,
                spaceBetween: 10,
            }
        }
    });

    // Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Contact Form Submission (Simple JS placeholder)
    document.getElementById('contact-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const successMessage = document.getElementById('success-message');
        successMessage.classList.remove('d-none');
        this.reset();
        setTimeout(() => successMessage.classList.add('d-none'), 3000);
    });

    // Newsletter Form Submission (Simple JS placeholder)
    document.getElementById('newsletter-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const successMessage = document.getElementById('newsletter-success');
        successMessage.classList.remove('d-none');
        this.reset();
        setTimeout(() => successMessage.classList.add('d-none'), 3000);
    });
</script>