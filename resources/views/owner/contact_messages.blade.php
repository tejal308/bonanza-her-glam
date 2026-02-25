@include('owner.header')

<link rel="stylesheet" href="{{ asset('css/owner/contact_messages.css') }}">

<div class="contact-wrapper">
<div class="container">

<h2 class="contact-title">Contact Messages</h2>

@if($contacts->count() == 0)
    <p class="text-center text-muted">No contact messages received yet.</p>
@endif

@foreach($contacts as $contact)

<div class="contact-card">

    <h5>{{ $contact->name }}</h5>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Subject:</strong> {{ $contact->subject ?? '-' }}</p>
    <p><strong>Message:</strong> {{ $contact->message }}</p>
    <p><small>{{ $contact->created_at->format('d M Y - h:i A') }}</small></p>

</div>

@endforeach

</div>
</div>

@include('owner.footer')
