@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'My Notifications')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Notifications</h1>
        <p>Keep track of academic alerts and grade updates</p>
    </div>
    @if($notifications->where('is_read', false)->count() > 0)
    <form action="{{ route('notifications.read-all') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-check-double"></i> Mark All as Read</button>
    </form>
    @endif
</div>

<div class="card" style="padding:0;overflow:hidden;">
    @if($notifications->isEmpty())
        <div style="text-align:center;padding:48px;color:var(--text-muted);">
            <i class="fas fa-bell-slash" style="font-size:36px;display:block;margin-bottom:12px;color:var(--text-dim);"></i>
            You have no notifications at this time.
        </div>
    @else
        <div style="display:flex;flex-direction:column;">
            @foreach($notifications as $notif)
            <div style="display:flex;gap:16px;padding:16px 20px;border-bottom:1px solid var(--border);background:{{ $notif->is_read ? 'transparent' : 'rgba(79,70,229,0.03)' }};align-items:flex-start;transition:background 0.2s;">
                <div class="stat-icon {{ $notif->type === 'danger' ? 'red' : ($notif->type === 'warning' ? 'orange' : ($notif->type === 'success' ? 'green' : 'blue')) }}"
                     style="width:36px;height:36px;font-size:14px;border-radius:8px;flex-shrink:0;">
                    <i class="{{ $notif->icon }}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:4px;">
                        <h4 style="font-size:14px;font-weight:600;color:{{ $notif->is_read ? 'var(--text)' : 'white' }};">
                            {{ $notif->title }}
                        </h4>
                        <span class="text-sm text-muted" style="font-size:11px;flex-shrink:0;">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p style="font-size:13px;color:var(--text-muted);line-height:1.4;margin-bottom:8px;">
                        {{ $notif->message }}
                    </p>
                    <div style="display:flex;gap:12px;align-items:center;">
                        @if($notif->link)
                        <a href="{{ $notif->link }}" class="btn btn-outline btn-sm" style="font-size:11px;padding:3px 8px;">
                            View Details <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                        </a>
                        @endif
                        @if(!$notif->is_read)
                        <form action="{{ route('notifications.read', $notif) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" style="font-size:11px;padding:3px 8px;border-color:transparent;color:var(--primary-light);">
                                Mark as Read
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="padding:16px 20px;">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
