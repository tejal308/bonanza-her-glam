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
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/owner/register.css') }}">

<div class="container register-section">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card register-card">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4 register-title">
                        Owner Registration 👑
                    </h3>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('owner.register.store') }}" method="POST">
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" 
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter owner name"
                                   value="{{ old('name') }}">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" 
                                   name="email"
                                   class="form-control"
                                   placeholder="Enter email"
                                   value="{{ old('email') }}">
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" 
                                   name="phone"
                                   class="form-control"
                                   placeholder="Enter 10 digit number"
                                   value="{{ old('phone') }}">
                        </div>

                        <!-- Password -->
                        <div class="mb-3 position-relative">
                            <label class="form-label">Password</label>
                            <input type="password" 
                                name="password"
                                id="password"
                                class="form-control pe-5"
                                placeholder="Enter password">
                            <i class="bi bi-eye-slash toggle-password"
                            onclick="togglePassword('password', this)"></i>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3 position-relative">
                            <label class="form-label">Confirm Password</label>
                            <input type="password"
                                name="password_confirmation"
                                id="confirm_password"
                                class="form-control pe-5"
                                placeholder="Confirm password">
                            <i class="bi bi-eye-slash toggle-password"
                            onclick="togglePassword('confirm_password', this)"></i>
                        </div>

                        <button type="submit" class="btn btn-glam w-100">
                            Register Owner 👑
                        </button>

                        <div class="text-center mt-3">
                            <small>
                                Already Registered?
                                <a href="{{ route('owner.login') }}" 
                                   class="text-decoration-none fw-bold"
                                   style="color:#e91e63;">
                                    Login Here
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
function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
