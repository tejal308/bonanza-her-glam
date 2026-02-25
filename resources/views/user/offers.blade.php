@include('user.header')

<link rel="stylesheet" href="{{ asset('css/user/offers.css') }}">

<div class="services-wrapper">
    <div class="container">
        <h1 class="main-title text-center">Our Offers</h1>

        @if($offers->isEmpty())
            <p class="text-center mt-4">No offers available at the moment.</p>
        @endif

        @foreach($offers as $key => $offer)
            <div class="row service-section mb-5 flex-md-row {{ $key % 2 ? 'flex-md-row-reverse' : '' }}">
                
                {{-- Service Image --}}
                <div class="col-md-6 mb-4 mb-md-0 d-flex justify-content-center">
                    @if($offer->service->image)
                        <img src="{{ asset($offer->service->image) }}" class="img-fluid service-img">
                    @endif
                </div>

                {{-- Service Details --}}
                <div class="col-md-6 d-flex flex-column justify-content-start mt-3 mt-md-0">
                    <h3 class="service-title mb-3 text-center text-md-start">{{ $offer->service->name }}</h3>

                    <div class="accordion custom-accordion" id="accordionOffer{{ $offer->id }}">
                        {{-- Offer Title --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#title{{ $offer->id }}">
                                    Offer
                                </button>
                            </h2>
                            <div id="title{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                <div class="accordion-body">{{ $offer->title }}</div>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#price{{ $offer->id }}">
                                    Price
                                </button>
                            </h2>
                            <div id="price{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                <div class="accordion-body">
                                    @php
                                        $oldPrice = $offer->service->price;
                                        $discount = $offer->discount_percentage;
                                        $newPrice = $oldPrice * (1 - $discount / 100);
                                    @endphp
                                    <span class="text-muted text-decoration-line-through">₹ {{ number_format($oldPrice, 2) }}</span>
                                    <span class="text-success fw-bold">₹ {{ number_format($newPrice, 2) }}</span>
                                    <small class="badge bg-warning text-dark">{{ $discount }}% Off</small>
                                </div>
                            </div>
                        </div>

                        {{-- Discount --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#discount{{ $offer->id }}">
                                    Discount %
                                </button>
                            </h2>
                            <div id="discount{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                <div class="accordion-body">{{ $offer->discount_percentage }}%</div>
                            </div>
                        </div>

                        {{-- Validity --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#validity{{ $offer->id }}">
                                    Validity
                                </button>
                            </h2>
                            <div id="validity{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                <div class="accordion-body">From {{ $offer->start_date }} to {{ $offer->end_date }}</div>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#desc{{ $offer->id }}">
                                    Description
                                </button>
                            </h2>
                            <div id="desc{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                <div class="accordion-body">{{ $offer->service->description }}</div>
                            </div>
                        </div>

                        {{-- Duration --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#duration{{ $offer->id }}">
                                    Duration
                                </button>
                            </h2>
                            <div id="duration{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                <div class="accordion-body">{{ $offer->service->duration }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Book Appointment Button --}}
                    <div class="text-center mt-4">
                        <a href="{{ route('user.book-appointment', ['service_id' => $offer->service->id]) }}" class="btn btn-appointment">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@include('user.footer')


