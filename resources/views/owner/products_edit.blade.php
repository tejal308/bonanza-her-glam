@include('owner.header')

<!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('css/owner/products_edit.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Edit Product</h2>

                    <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- ✅ SERVICE DROPDOWN --}}
                        <div class="mb-3">
                            <label>Select Service</label>
                            <select name="service_id" class="form-control" required>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ $product->service_id == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRODUCT NAME --}}
                        <div class="mb-3">
                            <label>Product Name</label>
                            <input type="text" name="name" 
                                   value="{{ $product->name }}" 
                                   class="form-control" required>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" 
                                      rows="4" 
                                      class="form-control" required>{{ $product->description }}</textarea>
                        </div>

                        {{-- PRICE --}}
                        <div class="mb-3">
                            <label>Price (₹)</label>
                            <input type="number" 
                                   name="price" 
                                   value="{{ $product->price }}" 
                                   class="form-control" required>
                        </div>

                        {{-- CURRENT IMAGE --}}
                        <div class="mb-3">
                            <label>Current Image</label>
                            @if($product->image)
                                <div class="mt-2">
                                    <img src="{{ asset('uploads/'.$product->image) }}" 
                                         width="120" 
                                         class="rounded shadow-sm">
                                </div>
                            @else
                                <p class="text-muted">No image uploaded</p>
                            @endif
                        </div>

                        {{-- CHANGE IMAGE --}}
                        <div class="mb-3">
                            <label>Change Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ $product->status==1 ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="0" {{ $product->status==0 ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-back">
                                ← Back
                            </a>

                            <button type="submit" class="btn btn-update">
                                Update Product
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
