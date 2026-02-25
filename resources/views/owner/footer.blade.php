<link rel="stylesheet" href="{{ asset('css/owner/footer.css') }}">
</head>
<body>

<footer class="admin-footer">
    <div class="footer-accent"></div>

    <div class="container">
        <div class="row align-items-start">

            <!-- Brand -->
            <div class="col-md-4">
                <div class="footer-logo">BONANZA</div>
                <div class="footer-sub">ADMIN PANEL</div>
                <p class="footer-tagline">Manage Your Beauty Empire Efficiently</p>
            </div>

            <!-- Admin Quick Links -->
            <div class="col-md-4 footer-links">
                <a href="/owner/home">Dashboard</a>
                <a href="/owner/users">User Details</a>
                <a href="/owner/appointments">Appointments</a>
                <a href="/services">Services</a>
                <a href="/products">Products</a>
                <a href="/offers">Offers</a>
            </div>

            <!-- System Info -->
            <div class="col-md-4 footer-system">
                <span class="system-title">SYSTEM</span>
                    <a href="/owner/profile">Profile</a>
                    <a href="/notifications">Notifications</a>
                    <a href="/owner/contact-messages">Reviews</a>
                    <a href="/owner/logout">Logout</a>
            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} Bonanza Her Glam Admin Panel. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
