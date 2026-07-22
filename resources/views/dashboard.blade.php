<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspace Dashboard - CPPTS</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        .group:hover .group-hover\:bg-cppts-blue-override {
            background-color: #0056A3 !important;
            color: #ffffff !important;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen relative">

    <!-- Top Navigation Bar -->
    <nav class="sticky top-0 z-50 w-full bg-cppts-blue/95 backdrop-blur-md border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Logo & Title -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo.png') }}" alt="CPPTS"
                        class="h-10 w-auto brightness-0 invert drop-shadow-sm">
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight hidden sm:block">CPPTS
                        Dashboard</h1>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-4 sm:gap-6" x-data="notificationHandler()">
                    <span class="text-blue-100 hidden md:block font-medium">Welcome, {{ Auth::user()->name }}</span>

                    <!-- Notification Bell -->
                    <div class="relative">
                        <button @click="open = !open" @click.outside="open = false"
                            class="relative p-2 text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition-colors focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            <!-- Badge -->
                            <span x-show="unreadCount > 0" x-text="unreadCount"
                                class="absolute top-1.5 right-1.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-500 rounded-full border border-cppts-blue"
                                style="display: none;"></span>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open"
                            class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl overflow-hidden z-50 border border-gray-100"
                            style="display: none;" x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95">
                            <div
                                class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                                <h3 class="text-sm font-bold text-gray-900">Notifications</h3>
                                <button x-show="unreadCount > 0" @click="markAllAsRead"
                                    class="text-xs text-cppts-blue hover:text-blue-800 font-medium">Mark all as
                                    read</button>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                <template x-if="notifications.length === 0">
                                    <div class="px-4 py-6 text-center text-sm text-gray-500">
                                        No notifications yet.
                                    </div>
                                </template>
                                <template x-for="notification in notifications" :key="notification.id">
                                    <div class="px-5 py-4 border-b border-gray-50 hover:bg-blue-50/30 transition-colors relative group cursor-pointer"
                                        :class="notification.read_at === null ? 'bg-blue-50/50' : ''"
                                        @click="if(notification.read_at === null) markAsRead(notification.id)">
                                        <div class="flex justify-between items-start gap-2">
                                            <div class="flex-1">
                                                <div class="text-[10px] font-black text-cppts-blue mb-1 uppercase tracking-widest"
                                                    x-text="
                                                    notification.data.type === 'assignment' ? 'Task Assigned' : 
                                                    notification.data.type === 'invitation' ? 'Project Invitation' : 
                                                    notification.data.type === 'removal' ? 'Access Revoked' : 
                                                    notification.data.type === 'extension_requested' ? 'Timeline Extension Requested' :
                                                    notification.data.type === 'extension_approved' ? 'Extension Approved' :
                                                    notification.data.type === 'extension_rejected' ? 'Extension Rejected' :
                                                    notification.data.type === 'activity_edit_requested' ? 'Activity Edit Requested' :
                                                    notification.data.type === 'activity_edit_approved' ? 'Activity Edit Approved' :
                                                    notification.data.type === 'activity_edit_rejected' ? 'Activity Edit Rejected' :
                                                    notification.data.type === 'archive_request' ? 'Archive Request' :
                                                    'Priority Alert'
                                                "></div>
                                                <p class="text-sm font-bold text-gray-900"
                                                    x-text="notification.data.project_name"></p>
                                                <p class="text-xs text-gray-600 mt-1 leading-relaxed"
                                                    x-text="notification.data.message"></p>

                                                <!-- Action Buttons -->
                                                <template x-if="notification.data.actions">
                                                    <div class="mt-3 flex gap-2">
                                                        <template x-if="notification.data.responded === 'accepted'">
                                                            <span
                                                                class="text-[10px] font-black text-green-600 bg-green-50 px-2 py-1 rounded uppercase tracking-wider">Accepted</span>
                                                        </template>
                                                        <template x-if="notification.data.responded === 'denied'">
                                                            <span
                                                                class="text-[10px] font-black text-red-600 bg-red-50 px-2 py-1 rounded uppercase tracking-wider">Declined</span>
                                                        </template>
                                                        <template x-if="!notification.data.responded">
                                                            <div class="flex gap-2">
                                                                <a :href="notification.data.actions.accept"
                                                                    class="px-3 py-1 bg-green-500 text-white text-[10px] font-black rounded hover:bg-green-600 transition-colors uppercase tracking-wider">Accept</a>
                                                                <a :href="notification.data.actions.deny"
                                                                    class="px-3 py-1 bg-gray-200 text-gray-700 text-[10px] font-black rounded hover:bg-gray-300 transition-colors uppercase tracking-wider">Decline</a>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>

                                                <span class="text-[10px] text-gray-400 mt-2 block font-medium"
                                                    x-text="new Date(notification.created_at).toLocaleString()"></span>
                                            </div>
                                            <button @click.stop="deleteNotification(notification.id)"
                                                class="text-gray-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity p-1 focus:outline-none">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div x-show="notification.read_at === null"
                                            class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-10 bg-cppts-blue rounded-r">
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Link -->
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-2 text-blue-100 font-medium hover:text-white transition-colors p-2 rounded-lg hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="hidden md:inline">Profile</span>
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-2 text-blue-100 font-medium hover:text-white transition-colors p-2 rounded-lg hover:bg-white/10">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            <span class="hidden md:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function notificationHandler() {
                return {
                    open: false,
                    notifications: [],
                    unreadCount: 0,
                    async init() {
                        await this.fetchNotifications();
                        setInterval(() => this.fetchNotifications(), 30000);

                        // Automatically mark all as read when opening the dropdown
                        this.$watch('open', value => {
                            if (value && this.unreadCount > 0) {
                                this.markAllAsRead();
                            }
                        });
                    },
                    async fetchNotifications() {
                        try {
                            const res = await fetch('{{ route('notifications.index') }}', { headers: { 'Accept': 'application/json' } });
                            this.notifications = await res.json();
                            this.unreadCount = this.notifications.filter(n => n.read_at === null).length;
                        } catch (e) { console.error(e); }
                    },
                    async markAsRead(id) {
                        try {
                            await fetch(`/notifications/${id}/read`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
                            this.fetchNotifications();
                        } catch (e) { console.error(e); }
                    },
                    async markAllAsRead() {
                        try {
                            await fetch(`/notifications/read-all`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
                            this.fetchNotifications();
                        } catch (e) { console.error(e); }
                    },
                    async deleteNotification(id) {
                        SysConfirm('Are you sure you want to delete this notification?', async () => {
                            try {
                                await fetch(`/notifications/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
                                this.fetchNotifications();
                            } catch (e) { console.error(e); }
                        }, 'Delete Notification', 'danger', 'Delete', true);
                    }
                }
            }
        </script>
    </nav>

    <!-- Main Content Area -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
        x-data="{ showWorkspaceInfo: false, activeWorkspace: null }">

        <!-- Header & Greetings -->
        <div class="mb-10 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-6">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Your Organizations / Workspaces</h2>
                <p class="mt-2 text-gray-600 font-medium hidden sm:block">Manage and track your projects grouped by
                    engineering office.</p>
            </div>
            <!-- Workspace Search -->
            <div x-data="workspaceSearch()" class="relative w-full sm:w-80 md:w-96 shrink-0 z-40">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input x-model="query" @input.debounce.300ms="search" @focus="isOpen = true"
                        @click.outside="isOpen = false" type="text" placeholder="Search workspaces to join..."
                        class="block w-full pr-3 py-2.5 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-cppts-blue focus:border-cppts-blue sm:text-sm transition-shadow shadow-sm"
                        style="padding-left: 2.5rem;">

                    <div x-show="isLoading"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"
                        style="display: none;">
                        <svg class="animate-spin h-5 w-5 text-cppts-blue" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div x-show="isOpen && query.length > 0"
                    class="absolute mt-2 w-full bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden"
                    style="display: none;" x-cloak>
                    <ul class="max-h-80 overflow-y-auto py-1">
                        <li x-show="results.length === 0 && !isLoading"
                            class="px-4 py-3 text-sm text-gray-500 text-center">No workspaces found matching "<span
                                x-text="query"></span>"</li>

                        <template x-for="result in results" :key="result.id">
                            <li
                                class="px-4 py-3 hover:bg-gray-50 border-b border-gray-50 last:border-0 flex justify-between items-center transition-colors">
                                <div class="overflow-hidden pr-3">
                                    <p class="text-sm font-bold text-gray-900 truncate" x-text="result.name"></p>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <p class="text-xs text-gray-500 truncate" x-text="result.type"></p>
                                        <template x-if="result.is_verified">
                                            <svg class="w-3 h-3 text-blue-500 shrink-0" fill="currentColor"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                                                </path>
                                            </svg>
                                        </template>
                                    </div>
                                </div>
                                <div class="shrink-0">
                                    <template x-if="result.status === 'owner'">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Owner</span>
                                    </template>
                                    <template x-if="result.status === 'accepted'">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">Joined</span>
                                    </template>
                                    <template x-if="result.status === 'requested'">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-800">Requested</span>
                                    </template>
                                    <template x-if="!result.status">
                                        <button @click="requestJoin(result.id)"
                                            class="px-3 py-1.5 bg-cppts-blue text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition-colors">Join</button>
                                    </template>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        <script>
            function workspaceSearch() {
                return {
                    query: '',
                    results: [],
                    isOpen: false,
                    isLoading: false,
                    async search() {
                        if (this.query.trim().length < 2) {
                            this.results = [];
                            return;
                        }
                        this.isLoading = true;
                        try {
                            const res = await fetch(`/workspaces/search?q=${encodeURIComponent(this.query)}`);
                            if (res.ok) {
                                this.results = await res.json();
                                this.isOpen = true;
                            }
                        } catch (e) {
                            console.error(e);
                        } finally {
                            this.isLoading = false;
                        }
                    },
                    async requestJoin(id) {
                        try {
                            const res = await fetch(`/workspaces/${id}/join`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            });

                            if (res.ok) {
                                const item = this.results.find(w => w.id === id);
                                if (item) item.status = 'requested';
                                SysAlert('Join request sent successfully.', 'Success', 'success');
                            } else {
                                const data = await res.json();
                                SysAlert(data.message || 'Error sending request', 'Error', 'danger');
                            }
                        } catch (e) {
                            console.error(e);
                            SysAlert('An error occurred.', 'Error', 'danger');
                        }
                    }
                }
            }
        </script>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-8 rounded-xl bg-green-50 p-4 border border-green-200">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Grid Container -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">

            @if(!$ownsWorkspace)
                <!-- Create New Workspace Card -->
                <button onclick="openCreateModal()"
                    class="group w-full h-full min-h-[280px] flex flex-col items-center justify-center p-8 bg-cppts-blue/5 rounded-3xl border-2 border-dashed border-cppts-blue/30 hover:border-cppts-blue hover:bg-cppts-blue/10 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-100">
                    <div
                        class="w-16 h-16 rounded-full bg-white text-cppts-blue flex items-center justify-center shadow-sm group-hover:bg-cppts-blue-override group-hover:scale-110 group-hover:shadow-md transition-all duration-300 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-cppts-blue mb-1">Create New Workspace</h3>
                    <p class="text-sm text-gray-500 font-medium text-center">Add a new organization or office</p>
                </button>
            @endif

            <!-- Loop Existing Workspaces -->
            @forelse($workspaces as $workspace)
                <div onclick="window.location.href='{{ route('workspaces.show', $workspace) }}'"
                    x-data="{ workspaceData: {{ Js::from(array_merge($workspace->toArray(), ['owner_name' => \App\Models\User::find($workspace->user_id)->name ?? 'Unknown', 'projects_count' => $workspace->projects->count(), 'team_count' => $workspace->teamMembers->count()])) }} }"
                    class="group relative bg-white rounded-3xl p-6 sm:p-8 cursor-pointer overflow-hidden border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_15px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col">

                    <!-- Decorative edge styling -->
                    <div
                        class="absolute top-0 left-0 w-1.5 h-full bg-cppts-blue opacity-80 group-hover:opacity-100 transition-opacity">
                    </div>

                    <div class="flex justify-between items-start mb-4">
                        <h3
                            class="text-xl font-bold text-gray-900 group-hover:text-cppts-blue transition-colors leading-tight line-clamp-2 flex-grow pr-2 flex items-center gap-2">
                            {{ $workspace->name }}
                            @if($workspace->is_verified)
                                <svg class="w-5 h-5 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 24 24"
                                    title="Verified Organization">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                                    </path>
                                </svg>
                            @endif
                        </h3>
                        <div class="flex gap-1.5 items-center shrink-0">
                            <button type="button"
                                @click.stop="$dispatch('open-workspace-info', { workspace: workspaceData })"
                                class="text-gray-400 hover:text-cppts-blue transition-colors p-1.5 bg-gray-50 hover:bg-blue-50 rounded-lg shadow-sm border border-transparent hover:border-blue-100"
                                title="Workspace Info">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2 mb-8 flex-grow">
                        <div class="flex items-center text-sm text-gray-500 font-medium">
                            <svg class="mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                            <span>{{ $workspace->type }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500 font-medium">
                            <svg class="mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                            </svg>
                            <span class="truncate">{{ $workspace->location ?? 'No Location' }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500 font-medium mt-4">
                            <span
                                class="bg-blue-50 text-cppts-blue px-2 py-1 rounded-md text-xs font-bold">{{ $workspace->projects->count() }}
                                Projects</span>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-gray-50 text-right">
                        <span class="text-sm font-bold text-cppts-blue group-hover:underline">Enter Workspace &rarr;</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center border-2 border-dashed border-gray-200 rounded-3xl bg-white/50">
                    <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                        </path>
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900">No workspaces yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Create your first workspace to start tracking progress.</p>
                </div>
            @endforelse

        </div>
    </main>

    <!-- Create Workspace Modal -->
    <div id="createModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true" style="display: none;" x-data="{}" @open-modal.window="showModal()">

        <!-- Background backdrop -->
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"></div>

        <!-- Modal panel -->
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div
                class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl mx-auto border border-white/20">

                <!-- Modal Header -->
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900" id="modal-title">Create New Organization Workspace</h2>
                    <button type="button" onclick="closeCreateModal()"
                        class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2 transition-colors focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <form id="createWorkspaceForm" method="POST" action="{{ route('workspaces.store') }}">
                    @csrf
                    <div class="px-6 py-6 pb-4 bg-white/50 space-y-5 max-h-[70vh] overflow-y-auto">

                        <!-- Workspace Name -->
                        <div>
                            <label for="workspaceName" class="block text-sm font-bold text-gray-700 mb-1">Organization
                                Name <span class="text-red-500">*</span></label>
                            <input type="text" id="workspaceName" name="name" required
                                placeholder="e.g., Tagbina Municipal Engineering Office"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                        </div>

                        <!-- Organization Type -->
                        <div>
                            <label for="workspaceType" class="block text-sm font-bold text-gray-700 mb-1">Organization
                                Type <span class="text-red-500">*</span></label>
                            <select id="workspaceType" name="type" required
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                <option value="Municipal Engineering Office">Municipal Engineering Office</option>
                                <option value="District Engineering Office">District Engineering Office</option>
                                <option value="Private Contractor">Private Contractor</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Location -->
                        <div>
                            <label for="workspaceLocation"
                                class="block text-sm font-bold text-gray-700 mb-1">Location</label>
                            <input type="text" id="workspaceLocation" name="location"
                                placeholder="e.g., Tagbina, Surigao del Sur"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                        </div>

                        <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl text-sm text-blue-800">
                            <strong>Note:</strong> Workspaces created with official government email domains (e.g.
                            .gov.ph) will be automatically marked as <strong>Verified</strong>.
                        </div>

                    </div>

                    <!-- Modal Actions -->
                    <div
                        class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 rounded-b-3xl">
                        <button type="button" onclick="closeCreateModal()"
                            class="inline-flex w-full justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                            Cancel
                        </button>
                        <button type="submit"
                            class="inline-flex w-full justify-center rounded-xl bg-cppts-blue px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-800 transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2 sm:w-auto">
                            Create Workspace
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('createModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    </script>

    <!-- Workspace Info Modal -->
    <div x-data="{ 
            activeWorkspace: null, 
            showWorkspaceInfo: false,
            init() {
                window.addEventListener('open-workspace-info', (e) => {
                    this.activeWorkspace = e.detail.workspace;
                    this.showWorkspaceInfo = true;
                });
            }
        }" x-show="showWorkspaceInfo" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;"
        x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
            @click="showWorkspaceInfo = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                @click.stop>
                <div class="bg-gradient-to-r from-cppts-blue to-blue-800 p-6 flex justify-between items-start">
                    <div>
                        <span class="text-[10px] font-black text-blue-200 uppercase tracking-widest"
                            x-text="activeWorkspace ? activeWorkspace.type : ''"></span>
                        <h3 class="text-xl font-bold text-white mt-1"
                            x-text="activeWorkspace ? activeWorkspace.name : ''"></h3>
                    </div>
                    <button @click="showWorkspaceInfo = false"
                        class="text-white/70 hover:text-white hover:bg-white/10 rounded-full p-2 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-cppts-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">Location</p>
                            <p class="text-sm font-medium text-gray-900"
                                x-text="activeWorkspace && activeWorkspace.location ? activeWorkspace.location : 'Not Specified'">
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-cppts-orange" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">Organization Owner</p>
                            <p class="text-sm font-medium text-gray-900"
                                x-text="activeWorkspace ? activeWorkspace.owner_name : ''"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase">Projects</p>
                                <p class="text-sm font-bold text-gray-900"
                                    x-text="activeWorkspace ? activeWorkspace.projects_count : '0'"></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase">Team Size</p>
                                <p class="text-sm font-bold text-gray-900"
                                    x-text="activeWorkspace ? activeWorkspace.team_count : '0'"></p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"
                            :class="activeWorkspace && activeWorkspace.is_verified ? 'bg-green-50' : 'bg-gray-100'">
                            <svg class="w-4 h-4"
                                :class="activeWorkspace && activeWorkspace.is_verified ? 'text-green-500' : 'text-gray-400'"
                                fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">Verification Status</p>
                            <template x-if="activeWorkspace && activeWorkspace.is_verified">
                                <p class="text-sm font-bold text-green-600">Verified Organization</p>
                            </template>
                            <template x-if="activeWorkspace && !activeWorkspace.is_verified">
                                <p class="text-sm font-bold text-gray-600">Standard Workspace</p>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <div>
                        <button x-show="activeWorkspace && activeWorkspace.user_id === {{ Auth::id() }}"
                            @click="$dispatch('open-edit-workspace', { workspace: activeWorkspace }); showWorkspaceInfo = false;"
                            class="text-sm font-bold text-cppts-blue hover:text-blue-800 transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                </path>
                            </svg>
                            Edit Workspace
                        </button>
                    </div>
                    <button @click="showWorkspaceInfo = false"
                        class="px-5 py-2 bg-gray-200 text-gray-800 font-bold rounded-xl hover:bg-gray-300 transition-colors text-sm">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Workspace Modal -->
    <div x-data="{ 
            editWorkspace: null, 
            showEditModal: false,
            isUpdating: false,
            init() {
                window.addEventListener('open-edit-workspace', (e) => {
                    this.editWorkspace = e.detail.workspace;
                    this.showEditModal = true;
                });
            },
            async submitEdit(e) {
                e.preventDefault();
                this.isUpdating = true;
                const form = e.target;
                try {
                    const response = await fetch(`/workspaces/${this.editWorkspace.id}`, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (response.ok) {
                        window.location.reload();
                    } else {
                        const data = await response.json();
                        SysAlert(data.message || 'Error updating workspace', 'Error', 'danger');
                        this.isUpdating = false;
                    }
                } catch (err) {
                    console.error(err);
                    this.isUpdating = false;
                }
            }
        }" x-show="showEditModal" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;" x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showEditModal = false">
        </div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                @click.stop>
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">Edit Workspace</h2>
                    <button type="button" @click="showEditModal = false"
                        class="text-gray-400 hover:text-gray-500 rounded-full p-2 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit="submitEdit" method="POST">
                    @csrf
                    <!-- method SPOOFING for PUT -->
                    <input type="hidden" name="_method" value="PUT">
                    <div class="px-6 py-6 pb-4 bg-white/50 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Organization / Office Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" :value="editWorkspace ? editWorkspace.name : ''" required
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Organization Type <span
                                    class="text-red-500">*</span></label>
                            <select name="type"
                                :value="editWorkspace ? editWorkspace.type : 'Municipal Engineering Office'" required
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                <option value="Municipal Engineering Office">Municipal Engineering Office</option>
                                <option value="District Engineering Office">District Engineering Office</option>
                                <option value="Private Contractor">Private Contractor</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Location <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="location" :value="editWorkspace ? editWorkspace.location : ''"
                                required placeholder="e.g. Tagbina, Surigao del Sur"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <button type="button" @click="showEditModal = false"
                            class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200"
                            :disabled="isUpdating">Cancel</button>
                        <button type="submit"
                            class="px-6 py-2 bg-cppts-blue text-white font-bold rounded-xl hover:bg-blue-800 flex items-center gap-2"
                            :disabled="isUpdating">
                            <span x-show="!isUpdating">Save Changes</span>
                            <span x-show="isUpdating">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <x-system-modal />
</body>

</html>