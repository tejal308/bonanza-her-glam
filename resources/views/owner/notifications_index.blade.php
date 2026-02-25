@include('owner.header')

<link rel="stylesheet" href="{{ asset('css/owner/notifications_index.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="service-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Notifications</h2>
                <a href="{{ route('notifications.create') }}" class="btn btn-add">
                    + Add Notification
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
                            <th>Title</th>
                            <th>Message</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($notifications as $notification)
                        <tr>
                            <td>{{ $notification->title }}</td>
                            <td>{{ $notification->message }}</td>
                            <td>{{ $notification->type }}</td>
                            <td>
                                @if($notification->is_read)
                                    <span class="badge-active">Read</span>
                                @else
                                    <span class="badge-inactive">Unread</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('notifications.edit',$notification->id) }}" 
                                   class="btn btn-edit btn-sm">
                                   Edit
                                </a>

                                <form action="{{ route('notifications.destroy',$notification->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete btn-sm">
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
