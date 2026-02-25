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
</head>
<body>
<link rel="stylesheet" href="{{ asset('css/login.css') }}">

<div class="container login-section">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card login-card">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4 login-title">
                        Welcome Back Owner 👑
                    </h3>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('owner.login.store') }}" method="POST">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" 
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Enter your email">

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <div class="input-group">
                                <input type="password" 
                                       name="password"
                                       id="login_password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter password">

                                <button type="button" 
                                        class="btn btn-outline-secondary"
                                        onclick="togglePassword()">
                                    <i id="toggleIcon" class="bi bi-eye-slash"></i>
                                </button>
                            </div>

                            @error('password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-glam w-100">
                            Login 👑
                        </button>

                        <div class="text-center mt-3">
                            <small>
                                Don't have an account?
                                <a href="{{ route('owner.register') }}" 
                                   class="fw-bold text-decoration-none"
                                   style="color:#e91e63;">
                                    Register Here
                                </a>
                            </small>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById("login_password");
    const icon = document.getElementById("toggleIcon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        passwordInput.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
