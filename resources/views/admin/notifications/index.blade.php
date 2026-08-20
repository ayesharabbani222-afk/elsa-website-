@extends('dashboard.layout.layout')

@section('content')

<div class="card">
    <div class="card-body">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row justify-content-between mb-4">
        <div class="col-md-6">
            <h2>Notifications</h2>
        </div>
        <div class="col-md-6 text-end">
            <form action="{{ route('cfadmin.notifications.markAllAsRead') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">
                    Mark All as Read
                </button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table id="zero_config" class="table border table-striped table-bordered text-nowrap">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Message time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($notifications->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <h5>No notifications found</h5>
                        </td>
                    </tr>
                @else
                    @foreach($notifications as  $key =>$notification)
                    <tr>
                       <td>{{ $loop->iteration }}</td>
                       
                        <td>{{ $notification->data['message'] }}</td>
                        <td>
                            @if(!$notification->read_at)
                                <span class="badge bg-primary">New</span>
                            @else
                                <span class="badge bg-secondary">Read</span>
                            @endif
                        </td>
                        <td data-timestamp="{{ $notification->created_at->toIso8601String() }}" 
                            title="{{ $notification->created_at->format('d M Y h:i A') }}">
                            {{ $notification->created_at->diffForHumans() }}
                        </td>
                        <td>
                            <a href="{{ $notification->data['url'] ?? '#' }}" 
                               class="btn btn-sm btn-info" 
                               title="View Notification">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if(!$notification->read_at)
                            <form action="{{ route('cfadmin.notifications.markAsReadSingle', $notification->id) }}" 
                                  method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Mark as Read">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const timeElements = document.querySelectorAll('td[data-timestamp]');
    
    // Initial update
    updateRelativeTimes();
    
    // Update times every minute
    setInterval(updateRelativeTimes, 60000);
    
    function updateRelativeTimes() {
        timeElements.forEach(el => {
            const timestamp = el.getAttribute('data-timestamp');
            // Update both the content and the tooltip
            el.textContent = moment(timestamp).fromNow();
            el.setAttribute('title', moment(timestamp).format('D MMM YYYY h:mm A'));
        });
    }
});
</script>
@endsection