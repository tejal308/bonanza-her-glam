@include('user.header')

<link rel="stylesheet" href="{{ asset('css/user/services.css') }}">

<div class="services-wrapper">
    <div class="container">
        <h1 class="main-title text-center">Our Services</h1>

        @foreach($services as $key => $service)
            <div class="row service-section flex-md-row {{ $key % 2 ? 'flex-md-row-reverse' : '' }}">
                
                {{-- Service Image --}}
                <div class="col-md-6 mb-4 mb-md-0 d-flex justify-content-center">
                    @if($service->image)
                        <div class="service-img-wrapper">
                            <img src="{{ asset($service->image) }}" class="service-img">
                        </div>
                    @endif
                </div>

                {{-- Service Details --}}
                <div class="col-md-6 d-flex flex-column justify-content-start mt-3 mt-md-0">
                    <h3 class="service-title mb-3 text-center text-md-start">{{ $service->name }}</h3>

                    <div class="accordion custom-accordion" id="accordion{{ $service->id }}">
                        {{-- DESCRIPTION --}}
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
                                 data-bs-parent="#accordion{{ $service->id }}">
                                <div class="accordion-body">
                                    {{ $service->description }}
                                </div>
                            </div>
                        </div>

                        {{-- PRICE --}}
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
                                 data-bs-parent="#accordion{{ $service->id }}">
                                <div class="accordion-body">
                                    ₹ {{ $service->price }}
                                </div>
                            </div>
                        </div>

                        {{-- DURATION --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#time{{ $service->id }}">
                                    Duration
                                </button>
                            </h2>
                            <div id="time{{ $service->id }}"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#accordion{{ $service->id }}">
                                <div class="accordion-body">
                                    {{ $service->duration }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div> {{-- end col --}}
            </div> {{-- end row --}}
        @endforeach
    </div>
</div>

@include('user.footer')


