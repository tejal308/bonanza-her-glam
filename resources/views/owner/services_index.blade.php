@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/services_index.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="service-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Services</h2>
                <a href="{{ route('services.create') }}" class="btn btn-add">
                    + Add Service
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
                            <th>Name</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Image</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($services as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td>₹{{ $service->price }}</td>
                            <td>{{ $service->duration }}</td>
                            <td>
                                @if($service->status)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($service->image)
                                    <img src="{{ asset($service->image) }}" 
                                         width="70" 
                                         class="rounded shadow-sm">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('services.edit',$service->id) }}" 
                                   class="btn btn-edit btn-sm">
                                   Edit
                                </a>

                                <form action="{{ route('services.destroy',$service->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this service?')">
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
