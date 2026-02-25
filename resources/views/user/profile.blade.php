@include('user.header')
<link rel="stylesheet" href="{{ asset('css/user/profile.css') }}">

<body class="profile-body">

<main class="profile-main">

    <div class="profile-card">

        <!-- Avatar -->
        <div class="profile-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <!-- Name -->
        <h3 class="profile-name">{{ $user->name }}</h3>
        <p class="profile-email">{{ $user->email }}</p>

        <hr>

        <!-- Details -->
        <div class="profile-details">
            <p>
                <i class="bi bi-telephone-fill"></i>
                <span>{{ $user->phone }}</span>
            </p>

            <p>
                <i class="bi bi-calendar-check-fill"></i>
                <span>{{ $user->created_at->format('F d, Y') }}</span>
            </p>

            <p>
                <i class="bi bi-shield-check"></i>
                @if(strtolower($user->status) == 'active')
                    <span class="badge bg-danger">Inactive</span>
                @else
                    <span class="badge bg-success">Active</span>
                @endif
            </p>
        </div>

    </div>

</main>

@include('user.footer')

</body>
