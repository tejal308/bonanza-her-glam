@include('user.header')

<link rel="stylesheet" href="{{ asset('css/user/book_services.css') }}">

<div class="services-wrapper">

    <div class="container">

        <h1 class="main-title text-center">Book Appointment</h1>

        @foreach($services as $key => $service)

        <div class="row service-section flex-md-row {{ $key % 2 ? 'flex-md-row-reverse' : '' }}">
            
            {{-- Service Image --}}
            <div class="col-md-6 mb-4 mb-md-0 d-flex justify-content-center">
                @if($service->image)
                    <img src="{{ asset($service->image) }}" class="img-fluid service-img">
                @endif
            </div>

            {{-- Service & Offers Details --}}
            <div class="col-md-6 d-flex flex-column justify-content-start mt-3 mt-md-0">
                
                <h3 class="service-title mb-3 text-center text-md-start">{{ $service->name }}</h3>

                {{-- Service Accordion --}}
                <div class="accordion custom-accordion mb-3" id="accordionService{{ $service->id }}">
                    {{-- Description --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#desc{{ $service->id }}">
                                Description
                            </button>
                        </h2>
                        <div id="desc{{ $service->id }}"
                             class="accordion-collapse collapse"
                             data-bs-parent="#accordionService{{ $service->id }}">
                            <div class="accordion-body">
                                {{ $service->description }}
                            </div>
                        </div>
                    </div>

                    {{-- Price --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#price{{ $service->id }}">
                                Price
                            </button>
                        </h2>
                        <div id="price{{ $service->id }}"
                             class="accordion-collapse collapse"
                             data-bs-parent="#accordionService{{ $service->id }}">
                            <div class="accordion-body">
                                ₹ {{ $service->price }}
                            </div>
                        </div>
                    </div>

                    {{-- Duration --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#duration{{ $service->id }}">
                                Duration
                            </button>
                        </h2>
                        <div id="duration{{ $service->id }}"
                             class="accordion-collapse collapse"
                             data-bs-parent="#accordionService{{ $service->id }}">
                            <div class="accordion-body">
                                {{ $service->duration }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Active Offers --}}
                @if($service->offers()->where('status',1)->whereDate('start_date','<=', now())
                                        ->whereDate('end_date','>=', now())->exists())
                    <h5 class="mb-2 text-success">Current Offers:</h5>
                    @foreach($service->offers()->where('status',1)
                                              ->whereDate('start_date','<=', now())
                                              ->whereDate('end_date','>=', now())
                                              ->get() as $offer)
                        <div class="accordion custom-accordion mb-3" id="accordionOffer{{ $offer->id }}">
                            {{-- Offer Title --}}
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#offerTitle{{ $offer->id }}">
                                         {{ $offer->title }} Offer
                                    </button>
                                </h2>
                                <div id="offerTitle{{ $offer->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionOffer{{ $offer->id }}">
                                    <div class="accordion-body">
                                        @php
                                            $oldPrice = $service->price;
                                            $discount = $offer->discount_percentage;
                                            $newPrice = $oldPrice * (1 - $discount/100);
                                        @endphp
                                        <div>
                                            <span class="text-muted text-decoration-line-through">
                                                ₹ {{ number_format($oldPrice,2) }}
                                            </span>
                                            <span class="text-success fw-bold ms-2">
                                                ₹ {{ number_format($newPrice,2) }}
                                            </span>
                                            <small class="badge bg-warning text-dark ms-2">
                                                {{ $discount }}% Off
                                            </small>
                                        </div>
                                        <div class="mt-2">
                                            Validity: {{ $offer->start_date }} to {{ $offer->end_date }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- Book Button --}}
                <a href="{{ route('appointment.create',$service->id) }}"
                   class="book-btn mt-2">
                   Book Appointment
                </a>

            </div> {{-- end col --}}
        </div> {{-- end row --}}

        @endforeach

    </div>

</div>

@include('user.footer')

