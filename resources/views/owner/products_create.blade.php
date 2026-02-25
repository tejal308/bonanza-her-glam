@include('owner.header')

<!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('css/owner/products_create.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Add Product</h2>

                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- ✅ SERVICE DROPDOWN --}}
                        <div class="mb-3">
                            <label>Select Service</label>
                            <select name="service_id" class="form-control" required>
                                <option value="">-- Select Service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRODUCT NAME --}}
                        <div class="mb-3">
                            <label>Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" rows="4" class="form-control" required></textarea>
                        </div>

                        {{-- PRICE --}}
                        <div class="mb-3">
                            <label>Price (₹)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>

                        {{-- IMAGE --}}
                        <div class="mb-3">
                            <label>Product Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-back">
                                ← Back
                            </a>

                            <button type="submit" class="btn btn-save">
                                Save Product
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
