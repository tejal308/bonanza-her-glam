@include('user.header')
<link rel="stylesheet" href="{{ asset('css/user/contact_us.css') }}">

<!-- HERO -->
<div class="contact-hero">
    <div class="container text-center">
        <h1>Contact Bonanza Her Glam</h1>
        <p>We’d love to hear from you</p>
    </div>
</div>

<!-- CONTACT SECTION -->
<div class="contact-section container" style="padding-bottom:80px;">
    <div class="row">

        <!-- LEFT INFO -->
        <div class="col-md-5">
            <h2>Get In Touch</h2>
            <p>
                Have questions or want to book an appointment?
                Reach out to us — our team is always happy to help you.
            </p>

            <div class="contact-info">
                <p><strong>📍 Address:</strong> Rajkot, Gujarat</p>
                <p><strong>📞 Phone:</strong> +91 98765 43210</p>
                <p><strong>✉ Email:</strong> info@bonanzaherglam.com</p>
                <p><strong>⏰ Working Hours:</strong> 10:00 AM – 8:00 PM</p>
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="col-md-7">
            <div class="contact-card">
                <h3>Send Us a Message</h3>

                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- VALIDATION ERRORS --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" 
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control" 
                                   placeholder="Your Name"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <input type="email" 
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control" 
                                   placeholder="Your Email"
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="text" 
                               name="subject"
                               value="{{ old('subject') }}"
                               class="form-control" 
                               placeholder="Subject">
                    </div>

                    <div class="mb-3">
                        <textarea name="message" 
                                  class="form-control" 
                                  rows="4" 
                                  placeholder="Your Message"
                                  required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn contact-btn w-100">
                        Send Message
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@include('user.footer')
