@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-serif font-bold text-[#d4af37] mb-2">Notifications</h1>
        <p class="text-[#a0a0a0] font-mono text-sm">View all system notifications</p>
    </div>

    <div class="glass-panel p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-white">All Notifications</h2>
            <button onclick="markAllAsRead()" class="text-sm text-[#d4af37] hover:text-[#e4bf47] transition-smooth font-semibold">
                Mark all as read
            </button>
        </div>

        <div class="space-y-3">
            @forelse($notifications as $notification)
            <div class="p-4 rounded-lg {{ $notification->is_read ? 'bg-[#1a1a1a]/50' : 'bg-[#d4af37]/10 border border-[#d4af37]/20' }} transition-smooth">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 rounded-full {{ $notification->is_read ? 'bg-[#666]' : 'bg-[#d4af37]' }}"></div>
                        <h4 class="font-semibold {{ $notification->is_read ? 'text-[#a0a0a0]' : 'text-[#d4af37]' }}">
                            {{ $notification->title }}
                        </h4>
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ getTypeColor($notification->type) }}">
                            {{ strtoupper($notification->type) }}
                        </span>
                    </div>
                    @if(!$notification->is_read)
                    <button onclick="markAsRead('{{ $notification->id }}')" class="text-xs text-[#a0a0a0] hover:text-[#d4af37] transition-smooth">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                    @endif
                </div>
                <p class="text-sm {{ $notification->is_read ? 'text-[#666]' : 'text-[#a0a0a0]' }} ml-5">
                    {{ $notification->message }}
                </p>
                <p class="text-xs text-[#666] mt-2 ml-5 font-mono">
                    {{ $notification->created_at->diffForHumans() }} • {{ $notification->created_at->format('M d, Y h:i A') }}
                </p>
            </div>
            @empty
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-[#d4af37]/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <p class="text-[#a0a0a0]">No notifications</p>
            </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
        <div class="mt-6 pt-6 border-t border-[#d4af37]/20">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    async function markAsRead(id) {
        try {
            await fetch(`/admin/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            window.location.reload();
        } catch (error) {
            console.error('Failed to mark notification as read:', error);
        }
    }

    async function markAllAsRead() {
        try {
            await fetch('{{ route("admin.notifications.read-all") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            window.location.reload();
        } catch (error) {
            console.error('Failed to mark all notifications as read:', error);
        }
    }
</script>
@endpush

@php
function getTypeColor($type) {
    return match($type) {
        'info' => 'bg-blue-500/20 text-blue-400',
        'warning' => 'bg-yellow-500/20 text-yellow-400',
        'critical' => 'bg-red-500/20 text-red-400',
        default => 'bg-[#d4af37]/20 text-[#d4af37]'
    };
}
@endphp
@endsection
