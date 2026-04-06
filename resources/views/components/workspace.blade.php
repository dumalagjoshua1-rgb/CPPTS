@props(['header' => 'Task Board', 'buttons', 'project'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $header }} - CPPTS</title>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        /* Variables and Base Styles (CPPTS Theme) */
        :root {
            /* New Palette */
            --brand-blue: #0056A3;
            --brand-orange: #FF8200;
            --brand-white: #FFFFFF;
            --brand-dark: #222222;

            /* Functional Mappings */
            --primary-color: var(--brand-blue);
            --secondary-color: var(--brand-orange);
            --accent-color: var(--brand-orange);

            --bg-color: #F4F7F6;
            --card-bg: var(--brand-white);
            --sidebar-bg: var(--brand-dark);
            --header-bg: var(--brand-blue);

            --text-main: var(--brand-dark);
            --text-light: var(--brand-white);
            --text-muted: #666666;

            --task-bg: #F0F0F0;
            --success-color: #2ecc71;
            --warning-color: #f1c40f;
            --danger-color: #e74c3c;
            --progress-color: #9b59b6;

            --font-family: 'Arial', sans-serif;
            --sidebar-width: 220px;
            --modal-backdrop: rgba(0, 0, 0, 0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow: hidden;
        }

        /* Global Button Style */
        .btn {
            padding: 8px 15px;
            font-size: 0.9rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: opacity 0.3s;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-add {
            background-color: var(--success-color);
            color: white;
        }

        .btn-secondary {
            background-color: #e0e0e0;
            color: var(--text-main);
        }

        .btn-primary {
            background-color: var(--brand-orange);
            color: var(--brand-white);
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            background-color: var(--brand-white);
            color: var(--text-main);
            font-size: 1rem;
            margin-top: 5px;
        }

        select {
            appearance: none;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .top-bar {
            padding: 10px 30px;
            background-color: var(--header-bg);
            color: var(--brand-white);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            gap: 15px;
        }

        .menu-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .menu-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Sidebar Transition Logic */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--brand-blue);
            padding: 20px 15px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
            color: var(--brand-white);
            transition: all 0.3s ease;
            overflow-x: hidden;
            white-space: nowrap;
        }

        body.sidebar-collapsed .sidebar {
            width: 0;
            padding-left: 0;
            padding-right: 0;
            opacity: 0;
            pointer-events: none;
        }

        .sidebar h3 {
            color: var(--brand-orange);
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 10px;
        }

        .sidebar a {
            display: block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 6px;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .sidebar a:hover,
        .sidebar .active {
            background-color: rgba(255, 255, 255, 0.15);
            color: var(--brand-white);
            border-left: 4px solid var(--brand-orange);
            font-weight: 500;
        }

        .sidebar form {
            margin: 0;
        }

        /* Main Content Area */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .project-title {
            font-size: 1.5rem;
            color: var(--brand-white);
            font-weight: 600;
        }

        .view-controls {
            display: flex;
            gap: 10px;
        }

        /* Status Bar */
        .status-bar {
            display: flex;
            padding: 10px 30px;
            background-color: var(--brand-white);
            border-bottom: 1px solid #eee;
            gap: 10px;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .status-filter {
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.2s;
            border: 1px solid #eee;
            color: var(--text-muted);
        }

        .status-filter:hover {
            background-color: #f5f5f5;
            color: var(--text-main);
        }

        .status-filter.all {
            background-color: var(--brand-blue);
            color: var(--brand-white);
            border-color: var(--brand-blue);
        }

        /* Task Board Container */
        .task-board-container {
            flex-grow: 1;
            padding: 30px;
            overflow-x: auto;
            background-color: var(--bg-color);
        }

        .task-columns {
            display: flex;
            gap: 20px;
            min-width: 1000px;
        }

        .task-column {
            flex: 1;
            min-width: 300px;
            background-color: #E6E9ED;
            border-radius: 8px;
            padding: 15px;
            max-height: calc(100vh - 150px);
            overflow-y: auto;
        }

        .column-header {
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--text-main);
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }

        .column-header .count {
            background-color: #ccc;
            color: var(--text-main);
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .task-card {
            background-color: var(--brand-white);
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Task Priority & Status Colors */
        .status-tag {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: bold;
            margin-top: 10px;
            color: white;
        }

        .status-todo {
            background-color: #95a5a6;
        }

        .status-progress {
            background-color: var(--brand-blue);
        }

        .status-review {
            background-color: var(--warning-color);
            color: white;
        }

        .status-complete {
            background-color: var(--success-color);
        }

        .priority-high {
            color: #e74c3c;
            font-weight: bold;
        }

        .priority-low {
            color: #27ae60;
        }

        .priority-medium {
            color: #f39c12;
        }

        #column-todo .task-card {
            border-left-color: #95a5a6;
        }

        #column-progress .task-card {
            border-left-color: var(--brand-blue);
        }

        #column-review .task-card {
            border-left-color: var(--warning-color);
        }

        #column-complete .task-card {
            border-left-color: var(--success-color);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: var(--modal-backdrop);
        }

        .modal-content {
            background-color: var(--brand-white);
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            color: var(--text-main);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: var(--brand-blue);
            margin: 0;
            font-size: 1.4rem;
        }

        .close-btn {
            background: none;
            border: none;
            color: #999;
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: var(--danger-color);
        }

        .modal-details p {
            margin-bottom: 12px;
            font-size: 1rem;
            line-height: 1.5;
        }

        .modal-details strong {
            display: inline-block;
            width: 120px;
            color: #555;
            font-weight: 600;
        }

        .modal-actions {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        /* Notification Dropdown Styles */
        .note-dropdown {
            position: absolute;
            top: 45px;
            right: 0;
            width: 300px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            color: #333;
            max-height: 400px;
            overflow-y: auto;
        }

        .note-item {
            padding: 12px 15px;
            padding-right: 35px;
            border-bottom: 1px solid #eee;
            position: relative;
            transition: background 0.2s;
            white-space: normal;
        }

        .note-item:hover {
            background: #f9f9f9;
        }

        .note-close {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #ccc;
            cursor: pointer;
            font-size: 1.2rem;
            line-height: 1;
            transition: color 0.2s;
        }

        .note-close:hover {
            color: var(--danger-color);
        }

        .note-badge {
            position: absolute;
            top: 0;
            right: 5px;
            background: #e74c3c;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            font-weight: bold;
        }

        /* Anomaly Pulse Animation */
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

<body>

    <div class="sidebar">
        <div style="margin-bottom: 8px;">👤 Hello, {{ Auth::user()->name }}</div>
        <a href="{{ route('dashboard') }}" title="Go to all projects">← Back</a>
        <hr style="border-color: var(--primary-color); margin: 15px 0;">
        <a href="{{ route('workspace.activity', $project) }}"
            class="{{ request()->routeIs('workspace.activity') ? 'active' : '' }}">📝 Activity Board</a>

        @can('viewAny', [\App\Models\BudgetTransaction::class, $project])
            <a href="{{ route('workspace.budget', $project) }}"
                class="{{ request()->routeIs('workspace.budget') ? 'active' : '' }}">💰 Budget & Costs</a>
        @endcan

        <a href="{{ route('workspace.documents', $project) }}"
            class="{{ request()->routeIs('workspace.documents') ? 'active' : '' }}">📄 Documents & Specs</a>

        @can('viewAny', [\App\Models\TeamMember::class, $project])
            <a href="{{ route('workspace.teams', $project) }}"
                class="{{ request()->routeIs('workspace.teams') ? 'active' : '' }}">👥 Team & Access</a>
        @endcan

        <a href="{{ route('workspace.reports', $project) }}"
            class="{{ request()->routeIs('workspace.reports') ? 'active' : '' }}">📊 Reports & Analysis</a>

        <hr style="border-color: var(--primary-color); margin: 15px 0;">
        <div style="padding: 10px 5px; font-size: 0.85rem; opacity: 0.8;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                    style="color: var(--danger-color); font-size: 0.9rem;">
                    🚪 Logout
                </a>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div style="display: flex; align-items: center; gap: 15px;">
                <button class="menu-toggle" onclick="toggleSidebar()" title="Toggle Sidebar">☰</button>
                <div style="display: flex; flex-direction: column; justify-content: center;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <h1 class="project-title" style="margin: 0; font-size: 1.25rem; line-height: 1.2;">
                            {{ $project->name }}
                        </h1>
                        <span id="project-progress-container"
                            style="font-size: 0.75rem; background: rgba(255,255,255,0.15); padding: 2px 10px; border-radius: 20px; vertical-align: middle; font-weight: normal; color: white;">
                            Project Progress: <strong
                                id="project-progress-value">{{ $project->progress ?: 0 }}%</strong>
                        </span>
                    </div>
                    <div style="font-size: 0.85rem; opacity: 0.7; color: white;">
                        {{ $header }}
                    </div>
                </div>
            </div>
            <div class="view-controls" style="display: flex; align-items: center; gap: 15px;"
                x-data="notificationHandler()">
                <div style="position: relative;">
                    <button @click="open = !open"
                        style="background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center; padding: 5px; border-radius: 50%; transition: background 0.3s;"
                        onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'"
                        onmouseout="this.style.backgroundColor='transparent'">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <template x-if="count > 0">
                            <span class="note-badge" x-text="count"></span>
                        </template>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" @click.away="open = false" class="note-dropdown" style="display: none;">
                        <div
                            style="padding: 10px 15px; border-bottom: 1px solid #eee; font-weight: bold; font-size: 0.85rem; color: #333;">
                            Notifications</div>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <template x-for="note in notifications" :key="note.id">
                                <div class="note-item">
                                    <span class="note-close" @click="markAsRead(note.id)"
                                        title="Remove notification">&times;</span>
                                    <div style="font-size: 0.75rem; color: var(--brand-blue); font-weight: bold;"
                                        x-text="
                                        note.data.type === 'assignment' ? 'Task Assigned' : 
                                        note.data.type === 'invitation' ? 'Project Invitation' : 
                                        note.data.type === 'removal' ? 'Project Access Revoked' : 
                                        'Priority Alert'
                                    "></div>
                                    <div style="font-size: 0.8rem; font-weight: 600; margin: 2px 0; color: #333;"
                                        x-text="note.data.project_name"></div>
                                    <div style="font-size: 0.75rem; color: #666;" x-text="note.data.message"></div>

                                    <template x-if="note.data.type === 'invitation'">
                                        <div style="margin-top: 10px;"
                                            x-data="{ localAccepted: note.data.accepted || false }">
                                            <template x-if="localAccepted">
                                                <div
                                                    style="color: var(--success-color); font-weight: bold; font-size: 0.8rem; display: flex; align-items: center; gap: 5px;">
                                                    <svg style="width: 14px; height: 14px;" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Accepted & Joined
                                                </div>
                                            </template>
                                            <template x-if="!localAccepted">
                                                <a :href="note.data.actions.accept"
                                                    @click="localAccepted = true; $event.target.innerText = 'Joining...';"
                                                    class="btn btn-primary"
                                                    style="padding: 6px 15px; font-size: 0.8rem; text-decoration: none; display: inline-block; background-color: var(--brand-orange); color: white;">
                                                    Accept Invitation
                                                </a>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="notifications.length === 0">
                                <div
                                    style="padding: 20px; text-align: center; color: #999; font-style: italic; font-size: 0.8rem;">
                                    No new notifications</div>
                            </template>
                        </div>
                    </div>
                </div>

                {{ $buttons ?? '' }}

                <script>
                    function notificationHandler() {
                        return {
                            open: false,
                            notifications: [],
                            count: 0,
                            init() {
                                this.fetchNotifications();
                                setInterval(() => this.fetchNotifications(), 30000);
                            },
                            async fetchNotifications() {
                                try {
                                    const response = await fetch('{{ route('notifications.index') }}');
                                    this.notifications = await response.json();
                                    this.count = this.notifications.length;
                                } catch (e) { console.error('Error fetching notes', e); }
                            },
                            async markAsRead(id) {
                                try {
                                    await fetch(`/notifications/${id}/read`, {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                    });
                                    this.fetchNotifications();
                                } catch (e) { console.error('Error marking as read', e); }
                            }
                        }
                    }
                </script>
            </div>
        </div>

        {{ $slot }}
    </div>

    <script>
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-collapsed');

            // Optional: Save preference to localStorage
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', isCollapsed);
        }

        // Apply saved preference on load
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed');
            }
        });
    </script>

</body>

</html>