@props(['header' => 'Task Board', 'buttons', 'project'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $header }} - CPPTS</title>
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

        /* Scrollbar Styling for Task Columns */
        .task-column-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .task-column-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .task-column-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .task-column-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Kanban Task Card Specific Styles (for child views) */
        .task-card {
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        #column-todo .task-card {
            border-left: 4px solid #9ca3af;
        }

        #column-progress .task-card {
            border-left: 4px solid #0056A3;
        }

        #column-review .task-card {
            border-left: 4px solid #eab308;
        }

        #column-complete .task-card {
            border-left: 4px solid #22c55e;
        }

        /* Anomaly Pulse Animation (from original) */
        @keyframes anomaly-border-pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.4);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(231, 76, 60, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(231, 76, 60, 0);
            }
        }

        .anomaly-pulse {
            animation: anomaly-border-pulse 2s infinite;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-50 flex overflow-auto md:overflow-hidden print:overflow-visible min-h-screen print:h-auto print:min-h-0 print:bg-white" x-data="{ 
        sidebarOpen: window.innerWidth >= 768 ? (localStorage.getItem('sidebar-collapsed') !== 'true') : false 
    }"
    @resize.window="if(window.innerWidth < 768) { sidebarOpen = false } else { sidebarOpen = localStorage.getItem('sidebar-collapsed') !== 'true' }">

    <!-- Sidebar Backdrop for Mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
        class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-30 md:hidden"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;"></div>

    <!-- Sidebar -->
    <aside
        class="bg-cppts-blue text-white flex-shrink-0 shadow-xl transition-all duration-300 ease-in-out fixed inset-y-0 left-0 md:relative z-40 overflow-y-auto overflow-x-hidden flex flex-col h-screen print:hidden"
        :class="sidebarOpen ? 'w-64' : 'w-0 opacity-0 pointer-events-none'">

        <div class="p-6 whitespace-nowrap overflow-hidden">
            <div class="flex items-center gap-3 mb-8">
                <div class="h-10 w-10 rounded-full bg-white/10 flex items-center justify-center text-xl shadow-inner">
                    👤
                </div>
                <div>
                    <div class="text-xs text-blue-200 font-semibold uppercase tracking-wider">Logged in as</div>
                    <div class="font-bold truncate" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</div>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 text-xs font-bold text-blue-200 hover:text-white mb-3 transition-colors hover:translate-x-1 opacity-80 hover:opacity-100">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Main Dashboard
            </a>

            <a href="{{ route('workspaces.show', $project->workspace_id) }}"
                class="flex items-center gap-2 text-sm text-blue-100 hover:text-white mb-6 transition-colors hover:translate-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Workspace
            </a>

            <div class="h-px bg-white/10 my-4"></div>

            <h3 class="text-xs font-bold text-cppts-accent uppercase tracking-widest mb-4">Workspace</h3>

            <nav class="space-y-1">
                <a href="{{ route('workspace.phases', $project) }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('workspace.phases') || request()->routeIs('workspace.activity') ? 'bg-white/15 text-white border-l-4 border-cppts-accent shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:pl-4' }}">
                    <span class="text-lg">🏗️</span> Project Phasing
                </a>

                @can('viewAny', [\App\Models\BudgetTransaction::class, $project])
                    <a href="{{ route('workspace.budget', $project) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('workspace.budget') ? 'bg-white/15 text-white border-l-4 border-cppts-accent shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:pl-4' }}">
                        <span class="text-lg">💰</span> Budget & Costs
                    </a>
                @endcan

                <a href="{{ route('workspace.documents', $project) }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('workspace.documents') ? 'bg-white/15 text-white border-l-4 border-cppts-accent shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:pl-4' }}">
                    <span class="text-lg">📄</span> Documents & Specs
                </a>



                <a href="{{ route('workspace.reports', $project) }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('workspace.reports') ? 'bg-white/15 text-white border-l-4 border-cppts-accent shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:pl-4' }}">
                    <span class="text-lg">📊</span> Reports & Analysis
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Action -->
        <div class="mt-auto p-4 whitespace-nowrap overflow-hidden">
            <div class="h-px bg-white/10 mb-4"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                    class="flex items-center gap-2 px-3 py-2 text-sm font-bold text-red-300 hover:text-red-100 hover:bg-red-500/10 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Logout
                </a>
            </form>
        </div>
    </aside>

    <!-- Main Content Container -->
    <div class="flex-grow flex flex-col md:h-screen print:h-auto md:overflow-hidden overflow-auto print:overflow-visible min-w-0">

        <!-- Top Navigation Bar (Glassmorphism) -->
        <header
            class="sticky top-0 flex-shrink-0 bg-cppts-blue/95 backdrop-blur-md border-b border-white/10 shadow-md print:hidden" style="z-index: 100;">
            <div class="px-4 sm:px-6 lg:px-8 py-3 flex flex-row justify-between items-center gap-4 min-h-[4.5rem] sm:min-h-[5rem]">



                <!-- Left Details -->
                <div class="flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
                    <button @click="sidebarOpen = !sidebarOpen; localStorage.setItem('sidebar-collapsed', !sidebarOpen)"
                        class="p-2 rounded-lg text-white hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-white/20 shrink-0">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="flex flex-col justify-center min-w-0">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <h1 class="text-base sm:text-lg lg:text-xl font-bold text-white tracking-tight truncate max-w-[120px] sm:max-w-none">
                                {{ $project->name }}
                            </h1>
                            @if($project->status === 'archived')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-white/20 text-white border border-white/30 uppercase tracking-widest backdrop-blur-md">
                                    Archived
                                </span>
                            @endif
                            <div
                                class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-bold text-white shadow-inner border border-white/5 whitespace-nowrap">
                                Progress: <span class="text-cppts-accent"
                                    id="project-progress-value">{{ $project->progress ?: 0 }}%</span>
                            </div>
                        </div>
                        <div class="text-[10px] sm:text-xs lg:text-sm font-medium text-blue-100/80 truncate">
                            {{ $header }}
                        </div>
                    </div>
                </div>


                <!-- Right Actions -->
                <div class="flex items-center gap-2 sm:gap-4 lg:gap-6 shrink-0" x-data="notificationHandler()">


                    <!-- Notification Bell -->
                    <div class="relative" :class="sidebarOpen ? 'hidden sm:block' : ''">
                        <button @click="toggleDropdown()" @click.away="open = false"
                            class="relative p-2 rounded-full text-blue-100 hover:text-white hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-white/20">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <template x-if="count > 0">
                                <span
                                    class="absolute top-0.5 right-0.5 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-500 rounded-full"
                                    x-text="count"></span>
                            </template>
                        </button>

                        <!-- Notification Dropdown -->
                        <div x-show="open" x-transition.opacity.duration.200ms x-cloak
                            class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden origin-top-right" style="z-index: 9999;">
                            <div
                                class="px-5 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                <h3 class="font-bold text-gray-800">Notifications</h3>
                                <button x-show="count > 0" @click="markAllAsRead" class="text-xs text-cppts-blue hover:text-blue-800 font-bold">Mark all as read</button>
                            </div>

                            <div class="max-h-96 overflow-y-auto w-full divide-y divide-gray-50">
                                <template x-for="note in notifications" :key="note.id">
                                    <div class="relative p-5 hover:bg-blue-50/30 transition-colors group cursor-pointer" :class="note.read_at === null ? 'bg-blue-50/50' : ''" @click="if(note.read_at === null) markAsRead(note.id)">
                                        <button @click.stop="deleteNotification(note.id)"
                                            class="absolute top-4 right-4 text-gray-300 hover:text-red-500 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>

                                        <div class="text-xs font-bold text-cppts-blue mb-1 uppercase tracking-wider"
                                            x-text="
                                            note.data.type === 'assignment' ? 'Task Assigned' : 
                                            note.data.type === 'project_assignment' ? 'Project Assigned' : 
                                            note.data.type === 'project_unassignment' ? 'Project Unassigned' : 
                                            note.data.type === 'invitation' ? 'Project Invitation' : 
                                            note.data.type === 'removal' ? 'Access Revoked' : 
                                            note.data.type === 'extension_requested' ? 'Timeline Extension Requested' :
                                            note.data.type === 'extension_approved' ? 'Extension Approved' :
                                            note.data.type === 'extension_rejected' ? 'Extension Rejected' :
                                            note.data.type === 'activity_edit_requested' ? 'Activity Edit Requested' :
                                            note.data.type === 'activity_edit_approved' ? 'Activity Edit Approved' :
                                            note.data.type === 'activity_edit_rejected' ? 'Activity Edit Rejected' :
                                            note.data.type === 'archive_request' ? 'Archive Request' :
                                            'Priority Alert'
                                        "></div>

                                        <div class="font-semibold text-gray-800 mb-1" x-text="note.data.project_name">
                                        </div>
                                        <div class="text-sm text-gray-600 leading-relaxed" x-text="note.data.message">
                                        </div>

                                        <!-- Action Buttons -->
                                        <template x-if="note.data.actions">
                                            <div class="mt-3 flex gap-2">
                                                <template x-if="note.data.responded === 'accepted'">
                                                    <span class="text-[10px] font-black text-green-600 bg-green-50 px-2 py-1 rounded uppercase tracking-wider">Accepted</span>
                                                </template>
                                                <template x-if="note.data.responded === 'denied'">
                                                    <span class="text-[10px] font-black text-red-600 bg-red-50 px-2 py-1 rounded uppercase tracking-wider">Declined</span>
                                                </template>
                                                <template x-if="!note.data.responded">
                                                    <div class="flex gap-2">
                                                        <a :href="note.data.actions.accept" class="px-3 py-1 bg-green-500 text-white text-[10px] font-black rounded hover:bg-green-600 transition-colors uppercase tracking-wider">Accept</a>
                                                        <a :href="note.data.actions.deny" class="px-3 py-1 bg-gray-200 text-gray-700 text-[10px] font-black rounded hover:bg-gray-300 transition-colors uppercase tracking-wider">Decline</a>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                        <div x-show="note.read_at === null" class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-cppts-blue rounded-r"></div>
                                    </div>
                                </template>
                                <template x-if="notifications.length === 0">
                                    <div class="p-8 text-center text-gray-400 text-sm font-medium">
                                        No new notifications
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Buttons Slot -->
                    @if(isset($buttons))
                        <div class="flex items-center gap-2" :class="sidebarOpen ? 'hidden sm:flex' : ''">
                            <!-- Desktop/Tablet View (Symbols only on smaller screens) -->
                            <div class="hidden sm:flex items-center gap-2">
                                {{ $buttons }}
                            </div>

                            <!-- Mobile Action Menu -->
                            <div class="sm:hidden relative" x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-cppts-accent rounded-lg hover:bg-orange-600 transition-colors shadow-md">
                                    <span>Actions</span>
                                    <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open" @click.away="open = false" x-transition.opacity.duration.200ms x-cloak
                                    class="absolute right-0 mt-3 w-44 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50 origin-top-right">
                                    <div class="p-1 space-y-0.5 responsive-action-menu">
                                        {{ $buttons }}
                                    </div>
                                </div>
                            </div>

                        </div>

                        <style>
                            /* Force buttons in the mobile menu to be full width and consistent */
                            .responsive-action-menu button {
                                width: 100% !important;
                                justify-content: flex-start !important;
                                border: none !important;
                                background: transparent !important;
                                color: #1e293b !important;
                                padding: 8px 12px !important;
                                border-radius: 8px !important;
                                font-size: 0.8rem !important;
                            }


                            .responsive-action-menu button:hover {
                                background: #f1f5f9 !important;
                            }

                            .responsive-action-menu button span {
                                display: inline !important;
                                /* Show text in menu */
                                margin-left: 6px;
                            }

                            .responsive-action-menu button svg {
                                color: #64748b !important;
                                width: 1.1rem !important;
                                height: 1.1rem !important;
                            }

                        </style>
                    @endif


                </div>

                <script>
                    function notificationHandler() {
                        return {
                            open: false,
                            notifications: [],
                            count: 0,
                            init() {
                                this.fetchNotifications();
                                setInterval(() => { if (!this.open) this.fetchNotifications(); }, 30000);
                                window.addEventListener('refresh-notifications', () => this.fetchNotifications());
                            },
                            async toggleDropdown() {
                                this.open = !this.open;
                            },
                            async fetchNotifications() {
                                try {
                                    const response = await fetch('{{ route('notifications.index') }}', {
                                        headers: { 'Accept': 'application/json' }
                                    });
                                    if (!response.ok) {
                                        if (response.status === 401 || response.status === 419) {
                                            // Session expired, stop polling
                                            return;
                                        }
                                        throw new Error('Network response was not ok');
                                    }
                                    const data = await response.json();
                                    this.notifications = Array.isArray(data) ? data : [];
                                    this.count = this.notifications.filter(n => n.read_at === null).length;
                                } catch (e) {
                                    console.error('Error fetching notes', e);
                                    // If it's a syntax error (likely HTML returned), just clear notifications or ignore
                                    if (e instanceof SyntaxError) {
                                        this.notifications = [];
                                    }
                                }
                            },
                            async markAsRead(id) {
                                try {
                                    await fetch(`/notifications/${id}/read`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }});
                                    this.fetchNotifications();
                                } catch (e) { console.error(e); }
                            },
                            async markAllAsRead() {
                                try {
                                    await fetch(`/notifications/read-all`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }});
                                    this.fetchNotifications();
                                } catch (e) { console.error(e); }
                            },
                            async deleteNotification(id) {
                                SysConfirm('Are you sure you want to delete this notification?', async () => {
                                    try {
                                        await fetch(`/notifications/${id}`, {
                                            method: 'DELETE',
                                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                        });
                                        this.fetchNotifications();
                                    } catch (e) { console.error('Error deleting note', e); }
                                }, 'Delete Notification', 'danger', 'Delete', true);
                            }
                        }
                    }
                </script>
            </div>
        </header>

        <!-- Dynamic Content Area -->
        <main class="flex-grow flex flex-col overflow-y-auto print:overflow-visible bg-gray-50/50 print:bg-white pb-28 md:pb-8">
            {{ $slot }}
        </main>
    </div>

    </div>

    <!-- Global Helpers -->
    <script>
        /**
         * Formats an input field's value with commas as thousands separators.
         * Usage: <input type="text" oninput="formatNumberInput(this)">
         */
        function formatNumberInput(input) {
            // Get current cursor position
            let cursorPostion = input.selectionStart;
            let originalLength = input.value.length;

            // Remove all non-numeric characters except for a single decimal point
            let val = input.value.replace(/[^\d.]/g, '');
            const parts = val.split('.');
            let integerPart = parts[0];
            let decimalPart = parts.length > 1 ? '.' + parts[1].substring(0, 2) : ''; // Limit to 2 decimals

            // Add commas to the integer part
            if (integerPart) {
                // Remove leading zeros unless it's just '0'
                integerPart = integerPart.replace(/^0+(?=\d)/, '');
                integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }

            // Set the new value
            input.value = integerPart + decimalPart;

            // Adjust cursor position
            let newLength = input.value.length;
            cursorPostion = cursorPostion + (newLength - originalLength);
            input.setSelectionRange(cursorPostion, cursorPostion);
        }

        /**
         * Cleans a formatted number string back to a raw float string for database submission.
         * Usage: let rawVal = cleanNumberInput(document.getElementById('myInput').value);
         */
        function cleanNumberInput(value) {
            if (!value) return '';
            // Remove all characters except digits and decimal point
            return value.toString().replace(/[^\d.]/g, '');
        }
    </script>
    <x-system-modal />

    <!-- Project Info Modal -->
    <div id="projectInfoModal" class="fixed inset-0 overflow-y-auto" style="display: none; z-index: 9999;">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeProjectInfoModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md mx-auto border border-gray-100">
                <div class="bg-cppts-blue px-6 py-4 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-white">Project Details</h2>
                    <button type="button" onclick="closeProjectInfoModal()" class="text-blue-100 hover:text-white transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="px-6 py-6 space-y-4">
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Project Name</label>
                        <p id="infoModalName" class="text-gray-900 font-bold text-lg"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Location</label>
                            <p id="infoModalLocation" class="text-gray-700 font-medium"></p>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Coordinates</label>
                            <p id="infoModalCoordinates" class="text-gray-700 font-medium font-mono text-xs"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Start Date</label>
                            <p id="infoModalStartDate" class="text-gray-700 font-medium"></p>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">End Date</label>
                            <p id="infoModalEndDate" class="text-gray-700 font-medium"></p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Phase Count</label>
                            <div class="flex items-center gap-2">
                                <span id="infoModalPhaseCount" class="text-2xl font-black text-cppts-blue"></span>
                                <span class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">Phases</span>
                            </div>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-2xl">
                            <svg class="w-8 h-8 text-cppts-blue opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-between items-center rounded-b-3xl">
                    @if($project->user_id === Auth::id() && $project->status !== 'archived')
                    <button type="button" onclick="archiveProjectFromModal()" class="px-5 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50 rounded-xl transition-all border border-red-100 flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        Archive Project
                    </button>
                    @endif
                    <button type="button" onclick="closeProjectInfoModal()" class="px-5 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 hover:bg-gray-100 transition-colors shadow-sm">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openProjectInfoModal(project, phaseCount) {
            document.getElementById('infoModalName').innerText = project.name;
            document.getElementById('infoModalLocation').innerText = project.location || 'N/A';
            document.getElementById('infoModalCoordinates').innerText = project.coordinates || 'N/A';
            document.getElementById('infoModalStartDate').innerText = project.start_date ? new Date(project.start_date).toLocaleDateString() : 'N/A';
            document.getElementById('infoModalEndDate').innerText = project.end_date ? new Date(project.end_date).toLocaleDateString() : 'N/A';
            document.getElementById('infoModalPhaseCount').innerText = phaseCount;

            document.getElementById('projectInfoModal').style.display = 'block';
        }

        function closeProjectInfoModal() {
            document.getElementById('projectInfoModal').style.display = 'none';
        }

        function archiveProjectFromModal() {
            SysConfirm('Are you sure you want to archive this project? It will be locked from further edits.', () => {
                fetch('{{ route('projects.archive-request', $project) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    SysAlert(data.message || 'Project archived successfully.', 'Success', 'success');
                    setTimeout(() => window.location.href = '{{ route('workspaces.show', $project->workspace_id) }}', 1500);
                });
            }, 'Archive Project', 'danger', 'Archive project', false);
        }
    </script>
</body>

</html>