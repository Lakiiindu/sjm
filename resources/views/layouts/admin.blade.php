<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SJM Admin') | Secure Jewellery Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased overflow-x-hidden">
    <div class="min-h-screen flex">
        <aside class="w-64 glass-panel m-4 p-6 flex flex-col h-[calc(100vh-2rem)] sticky top-4">
            <div class="mb-8">
                <h1 class="text-2xl font-serif font-bold text-[#d4af37]">SJM</h1>
                <p class="text-xs text-[#a0a0a0] font-mono mt-1">ADMIN PANEL</p>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-smooth hover:bg-[#1a1a1a] {{ request()->routeIs('admin.reports.*') ? 'bg-[#1a1a1a] text-[#d4af37]' : 'text-[#a0a0a0]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="font-medium">Reports</span>
                </a>

                <a href="{{ route('admin.backup.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-smooth hover:bg-[#1a1a1a] {{ request()->routeIs('admin.backup.*') ? 'bg-[#1a1a1a] text-[#d4af37]' : 'text-[#a0a0a0]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                    </svg>
                    <span class="font-medium">Backup & Restore</span>
                </a>

                <a href="{{ route('admin.logs.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-smooth hover:bg-[#1a1a1a] {{ request()->routeIs('admin.logs.*') ? 'bg-[#1a1a1a] text-[#d4af37]' : 'text-[#a0a0a0]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="font-medium">System Logs</span>
                </a>

                <a href="{{ route('admin.notifications.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-smooth hover:bg-[#1a1a1a] {{ request()->routeIs('admin.notifications.*') ? 'bg-[#1a1a1a] text-[#d4af37]' : 'text-[#a0a0a0]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="font-medium">Notifications</span>
                </a>
            </nav>

            <div class="border-t border-[#d4af37]/20 pt-4 mt-4">
                <div class="flex items-center space-x-3 px-4 py-3">
                    <div class="w-10 h-10 rounded-full bg-[#d4af37]/20 flex items-center justify-center">
                        <span class="text-[#d4af37] font-semibold text-sm">{{ substr(auth()->user()->name, 0, 2) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-[#a0a0a0] font-mono">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 p-8">
            <div id="notification-bell" class="fixed top-8 right-8 z-50">
                <button onclick="toggleNotifications()" class="relative glass-panel p-3 rounded-full gold-glow-hover transition-smooth">
                    <svg class="w-6 h-6 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span id="unread-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                </button>

                <div id="notifications-dropdown" class="hidden absolute right-0 mt-2 w-96 glass-panel p-4 max-h-96 overflow-y-auto scrollbar-luxury">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-[#d4af37]">Notifications</h3>
                        <button onclick="markAllAsRead()" class="text-xs text-[#a0a0a0] hover:text-[#d4af37] transition-smooth">Mark all read</button>
                    </div>
                    <div id="notifications-list" class="space-y-3">
                        <p class="text-center text-[#a0a0a0] text-sm py-4">No notifications</p>
                    </div>
                </div>
            </div>

            @yield('content')
        </main>
    </div>

    <script>
        let notificationsOpen = false;

        function toggleNotifications() {
            notificationsOpen = !notificationsOpen;
            document.getElementById('notifications-dropdown').classList.toggle('hidden');
            if (notificationsOpen) {
                fetchNotifications();
            }
        }

        async function fetchNotifications() {
            try {
                const response = await fetch('{{ route("admin.notifications.fetch") }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                updateNotificationBadge(data.unread_count);
                renderNotifications(data.notifications);
            } catch (error) {
                console.error('Failed to fetch notifications:', error);
            }
        }

        function updateNotificationBadge(count) {
            const badge = document.getElementById('unread-badge');
            if (count > 0) {
                badge.textContent = count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        function renderNotifications(notifications) {
            const container = document.getElementById('notifications-list');

            if (notifications.length === 0) {
                container.innerHTML = '<p class="text-center text-[#a0a0a0] text-sm py-4">No notifications</p>';
                return;
            }

            container.innerHTML = notifications.map(notif => `
                <div class="p-3 rounded-lg ${notif.is_read ? 'bg-[#1a1a1a]/50' : 'bg-[#d4af37]/10'} border border-[#d4af37]/10">
                    <div class="flex justify-between items-start mb-1">
                        <h4 class="font-medium text-sm ${notif.is_read ? 'text-[#a0a0a0]' : 'text-[#d4af37]'}">${notif.title}</h4>
                        ${!notif.is_read ? `<button onclick="markAsRead('${notif.id}')" class="text-xs text-[#a0a0a0] hover:text-[#d4af37]">✓</button>` : ''}
                    </div>
                    <p class="text-xs text-[#a0a0a0]">${notif.message}</p>
                    <p class="text-xs text-[#666] mt-1 font-mono">${new Date(notif.created_at).toLocaleString()}</p>
                </div>
            `).join('');
        }

        async function markAsRead(id) {
            try {
                await fetch(`/admin/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                fetchNotifications();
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
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                fetchNotifications();
            } catch (error) {
                console.error('Failed to mark all notifications as read:', error);
            }
        }

        fetchNotifications();
        setInterval(fetchNotifications, 30000);

        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notifications-dropdown');
            const bell = document.getElementById('notification-bell');
            if (!bell.contains(event.target) && notificationsOpen) {
                dropdown.classList.add('hidden');
                notificationsOpen = false;
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
