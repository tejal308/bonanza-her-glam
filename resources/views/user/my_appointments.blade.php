@include('user.header')

<link rel="stylesheet" href="{{ asset('css/user/my_appointments.css') }}">

<div class="appointment-wrapper">
<div class="container">

<h2 class="appointment-title">My Appointments</h2>

@foreach($appointments as $appointment)

@php
$statusClass = 'strip-pending';
$badgeClass = 'badge-pending';

if($appointment->status == 'Approved'){
    $statusClass = 'strip-approved';
    $badgeClass = 'badge-approved';
}elseif($appointment->status == 'Rejected'){
    $statusClass = 'strip-rejected';
    $badgeClass = 'badge-rejected';
}
@endphp

<div class="appointment-card">

    <!-- Status Strip -->
    <div class="status-strip {{ $statusClass }}"></div>

    <!-- Content -->
    <div class="appointment-content">

        <div class="service-name">
            {{ $appointment->service->name }}
        </div>

        <div class="info-grid">
            <div><strong>Name:</strong> {{ $appointment->user->name ?? 'N/A' }}</div>
            <div><strong>Email:</strong> {{ $appointment->user->email ?? 'N/A' }}</div>
            <div><strong>Phone:</strong> {{ $appointment->user->phone ?? 'N/A' }}</div>
            <div><strong>Date:</strong> {{ $appointment->appointment_date }}</div>
            <div><strong>Time:</strong> {{ $appointment->appointment_time }}</div>
        </div>

        <span class="status-badge {{ $badgeClass }}">
            {{ $appointment->status }}
        </span>

    </div>

</div>

@endforeach

</div>
</div>

@include('user.footer')
