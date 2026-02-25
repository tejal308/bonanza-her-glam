@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/offers_create.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Add Offer</h2>

                    <form action="{{ route('offers.store') }}" method="POST">
                        @csrf

                        <!-- Select Service -->
                        <div class="mb-3">
                            <label>Select Service</label>
                            <select name="service_id" class="form-control" required>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Offer Title -->
                        <div class="mb-3">
                            <label>Offer Title</label>
                            <input type="text" name="title" class="form-control">
                        </div>

                        <!-- Discount -->
                        <div class="mb-3">
                            <label>Discount %</label>
                            <input type="number" name="discount_percentage" class="form-control" required>
                        </div>

                        <!-- Start Date -->
                        <div class="mb-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>

                        <!-- End Date -->
                        <div class="mb-4">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>

                        <!-- Buttons Section -->
                        <div class="d-flex justify-content-between">

                            <a href="{{ route('offers.index') }}" class="btn btn-back">
                                ← Back
                            </a>

                            <button type="submit" class="btn btn-save">
                                Save Offer
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
