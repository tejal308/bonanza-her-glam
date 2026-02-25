@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/offers_edit.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Edit Offer</h2>

                    <form action="{{ route('offers.update',$offer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Select Service</label>
                            <select name="service_id" class="form-control">
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ $offer->service_id==$service->id?'selected':'' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Offer Title</label>
                            <input type="text" 
                                   name="title"
                                   value="{{ $offer->title }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Discount (%)</label>
                            <input type="number"
                                   name="discount_percentage"
                                   value="{{ $offer->discount_percentage }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Start Date</label>
                            <input type="date"
                                   name="start_date"
                                   value="{{ $offer->start_date }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>End Date</label>
                            <input type="date"
                                   name="end_date"
                                   value="{{ $offer->end_date }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ $offer->status==1?'selected':'' }}>
                                    Active
                                </option>
                                <option value="0" {{ $offer->status==0?'selected':'' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('offers.index') }}" class="btn btn-back">
                                ← Back
                            </a>

                            <button class="btn btn-update">
                                Update Offer
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
