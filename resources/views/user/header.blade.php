<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bonanza Her Glam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/user/header.css') }}">
</head>
<body>

@php
    $unreadCount = \App\Models\Notification::where('is_read',0)->count();
@endphp

<nav class="navbar navbar-expand-lg user-navbar">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand brand-box" href="{{ route('user.home') }}">
            <img src="{{ asset('images/logo1.jpg') }}" alt="Bonanza Logo">
            <div>
                <div class="brand-title">BONANZA</div>
                <div class="brand-sub">HER GLAM ✨</div>
            </div>
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#userNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="userNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.home') }}">
                         Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.services') }}">
                         Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.products') }}">
                        Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.offers') }}">
                         Offers
                    </a>
                </li>

                <!-- 💅 Book Appointment -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('appointment.services') }}">
                        Book Appointment
                    </a>
                </li>

                <!-- 📅 My Appointment -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('appointment.my') }}">
                        My Appointment
                    </a>
                </li>

                
                <!-- Profile Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle profile-link" href="#"
                       data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        {{ session('user_name') }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('user.profile') }}">
                                <i class="bi bi-person"></i> My Profile
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>

                <!-- 🔔 Notification -->
                <li class="nav-item">
                    <a class="nav-link position-relative" 
                       href="{{ route('user.notifications') }}">

                        <i class="bi bi-bell fs-5"></i>

                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $unreadCount }}
                            </span>
                        @endif

                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
