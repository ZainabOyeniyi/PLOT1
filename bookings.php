<?php session_start(); ?>
<?php include 'header.php'; ?>

<!-- Meta Tags for SEO -->
<meta name="description"
    content="Book your luxury room at Plot 1 Suites, Ibadan. Easy online booking for Super Deluxe, Royal Deluxe Plus, and Executive Suite rooms.">
<meta name="keywords" content="book hotel Ibadan, Plot 1 Suites booking, luxury hotel reservation Nigeria">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    .booking-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/plot12.jpg') center center/cover no-repeat;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        margin-bottom: 50px;
    }

    .booking-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-bottom: 50px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control,
    .form-select {
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        font-size: 15px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }

    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #f2d06b 100%);
        border: none;
        color: #000;
        font-weight: 600;
        padding: 15px 30px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
        color: #000;
    }

    .price-display {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
        border-left: 4px solid #d4af37;
    }

    .price-label {
        font-size: 14px;
        color: #666;
        margin-bottom: 5px;
    }

    .price-value {
        font-size: 24px;
        font-weight: 700;
        color: #d4af37;
    }

    .error-message {
        color: #dc3545;
        font-size: 14px;
        margin-top: 8px;
        display: none;
        padding: 10px;
        background: #f8d7da;
        border-radius: 5px;
        border-left: 3px solid #dc3545;
    }

    .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #d4af37;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .room-info-card {
        background: #fff;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .room-info-card:hover {
        border-color: #d4af37;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
    }

    .section-title {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
        text-align: center;
    }

    .section-subtitle {
        color: #666;
        text-align: center;
        margin-bottom: 40px;
    }

    .info-icon {
        color: #d4af37;
        margin-right: 8px;
    }

    .required-field::after {
        content: " *";
        color: #dc3545;
    }

    .booking-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
    }

    .booking-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(to right, #d4af37 50%, #e9ecef 50%);
        z-index: 0;
    }

    .step {
        flex: 1;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        background: white;
        border: 3px solid #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .step.active .step-circle {
        background: #d4af37;
        border-color: #d4af37;
        color: white;
    }

    .step-label {
        font-size: 12px;
        color: #666;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .booking-container {
            padding: 20px;
        }

        .booking-steps {
            flex-direction: column;
            gap: 15px;
        }

        .booking-steps::before {
            display: none;
        }
    }
</style>

<!-- Hero Section -->
<div class="booking-hero" data-aos="fade-in">
    <div>
        <h1 class="display-4 fw-bold">Book Your Stay</h1>
        <p class="lead">Experience luxury and comfort at Plot 1 Suites</p>
    </div>
</div>

<div class="container mb-5">
    <!-- Booking Steps -->
    <div class="booking-steps" data-aos="fade-up">
        <div class="step active">
            <div class="step-circle">1</div>
            <div class="step-label">Guest & Room Details</div>
        </div>
        <div class="step">
            <div class="step-circle">2</div>
            <div class="step-label">Payment</div>
        </div>
    </div>

    <div class="row">
        <!-- Booking Form -->
        <div class="col-lg-8">
            <div class="booking-container" data-aos="fade-right">
                <h2 class="section-title">Reservation Details</h2>
                <p class="section-subtitle">Fill in your information to complete your booking</p>

                <form id="bookingForm" method="POST">
                    <!-- Guest Information -->
                    <div class="room-info-card">
                        <h5 class="mb-3"><i class="fas fa-user info-icon"></i>Guest Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required-field">Full Name</label>
                                <input type="text" name="full_name" class="form-control"
                                    placeholder="Enter your full name" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required-field">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" placeholder="+234 800 000 0000"
                                    required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required-field">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="your@email.com"
                                    required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Occupation</label>
                                <input type="text" name="occupation" class="form-control"
                                    placeholder="Your occupation (optional)" />
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="room-info-card">
                        <h5 class="mb-3"><i class="fas fa-calendar-alt info-icon"></i>Booking Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required-field">Check-in Date</label>
                                <input type="date" name="checkin" id="checkin" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required-field">Check-out Date</label>
                                <input type="date" name="checkout" id="checkout" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required-field">Room Type</label>
                                <select name="room_type" id="roomType" class="form-select" required>
                                    <option value="">Select a room type</option>
                                    <option value="super">Super Deluxe - ₦25,000/night</option>
                                    <option value="royal">Royal Deluxe Plus - ₦30,000/night</option>
                                    <option value="suite">Executive Suite - ₦40,000/night</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required-field">Room Number</label>
                                <select name="room_number" id="room_number" class="form-select" required disabled>
                                    <option value="">Select dates and room type first</option>
                                </select>
                                <div class="loading-spinner" id="loading-spinner"></div>
                                <div id="room-error" class="error-message"></div>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Check-in:</strong> 1:00 PM | <strong>Check-out:</strong> 12:00 PM
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="room-info-card">
                        <h5 class="mb-3"><i class="fas fa-credit-card info-icon"></i>Payment Method</h5>
                        <input type="hidden" name="payment_method" value="paystack">
                        <p class="form-control" style="background: #f8f9fa;">Paystack (Card, Bank Transfer, USSD)</p>
                    </div>

                    <!-- Special Requests -->
                    <div class="room-info-card">
                        <h5 class="mb-3"><i class="fas fa-comment-dots info-icon"></i>Special Requests</h5>
                        <textarea name="special_requests" class="form-control" rows="3"
                            placeholder="Any special requests or requirements? (Optional)"></textarea>
                    </div>

                    <!-- Hidden Inputs -->
                    <input type="hidden" name="duration" id="duration">
                    <input type="hidden" name="total_amount_value" id="total_amount_value">

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-gold btn-lg" id="submitBtn">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Payment
                            <span class="loading-spinner ms-2" id="submit-spinner"></span>
                        </button>
                    </div>
                </form>
                <!-- <div class="alert alert-success d-none mt-3" id="booking-success">
                    Booking submitted successfully! A confirmation email will be sent to <span
                        id="summary-email">-</span>. Please <a href="https://g.page/r/plot1suites/review"
                        target="_blank">leave a review</a>.
                </div> -->
            </div>
        </div>

        <!-- Booking Summary -->
        <div class="col-lg-4">
            <div class="booking-container sticky-top" style="top: 20px;" data-aos="fade-left">
                <h5 class="mb-3"><i class="fas fa-receipt info-icon"></i>Booking Summary</h5>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Room Type:</span>
                        <span id="summary-room" class="fw-bold">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Check-in:</span>
                        <span id="summary-checkin" class="fw-bold">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Check-out:</span>
                        <span id="summary-checkout" class="fw-bold">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Duration:</span>
                        <span id="summary-duration" class="fw-bold">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Price per night:</span>
                        <span id="summary-price" class="fw-bold">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Payment Method:</span>
                        <span id="summary-payment" class="fw-bold">Paystack</span>
                    </div>
                </div>
                <hr>
                <div class="price-display">
                    <div class="price-label">Total Amount</div>
                    <div class="price-value" id="summary-total">₦0</div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        Your booking is secure and encrypted
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Confirm Your Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Room:</strong> <span id="modal-room"></span></p>
                <p><strong>Check-in:</strong> <span id="modal-checkin"></span></p>
                <p><strong>Check-out:</strong> <span id="modal-checkout"></span></p>
                <p><strong>Total:</strong> <span id="modal-total"></span></p>
                <p><strong>Payment Method:</strong> Paystack</p>
                <!-- <p class="text-muted">After your stay, <a href="https://g.page/r/plot1suites/review"
                        target="_blank">share your experience</a>.</p> -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Edit</button>
                <button type="button" class="btn btn-gold" id="confirmSubmit">Confirm Booking</button>
            </div>
        </div>
    </div>
</div>

<!-- Google Maps -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Our Location</h2>
        <iframe
            src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=Road%204,%20omolayo%20road,%20akobo%20ibadan%20Nigeria+(Plot1%20Suites)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"
            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
            aria-label="Map of Plot 1 Suites"></iframe>
    </div>
</section>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin: 20px;">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Error:</strong> <?php echo htmlspecialchars($_GET['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

<script>
    const roomPrices = {
        super: 25000,
        royal: 30000,
        suite: 40000
    };

    const roomNames = {
        super: 'Super Deluxe',
        royal: 'Royal Deluxe Plus',
        suite: 'Executive Suite'
    };

    const roomTypeSelect = document.getElementById('roomType');
    const roomNumberSelect = document.getElementById('room_number');
    const checkinInput = document.getElementById('checkin');
    const checkoutInput = document.getElementById('checkout');
    const durationInput = document.getElementById('duration');
    const totalAmountValue = document.getElementById('total_amount_value');
    const roomError = document.getElementById('room-error');
    const loadingSpinner = document.getElementById('loading-spinner');
    const submitBtn = document.getElementById('submitBtn');
    const submitSpinner = document.getElementById('submit-spinner');

    // Summary elements
    const summaryRoom = document.getElementById('summary-room');
    const summaryCheckin = document.getElementById('summary-checkin');
    const summaryCheckout = document.getElementById('summary-checkout');
    const summaryDuration = document.getElementById('summary-duration');
    const summaryPrice = document.getElementById('summary-price');
    const summaryPayment = document.getElementById('summary-payment');
    const summaryTotal = document.getElementById('summary-total');

    // Set minimum dates
    function setMinimumDates() {
        const today = new Date().toISOString().split('T')[0];
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const tomorrowStr = tomorrow.toISOString().split('T')[0];

        checkinInput.min = today;
        checkoutInput.min = tomorrowStr;
    }

    // Update checkout minimum date
    function updateCheckoutMin() {
        if (checkinInput.value) {
            const checkinDate = new Date(checkinInput.value);
            checkinDate.setDate(checkinDate.getDate() + 1);
            checkoutInput.min = checkinDate.toISOString().split('T')[0];
            if (checkoutInput.value && new Date(checkoutInput.value) <= new Date(checkinInput.value)) {
                checkoutInput.value = '';
                showError('Check-out date must be after check-in date.');
            }
        }
    }

    function showError(message) {
        roomError.textContent = message;
        roomError.style.display = 'block';
    }

    function hideError() {
        roomError.textContent = '';
        roomError.style.display = 'none';
    }

    function setLoading(isLoading) {
        loadingSpinner.style.display = isLoading ? 'block' : 'none';
        roomNumberSelect.disabled = isLoading;
    }

    function formatDate(dateStr) {
        if (!dateStr) return '-';
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function updateSummary() {
        const selectedType = roomTypeSelect.value;
        const checkin = checkinInput.value;
        const checkout = checkoutInput.value;

        console.log('Updating summary:', { selectedType, checkin, checkout });

        // Update room type and payment
        summaryRoom.textContent = selectedType ? roomNames[selectedType] : '-';
        summaryPrice.textContent = selectedType ? `₦${roomPrices[selectedType].toLocaleString()}` : '-';
        summaryPayment.textContent = 'Paystack';

        // Update dates
        summaryCheckin.textContent = checkin ? formatDate(checkin) : '-';
        summaryCheckout.textContent = checkout ? formatDate(checkout) : '-';

        // Calculate duration and total
        if (selectedType && checkin && checkout) {
            const checkinDate = new Date(checkin);
            const checkoutDate = new Date(checkout);
            if (isNaN(checkinDate.getTime()) || isNaN(checkoutDate.getTime())) {
                console.error('Invalid dates:', { checkin, checkout });
                showError('Invalid check-in or check-out date.');
                summaryDuration.textContent = '-';
                summaryTotal.textContent = '₦0';
                durationInput.value = '';
                totalAmountValue.value = '';
                return;
            }

            const diffTime = checkoutDate - checkinDate;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            console.log('Calculated duration:', diffDays);

            if (diffDays > 0) {
                const pricePerNight = roomPrices[selectedType];
                const total = diffDays * pricePerNight;

                console.log('Calculated total:', total);

                summaryDuration.textContent = `${diffDays} night${diffDays > 1 ? 's' : ''}`;
                summaryTotal.textContent = `₦${total.toLocaleString()}`;
                durationInput.value = diffDays;
                totalAmountValue.value = total;
            } else {
                console.error('Invalid duration:', diffDays);
                showError('Check-out date must be after check-in date.');
                summaryDuration.textContent = '-';
                summaryTotal.textContent = '₦0';
                durationInput.value = '';
                totalAmountValue.value = '';
            }
        } else {
            console.log('Missing required fields for summary:', { selectedType, checkin, checkout });
            summaryDuration.textContent = '-';
            summaryTotal.textContent = '₦0';
            durationInput.value = '';
            totalAmountValue.value = '';
        }
    }

    async function updateRoomNumbers() {
        const selectedType = roomTypeSelect.value;
        const checkin = checkinInput.value;
        const checkout = checkoutInput.value;

        console.log('Fetching room numbers:', { selectedType, checkin, checkout });

        hideError();
        roomNumberSelect.innerHTML = '<option value="">Select room number</option>';

        if (!selectedType || !checkin || !checkout) {
            console.log('Missing required fields for room numbers:', { selectedType, checkin, checkout });
            roomNumberSelect.disabled = true;
            return;
        }

        if (new Date(checkin) >= new Date(checkout)) {
            console.error('Invalid date range:', { checkin, checkout });
            showError('Check-out date must be after check-in date.');
            roomNumberSelect.disabled = true;
            return;
        }

        setLoading(true);

        try {
            const requestData = { room_type: selectedType, checkin, checkout };
            console.log('Sending request to check_availability.php:', requestData);
            const response = await fetch('check_availability.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify(requestData)
            });

            if (!response.ok) {
                console.error('check_availability.php error:', response.status);
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            console.log('check_availability.php response:', data);

            if (data.error) {
                console.error('Availability error:', data.error);
                showError(data.error);
                roomNumberSelect.disabled = true;
                return;
            }

            const rooms = data.available_rooms;
            if (!rooms || rooms.length === 0) {
                console.error('No available rooms:', data);
                showError('No available rooms for the selected dates and room type.');
                roomNumberSelect.disabled = true;
                return;
            }

            rooms.forEach(roomNum => {
                const option = document.createElement('option');
                option.value = roomNum;
                option.textContent = `Room ${roomNum}`;
                roomNumberSelect.appendChild(option);
            });

            roomNumberSelect.disabled = false;
        } catch (error) {
            console.error('Fetch error:', error);
            showError('Network error. Please check your connection.');
            roomNumberSelect.disabled = true;
        } finally {
            setLoading(false);
        }
    }

    // Form submission
    document.getElementById('bookingForm').addEventListener('submit', function (e) {
        e.preventDefault();

        console.log('Form submitted. Validating...');

        const formData = new FormData(this);
        const formValues = Object.fromEntries(formData);
        console.log('Form data:', formValues);

        if (!roomNumberSelect.value) {
            console.error('Room number not selected');
            showError('Please select a room number.');
            roomNumberSelect.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (!durationInput.value || !totalAmountValue.value) {
            console.error('Missing duration or total amount:', { duration: durationInput.value, total: totalAmountValue.value });
            showError('Please complete all required fields and ensure valid dates.');
            return;
        }

        // Populate modal
        document.getElementById('modal-room').textContent = summaryRoom.textContent;
        document.getElementById('modal-checkin').textContent = summaryCheckin.textContent;
        document.getElementById('modal-checkout').textContent = summaryCheckout.textContent;
        document.getElementById('modal-total').textContent = summaryTotal.textContent;

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        modal.show();
    });

    document.getElementById('confirmSubmit').addEventListener('click', async function () {
        submitSpinner.style.display = 'inline-block';
        submitBtn.disabled = true;

        const formData = new FormData(document.getElementById('bookingForm'));
        formData.append('price_per_night', roomPrices[roomTypeSelect.value]);

        console.log('Submitting booking:', Object.fromEntries(formData));

        try {
            const response = await fetch('process_booking.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            console.log('process_booking.php response:', data);

            if (data.success) {
                // document.getElementById('summary-email').textContent = document.getElementById('email').value;
                // document.getElementById('booking-success').classList.remove('d-none');
                setTimeout(() => {
                    submitSpinner.style.display = 'none';
                    submitBtn.disabled = false;
                    // document.getElementById('booking-success').classList.add('d-none');
                    if (data.redirect) {
                        console.log('Redirecting to:', data.redirect);
                        window.location.href = data.redirect;
                    }
                }, 5000);
            } else {
                console.error('Booking error:', data.error);
                showError(data.error || 'Booking failed. Please try again.');
                submitSpinner.style.display = 'none';
                submitBtn.disabled = false;
            }
        } catch (error) {
            console.error('Network error:', error);
            showError('Network error. Please check your connection.');
            submitSpinner.style.display = 'none';
            submitBtn.disabled = false;
        }
    });

    // Initialize
    setMinimumDates();
    checkinInput.addEventListener('change', () => {
        updateCheckoutMin();
        updateRoomNumbers();
        updateSummary();
    });
    checkoutInput.addEventListener('change', () => {
        updateRoomNumbers();
        updateSummary();
    });
    roomTypeSelect.addEventListener('change', () => {
        updateRoomNumbers();
        updateSummary();
    });
</script>