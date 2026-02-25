@include('user.header')

<link rel="stylesheet" href="{{ asset('css/user/home.css') }}">

<!-- FULL WIDTH HERO SECTION -->
<div id="homeCarousel" class="carousel slide carousel-fade hero-carousel" 
     data-bs-ride="carousel" data-bs-interval="4000">

    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active position-relative">
            <img src="{{ asset('images/carousel1.png') }}" class="d-block w-100" alt="">
            <div class="hero-overlay"></div>
            <div class="carousel-caption hero-caption">
                <h1 class="fw-bold">Luxury Bridal Makeup</h1>
                <p>Make your special day unforgettable</p>
                <a href="/book-appointment" class="btn btn-hero">Book Appointment</a>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item position-relative">
            <img src="{{ asset('images/Blowdry.png') }}" class="d-block w-100" alt="">
            <div class="hero-overlay"></div>
            <div class="carousel-caption hero-caption">
                <h1 class="fw-bold">Professional Hair Styling ✨</h1>
                <p>Shine with confidence</p>
                <a href="/book-appointment" class="btn btn-hero">Book Appointment</a>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item position-relative">
            <img src="{{ asset('images/Skin Brightening Treatments.jpg') }}" class="d-block w-100" alt="">
            <div class="hero-overlay"></div>
            <div class="carousel-caption hero-caption">
                <h1 class="fw-bold">Glow Skin Treatments 🌸</h1>
                <p>Reveal your natural beauty</p>
                <a href="/book-appointment" class="btn btn-hero">Book Appointment</a>
            </div>
        </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

<!-- CONTENT SECTION START -->
<div class="container mt-5">

    <!-- Quick Stats -->
    <div class="row g-4 text-center">

        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card p-4">
                <i class="bi bi-calendar-check fs-1 text-danger"></i>
                <h5 class="mt-2">My Appointments</h5>
                <p class="text-muted">{{ $appointmentsCount }} Upcoming</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card p-4">
                <i class="bi bi-gift fs-1 text-danger"></i>
                <h5 class="mt-2">Active Offers</h5>
                <p class="text-muted">{{ $activeOffersCount }} Available</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card p-4">
                <i class="bi bi-bag-heart fs-1 text-danger"></i>
                <h5 class="mt-2">My Orders</h5>
                <p class="text-muted">{{ $ordersCount }} Products</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card p-4">
                <i class="bi bi-bell fs-1 text-danger"></i>
                <h5 class="mt-2">Notifications</h5>
                <p class="text-muted">{{ $notificationsCount }} New</p>
            </div>
        </div>

    </div>


    <!-- Premium Services -->
    <div class="mt-5 text-center">
        <h2 class="fw-bold section-title mb-4">Our Premium Services ✨</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card service-card h-100">
                    <img src="{{ asset('images/Occasional Party Makeup.jpg') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Bridal Makeup</h5>
                        <p class="card-text text-muted">
                            Luxury bridal transformation with premium products.
                        </p>
                        <a href="/book-appointment" class="btn btn-book">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card h-100">
                    <img src="{{ asset('images/Permanent Hair Straightening.jpg') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Hair Styling</h5>
                        <p class="card-text text-muted">
                            Professional hair styling for every occasion.
                        </p>
                        <a href="/book-appointment" class="btn btn-book">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card h-100">
                    <img src="{{ asset('images/skin_care.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Skin Treatment</h5>
                        <p class="card-text text-muted">
                            Glow enhancing skin care therapies.
                        </p>
                        <a href="/book-appointment" class="btn btn-book">Book Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
<!-- WHY CHOOSE US SECTION -->
<div class="why-section py-5 mt-5">

    <div class="container text-center">

        <h2 class="fw-bold mb-4 section-title">Why Choose Us 💖</h2>
        <p class="text-muted mb-5">
            We provide premium beauty services with professional care and hygiene standards.
        </p>

        <div class="row g-4">

            <!-- Premium Products -->
            <div class="col-md-3 col-sm-6">
                <div class="card why-card h-100 p-4">
                    <div class="why-icon mb-3">
                        <i class="bi bi-gem"></i>
                    </div>
                    <h5 class="fw-bold">Premium Products</h5>
                    <p class="text-muted">
                        We use high-quality branded beauty products for flawless results.
                    </p>
                </div>
            </div>

            <!-- Certified Artists -->
            <div class="col-md-3 col-sm-6">
                <div class="card why-card h-100 p-4">
                    <div class="why-icon mb-3">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="fw-bold">Certified Artists</h5>
                    <p class="text-muted">
                        Our experienced and certified makeup professionals ensure perfection.
                    </p>
                </div>
            </div>

            <!-- Hygiene -->
            <div class="col-md-3 col-sm-6">
                <div class="card why-card h-100 p-4">
                    <div class="why-icon mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold">100% Hygiene</h5>
                    <p class="text-muted">
                        Clean tools and sanitized environment for your safety and comfort.
                    </p>
                </div>
            </div>

            <!-- Customer Satisfaction -->
            <div class="col-md-3 col-sm-6">
                <div class="card why-card h-100 p-4">
                    <div class="why-icon mb-3">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h5 class="fw-bold">Customer Satisfaction</h5>
                    <p class="text-muted">
                        We focus on delivering happiness and confidence to every client.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- CONTENT SECTION END -->
@include('user.footer')

        