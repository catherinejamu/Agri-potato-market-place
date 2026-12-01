@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Str;

    $notifications = Auth::user()->notifications()->latest()->take(5)->get();
    $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
@endphp
<li class="nav-item dropdown">
    <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell"></i>
        @if($unreadCount > 0)
            <span class="rounded-pill">{{ $unreadCount }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="min-width: 320px;">
        <li class="dropdown-header d-flex justify-content-between align-items-center px-3 py-2">
            <span>Notifications</span>
            <a class="small" href="{{ route('notifications.index') }}">View all</a>
        </li>
        <li><hr class="dropdown-divider my-0"></li>
        @forelse($notifications as $notification)
            <li>
                <a class="dropdown-item py-2 {{ $notification->is_read ? '' : 'bg-light' }}" href="{{ route('notifications.index') }}">
                    <div class="fw-semibold">{{ $notification->title }}</div>
                    <div class="small text-muted">{{ Str::limit($notification->message, 80) }}</div>
                    <div class="small text-muted">{{ $notification->created_at->diffForHumans() }}</div>
                </a>
            </li>
        @empty
            <li class="dropdown-item text-muted">No notifications yet.</li>
        @endforelse
    </ul>
</li>
