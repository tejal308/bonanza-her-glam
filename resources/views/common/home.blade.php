{{-- Include Header --}}
@include('common.header')

<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<main class="main-content">

    {{-- HERO SECTION --}}
    <section class="hero" style="
        position: relative;
        background: url('{{ asset('images/salon-banner.jpg') }}') center/cover no-repeat;
        padding: 140px 0;
        text-align: center;
    ">

        {{-- Dark overlay --}}
        <div style="
            position:absolute;
            top:0; left:0;
            width:100%; height:100%;
            background: rgba(0,0,0,0.55);
        "></div>

        <div class="container" style="position:relative; z-index:2;">

            {{-- Welcome text --}}
            <h1 style="
                font-size:52px;
                font-weight:800;
                color:#fff;
                letter-spacing:2px;
            ">
                @if(Session::has('user_id'))
                    Welcome, {{ Session::get('user_name') }} 💖
                @else
                    Welcome to BONANZA
                @endif
            </h1>

            <p style="
                font-size:22px;
                margin:20px 0;
                color:#f2c6d6;
            ">
                Premium Beauty & Salon Services
            </p>

            {{-- Appointment button with login check --}}
            @if(Session::has('user_id'))
                <a href="/appointments/create"
                   style="
                   background:#e91e63;
                   padding:14px 34px;
                   color:white;
                   border-radius:30px;
                   font-size:18px;
                   text-decoration:none;
                   display:inline-block;
                   ">
                   Book Appointment
                </a>
            @else
                
            @endif

        </div>
    </section>


    {{-- OUR SERVICES --}}
<section style="padding:90px 0; text-align:center;">
    <div class="container">
        <h2 style="font-weight:700;">Our Services</h2>
        <p style="color:#777;">Luxury beauty care just for you</p>

        <div class="row mt-5">

            {{-- Hair Styling --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">

                    <div id="hairCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img src="{{ asset('images/hair_styaling.png') }}" class="d-block w-100" alt="Hair 1">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/hair_styaling2.png') }}" class="d-block w-100" alt="Hair 2">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/hair_styaling3.png') }}" class="d-block w-100" alt="Hair 3">
                            </div>

                        </div>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">Hair Styling</h5>
                        <p class="card-text">
                            Trendy haircuts, global coloring, keratin & smoothening treatments.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Skin Care --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">

                    <div id="skinCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img src="{{ asset('images/skin_care.png') }}" class="d-block w-100">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/skin_care2.png') }}" class="d-block w-100">
                            </div>

                        </div>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">Skin Care</h5>
                        <p class="card-text">
                            Premium facials, glow therapy & anti-aging treatments.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Makeup --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">

                    <div id="makeupCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img src="{{ asset('images/makeup.png') }}" class="d-block w-100">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/Occasional Party Makeup.jpg') }}" class="d-block w-100">
                            </div>

                        </div>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">Makeup</h5>
                        <p class="card-text">
                            Bridal & party makeup by professional artists.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Nails --}}
            <div class="col-md-3">
                <div class="card shadow-sm border-0">

                    <div id="nailCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img src="{{ asset('images/nails.png') }}" class="d-block w-100">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/Nail Shaping.jpg') }}" class="d-block w-100">
                            </div>

                        </div>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">Nail Studio</h5>
                        <p class="card-text">
                            Manicure, pedicure & creative nail art designs.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
    {{-- PRODUCTS WE USE --}}
<section class="products-wrapper">
    <div class="container">

        <h1 class="main-title text-center mb-5">Products We Use</h1>

        <div class="row">

            {{-- Product 1 --}}
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">

                    <div class="product-img">
                        <img src="{{ asset('images/L’Oréal Professionnel Liss Unlimited Serum.jpg') }}" class="img-fluid">
                    </div>

                    <div class="product-content">
                        <h6>L’Oréal Professionnel Liss Unlimited Serum</h6>

                        <p class="product-desc">
                            Controls frizz and adds silky smooth shine while protecting against humidity.
                        </p>

                        <div class="product-price">
                            ₹900.00
                        </div>

                    </div>

                </div>
            </div>

            {{-- Product 2 --}}
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">

                    <div class="product-img">
                        <img src="{{ asset('images/TRESemmé Keratin Smooth Heat Protection Spray.jfif') }}" class="img-fluid">
                    </div>

                    <div class="product-content">
                        <h6>Schwarzkopf Osis+ Hair Wax</h6>

                        <p class="product-desc">
                            Flexible hold and natural texture without making hair stiff.
                        </p>

                        <div class="product-price">
                            ₹3000.00
                        </div>

                    </div>

                </div>
            </div>

            {{-- Product 3 --}}
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">

                    <div class="product-img">
                        <img src="{{ asset('images/Wella EIMI Sculpt Force Gel.jfif') }}" class="img-fluid">
                    </div>

                    <div class="product-content">
                        <h6>Wella EIMI Sculpt Force Gel</h6>

                        <p class="product-desc">
                            Extra strong hold gel that keeps hairstyles intact for long hours.
                        </p>

                        <div class="product-price">
                            ₹900.00
                        </div>

                    </div>

                </div>
            </div>

            {{-- Product 4 --}}
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">

                    <div class="product-img">
                        <img src="{{ asset('images/Matrix Style Link Smooth Setter Cream.jpg') }}" class="img-fluid">
                    </div>

                    <div class="product-content">
                        <h6>Matrix Style Link Smooth Setter Cream</h6>

                        <p class="product-desc">
                            Smoothening styling cream that controls frizz and makes blow-drying easier.
                        </p>

                        <div class="product-price">
                            ₹900.00
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

    {{-- HOW APPOINTMENT WORKS --}}
<section class="appointment-section">
            <div class="container text-center">
            <h2>How Appointment Works</h2>
            <p>Simple & easy steps</p>

            <div class="row mt-5">
                <div class="col-md-4">
                    <h4>1️⃣ Book Online</h4>
                    <p>Select date & time</p>
                </div>
                <div class="col-md-4">
                    <h4>2️⃣ Visit Salon</h4>
                    <p>Relax & enjoy</p>
                </div>
                <div class="col-md-4">
                    <h4>3️⃣ Get Styled</h4>
                    <p>Feel confident & beautiful</p>
                </div>
            </div>
        </div>
    </section>


    {{-- CLIENT REVIEWS --}}
    <section style="padding:90px 0; background:#fdf5f5;">
        <div class="container text-center">
            <h2>What Our Clients Say</h2>

            <div class="row mt-4">
                <div class="col-md-4">
                    “Best salon experience ever 💕”
                </div>
                <div class="col-md-4">
                    “Staff is very professional & friendly”
                </div>
                <div class="col-md-4">
                    “Perfect bridal makeup ❤️”
                </div>
            </div>
        </div>
    </section>
    

</main>

{{-- Include Footer --}}
@include('common.footer')
