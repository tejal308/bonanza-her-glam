@include('user.header')

<link rel="stylesheet" href="{{ asset('css/user/products.css') }}">

<div class="products-wrapper">

    <div class="container">

        <h1 class="main-title text-center mb-5">Our Products</h1>

        @foreach($services as $service)

            @if($service->products->count() > 0)

                <!-- Service Title -->
                <div class="service-heading text-center">
                    <h2>{{ $service->name }} Products</h2>
                    <div class="divider"></div>
                </div>

                <div class="row">

                    @foreach($service->products as $product)

                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="product-card">

                                <!-- Image -->
                                <div class="product-img">
                                    @if($product->image)
                                        <img src="{{ asset('uploads/'.$product->image) }}" class="img-fluid">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" class="img-fluid">
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="product-content">
                                    <h6>{{ $product->name }}</h6>

                                    <p class="product-desc">
                                        {{ Str::limit($product->description, 80) }}
                                    </p>

                                    <div class="product-price">
                                        ₹{{ $product->price }}
                                    </div>

                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

            @endif

        @endforeach

    </div>

</div>

@include('user.footer')
