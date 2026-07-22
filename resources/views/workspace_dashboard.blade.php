<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $workspace->name }} - CPPTS</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight hidden sm:block">CPPTS Workspace
                    </h1>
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
                                                    notification.data.type === 'project_assignment' ? 'Project Assigned' : 
                                                    notification.data.type === 'project_unassignment' ? 'Project Unassigned' : 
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

            function formatNumberInput(input) {
                let cursorPostion = input.selectionStart;
                let originalLength = input.value.length;
                let val = input.value.replace(/[^\d.]/g, '');
                const parts = val.split('.');
                let integerPart = parts[0];
                let decimalPart = parts.length > 1 ? '.' + parts[1].substring(0, 2) : '';
                if (integerPart) {
                    integerPart = integerPart.replace(/^0+(?=\d)/, '');
                    integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                }
                input.value = integerPart + decimalPart;
                let newLength = input.value.length;
                cursorPostion = cursorPostion + (newLength - originalLength);
                input.setSelectionRange(cursorPostion, cursorPostion);
            }

            function cleanNumberInput(value) {
                if (!value) return '';
                // Remove all characters except digits and decimal point
                return value.toString().replace(/[^\d.]/g, '');
            }

            function toggleDateRestrictions(select, modalType) {
                const today = new Date().toISOString().split('T')[0];
                let startInput, endInput;

                if (modalType === 'create') {
                    startInput = document.getElementById('startDate');
                    endInput = document.getElementById('endDate');
                } else {
                    startInput = document.getElementById('editStartDate');
                    endInput = document.getElementById('editEndDate');
                }

                if (select.value === '0') { // New Project
                    if (startInput) startInput.min = today;
                    if (endInput) endInput.min = today;
                } else { // Historical
                    if (startInput) startInput.removeAttribute('min');
                    if (endInput) endInput.removeAttribute('min');
                }
            }

            function editProjectManager() {
                return {
                    editProject: null,
                    showEditModal: false,
                    projectUpdateInProgress: false,
                    init() {
                        window.addEventListener('open-edit-project', (e) => {
                            this.editProject = e.detail.project;
                            this.showEditModal = true;
                            this.$nextTick(() => {
                                const budgetInput = document.querySelector('#editProjectModal input[name="budget"]');
                                if (budgetInput) formatNumberInput(budgetInput);

                                const typeSelect = document.querySelector('#editProjectModal select[name="is_historical"]');
                                if (typeSelect) toggleDateRestrictions(typeSelect, 'edit');
                            });
                        });
                    },
                    async submitEdit(e) {
                        e.preventDefault();
                        this.projectUpdateInProgress = true;
                        const form = e.target;
                        const formData = new FormData(form);
                        if (formData.has('budget')) {
                            formData.set('budget', cleanNumberInput(formData.get('budget')));
                        }

                        try {
                            const response = await fetch(`/projects/${this.editProject.id}`, {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });
                            if (response.ok) {
                                window.location.reload();
                            } else {
                                const data = await response.json();
                                alert(data.message || 'Error updating project');
                                this.projectUpdateInProgress = false;
                            }
                        } catch (err) {
                            console.error(err);
                            this.projectUpdateInProgress = false;
                        }
                    }
                }
            }
        </script>
    </nav>

    <!-- Main Content Area -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6"
        x-data="{ tab: 'projects', showWorkspaceInfo: false, showProjectInfo: false, activeProject: null, showArchiveModal: false, activeArchiveId: null, isArchiving: false }">

        @php
            $member = $workspace->teamMembers()->where('user_id', Auth::id())->where('status', 'accepted')->first();
            $role = $member ? $member->role : ($isOwner ? 'Admin' : 'Guest');

            $canCreate = $isOwner || ($role === 'Admin') || ($role === 'Engineer' && in_array('create_project', $member->permissions ?? []));
            $canArchive = $isOwner || ($role === 'Admin');
            $canManageTeam = $isOwner || ($role === 'Admin');
            $activeProjectsList = $projects->where('status', '!=', 'archived');
        @endphp

        <!-- Header & Greetings -->
        <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                    {{ $workspace->name }}
                    @if($workspace->is_verified)
                        <svg class="w-7 h-7 text-blue-500 shrink-0 drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24"
                            title="Verified Organization">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                            </path>
                        </svg>
                    @endif
                </h2>
                <p class="mt-2 text-gray-600 font-medium hidden sm:block">{{ $workspace->type }} &bull;
                    {{ $workspace->location ?? 'Location not specified' }}</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors flex items-center gap-2 border border-gray-200 shadow-sm">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>

        <!-- System Health Stats (Admin Only) -->
        @if($isOwner || (isset($role) && $role === 'Admin'))
            <div class="mb-8 hidden sm:grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 transition-all hover:shadow-md">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Active Projects</p>
                        <h3 class="text-2xl font-black text-gray-900 tracking-tight">{{ $stats['active_projects'] }}</h3>
                    </div>
                </div>
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 transition-all hover:shadow-md">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Members</p>
                        <h3 class="text-2xl font-black text-gray-900 tracking-tight">{{ $stats['total_members'] }}</h3>
                    </div>
                </div>
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 transition-all hover:shadow-md">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Activities</p>
                        <h3 class="text-2xl font-black text-gray-900 tracking-tight">{{ $stats['total_activities'] }}</h3>
                    </div>
                </div>
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 transition-all hover:shadow-md">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Governance Mode</p>
                        <h3 class="text-2xl font-black text-gray-900 tracking-tight">Active</h3>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tabs -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="-mb-px flex justify-between sm:justify-start space-x-0 sm:space-x-8" aria-label="Tabs">
                <button @click="tab = 'projects'"
                    :class="tab === 'projects' ? 'border-cppts-blue text-cppts-blue' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                    class="flex-1 sm:flex-none text-center whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium transition-colors">
                    Projects
                </button>
                <button @click="tab = 'team'"
                    :class="tab === 'team' ? 'border-cppts-blue text-cppts-blue' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                    class="flex-1 sm:flex-none text-center whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium transition-colors">
                    <span class="sm:hidden">Team</span><span class="hidden sm:inline">Team Directory</span>
                </button>
                <button @click="tab = 'archived'"
                    :class="tab === 'archived' ? 'border-cppts-blue text-cppts-blue' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                    class="flex-1 sm:flex-none text-center whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium transition-colors">
                    <span class="sm:hidden">Archived</span><span class="hidden sm:inline">Archived Projects</span>
                </button>
            </nav>
        </div>

        <!-- Projects Tab -->
        <div x-show="tab === 'projects'">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900">Projects</h2>
            </div>

            <!-- Grid Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @if($canCreate)
                    <!-- Create New Project Card -->
                    <button onclick="openCreateProjectModal()"
                        class="group w-full h-full min-h-[250px] flex flex-col items-center justify-center p-8 bg-cppts-blue/5 rounded-3xl border-2 border-dashed border-cppts-blue/30 hover:border-cppts-blue hover:bg-cppts-blue/10 transition-all duration-300">
                        <div
                            class="w-16 h-16 rounded-full bg-white text-cppts-blue flex items-center justify-center shadow-sm group-hover:bg-cppts-blue group-hover:text-white group-hover:scale-110 transition-all duration-300 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-cppts-blue mb-1">Create New Project</h3>
                    </button>
                @endif

                <!-- Loop Projects -->
                @forelse($projects->where('status', '!=', 'archived') as $project)
                    <div onclick="window.location.href='{{ route('workspace.phases', $project) }}'"
                        x-data="{ projectData: {{ Js::from($project) }} }"
                        class="group relative bg-white rounded-3xl p-6 cursor-pointer border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <div
                            class="absolute top-0 left-0 w-1.5 h-full bg-cppts-blue opacity-80 group-hover:opacity-100 transition-opacity rounded-l-3xl">
                        </div>

                        <div class="flex justify-between items-start mb-4">
                            <h3
                                class="text-xl font-bold text-gray-900 group-hover:text-cppts-blue line-clamp-2 flex-grow pr-2">
                                {{ $project->name }}
                            </h3>
                            <div class="flex gap-1.5 items-center">
                                <button type="button" @click.stop="$dispatch('open-project-info', { project: projectData })"
                                    class="text-gray-400 hover:text-cppts-blue transition-colors p-1.5 bg-gray-50 hover:bg-blue-50 rounded-lg shadow-sm border border-transparent hover:border-blue-100"
                                    title="Project Info">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-2 mb-6 flex-grow">
                            <div class="flex items-center text-sm text-gray-500 font-medium">
                                <svg class="mr-2 h-4 w-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="line-clamp-1">{{ $project->location ?? 'No Location' }}</span>
                            </div>
                            <div class="flex items-center text-xs text-gray-400 font-medium">
                                <svg class="mr-2 h-4 w-4 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                    </path>
                                </svg>
                                Update Freq: <span
                                    class="text-gray-700 font-bold ml-1 capitalize">{{ $project->update_frequency ?? 'monthly' }}</span>
                            </div>
                        </div>

                        <div class="mt-auto pt-4 border-t border-gray-50">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Progress</span>
                                <span class="text-sm font-bold text-cppts-blue">{{ round($project->progress ?? 0) }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-gradient-to-r from-cppts-blue to-cppts-orange h-2 rounded-full transition-all duration-1000"
                                    style="width: {{ round($project->progress ?? 0) }}%;"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    @if(!$canCreate)
                        <div class="col-span-full py-12 text-center text-gray-500">
                            No active projects available in this workspace.
                        </div>
                    @endif
                @endforelse
            </div>
        </div>

        <!-- Archived Projects Tab -->
        <div x-show="tab === 'archived'" x-cloak>
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900">Archived Projects</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($projects->where('status', 'archived') as $project)
                    <div onclick="window.location.href='{{ route('workspace.phases', $project) }}'"
                        x-data="{ projectData: {{ Js::from($project) }} }"
                        class="group relative bg-gray-50 rounded-3xl p-6 cursor-pointer border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col grayscale hover:grayscale-0">
                        <div
                            class="absolute top-0 left-0 w-1.5 h-full bg-gray-400 opacity-80 group-hover:opacity-100 transition-opacity rounded-l-3xl">
                        </div>

                        <div class="flex justify-between items-start mb-4">
                            <h3
                                class="text-xl font-bold text-gray-700 group-hover:text-gray-900 line-clamp-2 flex-grow pr-2">
                                {{ $project->name }}
                            </h3>
                            <div class="flex gap-1.5 items-center">
                                <button type="button" @click.stop="$dispatch('open-project-info', { project: projectData })"
                                    class="text-gray-400 hover:text-gray-700 transition-colors p-1.5 bg-white hover:bg-gray-200 rounded-lg shadow-sm border border-transparent"
                                    title="Project Info">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <span
                                class="bg-gray-200 text-gray-600 px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-widest border border-gray-300">Archived</span>
                        </div>

                        <div class="space-y-2 mb-6 flex-grow">
                            <div class="flex items-center text-sm text-gray-500 font-medium">
                                <svg class="mr-2 h-4 w-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="line-clamp-1">{{ $project->location ?? 'No Location' }}</span>
                            </div>
                        </div>

                        <div class="mt-auto pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Progress</span>
                                <span class="text-sm font-bold text-gray-600">{{ round($project->progress ?? 0) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gray-400 h-2 rounded-full"
                                    style="width: {{ round($project->progress ?? 0) }}%;"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-gray-500">
                        No archived projects available.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Team Tab -->
        <div x-show="tab === 'team'" x-cloak x-data="teamManager()">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900">Workspace Team</h2>
                @if($canManageTeam)
                    <button @click="openInviteModal()"
                        class="px-4 py-2 bg-cppts-blue text-white font-bold rounded-lg hover:bg-blue-800 transition-colors">
                        Invite Member
                    </button>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Project Assigned</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            @if($canManageTeam)
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($teamMembers as $member)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $member->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $member->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ ucfirst($member->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if(strtolower($member->role) === 'viewer')
                                        <span class="text-xs text-gray-500 font-medium">Only View</span>
                                    @elseif(!empty($member->project_names_array))
                                        <div class="flex flex-col gap-1">
                                            @foreach($member->project_names_array as $pname)
                                                <span
                                                    class="text-[11px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-100 whitespace-nowrap w-fit">
                                                    {{ $pname }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Not Assigned</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($member->status === 'accepted')
                                        <span class="text-green-600 text-sm font-bold">Active</span>
                                    @elseif($member->status === 'requested')
                                        <span class="text-blue-500 text-sm font-bold bg-blue-50 px-2 py-1 rounded-md">Requested
                                            to Join</span>
                                    @else
                                        <span class="text-orange-500 text-sm font-bold">Pending Invite</span>
                                    @endif
                                </td>
                                @if($canManageTeam)
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @php
                                            $isSelf = $member->user_id === Auth::id();
                                            $isTargetingOwner = $member->user_id === $workspace->user_id;
                                            $canActOnMember = !$isSelf && (!$isTargetingOwner || $isOwner);
                                        @endphp

                                        @if($canActOnMember)
                                            @if($member->status === 'requested')
                                                <div class="flex justify-end gap-2">
                                                    <button @click="approveRequest({{ $member->id }})"
                                                        class="text-white bg-green-500 hover:bg-green-600 px-3 py-1.5 rounded-lg font-bold transition-colors">Approve</button>
                                                    <button @click="rejectRequest({{ $member->id }})"
                                                        class="text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded-lg font-bold transition-colors">Reject</button>
                                                </div>
                                            @else
                                                <div class="flex justify-end gap-3 items-center">
                                                    <button @click="openEditMemberModal({{ Js::from($member) }})"
                                                        class="text-blue-600 hover:text-blue-900 font-bold transition-colors">Edit</button>
                                                    <button @click="removeMember({{ $member->id }})"
                                                        class="text-red-600 hover:text-red-900 font-bold transition-colors">Remove</button>
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Invite Modal -->
            <div x-show="showInvite" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Invite Team Member</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Email Address</label>
                                <input type="email" x-model="inviteEmail"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Role</label>
                                <select x-model="inviteRole"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                    <option value="Engineer">Engineer</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Contractor">Contractor</option>
                                    <option value="Client">Client</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Projects Assigned</label>
                                <select x-model="inviteProjectIds" multiple
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20"
                                    required>
                                    @foreach($activeProjectsList as $proj)
                                        <option value="{{ $proj->id }}">{{ $proj->name }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-[10px] text-gray-500 italic">Hold Ctrl/Cmd to select multiple.
                                    Restricts non-admin to these projects.</p>
                            </div>
                            <div class="pt-2">
                                <p class="text-sm font-bold text-gray-700 mb-2">Base Role Permissions</p>
                                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                    <template x-if="inviteRole === 'Admin'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; Full Workspace Governance</p>
                                            <p>&bull; Manage Roles & Permissions</p>
                                            <p>&bull; View all projects</p>
                                        </div>
                                    </template>
                                    <template x-if="inviteRole === 'Engineer'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; Manage phases & activities (assigned projects)</p>
                                            <p>&bull; Approve/Deny reporting</p>
                                            <p>&bull; Add remarks/feedback</p>
                                        </div>
                                    </template>
                                    <template x-if="inviteRole === 'Contractor'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; Manage tasks/activities (assigned projects)</p>
                                            <p>&bull; Add remarks/feedback</p>
                                        </div>
                                    </template>
                                    <template x-if="inviteRole === 'Client'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; View assigned projects</p>
                                            <p>&bull; View project progress</p>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-gray-100 mt-4">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Other Permissions</label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="create_project" x-model="invitePermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Create New Projects</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="view_all_projects" x-model="invitePermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">View All Projects (Bypass
                                            Assignment)</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="manage_phases" x-model="invitePermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Manage Phases</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="manage_activities" x-model="invitePermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Manage Activities</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="approve_reporting" x-model="invitePermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Approve/Deny Reporting</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="add_remarks" x-model="invitePermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Add Remarks/Feedback</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <button @click="showInvite = false"
                                class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200">Cancel</button>
                            <button @click="sendInvite()"
                                class="px-4 py-2 bg-cppts-blue text-white font-bold rounded-lg hover:bg-blue-800"
                                :disabled="loading">
                                <span x-show="!loading">Send Invite</span>
                                <span x-show="loading">Sending...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Member Modal -->
            <div x-show="showEditMember" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
                <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showEditMember = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl p-6" @click.stop>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Edit Member: <span
                                x-text="editingMember ? editingMember.user.name : ''"></span></h3>
                        <p class="text-sm text-gray-500 mb-6" x-text="editingMember ? editingMember.user.email : ''">
                        </p>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Role</label>
                                <select x-model="editRole"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                    <option value="Engineer">Engineer</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Contractor">Contractor</option>
                                    <option value="Client">Client</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Projects Assigned</label>
                                <select x-model="editProjectIds" multiple
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20"
                                    required>
                                    @foreach($activeProjectsList as $proj)
                                        <option value="{{ $proj->id }}">{{ $proj->name }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-[10px] text-gray-500 italic">Hold Ctrl/Cmd to select multiple.
                                    Restricts non-admin to these projects.</p>
                            </div>
                            <div class="pt-2">
                                <p class="text-sm font-bold text-gray-700 mb-2">Base Role Permissions</p>
                                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                    <template x-if="editRole === 'Admin'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; Full Workspace Governance</p>
                                            <p>&bull; Manage Roles & Permissions</p>
                                            <p>&bull; View all projects</p>
                                        </div>
                                    </template>
                                    <template x-if="editRole === 'Engineer'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; Manage phases & activities (assigned projects)</p>
                                            <p>&bull; Approve/Deny reporting</p>
                                            <p>&bull; Add remarks/feedback</p>
                                        </div>
                                    </template>
                                    <template x-if="editRole === 'Contractor'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; Manage tasks/activities (assigned projects)</p>
                                            <p>&bull; Add remarks/feedback</p>
                                        </div>
                                    </template>
                                    <template x-if="editRole === 'Client'">
                                        <div class="text-xs text-gray-600 space-y-1">
                                            <p>&bull; View assigned projects</p>
                                            <p>&bull; View project progress</p>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-gray-100 mt-4">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Other Permissions</label>
                                <div class="grid grid-cols-1 gap-2">
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="create_project" x-model="editPermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Create New Projects</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="view_all_projects" x-model="editPermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">View All Projects (Bypass
                                            Assignment)</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="manage_phases" x-model="editPermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Manage Phases</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="manage_activities" x-model="editPermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Manage Activities</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="approve_reporting" x-model="editPermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Approve/Deny Reporting</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" value="add_remarks" x-model="editPermissions"
                                            class="rounded border-gray-300 text-cppts-blue focus:ring-cppts-blue">
                                        <span class="text-xs font-medium text-gray-700">Add Remarks/Feedback</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 flex justify-end gap-3">
                            <button @click="showEditMember = false"
                                class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                            <button @click="saveMemberUpdate()"
                                class="px-6 py-2 bg-cppts-blue text-white font-bold rounded-lg hover:bg-blue-800 transition-colors shadow-lg shadow-blue-900/20"
                                :disabled="loading">
                                <span x-show="!loading">Save Changes</span>
                                <span x-show="loading">Saving...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function teamManager() {
                    return {
                        showInvite: false,
                        showEditMember: false,
                        editingMember: null,
                        inviteEmail: '',
                        inviteRole: 'Engineer',
                        inviteProjectIds: ['{{ $activeProjectsList->first()->id ?? "" }}'],
                        invitePermissions: [],
                        editRole: 'Engineer',
                        editProjectIds: [],
                        editPermissions: [],
                        loading: false,
                        roleDefaults: {
                            'Admin': ['create_project', 'view_all_projects'],
                            'Engineer': ['manage_phases', 'manage_activities', 'approve_reporting', 'add_remarks'],
                            'Contractor': ['add_remarks'],
                            'Client': []
                        },
                        init() {
                            this.$watch('inviteRole', (role) => {
                                this.invitePermissions = [...this.roleDefaults[role] || []];
                            });
                            this.$watch('editRole', (role) => {
                                // Only reset if we're not in the middle of editing (to avoid overwriting loaded perms on first set)
                                // But since editRole changes on modal open, we'll handle initial load in openEditMemberModal
                            });
                        },
                        openInviteModal() {
                            this.showInvite = true;
                            this.inviteEmail = '';
                            this.inviteProjectIds = ['{{ $activeProjectsList->first()->id ?? "" }}'];
                            this.inviteRole = 'Engineer';
                            this.invitePermissions = [...this.roleDefaults['Engineer']];
                        },
                        openEditMemberModal(member) {
                            this.editingMember = member;
                            this.editRole = member.role;
                            this.editProjectIds = member.project_ids || [];
                            this.editPermissions = member.permissions || [];
                            this.showEditMember = true;
                        },
                        async sendInvite() {
                            if (!this.inviteEmail) return;
                            this.loading = true;
                            try {
                                const response = await fetch('{{ route('workspace.team.store', $workspace) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        email: this.inviteEmail,
                                        role: this.inviteRole,
                                        project_ids: this.inviteProjectIds || [],
                                        permissions: this.invitePermissions
                                    })
                                });
                                const data = await response.json();
                                if (response.ok) {
                                    window.location.reload();
                                } else {
                                    SysAlert(data.message || Object.values(data.errors).join(', '), 'Error', 'danger');
                                }
                            } catch (e) {
                                console.error(e);
                                SysAlert('An error occurred', 'Error', 'danger');
                            } finally {
                                this.loading = false;
                            }
                        },
                        async saveMemberUpdate() {
                            if (!this.editingMember) return;
                            this.loading = true;
                            try {
                                let perms = [];
                                if (this.editCanCreateProject) perms.push('create_project');

                                const response = await fetch(`/team-members/${this.editingMember.id}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        role: this.editRole,
                                        project_ids: this.editProjectIds || [],
                                        permissions: this.editPermissions
                                    })
                                });
                                if (response.ok) {
                                    window.location.reload();
                                } else {
                                    const data = await response.json();
                                    SysAlert(data.message || 'Error updating member', 'Error', 'danger');
                                }
                            } catch (e) {
                                console.error(e);
                                SysAlert('An error occurred', 'Error', 'danger');
                            } finally {
                                this.loading = false;
                            }
                        },
                        async removeMember(id) {
                            SysConfirm('Are you sure you want to remove this member?', async () => {
                                try {
                                    const response = await fetch(`/team-members/${id}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        }
                                    });
                                    if (response.ok) {
                                        window.location.reload();
                                    }
                                } catch (e) {
                                    console.error(e);
                                }
                            }, 'Remove Member', 'danger', 'Remove');
                        },
                        async approveRequest(id) {
                            try {
                                const response = await fetch(`/team-members/${id}/approve`, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                });
                                if (response.ok) {
                                    window.location.reload();
                                }
                            } catch (e) {
                                console.error(e);
                            }
                        },
                        async rejectRequest(id) {
                            SysConfirm('Reject this join request?', async () => {
                                try {
                                    const response = await fetch(`/team-members/${id}/reject`, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        }
                                    });
                                    if (response.ok) {
                                        window.location.reload();
                                    }
                                } catch (e) {
                                    console.error(e);
                                }
                            }, 'Reject Request', 'danger', 'Reject');
                        }
                    }
                }
            </script>
        </div>

    </main>

    <!-- Create Project Modal -->
    <div id="createProjectModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-data="{}">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Create New Project</h2>
                    <button type="button" onclick="closeCreateProjectModal()"
                        class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('projects.store', $workspace) }}"
                    onsubmit="submitProjectForm(event)">
                    @csrf
                    <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-2">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Project Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" required
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Location <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="location" required
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Coordinates</label>
                                <input type="text" name="coordinates"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Budget <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="budget" required oninput="formatNumberInput(this)"
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Project Type</label>
                            <select name="is_historical" onchange="toggleDateRestrictions(this, 'create')"
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                <option value="0">New Project</option>
                                <option value="1">Historical Project</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Start Date <span
                                        class="text-red-500">*</span></label>
                                <input type="date" id="startDate" name="start_date" required
                                    onchange="document.getElementById('endDate').min = this.value; document.getElementById('fiscalYear').value = this.value.split('-')[0];"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">End Date <span
                                        class="text-red-500">*</span></label>
                                <input type="date" id="endDate" name="end_date" required
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Fiscal Year <span
                                        class="text-red-500">*</span></label>
                                <input type="number" id="fiscalYear" name="fiscal_year" required
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Contract ID</label>
                                <input type="text" name="contract_id"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20"
                                    placeholder="e.g. 2026-TRW-001">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Description <span
                                    class="text-red-500">*</span></label>
                            <textarea name="description" required rows="3"
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Phases <span
                                        class="text-red-500">*</span></label>
                                <input type="number" name="number_of_phases" required min="1" value="1"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Update Frequency <span
                                        class="text-red-500">*</span></label>
                                <select name="update_frequency"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                    <option value="monthly">Monthly</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="daily">Daily</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="closeCreateProjectModal()"
                            class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200">Cancel</button>
                        <button type="submit" id="submitProjectBtn"
                            class="px-6 py-2 bg-cppts-blue text-white font-bold rounded-xl hover:bg-blue-800">Create
                            Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Conflict Warning Modal -->
    <div x-data="{
        showConflictModal: false,
        conflicts: [],
        formData: null,
        isProceeding: false,
        init() {
            window.addEventListener('show-conflict-warning', (e) => {
                this.conflicts = e.detail.data.conflicts;
                this.formData = new FormData(e.detail.form);
                this.showConflictModal = true;
            });
        },
        async proceedAnyway() {
            this.isProceeding = true;
            
            // Clean numeric fields before resubmitting
            if (this.formData.has('budget')) {
                this.formData.set('budget', cleanNumberInput(this.formData.get('budget')));
            }

            this.formData.append('force_create', '1');
            try {
                const response = await fetch('{{ route('projects.store', $workspace) }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: this.formData
                });
                if (response.ok) {
                    window.location.reload();
                } else {
                    const data = await response.json();
                    let errMsg = data.message || 'Error creating project';
                    if (data.errors) {
                        errMsg += '\n' + Object.values(data.errors).join('\n');
                    }
                    SysAlert(errMsg, 'Error', 'danger');
                    this.isProceeding = false;
                    this.showConflictModal = false;
                }
            } catch (err) {
                console.error(err);
                this.isProceeding = false;
            }
        }
    }" x-show="showConflictModal" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 10000;" x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
            @click="showConflictModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl p-6 transform transition-all">
                <div class="flex items-center gap-3 mb-4 text-yellow-600">
                    <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900">Potential Duplicates Found</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">We found existing projects that sound similar to what you are
                    trying to create or are currently active. Please review them to avoid accidental duplicates.</p>

                <div class="space-y-3 max-h-60 overflow-y-auto mb-6 pr-2">
                    <template x-for="conflict in conflicts" :key="conflict.project.id">
                        <div class="bg-yellow-50 border border-yellow-100 p-3 rounded-xl">
                            <p class="text-xs font-bold text-yellow-800 mb-1" x-text="conflict.message"></p>
                            <div class="flex justify-between items-center text-sm text-gray-700">
                                <div>
                                    <span class="font-bold block" x-text="conflict.project.name"></span>
                                    <span class="text-xs" x-text="'Location: ' + conflict.project.location"></span>
                                </div>
                                <span
                                    class="px-2 py-1 bg-white rounded-lg text-xs font-bold shadow-sm capitalize border border-gray-100"
                                    x-text="'Status: ' + conflict.project.status"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex gap-3 justify-end border-t border-gray-100 pt-4">
                    <button @click="showConflictModal = false"
                        class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors"
                        :disabled="isProceeding">Cancel</button>
                    <button @click="proceedAnyway()"
                        class="px-4 py-2 bg-yellow-500 text-white font-bold rounded-xl hover:bg-yellow-600 transition-colors flex items-center gap-2"
                        :disabled="isProceeding">
                        <span x-show="!isProceeding">Proceed Anyway</span>
                        <span x-show="isProceeding">Processing...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openCreateProjectModal() {
            document.getElementById('createProjectModal').style.display = 'block';
            document.body.style.overflow = 'hidden';

            // Initialize date restrictions based on current selection (default is New Project)
            const typeSelect = document.querySelector('#createProjectModal select[name="is_historical"]');
            if (typeSelect) toggleDateRestrictions(typeSelect, 'create');
        }
        function closeCreateProjectModal() {
            document.getElementById('createProjectModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        async function submitProjectForm(e) {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById('submitProjectBtn');
            btn.disabled = true;
            btn.innerText = 'Creating...';
            const formData = new FormData(form);
            if (formData.has('budget')) {
                formData.set('budget', cleanNumberInput(formData.get('budget')));
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                if (response.ok) {
                    window.location.reload();
                } else if (response.status === 409) {
                    const data = await response.json();
                    if (data.requires_confirmation) {
                        closeCreateProjectModal();
                        window.dispatchEvent(new CustomEvent('show-conflict-warning', { detail: { data: data, form: form } }));
                    } else {
                        SysAlert(data.message, 'Error', 'danger');
                    }
                } else {
                    const data = await response.json();
                    let errMsg = data.message || 'Error creating project';
                    if (data.errors) {
                        errMsg += '\n' + Object.values(data.errors).join('\n');
                    }
                    SysAlert(errMsg, 'Error', 'danger');
                }
            } catch (err) {
                console.error(err);
            } finally {
                btn.disabled = false;
                btn.innerText = 'Create Project';
            }
        }
    </script>

    <!-- Unarchive Confirmation Modal -->
    <div x-data="{ showUnarchiveModal: false, activeUnarchiveId: null, isUnarchiving: false }"
        @open-unarchive-modal.window="activeUnarchiveId = $event.detail.id; showUnarchiveModal = true"
        x-show="showUnarchiveModal" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;" x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
            @click="showUnarchiveModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center transform transition-all"
                @click.stop>
                <div
                    class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4 text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Unarchive Project?</h3>
                <p class="text-sm text-gray-500 mb-6">This will restore the project to the active workspace. It will
                    become visible and editable again.</p>
                <div class="flex gap-3 justify-center">
                    <button @click="showUnarchiveModal = false"
                        class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors flex-1"
                        :disabled="isUnarchiving">Cancel</button>
                    <button @click="
                        isUnarchiving = true;
                        fetch(`/projects/${activeUnarchiveId}/unarchive`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        }).then(async r => {
                            const data = await r.json();
                            if (!r.ok) {
                                throw new Error(data.message || 'Error unarchiving project');
                            }
                            SysAlert(data.message || 'Project successfully unarchived.', 'Success', 'success');
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        }).catch(e => {
                            isUnarchiving = false;
                            showUnarchiveModal = false;
                            SysAlert(e.message, 'Error', 'danger');
                        });
                    " class="px-4 py-2 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 transition-colors flex-1 flex justify-center items-center gap-2"
                        :disabled="isUnarchiving">
                        <span x-show="!isUnarchiving">Unarchive</span>
                        <span x-show="isUnarchiving">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Archive Confirmation Modal -->
    <div x-data="{ showArchiveModal: false, activeArchiveId: null, isArchiving: false }"
        @open-archive-modal.window="activeArchiveId = $event.detail.id; showArchiveModal = true"
        x-show="showArchiveModal" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;" x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showArchiveModal = false">
        </div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center transform transition-all"
                @click.stop>
                <div
                    class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4 text-red-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Archive Project?</h3>
                <p class="text-sm text-gray-500 mb-6">Are you sure you want to archive this project? This will freeze
                    the project state and require approval if there are multiple admins.</p>
                <div class="flex gap-3 justify-center">
                    <button @click="showArchiveModal = false"
                        class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors flex-1"
                        :disabled="isArchiving">Cancel</button>
                    <button @click="
                        isArchiving = true;
                        fetch(`/projects/${activeArchiveId}/archive-request`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        }).then(async r => {
                            const data = await r.json();
                            if (!r.ok) {
                                throw new Error(data.message || 'Error archiving project');
                            }
                            SysAlert(data.message || 'Action completed successfully.', 'Success', 'success');
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        }).catch(e => {
                            isArchiving = false;
                            showArchiveModal = false;
                            SysAlert(e.message, 'Error', 'danger');
                        });
                    " class="px-4 py-2 bg-red-500 text-white font-bold rounded-xl hover:bg-red-600 transition-colors flex-1 flex justify-center items-center gap-2"
                        :disabled="isArchiving">
                        <span x-show="!isArchiving">Archive</span>
                        <span x-show="isArchiving">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Info Modal -->
    <div x-data="{ 
            activeProject: null, 
            showProjectInfo: false,
            init() {
                window.addEventListener('open-project-info', (e) => {
                    this.activeProject = e.detail.project;
                    this.showProjectInfo = true;
                });
            }
        }" x-show="showProjectInfo" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;"
        x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showProjectInfo = false">
        </div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                @click.stop>
                <div class="bg-gradient-to-r from-cppts-blue to-blue-800 p-6 flex justify-between items-start">
                    <div>
                        <span class="text-[10px] font-black text-blue-200 uppercase tracking-widest"
                            x-text="activeProject ? (activeProject.is_historical ? 'Historical Project' : 'Active Project') : ''"></span>
                        <h3 class="text-2xl font-bold text-white mt-1" x-text="activeProject ? activeProject.name : ''">
                        </h3>
                    </div>
                    <button @click="showProjectInfo = false"
                        class="text-white/70 hover:text-white hover:bg-white/10 rounded-full p-2 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <h4 class="text-xs font-bold text-gray-500 uppercase mb-1">Description</h4>
                        <p class="text-sm text-gray-800 bg-gray-50 p-3 rounded-xl border border-gray-100"
                            x-text="activeProject ? activeProject.description : ''"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                Budget
                            </h4>
                            <p class="text-sm font-bold text-gray-900"
                                x-text="activeProject ? '₱ ' + Number(activeProject.budget).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) : ''">
                            </p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Update Freq
                            </h4>
                            <p class="text-sm font-bold text-gray-900 capitalize"
                                x-text="activeProject ? activeProject.update_frequency : ''"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-1">Start Date</h4>
                            <p class="text-sm font-medium text-gray-800"
                                x-text="activeProject && activeProject.start_date ? new Date(activeProject.start_date).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : 'TBD'">
                            </p>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-1">End Date</h4>
                            <p class="text-sm font-medium text-gray-800"
                                x-text="activeProject && activeProject.end_date ? new Date(activeProject.end_date).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : 'TBD'">
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-1">Status</h4>
                            <p class="text-sm font-bold capitalize" :class="{
                                'text-green-600': activeProject && activeProject.status === 'active',
                                'text-blue-600': activeProject && activeProject.status === 'planning',
                                'text-gray-600': activeProject && activeProject.status === 'archived'
                            }" x-text="activeProject ? activeProject.status : ''"></p>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-1">Project Phase</h4>
                            <p class="text-sm font-bold text-gray-900"
                                x-text="activeProject && activeProject.is_historical ? 'Historical Data' : 'Active Execution'">
                            </p>
                        </div>
                    </div>

                    <div x-show="activeProject && activeProject.coordinates">
                        <h4 class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7">
                                </path>
                            </svg>
                            Coordinates
                        </h4>
                        <a :href="'https://www.google.com/maps/search/?api=1&query=' + (activeProject ? encodeURIComponent(activeProject.coordinates) : '')"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-cppts-blue text-xs font-bold rounded-lg hover:bg-blue-100 transition-colors border border-blue-100">
                            <span x-text="activeProject ? activeProject.coordinates : ''"></span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <div class="flex gap-4">
                        <button x-show="activeProject && activeProject.status !== 'archived'"
                            @click="$dispatch('open-edit-project', { project: activeProject }); showProjectInfo = false;"
                            class="text-sm font-bold text-cppts-blue hover:text-blue-800 transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                </path>
                            </svg>
                            Edit Project
                        </button>

                        @if($canArchive)
                            <button x-show="activeProject && activeProject.status !== 'archived'"
                                @click="$dispatch('open-archive-modal', { id: activeProject.id }); showProjectInfo = false;"
                                class="text-sm font-bold text-red-500 hover:text-red-700 transition-colors flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                    </path>
                                </svg>
                                Archive Project
                            </button>
                            <button x-show="activeProject && activeProject.status === 'archived'"
                                @click="$dispatch('open-unarchive-modal', { id: activeProject.id }); showProjectInfo = false;"
                                class="text-sm font-bold text-green-600 hover:text-green-800 transition-colors flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                    </path>
                                </svg>
                                Unarchive Project
                            </button>
                        @endif
                    </div>
                    <button @click="showProjectInfo = false"
                        class="px-5 py-2 bg-gray-200 text-gray-800 font-bold rounded-xl hover:bg-gray-300 transition-colors text-sm">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Project Modal -->
    <div x-data="editProjectManager()" x-show="showEditModal" id="editProjectModal"
        class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;" x-cloak>
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showEditModal = false">
        </div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                @click.stop>
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">Edit Project</h2>
                    <button type="button" @click="showEditModal = false"
                        class="text-gray-400 hover:text-gray-500 rounded-full p-2 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit="submitEdit" method="POST">
                    @csrf
                    <!-- method SPOOFING for PUT -->
                    <input type="hidden" name="_method" value="PUT">
                    <div class="px-6 py-6 pb-4 bg-white/50 space-y-5 max-h-[70vh] overflow-y-auto">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Project Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" :value="editProject ? editProject.name : ''" required
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Location <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="location" :value="editProject ? editProject.location : ''"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Coordinates</label>
                                <input type="text" name="coordinates"
                                    :value="editProject ? editProject.coordinates : ''" placeholder="Lat, Long"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Budget <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="budget" :value="editProject ? editProject.budget : ''" required
                                oninput="formatNumberInput(this)"
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Project Type</label>
                            <select name="is_historical"
                                :value="editProject ? (editProject.is_historical ? '1' : '0') : '0'"
                                onchange="toggleDateRestrictions(this, 'edit')"
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                <option value="0">New Project</option>
                                <option value="1">Historical Project</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Start Date <span
                                        class="text-red-500">*</span></label>
                                <input type="date" id="editStartDate" name="start_date"
                                    :value="editProject && editProject.start_date ? editProject.start_date.split('T')[0] : ''"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">End Date <span
                                        class="text-red-500">*</span></label>
                                <input type="date" id="editEndDate" name="end_date"
                                    :value="editProject && editProject.end_date ? editProject.end_date.split('T')[0] : ''"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Description <span
                                    class="text-red-500">*</span></label>
                            <textarea name="description" required rows="3"
                                x-text="editProject ? editProject.description : ''"
                                class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Update Frequency <span
                                        class="text-red-500">*</span></label>
                                <select name="update_frequency"
                                    :value="editProject ? editProject.update_frequency : 'monthly'"
                                    class="w-full rounded-xl border-gray-300 focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20">
                                    <option value="monthly">Monthly</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="daily">Daily</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <button type="button" @click="showEditModal = false"
                            class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200"
                            :disabled="projectUpdateInProgress">Cancel</button>
                        <button type="submit"
                            class="px-6 py-2 bg-cppts-blue text-white font-bold rounded-xl hover:bg-blue-800 flex items-center gap-2"
                            :disabled="projectUpdateInProgress">
                            <span x-show="!projectUpdateInProgress">Save Changes</span>
                            <span x-show="projectUpdateInProgress">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <x-system-modal />
</body>

</html>