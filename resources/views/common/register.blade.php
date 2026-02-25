@include('common.header')

<link rel="stylesheet" href="{{ asset('css/register.css') }}">

<div class="container register-section">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card register-card">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4 register-title">
                        Create Your Glam Account ✨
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

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" 
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter your name"
                                   value="{{ old('name') }}">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" 
                                   name="email"
                                   class="form-control"
                                   placeholder="Enter your email"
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


                        <!-- Register Button -->
                        <button type="submit" class="btn btn-glam w-100">
                            Register Now 💖
                        </button>

                        <!-- Login Link -->
                        <div class="text-center mt-3">
                            <small>
                                Already have an account?
                                <a href="{{ route('login') }}" 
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

@include('common.footer')
