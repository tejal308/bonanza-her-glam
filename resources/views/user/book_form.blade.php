@include('user.header')
<link rel="stylesheet" href="{{ asset('css/user/book_form.css') }}">

<div class="booking-section">

<div class="booking-card">

<!-- Back Button -->
<a href="{{ url()->previous() }}" class="back-btn">
← Back
</a>

<h2 class="booking-title">
Book for {{ $service->name }}
</h2>

<form action="{{ route('appointment.store') }}" method="POST">
@csrf

<input type="hidden" name="service_id" value="{{ $service->id }}">

<div class="mb-3">
    <label>Your Name</label>
    <input type="text" name="name"
           class="form-control" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email"
           class="form-control" required>
</div>

<div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone"
           class="form-control" required>
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="appointment_date"
           class="form-control" required>
</div>

<div class="mb-4">
    <label>Time</label>
    <input type="time" name="appointment_time"
           class="form-control" required>
</div>

<button class="booking-btn">
Confirm Booking
</button>

</form>

</div>

</div>

@include('user.footer')
