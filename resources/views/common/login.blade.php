@include('common.header')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">

<div class="container login-section">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card login-card">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4 login-title">
                        Welcome Back Glam Queen ✨
                    </h3>

                    {{-- Invalid Login Error --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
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
                            Login 💖
                        </button>

                        <div class="text-center mt-3">
                            <small>
                                Don't have an account?
                                <a href="{{ route('register') }}" 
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

@include('common.footer')
