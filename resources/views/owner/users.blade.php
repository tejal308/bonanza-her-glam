@include('owner.header')
<link rel="stylesheet" href="{{ asset('css/owner/users.css') }}">
<div class="container admin-section">
    <h3 class="page-title">User Management</h3>

    @if(session('success'))
        <div class="alert alert-success custom-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger custom-alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card admin-card">
        <div class="card-body">

            <table class="table table-hover text-center align-middle">
                <thead class="admin-table-head">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th width="260">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            @if($user->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($user->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($user->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @elseif($user->status == 'blocked')
                                <span class="badge bg-dark">Blocked</span>
                            @else
                                <span class="badge bg-secondary">Unknown</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('owner.approve',$user->id) }}" class="btn btn-success btn-sm action-btn">
                                Approve
                            </a>

                            <a href="{{ route('owner.reject',$user->id) }}" class="btn btn-danger btn-sm action-btn">
                                Reject
                            </a>

                            <a href="{{ route('owner.block',$user->id) }}" class="btn btn-dark btn-sm action-btn">
                                Block
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-muted">No Users Found</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>

@include('owner.footer')
