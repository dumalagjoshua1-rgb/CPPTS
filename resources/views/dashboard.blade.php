<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CPPTS</title>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        /* Variables and Base Styles */
        :root {
            --brand-blue: #0056A3;
            --brand-orange: #FF8200;
            --brand-white: #FFFFFF;
            --brand-dark: #222222;

            --primary-color: var(--brand-blue);
            --secondary-color: var(--brand-white);
            --accent-color: var(--brand-orange);
            --text-color: var(--brand-dark);
            --bg-color: #F4F7F6;
            
            --success-color: #2ecc71;
            --warning-color: #f1c40f;
            --danger-color: #e74c3c;
            --progress-color: #9b59b6;
            --font-family: 'Arial', sans-serif;
            --sidebar-width: 200px;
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
        .note-item:hover { background: #f9f9f9; }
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
        .note-close:hover { color: var(--danger-color); }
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
        }

        /* Top Navigation Bar */
        .top-nav {
            background-color: var(--primary-color);
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-nav h1 {
            font-size: 1.5rem;
            color: var(--brand-white);
            font-weight: 600;
        }

        .top-nav .user-info {
            color: rgba(255,255,255,0.9);
            font-size: 0.95rem;
        }

        .top-nav a {
            color: var(--brand-white);
            text-decoration: none;
            transition: opacity 0.3s;
            font-weight: 500;
        }

        .top-nav a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        /* Main Content Container */
        .dashboard-container {
            padding: 40px 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .greeting {
            font-size: 1.5rem;
            margin-bottom: 30px;
            color: var(--text-color);
        }

        .greeting strong {
            color: var(--brand-blue);
        }

        /* Project Grid */
        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        /* Project Card Styling */
        .project-card {
            background-color: var(--brand-white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
            border-left: 5px solid var(--brand-blue);
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        /* Create New Card - Dashed Border */
        .create-new-card {
            background-color: rgba(0, 86, 163, 0.05); /* very light blue */
            border: 2px dashed var(--brand-blue);
            border-left: 2px dashed var(--brand-blue);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 250px;
        }

        .create-new-card .create-icon {
            font-size: 3rem;
            color: var(--brand-blue);
            margin-bottom: 15px;
        }

        .create-new-card h3 {
            font-size: 1.3rem;
            color: var(--brand-blue);
            margin-bottom: 5px;
        }

        .create-new-card p {
            font-size: 0.9rem;
            color: #666;
        }

        .project-card h3 {
            font-size: 1.4rem;
            color: var(--brand-blue);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .project-meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }

        .progress-section {
            margin-top: 20px;
        }

        .progress-section label {
            display: block;
            font-size: 0.85rem;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        .progress-bar-container {
            background-color: #eee;
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
            margin-bottom: 5px;
        }

        .progress-bar {
            height: 100%;
            background-color: var(--brand-orange);
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .progress-text {
            font-size: 0.85rem;
            color: #666;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(2px);
        }

        .modal-content {
            background-color: var(--brand-white);
            margin: 5% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .modal-header h2 {
            color: var(--brand-blue);
            font-size: 1.6rem;
        }

        .close-btn {
            font-size: 2rem;
            color: #999;
            cursor: pointer;
            background: none;
            border: none;
        }

        .close-btn:hover {
            color: var(--danger-color);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 6px;
            color: #333;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--brand-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 163, 0.1);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-primary {
            background-color: var(--brand-blue);
            color: var(--brand-white);
        }

        .btn-secondary {
            background-color: #eee;
            color: #555;
            margin-left: 10px;
        }
    </style>
</head>
<body>

    <div class="top-nav">
        <h1>CPPTS - Project Dashboard</h1>
        <div class="user-info" style="display: flex; align-items: center;" x-data="notificationHandler()">
            <span style="margin-right: 15px;">Welcome, {{ Auth::user()->name }}</span>
            <div style="position: relative;">
                <button @click="open = !open" style="background: none; border: none; color: white; margin-right: 15px; cursor: pointer; display: flex; align-items: center; padding: 5px; border-radius: 50%; transition: background 0.3s;" onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'" onmouseout="this.style.backgroundColor='transparent'">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <template x-if="count > 0">
                        <span class="note-badge" x-text="count"></span>
                    </template>
                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false" class="note-dropdown" style="display: none;">
                    <div style="padding: 10px 15px; border-bottom: 1px solid #eee; font-weight: bold; font-size: 0.9rem;">Notifications</div>
                    <div style="max-height: 300px; overflow-y: auto;">
                        <template x-for="note in notifications" :key="note.id">
                            <div class="note-item">
                                <span class="note-close" @click="markAsRead(note.id)" title="Remove notification">&times;</span>
                                <div style="font-size: 0.75rem; color: var(--brand-blue); font-weight: bold;" x-text="
                                    note.data.type === 'assignment' ? 'Task Assigned' : 
                                    note.data.type === 'invitation' ? 'Project Invitation' : 
                                    note.data.type === 'removal' ? 'Project Access Revoked' : 
                                    'Priority Alert'
                                "></div>
                                <div style="font-size: 0.85rem; font-weight: 600; margin: 3px 0;" x-text="note.data.project_name"></div>
                                <div style="font-size: 0.8rem; color: #666;" x-text="note.data.message"></div>

                                <template x-if="note.data.type === 'invitation'">
                                    <div style="margin-top: 10px;" x-data="{ localAccepted: note.data.accepted || false }">
                                        <template x-if="localAccepted">
                                            <div style="color: var(--success-color); font-weight: bold; font-size: 0.8rem; display: flex; align-items: center; gap: 5px;">
                                                <svg style="width: 14px; height: 14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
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
                            <div style="padding: 20px; text-align: center; color: #999; font-style: italic; font-size: 0.85rem;">No new notifications</div>
                        </template>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('profile.edit') }}" style="margin-right: 15px;">⚙️ Profile</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">🚪 Logout</a>
            </form>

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

    <div class="dashboard-container">

        <p class="greeting">
            <strong>Welcome back!</strong> Here are your active projects:
        </p>

        @if(session('success'))
            <div style="background-color: rgba(46, 204, 113, 0.2); border-left: 4px solid var(--success-color); padding: 15px; margin-bottom: 25px; border-radius: 4px; color: var(--success-color);">
                {{ session('success') }}
            </div>
        @endif

        <div class="project-grid">

            <!-- Create New Project Card -->
            <div class="project-card create-new-card" onclick="openCreateModal()">
                <div class="create-icon">+</div>
                <h3>Create New Workspace</h3>
                <p>Start tracking a new construction project</p>
            </div>

            @forelse($projects as $project)
                <div class="project-card" onclick="window.location.href='{{ route('workspace.activity', $project) }}'">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <h3>{{ $project->name }}</h3>
                        @if($project->user_id !== Auth::id())
                            <span style="background: var(--brand-orange); color: white; font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; font-weight: bold; text-transform: uppercase;">Member</span>
                        @endif
                    </div>
                    <p class="project-meta">📍 {{ $project->location ?? 'No Location' }} | 📅 Started {{ $project->start_date ? $project->start_date->format('Y-m-d') : 'N/A' }}</p>
                    <p class="project-meta">📅 Due {{ $project->end_date ? $project->end_date->format('Y-m-d') : 'N/A' }} | Progress: {{ $project->progress }}%</p>

                    <div class="progress-section">
                        <label>Overall Project Progress</label>
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: {{ $project->progress }}%;"></div>
                        </div>
                        <p class="progress-text">{{ $project->progress }}% Complete</p>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; padding: 40px; text-align: center; opacity: 0.7;">
                    <p>No projects found. Create your first workspace to get started!</p>
                </div>
            @endforelse

        </div>

    </div>

    <!-- Create Workspace Modal -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create New Workspace</h2>
                <button class="close-btn" onclick="closeCreateModal()">&times;</button>
            </div>

            <form id="createWorkspaceForm" method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="form-group">
                    <label for="projectName">Project Name *</label>
                    <input type="text" id="projectName" name="name" required placeholder="e.g., City Hall Renovation">
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" placeholder="e.g., Tandag City">
                </div>

                <div class="form-group">
                    <label for="budget">Total Budget (₱)</label>
                    <input type="number" id="budget" name="budget" placeholder="e.g., 5000000">
                </div>

                <div class="form-group">
                    <label for="startDate">Start Date</label>
                    <input type="date" id="startDate" name="start_date">
                </div>

                <div class="form-group">
                    <label for="endDate">Target End Date</label>
                    <input type="date" id="endDate" name="end_date">
                </div>

                <div class="form-group">
                    <label for="description">Project Description</label>
                    <textarea id="description" name="description" rows="3" placeholder="Brief overview of the construction project..."></textarea>
                </div>

                <input type="hidden" name="status" value="active">

                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary">Create Workspace</button>
                    <button type="button" class="btn btn-secondary" onclick="closeCreateModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('createModal').style.display = 'block';
        }

        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('createModal');
            if (event.target === modal) {
                closeCreateModal();
            }
        }

        // AJAX Form Submission
        document.getElementById('createWorkspaceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.innerText = 'Creating...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json().then(data => ({status: response.status, body: data})))
            .then(result => {
                if (result.status === 201) {
                    // Success
                    alert('Project created successfully!');
                    // Redirect to the new workspace
                    window.location.href = `/projects/${result.body.id}/activity`; 
                } else {
                    // Error
                    console.error('Error:', result.body);
                    let msg = 'Failed to create project.';
                    if (result.body.errors) {
                        msg += '\n' + Object.values(result.body.errors).flat().join('\n');
                    } else if (result.body.message) {
                        msg += '\n' + result.body.message;
                    }
                    alert(msg);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An unexpected error occurred.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Create Workspace';
            });
        });
    </script>

</body>
</html>
