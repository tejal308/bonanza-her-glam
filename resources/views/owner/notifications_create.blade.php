@include('owner.header')

<link rel="stylesheet" href="{{ asset('css/owner/notifications_create.css') }}">

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="service-card">

                    <h2>Add Notification</h2>

                    <form action="{{ route('notifications.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Message</label>
                            <textarea name="message" rows="4" class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Type</label>
                            <input type="text" name="type" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label>Status</label>
                            <select name="is_read" class="form-control">
                                <option value="0">Unread</option>
                                <option value="1">Read</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('notifications.index') }}" class="btn btn-back">
                                ← Back
                            </a>

                            <button class="btn btn-save">
                                Save Notification
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@include('owner.footer')
