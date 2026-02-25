<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Bonanza Her Glam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/owner/header.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">

        <!-- Brand -->
        <a class="navbar-brand brand-box" href="{{ route('owner.home') }}">
            <img src="{{ asset('images/logo1.jpg') }}" alt="Bonanza Logo">
            <div>
                <div class="brand-title">BONANZA</div>
                <div class="brand-sub">ADMIN PANEL</div>
                <div class="tagline">Manage Your Beauty Empire ✨</div>
            </div>
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('owner.home') }}">
                         Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('owner.users') }}">
                         User Details
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('owner.appointments') }}">
                        Appointment
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('services.index') }}">
                    Service
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        Products
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('offers.index') }}">
                        Offers
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('owner.contact.messages') }}">
                         Reviews
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('notifications.index') }}">
                        Notifications
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('owner.profile') }}">
                        Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('owner.logout') }}" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

