@include('owner.header')
<!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('css/owner/products_index.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="service-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Products</h2>
                <a href="{{ route('products.create') }}" class="btn btn-add">
                    + Add Product
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Service</th>  <!-- ✅ New Column -->
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($products as $product)
                        <tr>

                            <!-- ✅ Service Name -->
                            <td>
                                {{ $product->service->name ?? '-' }}
                            </td>

                            <!-- Image -->
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('uploads/'.$product->image) }}" 
                                         width="70" 
                                         class="rounded shadow-sm">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <!-- Name -->
                            <td>{{ $product->name }}</td>

                            <!-- Price -->
                            <td>₹{{ $product->price }}</td>

                            <!-- Status -->
                            <td>
                                @if($product->status)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-inactive">Inactive</span>
                                @endif
                            </td>

                            <!-- Action -->
                            <td>
                                <a href="{{ route('products.edit',$product->id) }}" 
                                   class="btn btn-edit btn-sm">
                                   Edit
                                </a>

                                <form action="{{ route('products.destroy',$product->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                            Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

@include('owner.footer')
