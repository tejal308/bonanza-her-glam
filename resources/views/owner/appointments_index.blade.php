@include('owner.header')

<link rel="stylesheet" href="{{ asset('css/owner/appointments_index.css') }}">

<div class="appointment-wrapper">

<div class="container">

<h2 class="page-title">All Appointments</h2>

<div class="table-responsive">
<table class="table custom-table align-middle">

<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Service</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
@foreach($appointments as $appointment)

<tr>
<td>{{ $appointment->user->name ?? 'N/A' }}</td>
<td>{{ $appointment->user->email ?? 'N/A' }}</td>
<td>{{ $appointment->user->phone ?? 'N/A' }}</td>
<td>{{ $appointment->service->name ?? 'N/A' }}</td>
<td>{{ $appointment->appointment_date }}</td>
<td>{{ $appointment->appointment_time }}</td>

<td>
    <span class="status-badge status-{{ $appointment->status }}">
        {{ $appointment->status }}
    </span>
</td>

<td>
<form action="{{ route('owner.appointments.status',$appointment->id) }}"
      method="POST">
@csrf

<select name="status"
        onchange="this.form.submit()"
        class="form-select">

<option value="Pending"
@if($appointment->status=='Pending') selected @endif>
Pending
</option>

<option value="Approved"
@if($appointment->status=='Approved') selected @endif>
Approved
</option>

<option value="Rejected"
@if($appointment->status=='Rejected') selected @endif>
Rejected
</option>

</select>

</form>
</td>

</tr>

@endforeach
</tbody>

</table>
</div>

</div>
</div>

@include('owner.footer')
