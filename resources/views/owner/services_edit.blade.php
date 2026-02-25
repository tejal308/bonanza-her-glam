@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/services_edit.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Edit Service</h2>

                    <form action="{{ route('services.update',$service->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Service Name</label>
                            <input type="text" name="name" value="{{ $service->name }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" rows="4" class="form-control">{{ $service->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Price (₹)</label>
                            <input type="number" name="price" value="{{ $service->price }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Duration (Ex: 60 min)</label>
                            <input type="text" name="duration" value="{{ $service->duration }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                            @if($service->image)
                                <div class="mt-2">
                                    <img src="{{ asset($service->image) }}" width="120" class="rounded shadow-sm">
                                </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ $service->status==1?'selected':'' }}>Active</option>
                                <option value="0" {{ $service->status==0?'selected':'' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('services.index') }}" class="btn btn-back">
                                ← Back
                            </a>
                            <button class="btn btn-update">Update Service</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
