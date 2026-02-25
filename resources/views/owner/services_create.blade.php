@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/services_create.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Add Service</h2>

                    <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Service Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" rows="4" class="form-control" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Price (₹)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Duration (Ex: 60 min)</label>
                            <input type="text" name="duration" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Service Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Buttons Section -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('services.index') }}" class="btn btn-back">
                                ← Back
                            </a>

                            <button class="btn btn-save">
                                Save Service
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
