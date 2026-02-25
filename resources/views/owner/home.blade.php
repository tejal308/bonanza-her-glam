@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/home.css') }}">

<div class="owner-home">

    <!-- Welcome Section -->
    <section class="welcome-section text-center">
        <h2>Welcome Back, Owner 👑</h2>
        <p>Manage your beauty empire efficiently & smartly ✨</p>
    </section>

    <!-- Dashboard Cards -->
    <div class="container mt-5">
        <div class="row g-4">

            <div class="col-md-3">
                <div class="dashboard-card">
                    <i class="bi bi-people"></i>
                    <h5>Total Users</h5>
                    <h3>{{ $totalUsers }}</h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="dashboard-card">
                    <i class="bi bi-calendar-check"></i>
                    <h5>Appointments</h5>
                    <h3>{{ $totalAppointments }}</h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="dashboard-card">
                    <i class="bi bi-box-seam"></i>
                    <h5>Products</h5>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="dashboard-card">
                    <i class="bi bi-tags"></i>
                    <h5>Active Offers</h5>
                    <h3>{{ $totalOffers }}</h3>
                </div>
            </div>

            <div class="col-md-3">
            <div class="dashboard-card">
                <i class="bi bi-scissors"></i>
                <h5>Services</h5>
                <h3>{{ $totalServices }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card">
                <i class="bi bi-star-fill"></i>
                <h5>Reviews</h5>
                <h3>{{ $totalReviews }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card">
                <i class="bi bi-bell-fill"></i>
                <h5>Notifications</h5>
                <h3>{{ $totalNotifications }}</h3>
            </div>
        </div>

        </div>
    </div>

</div>

@include('owner.footer')
