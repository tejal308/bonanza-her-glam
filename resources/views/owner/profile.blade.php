@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/profile.css') }}">

<body class="profile-body">

<main class="profile-main">

    <div class="profile-card">

        <!-- Avatar -->
        <div class="profile-avatar">
            {{ strtoupper(substr($owner->name, 0, 1)) }}
        </div>

        <!-- Name -->
        <h3 class="profile-name">{{ $owner->name }}</h3>
        <p class="profile-email">{{ $owner->email }}</p>

        <hr>

        <!-- Details -->
        <div class="profile-details">

            <p>
                <span>
                    <i class="bi bi-telephone-fill"></i>
                    {{ $owner->phone }}
                </span>
            </p>

            <p>
                <span>
                    <i class="bi bi-calendar-check-fill"></i>
                    {{ $owner->created_at->format('F d, Y') }}
                </span>
            </p>

            <p>
                <span>
                    <i class="bi bi-shield-check"></i>
                    @if(strtolower($owner->status ?? 'inactive') == 'active')
                        <span class="badge bg-danger">Inactive</span>
                    @else
                        <span class="badge bg-success">Active</span>
                    @endif
                </span>
            </p>

        </div>
    </div>

</main>

@include('owner.footer')

</body>
