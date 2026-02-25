@include('user.header')
<link rel="stylesheet" href="{{ asset('css/user/notifications_dropdown.css') }}">
<div class="notification-wrapper">

    <div class="container">

        <h2 class="notification-title">All Notifications</h2>

        @forelse($notifications as $notification)

            <div class="card mb-4 shadow-sm notification-card">
                <div class="notification-body">

                    <h5>{{ $notification->title }}</h5>

                    <p>{{ $notification->message }}</p>

                    <small>
                        {{ $notification->created_at->diffForHumans() }}
                    </small>

                </div>
            </div>

        @empty

            <div class="empty-notification">
                No Notifications Available
            </div>

        @endforelse

    </div>

</div>

@include('user.footer')
