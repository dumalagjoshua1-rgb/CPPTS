<nav x-data="{ open: false }" style="background-color: #0056A3; border-bottom: 1px solid rgba(255,255,255,0.1);">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-12 w-auto fill-current text-white" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        style="color: white !important;">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 relative z-50">
                <!-- Notification Bell -->
                <div class="relative mr-4" x-data="notificationHandler()">
                    <x-dropdown align="right" width="64">
                        <x-slot name="trigger">
                            <button @click="markAllAsRead()"
                                class="relative text-white hover:text-gray-200 focus:outline-none transition duration-150 ease-in-out p-1 rounded-full hover:bg-blue-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <template x-if="count > 0">
                                    <span
                                        class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full"
                                        x-text="count"></span>
                                </template>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-gray-400 border-b border-gray-100">
                                {{ __('Notifications') }}
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                <template x-for="note in notifications" :key="note.id">
                                    <div
                                        class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 transition relative">
                                        <button @click="deleteNotification(note.id)"
                                            class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg"
                                            title="Remove">&times;</button>

                                        <p class="text-xs font-bold text-blue-600" x-text="
                                            note.data.type === 'assignment' ? 'Task Assigned' : 
                                            note.data.type === 'invitation' ? 'Project Invitation' : 
                                            note.data.type === 'removal' ? 'Project Access Revoked' : 
                                            note.data.type === 'archive_request' ? 'Archive Request' : 
                                            'Priority Alert'
                                        "></p>
                                        <p class="text-sm text-gray-700 font-semibold" x-text="note.data.project_name">
                                        </p>
                                        <p class="text-xs text-gray-500" x-text="note.data.message"></p>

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
                                                        <a :href="note.data.actions.accept" class="px-3 py-1 bg-green-500 text-white text-[10px] font-black rounded hover:bg-green-600 transition-colors uppercase tracking-wider no-underline">Accept</a>
                                                        <a :href="note.data.actions.deny" class="px-3 py-1 bg-gray-200 text-gray-700 text-[10px] font-black rounded hover:bg-gray-300 transition-colors uppercase tracking-wider no-underline">Decline</a>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>

                                        <span class="text-[10px] text-gray-400 mt-2 block font-medium" x-text="new Date(note.created_at).toLocaleString()"></span>
                                    </div>
                                </template>
                                <template x-if="notifications.length === 0">
                                    <div class="px-4 py-4 text-center text-gray-500 italic text-sm">
                                        No new notifications
                                    </div>
                                </template>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>

                <script>
                    function notificationHandler() {
                        return {
                            notifications: [],
                            count: 0,
                            init() {
                                this.fetchNotifications();
                                setInterval(() => this.fetchNotifications(), 30000);
                                window.addEventListener('refresh-notifications', () => this.fetchNotifications());
                            },
                            async fetchNotifications() {
                                    try {
                                        const response = await fetch('{{ route('notifications.index') }}');
                                        this.notifications = await response.json();
                                        this.count = this.notifications.filter(n => n.read_at === null).length;
                                    } catch (e) { console.error('Error fetching notes', e); }
                                },
                                async markAllAsRead() {
                                    try {
                                        await fetch(`/notifications/read-all`, { 
                                            method: 'POST', 
                                            headers: { 
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json'
                                            }
                                        });
                                        this.fetchNotifications();
                                    } catch (e) { console.error(e); }
                                },
                                async deleteNotification(id) {
                                    if(confirm('Are you sure you want to delete this notification?')) {
                                        try {
                                            await fetch(`/notifications/${id}`, {
                                                method: 'DELETE',
                                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                            });
                                            this.fetchNotifications();
                                        } catch (e) { console.error('Error deleting note', e); }
                                    }
                                }
                            }
                        }
                    }
                </script>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-transparent hover:text-gray-200 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-gray-200 hover:bg-blue-800 focus:outline-none focus:bg-blue-800 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" style="background-color: #004481;">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                style="color: white !important;">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-blue-800">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-200">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" style="color: white !important;">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link href="#" style="color: white !important;">
                    {{ __('Notifications') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')" style="color: white !important;" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>