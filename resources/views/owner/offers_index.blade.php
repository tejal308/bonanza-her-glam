@include('owner.header')

<link rel="stylesheet" href="{{ asset('css/owner/offers_index.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="service-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>All Offers</h2>
                <a href="{{ route('offers.create') }}" class="btn btn-add">
                    + Add Offer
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
                            <th>Service</th>
                            <th>Title</th>
                            <th>Discount</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($offers as $offer)
                        <tr>
                            <td>{{ $offer->service->name }}</td>
                            <td>{{ $offer->title }}</td>
                            <td>{{ $offer->discount_percentage }}%</td>
                            <td>
                                {{ $offer->start_date }} <br>
                                <small class="text-muted">to</small> <br>
                                {{ $offer->end_date }}
                            </td>
                            <td>
                                @if($offer->status)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-inactive">Expired</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('offers.edit',$offer->id) }}" 
                                   class="btn btn-edit btn-sm">
                                   Edit
                                </a>

                                <form action="{{ route('offers.destroy',$offer->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this offer?')">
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
