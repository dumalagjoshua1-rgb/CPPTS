<x-workspace :project="$project" header="Phase Activity Board">

    @php
        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', auth()->id())->first() : null;
        $isOwner = $project->workspace && auth()->id() === $project->workspace->user_id;
        $userRole = $membership ? $membership->role : ($isOwner ? 'Engineer' : ''); 
        
        $hasManageActivities = $membership && is_array($membership->permissions) && in_array('manage_activities', $membership->permissions);
        
        // Admins and Clients are View-Only for activities
        $canUpdateDetails = $isOwner || $hasManageActivities;
        $canUpdateProgress = $isOwner || $hasManageActivities || in_array($userRole, ['Contractor']);
        $canApprove = in_array($userRole, ['Engineer']) || $isOwner;
    @endphp

    <script>
        window.currentProjectIsHistorical = {{ $project->is_historical ? 'true' : 'false' }};
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <style>
        /* Kanban Board Local CSS mapped to Tailwind aesthetics */
        .status-filter {
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
            margin-right: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-filter:hover {
            background: #f1f5f9;
            color: #334155;
            border-color: #cbd5e1;
        }

        .status-filter.all {
            background: #0056A3;
            color: white;
            border-color: transparent;
            shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .task-board-container {
            overflow-x: auto;
            padding-top: 0;
            padding-bottom: 24px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }


        .task-board-container::-webkit-scrollbar {
            display: none;
        }

        .task-columns {
            display: flex;
            gap: 24px;
            min-width: 1200px;
            padding: 4px;
            align-items: stretch;
        }


        .task-column {
            flex: 1;
            min-width: 280px;
            height: auto;
            min-height: 500px;
            padding: 16px;
            background: #f8fafc;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }


        .column-header {
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-transform: uppercase;
            position: sticky;
            top: -1px;
            z-index: 30;
            background: #f8fafc;
            padding-top: 12px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
            margin-top: -16px;
            margin-left: -16px;
            margin-right: -16px;
            padding-left: 16px;
            padding-right: 16px;
            border-radius: 16px 16px 0 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
        }



        .column-header .count {
            background: #e2e8f0;
            color: #475569;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
        }

        .task-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: #e2e8f0;
        }

        /* Generic Buttons used in vanilla JS Modals */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 700;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            font-family: 'Inter', sans-serif;
        }

        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 86, 163, 0.3);
        }

        .btn-primary {
            background-color: #0056A3;
            color: white;
        }

        .btn-primary:hover {
            background-color: #004481;
        }

        .btn-secondary {
            background-color: white;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-secondary:hover {
            background-color: #f8fafc;
        }

        .btn-add {
            background-color: #FF8200;
            color: white;
            shadow-sm;
        }

        .btn-add:hover {
            background-color: #e67600;
        }

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #059669;
        }

        /* Legacy Vanilla JS Modals */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background-color: #ffffff;
            margin: 5% auto;
            padding: 24px;
            width: 90%;
            max-width: 550px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid #f1f5f9;
            position: relative;
            animation: modalIn 0.3s ease-out;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .close-btn {
            color: #94a3b8;
            position: absolute;
            right: 24px;
            top: 24px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
            line-height: 1;
            transition: color 0.2s;
        }

        .close-btn:hover {
            color: #334155;
        }

        .modal-header h3 {
            color: #111827 !important;
            font-weight: 800;
            font-size: 1.25rem;
            font-family: 'Inter', sans-serif;
        }

        .modal-content input:not([type="file"]),
        .modal-content select,
        .modal-content textarea {
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.75rem !important;
            padding: 0.6rem 0.8rem !important;
            font-size: 0.875rem !important;
            background: #fff !important;
            color: #1e293b !important;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) inset;
            width: 100%;
            box-sizing: border-box;
        }

        .modal-content input:focus,
        .modal-content select:focus,
        .modal-content textarea:focus {
            border-color: #0056A3 !important;
            box-shadow: 0 0 0 3px rgba(0, 86, 163, 0.15) !important;
            outline: none;
        }

        .modal-content label {
            color: #475569 !important;
            font-weight: 700 !important;
            font-size: 0.8rem;
            margin-bottom: 0.35rem;
            display: block;
            font-family: 'Inter', sans-serif;
        }

        /* Legacy detail tags */
        .status-tag {
            font-size: 0.7rem;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 6px;
            display: inline-block;
            white-space: nowrap;
            text-transform: uppercase;
        }

        .status-todo {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .status-progress {
            background: #e0f2fe;
            color: #0284c7;
            border: 1px solid #bae6fd;
        }

        .status-review {
            background: #fef08a;
            color: #854d0e;
            border: 1px solid #fde047;
        }

        .status-complete {
            background: #dcfce3;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
    </style>

    <x-slot name="buttons">
        <button
            class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 focus:outline-none shadow-sm transition-colors"
            onclick="window.open('{{ route('workspace.activity.report', $project) }}', '_blank')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                </path>
            </svg>
            <span class="hidden md:inline">Print Report</span>

        </button>
        <button
            class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-white bg-cppts-orange border border-transparent rounded-lg hover:bg-orange-600 focus:outline-none shadow-sm transition-colors"
            onclick="window.open('{{ route('workspace.activity.cpm', $project) }}', '_blank')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
            </svg>
            <span class="hidden md:inline">Print CPM</span>

        </button>
        @if(!$phase->is_locked)
            @can('create', [\App\Models\Task::class, $project])
                <button
                    class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-white bg-cppts-blue rounded-lg hover:bg-blue-800 focus:outline-none shadow-sm transition-colors"
                    onclick="openAddTaskModal()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="hidden md:inline">Add Activity</span>

                </button>
            @endcan
        @endif
        @can('update', [$phase, $project])
            <button
                class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-white {{ $phase->is_locked ? 'bg-green-600 hover:bg-green-700' : 'bg-red-500 hover:bg-red-600' }} rounded-lg focus:outline-none shadow-sm transition-colors"
                onclick="{{ $phase->is_locked ? 'togglePhaseLock()' : 'openLockPhaseModal()' }}">
                @if($phase->is_locked)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="hidden md:inline">Unlock Phase</span>

                @else
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    <span class="hidden md:inline">Lock Phase</span>

                @endif
            </button>
        @endcan
    </x-slot>


    <div
        class="bg-white p-4 sm:p-5 rounded-2xl mb-0 shadow-sm border border-gray-100 border-l-4 border-l-cppts-blue relative group w-full">





        <div
            class="absolute -right-10 -top-10 w-32 h-32 bg-cppts-blue/5 rounded-full blur-2xl group-hover:bg-cppts-blue/10 transition-colors pointer-events-none">
        </div>
        <div class="mb-3 relative z-20 w-full flex flex-wrap justify-between items-center gap-y-2">

            <div class="flex items-center gap-4">
                <a href="{{ route('workspace.phases', $project) }}"
                    class="inline-flex items-center gap-1.5 text-sm font-bold text-cppts-blue hover:text-blue-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    All Phases
                </a>

                @php
                    $latestApprovedExtension = $phase->timelineExtensions()
                        ->where('status', 'approved')
                        ->latest()
                        ->first();
                @endphp

                @if($latestApprovedExtension)
                    <div class="flex items-center gap-2 px-3 py-1 bg-red-50 border border-red-100 rounded-full animate-pulse shadow-sm">
                        <span class="flex h-2 w-2 rounded-full bg-red-500"></span>
                        <span class="text-[10px] font-black text-red-600 uppercase tracking-wider">Phase Suspended</span>
                        <span class="text-[10px] font-bold text-red-500/80">
                            ({{ $latestApprovedExtension->suspension_date instanceof \Carbon\Carbon ? $latestApprovedExtension->suspension_date->format('M d, Y') : \Carbon\Carbon::parse($latestApprovedExtension->suspension_date)->format('M d, Y') }} - {{ $latestApprovedExtension->resumption_date instanceof \Carbon\Carbon ? $latestApprovedExtension->resumption_date->format('M d, Y') : \Carbon\Carbon::parse($latestApprovedExtension->resumption_date)->format('M d, Y') }})
                        </span>
                    </div>
                @endif
            </div>

            <div class="hidden md:flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Active Filters:</span>
                <span class="status-filter all" id="filter-all">All Activity (0)</span>
                <span class="status-filter" id="filter-overdue">Overdue (0)</span>
                <span class="status-filter" id="filter-assigned">Assigned to Me (0)</span>
            </div>

            <!-- Mobile Filter Dropdown -->
            <div class="md:hidden relative" x-data="{ open: false, activeFilter: 'All Activity' }">
                <button @click="open = !open"
                    class="flex items-center gap-2 px-3 py-2 text-xs font-bold text-gray-700 bg-gray-50 border border-gray-200 rounded-xl hover:bg-gray-100 transition-colors shadow-sm focus:outline-none">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                        </path>
                    </svg>
                    <span x-text="activeFilter">All Activity</span>
                    <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="open" @click.away="open = false" x-transition.opacity.duration.200ms x-cloak
                    class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50 origin-top-right">

                    <div class="p-1 space-y-0.5 mobile-filter-menu">
                        <button
                            @click="document.getElementById('filter-all').click(); activeFilter = 'All Activity'; open = false"
                            class="flex items-center justify-between w-full px-4 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                            <span>All Activity</span>
                            <span class="all-count opacity-60">0</span>
                        </button>
                        <button
                            @click="document.getElementById('filter-overdue').click(); activeFilter = 'Overdue'; open = false"
                            class="flex items-center justify-between w-full px-4 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                            <span>Overdue</span>
                            <span class="overdue-count opacity-60 text-red-500">0</span>
                        </button>
                        <button
                            @click="document.getElementById('filter-assigned').click(); activeFilter = 'Assigned to Me'; open = false"
                            class="flex items-center justify-between w-full px-4 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                            <span>Assigned to Me</span>
                            <span class="assigned-count opacity-60 text-blue-500">0</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>


        <div class="flex flex-col md:flex-row justify-between items-center gap-4 relative z-10 w-full">

            <div class="flex-1 w-full md:min-w-0">
                <div class="flex items-center gap-2 mb-1.5">
                    <label
                        class="block text-[10px] sm:text-[11px] font-extrabold text-gray-500 uppercase tracking-widest mb-0">Phase
                        Name</label>
                    @if($phase->is_locked)
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                    @endif
                </div>
                <h2 class="text-xl md:text-2xl lg:text-3xl font-black text-gray-900 py-1">{{ $phase->name }}</h2>
            </div>

            <div class="flex flex-col md:flex-row gap-4 lg:gap-6 shrink-0 w-full md:w-auto items-end md:justify-end">
                <div class="w-full sm:w-auto">
                    <label
                        class="block text-[10px] sm:text-[11px] font-extrabold text-gray-500 uppercase tracking-widest mb-1.5">Start
                        Date</label>
                    <div
                        class="px-3 py-2 md:px-4 md:py-2.5 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 bg-gray-50 shadow-sm w-full sm:w-[160px] md:w-[180px]">
                        {{ $phase->start_date ? \Carbon\Carbon::parse($phase->start_date)->format('M d, Y') : 'TBD' }}
                    </div>
                </div>
                <div class="w-full sm:w-auto">
                    <label
                        class="block text-[10px] sm:text-[11px] font-extrabold text-gray-500 uppercase tracking-widest mb-1.5">Due
                        Date</label>
                    <div
                        class="px-3 py-2 md:px-4 md:py-2.5 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 bg-gray-50 shadow-sm w-full sm:w-[160px] md:w-[180px]">
                        {{ $phase->end_date ? \Carbon\Carbon::parse($phase->end_date)->format('M d, Y') : 'TBD' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="task-board-container w-full">
        <div class="task-columns">
            <div class="task-column" id="column-todo">
                <div class="column-header text-gray-500">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        To Do
                    </span>
                    <span class="count shadow-sm border border-gray-200">0</span>
                </div>
            </div>

            <div class="task-column" id="column-progress">
                <div class="column-header text-cppts-blue">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                            </path>
                        </svg>
                        In Progress
                    </span>
                    <span class="count bg-blue-100 text-cppts-blue shadow-sm border border-blue-200">0</span>
                </div>
            </div>

            <div class="task-column" id="column-review">
                <div class="column-header text-cppts-orange">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                        Ready for Review
                    </span>
                    <span class="count bg-orange-100 text-orange-700 shadow-sm border border-orange-200">0</span>
                </div>
            </div>

            <div class="task-column" id="column-complete">
                <div class="column-header text-green-600">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Complete
                    </span>
                    <span class="count bg-green-100 text-green-700 shadow-sm border border-green-200">0</span>
                </div>
            </div>
        </div>
    </div>


    <!-- Add Task Modal -->
    <div id="addTaskModal" class="modal">
        <div class="modal-content" style="max-width: 550px; background-color: #ffffff; color: var(--brand-dark);">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 15px;">
                <h3 style="margin: 0; color: var(--brand-blue);">Add Activity</h3>
                <button class="close-btn" onclick="closeAddTaskModal()" style="color: #666;">&times;</button>
            </div>

            <form onsubmit="handleNewTask(event)" style="margin-top: 20px;">
                <input type="hidden" id="newTaskPhase" value="{{ $phase->id }}">

                <div style="display: flex; gap: 15px; margin-bottom: 15px; align-items: flex-end;">
                    <div style="flex: 1;">
                        <label>Item No.:</label>
                        <div id="newTaskItemNoDisplay"
                            style="padding: 10px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 4px; min-height: 40px; color: var(--brand-dark); font-weight: 600;">
                            Select from DPWH...</div>
                        <input type="hidden" id="newTaskItemNo">
                    </div>
                    <div>
                        <button type="button"
                            class="bg-cppts-blue text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-800 transition-colors whitespace-nowrap shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue"
                            onclick="openBrowser()">Browse DPWH</button>
                    </div>
                </div>

                <label>Activity Description:</label>
                <div id="newTaskDescDisplay"
                    style="padding: 10px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 4px; min-height: 80px; color: var(--brand-dark); margin-bottom: 15px;">
                    Select from DPWH...</div>
                <input type="hidden" id="newTaskDesc">

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="newTaskQty">Qty:</label>
                        <input type="text" id="newTaskQty" value="0.00" oninput="formatNumberInput(this)"
                            style="background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark);">
                    </div>
                    <div style="flex: 1;">
                        <label>Unit:</label>
                        <div id="newTaskUnitDisplay"
                            style="padding: 10px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 4px; min-height: 40px; color: var(--brand-dark);">
                            Unit</div>
                        <input type="hidden" id="newTaskUnit">
                    </div>
                    <div style="flex: 1;">
                        <label for="newTaskAmount">Budgeted Amount:</label>
                        <input type="text" id="newTaskAmount" value="0.00" oninput="formatNumberInput(this)"
                            style="background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark);">
                    </div>
                </div>

                <!-- Assigned To moved to Phase level -->

                <div style="margin-bottom: 15px;">
                    <label for="newTaskPredecessors">Predecessors (Hold Ctrl/Cmd to select multiple):</label>
                    <select id="newTaskPredecessors" multiple
                        style="height: 100px; background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark);">
                        <!-- Will be populated via JS -->
                    </select>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label for="newTaskAssignedDate">Start Date:</label>
                        <input type="date" id="newTaskAssignedDate"
                            value="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : date('Y-m-d') }}"
                            style="background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark);">
                    </div>
                    <div style="flex: 1;">
                        <label for="newTaskDueDate">Due Date / Target Completion:</label>
                        <input type="date" id="newTaskDueDate" required
                            style="background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark);">
                    </div>
                </div>
                <!-- SPL Checkbox -->
                <div
                    style="margin-bottom: 20px; padding: 10px; background: rgba(0,0,0,0.02); border: 1px solid #e2e8f0; border-radius: 4px;">
                    <label for="newTaskIsSpl"
                        style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--brand-dark); font-weight: bold; font-size: 0.9rem;">
                        <input type="checkbox" id="newTaskIsSpl"
                            style="-webkit-appearance: checkbox; -moz-appearance: checkbox; appearance: checkbox; width: 18px; height: 18px; cursor: pointer; accent-color: var(--brand-orange); outline: none; margin: 0; padding: 0; border: 1px solid #ccc;">
                        <span>Is this a Special Project/Part (SPL)?</span>
                    </label>
                    <small style="color: var(--text-muted); display: block; margin-top: 4px; font-size: 0.75rem;">If
                        checked, this activity will be formatted as "SPL I", "SPL II", etc. in the printed report
                        instead of its standard Item No.</small>
                </div>
                <small id="newTaskDateHint"
                    style="color: var(--brand-orange); font-size: 0.75rem; font-weight: bold; display: block; margin-top: -15px; margin-bottom: 15px;"></small>
                <div
                    style="margin-bottom: 20px; padding: 10px; background: #eef2f7; border-radius: 4px; border-left: 3px solid var(--brand-blue);">
                    <small style="color: var(--brand-blue); font-size: 0.75rem; font-weight: bold;">CPM
                        LOGIC:</small><br />
                    <small style="color: var(--text-muted); font-size: 0.75rem;">
                        - If no predecessors: Starts on <strong>Start Date</strong>.<br />
                        - If has predecessors: Starts after they finish (CPM calculated).<br />
                        - <strong>Duration</strong> is always calculated as days between Start and Due date.
                    </small>
                </div>

                <button type="submit"
                    class="w-full mt-4 bg-cppts-accent text-white py-2.5 px-4 rounded-xl font-bold text-sm hover:bg-orange-600 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-accent">Create
                    Activity</button>
            </form>
        </div>
    </div>

    <!-- Update Progress Modal -->
    <div id="updateProgressModal" class="modal" style="z-index: 1050;">
        <div class="modal-content" style="background-color: #ffffff; color: var(--brand-dark); max-width: 600px;">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 15px;">
                <h3 style="margin: 0; color: var(--brand-blue);">Update Progress</h3>
                <button class="close-btn" onclick="closeUpdateProgressModal()" style="color: #666;">&times;</button>
            </div>
            <div class="modal-details" style="padding: 20px 0;">
                <div
                    style="background: #f8fafc; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                    <h4 id="updateTaskTitle" style="margin: 0 0 10px 0; color: var(--brand-orange);"></h4>
                    <div
                        style="display: flex; justify-content: space-between; font-size: 0.9rem; color: var(--text-muted);">
                        <span>Total Qty: <strong id="updateTotalQty" style="color: var(--brand-dark);"></strong></span>
                        <span>Current Progress: <strong id="updateCurrentProgress"
                                style="color: var(--brand-dark);"></strong>%</span>
                    </div>
                </div>

                <form id="updateProgressForm" onsubmit="handleUpdateProgress(event)">
                    <input type="hidden" id="updateTaskId">

                    @if(isset($project) && $project->is_historical)
                        <div style="margin-bottom: 15px; border-left: 3px solid #f59e0b; padding-left: 10px;">
                            <label style="color: #f59e0b; font-weight: bold;">Historical Update Date: <span
                                     style="color:red">*</span></label>
                            <input type="date" id="updateDate" required
                                min="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}"
                                max="{{ now()->format('Y-m-d') }}"
                                style="width: 100%; background: #fffbeb; border: 1px solid #fde68a; color: var(--brand-dark); padding: 8px; border-radius: 4px;">
                            <small style="color: #d97706; display: block; margin-top: 4px;">Date must be between Project Start and Today.</small>
                        </div>
                    @endif

                    <div style="margin-bottom: 15px;">
                        <label>Accomplished Qty (This Update):</label>
                        <input type="text" id="updateAccomplishedQty" required
                            oninput="formatNumberInput(this); calculateUpdatePreview()"
                            style="width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark); padding: 8px; border-radius: 4px;">
                        <small style="color: var(--text-muted);">Cumulative: <span id="updateCumulativeQty"></span>
                            +
                            <span id="previewNewCumulativeQty">this</span></small>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label>Actual Amount (₱) (This Update):</label>
                        <input type="text" id="updateActualAmount" required value="0" oninput="formatNumberInput(this)"
                            style="width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark); padding: 8px; border-radius: 4px;">
                        <small id="budgetError" style="color: #ef4444; display: none;">Amount must be greater than 0.</small>
                    </div>

                    <div style="margin-top: 10px;">
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 5px;">Proof of Work (Images)</label>
                        <input type="file" id="updateProofImages" name="proof_images[]" accept="image/*" multiple
                            onchange="previewUpdateImages(this)"
                            style="width: 100%; font-size: 0.8rem; border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 0.5rem;">
                        <p style="font-size: 0.7rem; color: #94a3b8; margin-top: 4px;">You can select multiple images.</p>
                        <div id="updateImagePreviewContainer" style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px;"></div>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label>Remarks:</label>
                        <textarea id="updateRemarks" rows="2"
                            style="width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; color: var(--brand-dark); padding: 8px; border-radius: 4px;"></textarea>
                    </div>

                    <div
                        style="background: #f1f5f9; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 8px; color: var(--text-muted);">
                            <span>Today's Progress:</span>
                            <strong id="previewTodayProgress" style="color: var(--brand-orange);">0%</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted);">
                            <span>New Total Progress:</span>
                            <strong id="previewNewTotalProgress" style="color: var(--primary-color);">0%</strong>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full mt-4 bg-cppts-blue text-white py-2.5 px-4 rounded-xl font-bold text-sm hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue">Submit
                        Update</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Lightbox Modal -->
    <div id="lightboxModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 3000; align-items: center; justify-content: center; cursor: pointer;" onclick="closeLightbox()">
        <img id="lightboxImg" style="max-width: 90%; max-height: 80%; border-radius: 8px;">
        <p id="lightboxCaption" style="color: white; position: absolute; bottom: 20px; font-weight: bold;"></p>
    </div>

    <!-- Lock Phase Modal -->
    <div id="lockPhaseModal" class="modal">
        <div class="modal-content" style="max-width: 600px; background-color: #ffffff; color: var(--brand-dark);">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 15px;">
                <h3 style="margin: 0; color: var(--brand-blue);">Lock this Phase?</h3>
                <button class="close-btn" onclick="closeLockPhaseModal()"
                    style="background: none; border: none; color: #666; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-details" style="padding: 20px 0;">
                <p style="margin-bottom: 15px; color: var(--text-muted); font-size: 0.95rem;">Please review the
                    current
                    activities. Locking the phase will prevent adding new tasks and updating progress.</p>
                
                <!-- SWA Summary Section -->
                <div id="swaSummary" class="mb-6 p-4 bg-blue-50/50 rounded-2xl border border-blue-100/50">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-xs font-black text-cppts-blue uppercase tracking-widest">SWA Schedule Summary</h4>
                        <span id="phaseScheduleStatus" class="px-2 py-1 rounded-lg text-[10px] font-bold text-white shadow-sm"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mb-1">Planned</div>
                            <div id="plannedProgressVal" class="text-lg font-black text-gray-700">0%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mb-1">Actual</div>
                            <div id="actualProgressVal" class="text-lg font-black text-cppts-blue">0%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mb-1">Variance</div>
                            <div id="varianceVal" class="text-lg font-black font-mono">0.00%</div>
                        </div>
                    </div>
                </div>

                <!-- S-Curve Chart -->
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-black text-cppts-blue uppercase tracking-widest">S-Curve Timeline</span>
                        <span class="text-[9px] text-gray-400 font-medium">Planned vs. Actual Progress</span>
                    </div>
                    <div class="bg-white rounded-xl border border-blue-100/50 p-3 shadow-inner">
                        <canvas id="sCurveChart" height="130"></canvas>
                    </div>
                </div>

                <div id="confirmationActivitiesList"
                    style="max-height: 300px; overflow-y: auto; background: #f8fafc; padding: 5px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                    <!-- Activities will be listed here -->
                </div>
                <div class="modal-actions"
                    style="display: flex; justify-content: flex-end; align-items: center; margin-top: 10px;">
                    <div style="display: flex; gap: 10px;">
                        <button
                            class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl font-bold text-sm hover:bg-gray-200 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-200"
                            onclick="closeLockPhaseModal()">Cancel</button>
                        <button
                            class="bg-cppts-blue text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue"
                            onclick="togglePhaseLock()">Confirm Lock</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Details Modal -->
    <div id="taskDetailsModal" class="modal">
        <div class="modal-content" style="background-color: #ffffff; color: var(--brand-dark);">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 15px;">
                <h3 id="taskModalTitle" style="margin: 0; color: var(--brand-blue);">Activity Details</h3>
                <button class="close-btn" onclick="closeTaskDetailsModal()" style="color: #666;">&times;</button>
            </div>
            <div class="modal-details" style="padding: 20px 0;">
                <!-- View Mode -->
                <div id="taskViewMode">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                        <div>
                            <span id="taskModalItemNo" style="font-weight: bold; color: var(--brand-orange);"></span>
                            <span id="taskModalStatus" class="status-tag"></span>
                        </div>
                        <div>
                            <span id="taskModalPriority"
                                style="font-size: 0.7rem; font-weight: bold; color: white; padding: 2px 6px; border-radius: 3px; display: inline-block;"></span>
                        </div>
                    </div>

                    <div class="details-grid"
                        style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div class="detail-item">
                            <label style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Total
                                Quantity</label>
                            <span style="font-weight: 600;"><span id="taskModalQty"></span> <span
                                    id="taskModalUnit"></span></span>
                        </div>
                        <div class="detail-item">
                            <label
                                style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Budgeted
                                Amount</label>
                            <span id="taskModalAmount" style="font-weight: 600;"></span>
                        </div>
                        <div class="detail-item">
                            <label
                                style="display: block; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 2px;">Accumulated
                                Qty</label>
                            <span id="taskModalAccumulated" style="font-weight: 600; color: var(--brand-dark);"></span>
                        </div>
                        <div class="detail-item">
                            <label
                                style="display: block; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 2px;">Actual
                                Amount</label>
                            <span id="taskModalActualAmount"
                                style="font-weight: 600; color: var(--brand-orange);"></span>
                        </div>
                        <div class="detail-item">
                            <label
                                style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Progress</label>
                            <span style="font-weight: 600; color: var(--primary-color);"><span
                                    id="taskModalProgress"></span>%</span>
                        </div>
                        <div class="detail-item">
                            <label
                                style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Weight</label>
                            <span><span id="taskModalWeight"></span>%</span>
                        </div>

                        <div class="detail-item">
                            <label style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Start
                                Date</label>
                            <span id="taskModalAssignedDate" style="font-weight: 600; color: var(--brand-dark);"></span>
                        </div>
                        <div class="detail-item">
                            <label style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Due
                                Date</label>
                            <span id="taskModalDueDate" style="color: var(--warning-color); font-weight: 600;"></span>
                        </div>
                        <div class="detail-item" id="taskModalLastUpdateContainer">
                            <label style="display: block; font-size: 0.75rem; opacity: 0.6; margin-bottom: 2px;">Last
                                Update</label>
                            <span id="taskModalLastUpdate" style="font-weight: 600; color: var(--brand-dark);"></span>
                        </div>
                    </div>

                    <div id="taskModalProofGalleryContainer" style="margin-top: 20px; display: none;">
                        <h4 style="margin-bottom: 10px; font-size: 0.9rem; color: var(--brand-orange);">Proof of Work</h4>
                        <div id="taskModalProofGallery" style="display: flex; gap: 10px; flex-wrap: wrap;"></div>
                    </div>


                    <div id="taskApprovedByContainer"
                        style="margin-top: 15px; padding: 10px; background: rgba(46, 204, 113, 0.1); border-left: 3px solid #2ecc71; display: none;">
                        <strong>Approved By:</strong> <span id="taskApprovedBy"></span>
                    </div>

                    <div id="pendingEditsContainer" style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px; display: none;">
                        <h4 style="margin-bottom: 10px; font-size: 0.9rem; color: #e67e22;">Pending Edit Request</h4>
                        <div id="pendingEditDetails" style="background: #fff9f0; border: 1px solid #ffe8cc; border-radius: 8px; padding: 12px; font-size: 0.85rem;">
                            <!-- Pending edit details will be populated here -->
                        </div>
                    </div>

                    <div style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                        <h4 style="margin-bottom: 10px; font-size: 0.9rem; color: var(--brand-orange);">Recent
                            Activity
                            History</h4>
                        <div id="taskModalHistoryList" style="max-height: 200px; overflow-y: auto;">
                            <!-- History items will be populated here -->
                        </div>
                    </div>

                    <div style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                        <h4 style="margin-bottom: 10px; font-size: 0.9rem; color: var(--brand-blue);">Remarks</h4>
                        <div id="taskModalRemarksList"
                            style="max-height: 150px; overflow-y: auto; margin-bottom: 10px;">
                            <!-- Remarks will be populated here -->
                        </div>
                        <div id="addTaskRemarkFormContainer" style="display: none;">
                            <form id="addTaskRemarkForm" onsubmit="handleAddTaskRemark(event)"
                                style="display: flex; gap: 8px;">
                                <input type="hidden" id="remarkTaskId">
                                <input type="text" id="newTaskRemark" required placeholder="Type a remark..."
                                    style="flex: 1; border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 0.4rem 0.6rem; font-size: 0.8rem;">
                                <button type="submit"
                                    class="bg-cppts-blue text-white px-3 py-1.5 rounded-lg font-bold text-xs hover:bg-blue-800 transition-colors shadow-sm focus:outline-none">Add</button>
                            </form>
                        </div>
                    </div>

                    <div class="modal-actions gap-3 flex mt-5 pt-5 border-t border-gray-100">
                        @if($canUpdateDetails)
                            <button id="btnEditActivity"
                                class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl font-bold text-sm hover:bg-gray-200 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-200 w-full sm:w-auto text-center"
                                onclick="enableEditMode()" style="display: none;">Edit Activity</button>
                        @endif
                        @if($canUpdateProgress)
                            <button id="btnUpdateActivity"
                                class="bg-cppts-blue text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue w-full sm:w-auto text-center"
                                onclick="openUpdateProgressModal()">Update Progress</button>
                        @endif
                        @if($canApprove)
                            <button id="btnApproveActivity"
                                class="bg-green-600 text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-green-700 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 w-full sm:w-auto text-center"
                                onclick="approveActivity()" style="display: none;">Approve Activity</button>
                        @endif
                    </div>
                </div>

                <!-- Edit Mode -->
                <div id="taskEditMode" style="display: none;">
                    <form id="editTaskForm">
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Phase</label>
                                <select id="editTaskPhase"
                                    style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%; padding: 4px;">
                                    <!-- Populated via JS -->
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Item No</label>
                                <input type="text" id="editTaskItemNo"
                                    style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Status</label>
                                <select id="editTaskStatus"
                                    style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                                    <option value="todo" style="background: #1a202c;">To Do</option>
                                    <option value="in_progress" style="background: #1a202c;">In Progress</option>
                                    <option value="review" style="background: #1a202c;">Review</option>
                                    <option value="complete" style="background: #1a202c;">Complete</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom: 10px;">
                            <label style="font-size: 0.8rem; opacity: 0.7;">Description</label>
                            <textarea id="editTaskDesc" rows="2"
                                style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;"></textarea>
                        </div>

                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Qty</label>
                                <input type="text" id="editTaskQty" oninput="formatNumberInput(this)"
                                    style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Accumulated Qty</label>
                                <style>
                                    #editTaskCumulativeQty::placeholder {
                                        color: #9ca3af !important;
                                        opacity: 1 !important;
                                    }
                                </style>
                                <input type="text" id="editTaskCumulativeQty" oninput="formatNumberInput(this)"
                                    placeholder="0"
                                    style="background: transparent; border: 1px solid #ccc; color: inherit; width: 100%; border-radius: 4px; padding: 4px 8px;">
                            </div>
                            <div style="width: 80px;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Unit</label>
                                <input type="text" id="editTaskUnit" readonly
                                    style="background: #f3f4f6; border: 1px solid #ccc; color: inherit; width: 100%; cursor: not-allowed; border-radius: 4px; padding: 4px 8px;">
                            </div>
                        </div>

                        <div style="margin-bottom: 10px;">
                            <label style="font-size: 0.8rem; opacity: 0.7;">Amount</label>
                            <input type="text" id="editTaskAmount" oninput="formatNumberInput(this)"
                                style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                        </div>

                        <!-- Assigned To moved to Phase level -->

                        <div style="margin-bottom: 15px;">
                            <label style="font-size: 0.8rem; opacity: 0.7;">Predecessors (Hold Ctrl/Cmd to select
                                multiple)</label>
                            <select id="editTaskPredecessors" multiple
                                style="height: 100px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                                <!-- Will be populated via JS -->
                            </select>
                        </div>

                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Start Date</label>
                                <input type="date" id="editTaskAssignedDate"
                                    style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 0.8rem; opacity: 0.7;">Due Date</label>
                                <input type="date" id="editTaskDueDate"
                                    style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; width: 100%;">
                            </div>
                        </div>

                        <!-- SPL Checkbox (Edit Mode) -->
                        <div
                            style="margin-bottom: 15px; padding: 10px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); border-radius: 4px;">
                            <label for="editTaskIsSpl"
                                style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: white; font-weight: bold; font-size: 0.9rem;">
                                <input type="checkbox" id="editTaskIsSpl"
                                    style="-webkit-appearance: checkbox; -moz-appearance: checkbox; appearance: checkbox; width: 18px; height: 18px; cursor: pointer; accent-color: var(--brand-orange); outline: none; margin: 0; padding: 0; border: 1px solid #ccc;">
                                <span>Is this a Special Project/Part (SPL)?</span>
                            </label>
                            <small
                                style="color: rgba(255,255,255,0.6); display: block; margin-top: 4px; font-size: 0.75rem;">If
                                checked, this activity will be formatted as "SPL I", "SPL II", etc. in the printed
                                report.</small>
                        </div>

                        <small id="editTaskDateHint"
                            style="color: var(--brand-orange); font-size: 0.75rem; font-weight: bold; display: block; margin-top: -10px; margin-bottom: 15px;"></small>

                        <div
                            class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-6 pt-5 border-t border-white/10">
                            <button type="button" id="deleteTaskBtn"
                                class="text-red-400 hover:text-red-300 font-bold text-sm transition-colors focus:outline-none w-full sm:w-auto text-left sm:text-center px-2 py-2">Delete
                                Activity</button>
                            <div class="flex gap-3 w-full sm:w-auto">
                                <button type="button" onclick="disableEditMode()"
                                    class="bg-white/10 text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-white/20 transition-colors focus:outline-none flex-1 sm:flex-none">Cancel</button>
                                <button type="submit"
                                    class="bg-cppts-blue text-white px-5 py-2 rounded-xl font-bold text-sm hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue flex-1 sm:flex-none">Save
                                    Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Hierarchical Browser Modal -->
    <div id="dpwhBrowserModal" class="modal" style="display: none; z-index: 2000;">
        <div class="modal-content"
            style="max-width: 800px; max-height: 85vh; overflow-y: auto; background-color: #ffffff; color: var(--brand-dark);">
            <div class="modal-header"
                style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: var(--brand-blue);">Browse DPWH Items</h3>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="file" id="dpwhUploadInput" accept=".xlsx,.xls" style="display: none;"
                        onchange="handleDpwhUpload(event)">
                    <button onclick="document.getElementById('dpwhUploadInput').click()" class="btn"
                        style="background-color: var(--brand-orange); color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 0.85rem; cursor: pointer;">
                        <i class="fas fa-upload"></i> Upload Updated DPWH Data
                    </button>
                    <button class="close-btn" onclick="closeBrowser()" style="color: #666;">&times;</button>
                </div>
            </div>

            <!-- Search Area -->
            <div style="margin: 20px 0;">
                <input type="text" id="dpwhSearchQuery" oninput="debounceSearch()"
                    placeholder="Search by Item No, Title, or Keyword..."
                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                <div id="dpwhSearchResults"
                    style="max-height: 200px; overflow-y: auto; border: 1px solid #eee; border-top: none; display: none;">
                </div>
            </div>

            <div class="browser-nav-header"
                style="padding: 10px; background: #f8fafc; border-radius: 4px; margin-bottom: 15px;">
                <span onclick="setBrowserStep(1)"
                    style="cursor: pointer; text-decoration: underline; color: var(--brand-blue);">Volumes</span>
                <span id="nav-volume" style="display: none;"> &gt; <span
                        onclick="if(browserData.selection.volume) selectVolume(browserData.selection.volume);"
                        style="cursor: pointer; text-decoration: underline; color: var(--brand-blue);"></span></span>
                <span id="nav-division" style="display: none;"> &gt; <span
                        onclick="if(browserData.selection.division) selectDivision(browserData.selection.division);"
                        style="cursor: pointer; text-decoration: underline; color: var(--brand-blue);"></span></span>
                <span id="nav-part" style="display: none;"> &gt; <span
                        onclick="if(browserData.selection.part) selectPart(browserData.selection.part);"
                        style="cursor: pointer; text-decoration: underline; color: var(--brand-blue);"></span></span>
                <span id="nav-item" style="display: none;"> &gt; <span></span></span>
            </div>

            <!-- Step 1: Volume -->
            <div id="browser-step-1" style="display: none;">
                <p>Select Volume:</p>
                <div id="browser-list-volume" style="display: grid; gap: 10px;"></div>
            </div>

            <!-- Step 2: Division -->
            <div id="browser-step-2" style="display: none;">
                <p>Select Division:</p>
                <div id="browser-list-division" style="display: grid; gap: 10px;"></div>
            </div>

            <!-- Step 3: Part -->
            <div id="browser-step-3" style="display: none;">
                <p>Select Part:</p>
                <div id="browser-list-part" style="display: grid; gap: 10px;"></div>
            </div>

            <!-- Step 4: Item -->
            <div id="browser-step-4" style="display: none;">
                <p>Select Item:</p>
                <div id="browser-list-item" style="display: grid; gap: 10px;"></div>
            </div>

            <!-- Step 5: Pay Item -->
            <div id="browser-step-5" style="display: none;">
                <p>Select Pay Item to Add:</p>
                <div id="browser-list-payitem" style="display: grid; gap: 10px;"></div>
            </div>

        </div>
    </div>



    <script>
        const projectId = "{{ $project->id }}";
        const activePhaseId = "{{ $phase->id }}";
        const tasksUrl = "{{ route('workspace.tasks.index', $project) }}?phase_id=" + activePhaseId;
        const storeTaskUrl = "{{ route('workspace.tasks.store', $project) }}";
        const csrfToken = "{{ csrf_token() }}";

        let currentTasks = [];
        let currentPhases = [];
        let selectedTask = null;
        let activitiesConfirmed = false;
        let currentFilter = 'all';

        // Image Preview and Lightbox JS
        function previewUpdateImages(input) {
            const container = document.getElementById('updateImagePreviewContainer');
            container.innerHTML = '';
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = '60px';
                    img.style.height = '60px';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '4px';
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }

        function openLightbox(src, caption) {
            const modal = document.getElementById('lightboxModal');
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightboxCaption').innerText = caption;
            modal.style.display = 'flex';
        }

        function closeLightbox() {
            document.getElementById('lightboxModal').style.display = 'none';
        }

        // Fetch Tasks on Load
        document.addEventListener('DOMContentLoaded', () => {
            fetchTasks();
            setupFilterListeners();
            setupPredecessorListeners();
        });

        function setupFilterListeners() {
            document.getElementById('filter-all').onclick = () => setFilter('all');
            document.getElementById('filter-overdue').onclick = () => setFilter('overdue');
            document.getElementById('filter-assigned').onclick = () => setFilter('assigned');
        }

        function setupPredecessorListeners() {
            const addSelect = document.getElementById('newTaskPredecessors');
            const editSelect = document.getElementById('editTaskPredecessors');

            if (addSelect) {
                addSelect.addEventListener('change', () => calculatePredecessorConstraints(addSelect, 'new'));
            }
            if (editSelect) {
                editSelect.addEventListener('change', () => calculatePredecessorConstraints(editSelect, 'edit'));
            }
        }

        function calculatePredecessorConstraints(selectElement, prefix) {
            const selectedIds = Array.from(selectElement.selectedOptions).map(o => parseInt(o.value));
            const hintElement = document.getElementById(`${prefix}TaskDateHint`);
            const startDateInput = document.getElementById(`${prefix}TaskAssignedDate`);
            const dueDateInput = document.getElementById(`${prefix}TaskDueDate`);

            if (!hintElement || !startDateInput || !dueDateInput) return;

            if (selectedIds.length === 0) {
                hintElement.innerText = '';
                startDateInput.removeAttribute('min');
                dueDateInput.removeAttribute('min');
                return;
            }

            const selectedTasks = currentTasks.filter(t => selectedIds.includes(t.id));

            // Find the latest due date among predecessors
            let latestDateStr = null;
            let latestDateObj = null;

            selectedTasks.forEach(t => {
                if (t.due_date) {
                    const datePart = t.due_date.substring(0, 10);
                    const d = new Date(datePart);
                    if (!latestDateObj || d > latestDateObj) {
                        latestDateObj = d;
                        latestDateStr = datePart;
                    }
                }
            });

            if (latestDateStr) {
                hintElement.innerText = `Earliest allowed start date based on predecessors: ${latestDateStr}`;
                startDateInput.setAttribute('min', latestDateStr);
                dueDateInput.setAttribute('min', latestDateStr);

                if (startDateInput.value && startDateInput.value < latestDateStr) {
                    startDateInput.value = latestDateStr;
                }
                if (dueDateInput.value && dueDateInput.value < latestDateStr) {
                    dueDateInput.value = latestDateStr;
                }
            } else {
                hintElement.innerText = '';
                startDateInput.removeAttribute('min');
            }
        }

        function setFilter(filter) {
            currentFilter = filter;
            document.querySelectorAll('.status-filter').forEach(el => el.classList.remove('all'));
            if (filter === 'all') document.getElementById('filter-all').classList.add('all');
            else if (filter === 'overdue') document.getElementById('filter-overdue').classList.add('all');
            else if (filter === 'assigned') document.getElementById('filter-assigned').classList.add('all');

            renderTasks();
        }

        function fetchTasks() {
            fetch(tasksUrl, {
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        console.error('Server error:', data.error);
                        console.error('Trace:', data.trace);
                        SysAlert('Server error: ' + data.error, 'Error', 'danger');
                        return;
                    }
                    currentTasks = data.tasks || [];
                    currentPhases = data.phases || [];

                    renderTasks();
                    updateTaskCounts();
                    calculateProjectProgress(currentTasks);
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    SysAlert('Failed to load activity list. Please check the console.', 'Error', 'danger');
                });
        }

        function updatePhaseDetails() {
            const name = document.getElementById('phaseNameInput').value;
            const start = document.getElementById('phaseStartDateInput').value;
            const end = document.getElementById('phaseEndDateInput').value;

            fetch(`{{ route('workspace.api.phases.update', [$project, $phase]) }}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    start_date: start,
                    end_date: end
                })
            })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        let errMsg = data.message || 'Failed to update phase';
                        if (data.errors) {
                            const firstError = Object.values(data.errors)[0];
                            if (firstError && firstError.length) errMsg = firstError[0];
                        }
                        throw new Error(errMsg);
                    }
                    return data;
                })
                .then(() => {
                    console.log('Phase updated');
                })
                .catch(err => {
                    SysAlert(err.message, 'Error', 'danger');
                    window.location.reload();
                });
        }

        function calculateProjectProgress(tasks) {
            let totalWeightedProgress = 0;
            let totalWeight = 0;

            tasks.forEach(task => {
                const weight = parseFloat(task.weight || 0);
                const progress = parseFloat(task.progress || 0);
                totalWeightedProgress += (progress * weight);
                totalWeight += weight;
            });

            const finalProgress = totalWeight > 0 ? (totalWeightedProgress / totalWeight).toFixed(2) : 0;
            const progressEl = document.getElementById('project-progress-value');
            if (progressEl) progressEl.innerText = finalProgress + '%';
        }

        function renderTasks(tasks = currentTasks) {
            ['todo', 'progress', 'review', 'complete'].forEach(status => {
                const column = document.getElementById(`column-${status}`);
                if (!column) return;
                const header = column.querySelector('.column-header');
                column.innerHTML = '';
                if (header) column.appendChild(header);
            });

            if (!tasks || tasks.length === 0) return;

            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const currentUserId = "{{ auth()->id() }}";

            const filteredTasks = tasks.filter(task => {
                if (currentFilter === 'all') return true;
                if (currentFilter === 'overdue') {
                    return task.due_date && new Date(task.due_date) < today && task.status !== 'complete';
                }
                if (currentFilter === 'assigned') {
                    return task.assigned_to == currentUserId;
                }
                return true;
            });

            filteredTasks.forEach(task => {
                let domStatus = task.status;
                if (task.status === 'in_progress') domStatus = 'progress';
                else if (task.status === 'review' || task.status === 'ready_for_review') domStatus = 'review';
                else if (task.status === 'todo' || !task.status) domStatus = 'todo';

                const column = document.getElementById(`column-${domStatus}`);
                if (column) column.appendChild(createTaskCard(task));
            });
        }

        function createTaskCard(task) {
            const div = document.createElement('div');
            div.className = 'task-card group';

            const priorityInfo = calculateActivityLevel(task);
            div.style.borderLeft = `4px solid ${priorityInfo.color}`;
            div.onclick = () => openTaskDetailsModal(task);

            const budgetedAmount = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(task.amount || 0);

            const lastUpdate = task.last_update_date
                ? (() => {
                    const d = task.last_update_date.split('T')[0].split(' ')[0].split('-');
                    const date = new Date(d[0], d[1] - 1, d[2]);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                })()
                : '-';

                const hasAnomaly = (task.updates || []).some(u => u.is_anomaly);
                const anomalyBadge = hasAnomaly
                    ? `<span class="animate-pulse bg-red-500 text-white px-2 py-0.5 rounded text-[10px] font-bold flex items-center gap-1 shadow-sm" title="AI detected suspicious activity in this task">⚠️ ALERT</span>`
                    : '';

                const editBadge = task.has_pending_edit
                    ? `<span class="bg-amber-500 text-white px-2 py-0.5 rounded text-[10px] font-bold flex items-center gap-1 shadow-sm" title="This activity has a pending edit request">⏳ PENDING</span>`
                    : '';

                div.innerHTML = `
                    <div class="flex justify-between items-start mb-3 gap-2">
                        <div class="flex flex-col gap-1 text-left">
                            <span class="text-xs font-bold text-cppts-orange break-all">${formatItemNo(task.item_no)}</span>
                            <div class="flex flex-wrap gap-1 mt-1">
                                ${anomalyBadge}
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="text-[10px] font-bold text-white px-2 py-0.5 rounded shadow-sm whitespace-nowrap flex items-center gap-1" style="background: ${priorityInfo.color};">
                                <span>${priorityInfo.dot}</span>
                                <span>${priorityInfo.level.toUpperCase()}</span>
                            </span>
                            ${editBadge}
                        </div>
                    </div>
                <div class="text-center text-cppts-blue font-black text-2xl mb-1 tracking-tight">${task.progress || 0}%</div>
                <div class="text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Progress</div>
                <h4 class="mb-3 text-sm font-bold text-gray-800 leading-snug line-clamp-2" title="${task.title}">${task.title}</h4>
                <div class="text-xs text-gray-500 mb-4 bg-gray-50 p-2.5 rounded-xl border border-gray-100 flex flex-col gap-1.5 shadow-inner">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-400">Updated</span>
                        <span class="text-gray-600 font-medium">${lastUpdate}</span>
                    </div>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                    <div class="h-1.5 rounded-full transition-all duration-500" style="width: ${task.progress || 0}%; background: ${priorityInfo.color};"></div>
                </div>
            `;
            return div;
        }

        // ... (Keep existing priority calculation logic) ...
        function calculateActivityLevel(task) {
            // Always use pre-calculated status from backend if available
            if (task.schedule_status && task.schedule_status.label) {
                return {
                    level: task.schedule_status.label,
                    color: task.schedule_status.color,
                    dot: task.schedule_status.dot
                };
            }

            // Fallback JS logic (matches backend)
            if (task.status === 'complete' || task.progress >= 100) return { level: 'On Track', color: '#2ecc71', dot: '🟢' };
            
            // For historical projects: if this task hasn't been updated yet, it's On Track
            if (window.currentProjectIsHistorical && !task.last_update_date) {
                return { level: 'On Track', color: '#2ecc71', dot: '🟢' };
            }

            // For historical projects, use last_update_date as reference instead of today
            let today = new Date();
            today.setHours(0, 0, 0, 0);
            if (task.is_historical || (window.currentProjectIsHistorical)) {
                if (task.last_update_date) {
                    today = new Date(task.last_update_date.split('T')[0]);
                    today.setHours(0, 0, 0, 0);
                } else if (task.assigned_date) {
                    // No updates yet - use start date (won't be delayed at start)
                    today = new Date(task.assigned_date.split('T')[0]);
                    today.setHours(0, 0, 0, 0);
                }
            }
            
            const start = task.assigned_date ? new Date(task.assigned_date.split('T')[0]) : null;
            const end = task.due_date ? new Date(task.due_date.split('T')[0]) : null;
            
            if (!start || !end) return { level: 'On Track', color: '#2ecc71', dot: '🟢' };

            if (today > end && task.progress < 100) return { level: 'Delayed', color: '#e74c3c', dot: '🔴' };

            const totalTime = end - start;
            if (totalTime <= 0) return { level: 'On Track', color: '#2ecc71', dot: '🟢' };
            
            const elapsedTime = today - start;
            const expectedProgress = Math.min(100, Math.max(0, (elapsedTime / totalTime) * 100));
            const variance = (task.progress || 0) - expectedProgress;

            if (variance < -15) return { level: 'Delayed', color: '#e74c3c', dot: '🔴' };
            if (variance < -2) return { level: 'At Risk', color: '#f39c12', dot: '🟡' };
            
            return { level: 'On Track', color: '#2ecc71', dot: '🟢' };
        }

        function updateTaskCounts(tasks = currentTasks) {
            const counts = { todo: 0, progress: 0, review: 0, complete: 0, overdue: 0, myTasks: 0 };
            const currentUserId = "{{ auth()->id() }}";
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            tasks.forEach(task => {
                let domStatus = task.status === 'in_progress' ? 'progress' : (task.status === 'review' ? 'review' : (task.status === 'complete' ? 'complete' : 'todo'));
                counts[domStatus]++;
                if (task.due_date && new Date(task.due_date) < today && task.status !== 'complete') counts.overdue++;
                if (task.assigned_to == currentUserId) counts.myTasks++;
            });

            ['todo', 'progress', 'review', 'complete'].forEach(s => {
                const el = document.querySelector(`#column-${s} .count`);
                if (el) el.innerText = counts[s];
            });

            document.getElementById('filter-all').innerText = `All Activity (${tasks.length})`;
            document.getElementById('filter-overdue').innerText = `Overdue (${counts.overdue})`;
            document.getElementById('filter-assigned').innerText = `Assigned to Me (${counts.myTasks})`;
        }

        // Details Modal Logic
        const detailsModal = document.getElementById('taskDetailsModal');

        @php
            $currentUserRole = 'Client'; // Default to lowest
            $isWorkspaceOwner = false;
            if (isset($project) && $project) {
                $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', auth()->id())->first() : null;
                if ($membership) {
                    $currentUserRole = $membership->role;
                }
                if ($project->workspace->user_id === auth()->id()) {
                    $isWorkspaceOwner = true;
                    // Owners act as Engineer for operations to have full control
                    if ($currentUserRole === 'Client' || $currentUserRole === 'Admin') $currentUserRole = 'Engineer'; 
                }
            }
        @endphp
        const currentUserRole = "{{ $currentUserRole }}";
        const isSuperAdmin = {{ $isWorkspaceOwner ? 'true' : 'false' }};

        function openTaskDetailsModal(task) {
            selectedTask = task;

            // Populate Data
            document.getElementById('taskModalTitle').innerText = task.title;
            document.getElementById('taskModalItemNo').innerHTML = formatItemNo(task.item_no);
            document.getElementById('taskModalStatus').innerText = task.status.toUpperCase().replace('_', ' ');
            document.getElementById('taskModalStatus').className = 'status-tag status-' + (task.status === 'in_progress' ? 'progress' : task.status);

            const priorityInfo = calculateActivityLevel(task);
            const priorityEl = document.getElementById('taskModalPriority');
            priorityEl.innerText = `${priorityInfo.dot} ${priorityInfo.level.toUpperCase()}`;
            priorityEl.style.backgroundColor = priorityInfo.color;

            document.getElementById('taskModalQty').innerText = task.qty || 0;
            document.getElementById('taskModalUnit').innerText = task.unit || '';
            document.getElementById('taskModalAmount').innerText = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(task.amount || 0);

            const actualAmountValue = (parseFloat(task.cumulative_accomplished_qty || 0) / (parseFloat(task.qty) || 1)) * (parseFloat(task.amount) || 0);
            document.getElementById('taskModalActualAmount').innerText = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(actualAmountValue);

            document.getElementById('taskModalAccumulated').innerText = (task.cumulative_accomplished_qty || 0) + ' ' + (task.unit || '');

            document.getElementById('taskModalProgress').innerText = task.progress || 0;
            document.getElementById('taskModalWeight').innerText = parseFloat(task.weight || 0).toFixed(2);



            // Format dates (remove time)
            const formatDate = (dateStr) => {
                if (!dateStr) return '-';
                try {
                    // Extract just the YYYY-MM-DD part directly from the string to avoid timezone shifting
                    return dateStr.split('T')[0].split(' ')[0];
                } catch (e) { return dateStr; }
            };

            document.getElementById('taskModalAssignedDate').innerText = formatDate(task.assigned_date);
            document.getElementById('taskModalDueDate').innerText = formatDate(task.due_date);
            document.getElementById('taskModalLastUpdate').innerText = formatDate(task.last_update_date);

            // Populate History
            const historyList = document.getElementById('taskModalHistoryList');
            if (historyList) {
                historyList.innerHTML = '';
                
                // Merge updates and approved edit requests
                const updates = (task.updates || []).map(u => ({ ...u, hType: 'update' }));
                const edits = (task.editRequests || []).filter(r => r.status === 'approved').map(e => ({ ...e, hType: 'edit' }));
                
                const allHistory = [...updates, ...edits].sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

                if (allHistory.length === 0) {
                    historyList.innerHTML = '<p style="font-size: 0.8rem; opacity: 0.5;">No history yet.</p>';
                } else {
                    allHistory.forEach(h => {
                        const item = document.createElement('div');
                        item.style.padding = '8px 10px';
                        item.style.borderBottom = '1px solid #eee';
                        item.style.fontSize = '0.85rem';
                        item.style.borderRadius = '4px';
                        item.style.marginBottom = '5px';

                        if (h.hType === 'update' && h.is_anomaly) {
                            item.style.backgroundColor = 'rgba(231, 76, 60, 0.05)';
                            item.style.borderLeft = '3px solid #e74c3c';
                        } else if (h.hType === 'edit') {
                            item.style.backgroundColor = 'rgba(230, 126, 34, 0.05)';
                            item.style.borderLeft = '3px solid #e67e22';
                        }

                        const date = formatDate(h.created_at);
                        const authorName = h.user ? h.user.name : (h.hType === 'edit' && h.user ? h.user.name : 'Unknown');

                        if (h.hType === 'update') {
                            let anomalyTag = '';
                            if (h.is_anomaly) {
                                let aType = 'SUSPICIOUS ACTIVITY';
                                let aDesc = `This update was flagged by the system (AI Score: ${h.anomaly_score})`;
                                if (h.anomaly_metrics && typeof h.anomaly_metrics === 'object') {
                                    if (h.anomaly_metrics.type) aType = h.anomaly_metrics.type.toUpperCase();
                                    if (h.anomaly_metrics.explanation) aDesc = h.anomaly_metrics.explanation;
                                }
                                anomalyTag = `<span style="color: #e74c3c; font-weight: bold; margin-left:8px; cursor: help; border-bottom: 1px dotted #e74c3c;" title="${aDesc}">⚠️ ${aType}</span>`;
                            }

                            let proofImagesHtml = '';
                            if (h.proof_images && Array.isArray(h.proof_images) && h.proof_images.length > 0) {
                                proofImagesHtml = '<div style="display: flex; gap: 5px; margin-top: 8px; flex-wrap: wrap;">';
                                h.proof_images.forEach(path => {
                                    const fullPath = `{{ asset('storage') }}/${path}`;
                                    proofImagesHtml += `
                                        <div style="cursor: pointer; position: relative; overflow: hidden; border-radius: 4px; border: 1px solid #ddd;" onclick="openLightbox('${fullPath}', 'Update from ${date}')">
                                            <img src="${fullPath}" style="width: 50px; height: 50px; object-fit: cover; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" />
                                        </div>`;
                                });
                                proofImagesHtml += '</div>';
                            } else if (h.proof_image_path) {
                                // Fallback for old single image
                                const fullPath = `{{ asset('storage') }}/${h.proof_image_path}`;
                                proofImagesHtml = `
                                    <div style="margin-top: 8px;">
                                        <a href="${fullPath}" target="_blank" style="display: inline-block;">
                                            <img src="${fullPath}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;" />
                                        </a>
                                    </div>`;
                            }

                            item.innerHTML = `
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                    <div>
                                        <strong style="color: var(--brand-dark);">+${h.progress_added_percent}% Progress</strong>
                                        <div style="font-size: 0.8rem; color: #666; margin-bottom: 4px;">Qty: ${h.accomplished_qty} ${task.unit || ''} ${anomalyTag}</div>
                                        <div style="font-size: 0.85rem; color: #475569; font-style: italic; background: rgba(241, 245, 249, 0.5); padding: 4px 8px; border-radius: 4px; margin-bottom: 4px; border-left: 2px solid #cbd5e1;">
                                            "${h.remarks || 'No remarks'}"
                                        </div>
                                        ${proofImagesHtml}
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 0.75rem; color: #999;">${date} by ${authorName}</div>
                                    </div>
                                </div>
                            `;
                        } else {
                            // Edit Request
                            let changesHtml = '<div style="font-size: 0.75rem; color: #d35400; margin-top: 2px;">';
                            for (let [key, val] of Object.entries(h.new_data)) {
                                if (key === 'cumulative_accomplished_qty') key = 'Accumulated Qty';
                                if (key === 'qty') key = 'Total Qty';
                                changesHtml += `<div>${key}: ${val}</div>`;
                            }
                            changesHtml += '</div>';

                            item.innerHTML = `
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                    <div>
                                        <strong style="color: #e67e22;">Activity Edited</strong>
                                        <div style="font-size: 0.75rem; color: #666;">Reason: ${h.reason || 'Manual adjustment'}</div>
                                        ${changesHtml}
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 0.75rem; color: #999;">${date} by ${authorName}</div>
                                        <div style="font-size: 0.7rem; color: #27ae60; font-weight: bold;">Approved</div>
                                    </div>
                                </div>
                            `;
                        }
                        historyList.appendChild(item);
                    });
                }
            }

            // Populate Proof Gallery
            const proofGallery = document.getElementById('taskModalProofGallery');
            const proofContainer = document.getElementById('taskModalProofGalleryContainer');
            if (proofGallery && proofContainer) {
                proofGallery.innerHTML = '';
                let allImages = [];
                if (task.updates) {
                    task.updates.forEach(u => {
                        const uDate = formatDate(u.created_at);
                        if (u.proof_images && Array.isArray(u.proof_images)) {
                            u.proof_images.forEach(img => {
                                allImages.push({ path: img, date: uDate, qty: u.accomplished_qty });
                            });
                        } else if (u.proof_image_path) {
                            allImages.push({ path: u.proof_image_path, date: uDate, qty: u.accomplished_qty });
                        }
                    });
                }

                if (allImages.length > 0) {
                    proofContainer.style.display = 'block';
                    allImages.forEach(img => {
                        const fullPath = `{{ asset('storage') }}/${img.path}`;
                        const div = document.createElement('div');
                        div.className = 'proof-thumb';
                        div.style.width = '60px';
                        div.style.height = '60px';
                        div.style.borderRadius = '8px';
                        div.style.overflow = 'hidden';
                        div.style.border = '2px solid #fff';
                        div.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
                        div.style.cursor = 'pointer';
                        div.onclick = () => openLightbox(fullPath, `Qty: ${img.qty} on ${img.date}`);
                        div.innerHTML = `<img src="${fullPath}" style="width:100%; height:100%; object-fit:cover;">`;
                        proofGallery.appendChild(div);
                    });
                } else {
                    proofContainer.style.display = 'none';
                }
            }

            // Populate Remarks
            const remarksList = document.getElementById('taskModalRemarksList');
            if (remarksList) {
                remarksList.innerHTML = '';
                const remarks = task.remarks || [];
                if (remarks.length === 0) {
                    remarksList.innerHTML = '<p style="font-size: 0.75rem; opacity: 0.5;">No remarks yet.</p>';
                } else {
                    remarks.forEach(r => {
                        const item = document.createElement('div');
                        const isOverride = r.remark.includes('Admin Override');
                        
                        item.style.padding = '6px 8px';
                        item.style.backgroundColor = isOverride ? 'rgba(231, 76, 60, 0.05)' : '#f8fafc';
                        item.style.border = isOverride ? '1px solid #e74c3c' : '1px solid #e2e8f0';
                        item.style.borderRadius = '6px';
                        item.style.marginBottom = '6px';
                        item.style.fontSize = '0.8rem';

                        const date = formatDate(r.created_at);
                        const author = r.user ? r.user.name : 'Unknown';
                        const overrideBadge = isOverride ? '<span style="color: #e74c3c; font-weight: bold; font-size: 0.65rem; background: rgba(231, 76, 60, 0.1); padding: 2px 4px; border-radius: 4px; margin-left: 5px;">⚠️ OVERRIDE</span>' : '';

                        item.innerHTML = `
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <strong style="color: var(--brand-dark); font-size: 0.75rem;">${author} ${overrideBadge}</strong>
                                <span style="color: var(--text-muted); font-size: 0.7rem;">${date}</span>
                            </div>
                            <div style="color: ${isOverride ? '#c0392b' : 'var(--brand-dark)'}; font-weight: ${isOverride ? '600' : 'normal'};">${r.remark}</div>
                        `;
                        remarksList.appendChild(item);
                    });
                }
            }

            // Control Remarks Form Visibility
            const remarkFormContainer = document.getElementById('addTaskRemarkFormContainer');
            if (remarkFormContainer) {
                // Admin is strictly Governance-Only and cannot add remarks
                if (currentUserRole !== 'Admin' && (currentUserRole === 'Engineer' || currentUserRole === 'Contractor' || currentUserRole === 'Client' || isSuperAdmin)) {
                    remarkFormContainer.style.display = 'block';
                    document.getElementById('remarkTaskId').value = task.id;
                    document.getElementById('newTaskRemark').value = '';
                } else {
                    remarkFormContainer.style.display = 'none';
                }
            }

            // Buttons Logic
            const btnUpdate = document.getElementById('btnUpdateActivity');
            const btnApprove = document.getElementById('btnApproveActivity');
            const btnEdit = document.getElementById('btnEditActivity');
            const approvedByContainer = document.getElementById('taskApprovedByContainer');

            if (btnUpdate) btnUpdate.style.display = 'none';
            if (btnApprove) btnApprove.style.display = 'none';
            if (btnEdit) btnEdit.style.display = 'none';
            if (approvedByContainer) approvedByContainer.style.display = 'none';

            if (task.status === 'todo') {
                if (btnUpdate) {
                    btnUpdate.innerText = 'Start/Update Activity';
                    // Admin and Client cannot update activities
                    if (currentUserRole !== 'Admin' && currentUserRole !== 'Client') {
                        btnUpdate.style.display = 'block';
                    }
                }
                // Admin cannot edit activities (View Only)
                if (btnEdit && currentUserRole !== 'Admin') btnEdit.style.display = 'block';
            } else if (task.status === 'in_progress') {
                if (btnUpdate) {
                    btnUpdate.innerText = 'Update Progress';
                    // Admin and Client cannot update activities
                    if (currentUserRole !== 'Admin' && currentUserRole !== 'Client') {
                        btnUpdate.style.display = 'block';
                    }
                }
                if (btnEdit && currentUserRole !== 'Admin') btnEdit.style.display = 'block';
            } else if (task.status === 'review') {
                // Only Engineer can Approve (Admin is View Only)
                if (btnApprove && currentUserRole === 'Engineer') {
                    btnApprove.style.display = 'block';
                }
                if (btnEdit && currentUserRole !== 'Admin') btnEdit.style.display = 'block';
            } else if (task.status === 'complete') {
                if (task.approved_by && approvedByContainer) {
                    document.getElementById('taskApprovedBy').innerText = task.approved_by;
                    approvedByContainer.style.display = 'block';
                }
            }

            // Fetch Pending Edit Requests
            fetch(`{{ url('/tasks') }}/${task.id}/edit-requests`)
                .then(res => res.json())
                .then(requests => {
                    const pending = requests.filter(r => r.status === 'pending');
                    const editsContainer = document.getElementById('pendingEditsContainer');
                    const editsDetails = document.getElementById('pendingEditDetails');

                    if (pending.length > 0) {
                        editsContainer.style.display = 'block';
                        editsDetails.innerHTML = `
                            <div class="space-y-4">
                                ${pending.map(r => {
                                    const changes = Object.entries(r.new_data).map(([key, val]) => {
                                        let oldVal = r.old_data[key] || 'N/A';
                                        // Format number if possible
                                        const formattedVal = !isNaN(val) && val !== "" ? parseFloat(val).toLocaleString() : val;
                                        const formattedOldVal = !isNaN(oldVal) && oldVal !== "N/A" ? parseFloat(oldVal).toLocaleString() : oldVal;
                                        return `
                                            <div class="flex justify-between items-center py-1.5 border-b border-amber-100 last:border-0">
                                                <span class="text-[10px] font-black text-amber-700/50 uppercase tracking-widest">${key.replace(/_/g, ' ')}</span>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[11px] text-gray-400 line-through">${formattedOldVal}</span>
                                                    <svg class="w-3 h-3 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                                    <span class="text-[11px] font-bold text-amber-900 bg-amber-100 px-2 py-0.5 rounded-md">${formattedVal}</span>
                                                </div>
                                            </div>`;
                                    }).join('');

                                    return `
                                        <div class="bg-white border border-amber-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition-shadow">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="h-7 w-7 rounded-full bg-amber-100 flex items-center justify-center text-[10px] shadow-inner font-bold text-amber-700">
                                                        ${r.user ? r.user.name.charAt(0).toUpperCase() : 'U'}
                                                    </div>
                                                    <div>
                                                        <div class="text-[11px] font-bold text-gray-800">${r.user ? r.user.name : 'Unknown User'}</div>
                                                        <div class="text-[9px] text-gray-400 font-medium uppercase tracking-tighter">${new Date(r.created_at).toLocaleDateString(undefined, {month:'short', day:'numeric', year:'numeric'})}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-4 bg-amber-50/30 rounded-xl p-3 border border-amber-50">
                                                ${changes}
                                            </div>

                                            <div class="mb-4">
                                                <div class="text-[9px] font-black text-amber-700/40 uppercase tracking-widest mb-1.5 ml-1">Reason for Edit</div>
                                                <div class="text-xs text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-100 italic leading-relaxed">
                                                    "${r.reason || 'No reason provided'}"
                                                </div>
                                            </div>

                                            ${isSuperAdmin ? `
                                                <div class="flex gap-2 pt-2 border-t border-gray-50">
                                                    <button onclick="handleApproveEdit(${r.id})" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-[10px] font-black py-2.5 rounded-xl transition-all uppercase tracking-widest shadow-sm active:scale-95">Approve</button>
                                                    <button onclick="handleRejectEdit(${r.id})" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-[10px] font-black py-2.5 rounded-xl transition-all uppercase tracking-widest shadow-sm active:scale-95">Reject</button>
                                                </div>
                                            ` : `
                                                <div class="flex items-center justify-center gap-2 py-2 bg-gray-50 rounded-xl border border-gray-100">
                                                    <span class="flex h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Awaiting Manager Approval</span>
                                                </div>
                                            `}
                                        </div>`;
                                }).join('')}
                            </div>
                        `;
                    } else {
                        editsContainer.style.display = 'none';
                    }
                })
                .catch(err => console.error('Error fetching edit requests:', err));

            detailsModal.style.display = 'block';
        }

        function closeTaskDetailsModal() {
            detailsModal.style.display = 'none';
            disableEditMode();
        }



        const updateModal = document.getElementById('updateProgressModal');
        const lockPhaseModal = document.getElementById('lockPhaseModal');
        const isPhaseLocked = {{ $phase->is_locked ? 'true' : 'false' }};

        function openUpdateProgressModal() {
            showUpdateProgressForm();
        }

        let sCurveChartInstance = null;

        function openLockPhaseModal() {
            // Find current phase data in currentPhases (updated from API)
            const phaseId = {{ $phase->id }};
            const phaseData = currentPhases.find(p => p.id == phaseId);
            
            if (phaseData) {
                const planned = phaseData.planned_progress || 0;
                const actual = phaseData.progress || 0;
                const variance = (actual - planned);
                const status = phaseData.schedule_status || { label: 'On Track', color: '#2ecc71', dot: '🟢' };

                document.getElementById('plannedProgressVal').innerText = planned + '%';
                document.getElementById('actualProgressVal').innerText = actual + '%';
                document.getElementById('varianceVal').innerText = (variance >= 0 ? '+' : '') + variance.toFixed(2) + '%';
                document.getElementById('varianceVal').style.color = variance < -10 ? '#e74c3c' : (variance < -2 ? '#f39c12' : '#2ecc71');
                
                const statusEl = document.getElementById('phaseScheduleStatus');
                statusEl.innerText = `${status.dot} ${status.label.toUpperCase()}`;
                statusEl.style.backgroundColor = status.color;

                // --- Generate S-Curve Chart ---
                renderSCurveChart(phaseData);
            }

            populateConfirmationActivitiesList();
            lockPhaseModal.style.display = 'block';
        }

        function renderSCurveChart(phaseData) {
            const start = phaseData.start_date ? new Date(phaseData.start_date.split('T')[0]) : null;
            const end = phaseData.end_date ? new Date(phaseData.end_date.split('T')[0]) : null;

            if (!start || !end) return;

            // Generate planned S-curve labels (monthly breakpoints from start to end)
            const labels = [];
            const plannedPoints = [];
            
            const totalMs = end - start;
            const steps = 10; // 10 data points along the timeline
            
            for (let i = 0; i <= steps; i++) {
                const t = i / steps;
                const date = new Date(start.getTime() + t * totalMs);
                labels.push(date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: '2-digit' }));
                // S-curve formula: slow-fast-slow using cubic easing
                const sCurveVal = t < 0.5
                    ? 4 * t * t * t
                    : 1 - Math.pow(-2 * t + 2, 3) / 2;
                plannedPoints.push(Math.round(sCurveVal * 100 * 10) / 10);
            }

            // Build actual progress points from tasks in currentTasks
            // Gather unique update dates and cumulative actual progress
            const now = new Date();
            now.setHours(0, 0, 0, 0);
            const cutoffDate = end < now ? end : now;

            // Use task last_update_date and progress to approximate actual at TODAY (or phase end if past)
            let actualPoints = new Array(steps + 1).fill(null);

            // Mark today's actual progress at proportional position
            if (totalMs > 0) {
                const elapsedMs = cutoffDate - start;
                const todayRatio = Math.max(0, Math.min(1, elapsedMs / totalMs));
                const todayIndex = Math.round(todayRatio * steps);
                const actualNow = phaseData.progress || 0;
                
                // Set points: 0 at start, actualNow at today
                actualPoints[0] = 0;
                for (let i = 1; i <= todayIndex; i++) {
                    const ratio = i / todayIndex;
                    actualPoints[i] = Math.round(ratio * actualNow * 10) / 10;
                }
            }

            const ctx = document.getElementById('sCurveChart').getContext('2d');
            if (sCurveChartInstance) {
                sCurveChartInstance.destroy();
            }
            sCurveChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Planned (S-Curve)',
                            data: plannedPoints,
                            borderColor: '#0056A3',
                            backgroundColor: 'rgba(0, 86, 163, 0.07)',
                            borderWidth: 2,
                            pointRadius: 2,
                            tension: 0.4,
                            fill: true,
                        },
                        {
                            label: 'Actual Progress',
                            data: actualPoints,
                            borderColor: '#FF8200',
                            backgroundColor: 'rgba(255, 130, 0, 0.15)',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            tension: 0.3,
                            fill: true,
                            spanGaps: false,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: { font: { size: 10, weight: '700' }, boxWidth: 12, padding: 10 }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y !== null ? ctx.parsed.y + '%' : 'N/A'}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: { callback: v => v + '%', font: { size: 9 }, maxTicksLimit: 6 },
                            grid: { color: 'rgba(0,0,0,0.04)' }
                        },
                        x: {
                            ticks: { font: { size: 8 }, maxRotation: 30, maxTicksLimit: 6 },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        function closeLockPhaseModal() {
            lockPhaseModal.style.display = 'none';
        }

        function togglePhaseLock() {
            const url = "{{ route('workspace.api.phases.toggle-lock', [$project, $phase]) }}";
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
                .then(async res => {
                    if (res.status === 419 || res.status === 401) {
                        SysAlert('Session expired. Please refresh the page.', 'Expired', 'warning');
                        return;
                    }
                    if (!res.ok) {
                        const errData = await res.json().catch(() => ({}));
                        throw new Error(errData.message || 'Lock toggle failed');
                    }
                    return res.json();
                })
                .then(data => {
                    if (!data) return;
                    SysAlert('Phase locked status updated to: ' + (data.is_locked ? 'Locked' : 'Unlocked'), 'Success', 'success');
                    window.location.reload();
                })
                .catch(err => {
                    console.error(err);
                    SysAlert(err.message || 'Error toggling phase lock', 'Error', 'danger');
                });
        }

        function populateConfirmationActivitiesList() {
            const listContainer = document.getElementById('confirmationActivitiesList');
            if (!listContainer) return;

            listContainer.innerHTML = '';

            if (currentTasks.length === 0) {
                listContainer.innerHTML = '<p style="text-align: center; padding: 10px; opacity: 0.6;">No activities found.</p>';
                return;
            }

            currentTasks.forEach(task => {
                const item = document.createElement('div');
                item.style.padding = '10px 12px';
                item.style.borderBottom = '1px solid rgba(255,255,255,0.05)';
                item.style.display = 'flex';
                item.style.justifyContent = 'space-between';
                item.style.alignItems = 'center';
                item.style.borderRadius = '4px';
                item.style.marginBottom = '2px';

                // Highlight the currently selected task
                if (selectedTask && task.id == selectedTask.id) {
                    item.style.backgroundColor = 'rgba(255,255,255,0.1)';
                    item.style.borderLeft = '3px solid var(--brand-orange)';
                }

                const priorityInfo = calculateActivityLevel(task);

                item.innerHTML = `
                    <div style="flex: 1;">
                        <div style="font-weight: bold; font-size: 0.9rem; color: #fff;">${task.title}</div>
                        <div style="font-size: 0.75rem; color: var(--brand-orange); display: flex; items-center gap-2">
                            <span>${formatItemNo(task.item_no)}</span>
                            <span style="opacity: 0.8; display: flex; items-center gap-1">
                                <span>${priorityInfo.dot}</span>
                                <span>${priorityInfo.level}</span>
                            </span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.9rem; font-weight: bold; color: var(--primary-color);">${task.progress || 0}%</div>
                        <div style="font-size: 0.7rem; opacity: 0.6;">Progress</div>
                    </div>
                `;
                listContainer.appendChild(item);
            });
        }

        function showUpdateProgressForm() {
            console.log('Opening Update Progress Form');
            if (!selectedTask) {
                console.error('No selected task!');
                SysAlert('Error: No task selected.', 'Error', 'danger');
                return;
            }
            try {
                // detailsModal might already be closed, but just in case
                closeTaskDetailsModal();

                document.getElementById('updateTaskId').value = selectedTask.id;
                document.getElementById('updateTaskTitle').innerText = selectedTask.title;
                document.getElementById('updateTotalQty').innerText = selectedTask.qty || 1;
                document.getElementById('updateCurrentProgress').innerText = selectedTask.progress || 0;
                document.getElementById('updateCumulativeQty').innerText = selectedTask.cumulative_accomplished_qty || 0;

                // Reset form
                const form = document.getElementById('updateProgressForm');
                if (form) form.reset();

                // Set default historical date to activity start date if available
                const dateInput = document.getElementById('updateDate');
                if (dateInput && selectedTask.assigned_date) {
                    dateInput.value = selectedTask.assigned_date.split('T')[0].split(' ')[0];
                }

                document.getElementById('updateActualAmount').value = '0';

                // Reset previews
                const previewToday = document.getElementById('previewTodayProgress');
                const previewNewTotal = document.getElementById('previewNewTotalProgress');

                if (previewToday) previewToday.innerText = '0%';
                if (previewNewTotal) previewNewTotal.innerText = (selectedTask.progress || 0) + '%';

                const imagePreview = document.getElementById('updateImagePreviewContainer');
                if (imagePreview) imagePreview.innerHTML = '';

                updateModal.style.display = 'block';
            } catch (e) {
                console.error('Error opening form:', e);
                SysAlert('Error opening form: ' + e.message, 'Error', 'danger');
            }
        }

        function closeUpdateProgressModal() {
            updateModal.style.display = 'none';
        }

        function calculateUpdatePreview() {
            const rawVal = document.getElementById('updateAccomplishedQty').value;
            const accQty = parseFloat(cleanNumberInput(rawVal)) || 0;

            const totalQty = parseFloat(selectedTask.qty) || 1;
            const currentCumQty = parseFloat(selectedTask.cumulative_accomplished_qty) || 0;

            const newCumQty = currentCumQty + accQty;

            const newProgress = Math.min(100, (newCumQty / totalQty) * 100);
            const todayProgress = (accQty / totalQty) * 100; // Contribution of this update

            const previewToday = document.getElementById('previewTodayProgress');
            const previewNewTotal = document.getElementById('previewNewTotalProgress');

            if (previewToday) previewToday.innerText = todayProgress.toFixed(1) + '%';
            if (previewNewTotal) {
                previewNewTotal.innerText = newProgress.toFixed(1) + '%';
                if (newCumQty > totalQty) {
                    previewNewTotal.style.color = '#ef4444'; // text-red-500
                    previewNewTotal.title = 'Warning: Exceeds total quantity';
                } else {
                    previewNewTotal.style.color = '';
                    previewNewTotal.title = '';
                }
            }

            // Auto-calculate expected amount based on quantity proportion
            const totalAmount = parseFloat(selectedTask.amount) || 0;
            const expectedAmount = totalQty > 0 ? (accQty / totalQty) * totalAmount : 0;

            // Format number input with commas
            const amountInput = document.getElementById('updateActualAmount');
            if (amountInput) {
                // If they manually cleared it or want to type 0, don't brutally override if they are actively typing in it, 
                // but for a simple implementation, we'll just auto-fill whenever Qty changes.
                // We'll use a simple format function the system already relies on.
                amountInput.value = expectedAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        }

        function handleUpdateProgress(e) {
            console.log('handleUpdateProgress called! e:', e);
            e.preventDefault();
            const taskId = document.getElementById('updateTaskId').value;
            console.log('Submitting task ID:', taskId);
            const formData = new FormData();

            const accomplishedQty = parseFloat(cleanNumberInput(document.getElementById('updateAccomplishedQty').value)) || 0;
            const currentCumQty = parseFloat(selectedTask.cumulative_accomplished_qty) || 0;
            const totalQty = parseFloat(selectedTask.qty) || 0;

            if (accomplishedQty > 0 && (currentCumQty + accomplishedQty) > totalQty) {
                // Check if user is admin (simplified check, server will strictly enforce)
                const isProjectOwner = {{ $project->user_id }} == {{ auth()->id() }};
                if (!isProjectOwner) {
                    SysAlert(`Cannot exceed total activity quantity of ${totalQty}. Current cumulative is ${currentCumQty}.`, 'Limit Exceeded', 'warning');
                    return;
                }
            }

            const actualAmount = parseFloat(cleanNumberInput(document.getElementById('updateActualAmount').value)) || 0;
            const remarks = document.getElementById('updateRemarks').value;

            if (actualAmount <= 0) {
                SysAlert('Actual amount must be greater than 0.', 'Validation Error', 'warning');
                return;
            }

            formData.append('task_id', document.getElementById('updateTaskId').value);
            formData.append('accomplished_qty', accomplishedQty);
            formData.append('actual_amount', actualAmount);
            formData.append('remarks', remarks);

            const dateInput = document.getElementById('updateDate');
            if (dateInput && dateInput.value) {
                formData.append('update_date', dateInput.value);
            }

            const fileInput = document.getElementById('updateProofImages');
            if (fileInput && fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    formData.append('proof_image[]', fileInput.files[i]);
                }
            }

            fetch(`{{ url('/tasks') }}/${taskId}/progress`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(async res => {
                    if (!res.ok) {
                        let errMsg = 'Update failed';
                        try {
                            const errData = await res.json();
                            errMsg = errData.message || errMsg;
                        } catch (e) {
                            errMsg = `Server error (${res.status})`;
                        }
                        throw new Error(errMsg);
                    }
                    return res.json();
                })
                .then(updatedTask => {
                    // Update local task
                    const idx = currentTasks.findIndex(t => t.id == updatedTask.id);
                    if (idx !== -1) currentTasks[idx] = updatedTask;
                    else currentTasks.push(updatedTask); // Should likely be there

                    SysAlert('Progress updated!', 'Success', 'success');
                    closeUpdateProgressModal();
                    fetchTasks(); // Reload to be sure
                    window.dispatchEvent(new CustomEvent('refresh-notifications'));
                })
                .catch(err => {
                    console.error("Submit Update Error:", err);
                    SysAlert('Error: ' + err.message, 'Error', 'danger');
                });
        }

        function approveActivity() {
            if (!selectedTask) return;

            SysConfirm('Approve this activity? It will be marked as Complete.', () => {
                fetch(`{{ url('/tasks') }}/${selectedTask.id}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                    .then(res => {
                        if (!res.ok) throw new Error('Approval failed');
                        return res.json();
                    })
                    .then(updatedTask => {
                        SysAlert('Activity Approved!', 'Success', 'success');
                        closeTaskDetailsModal();
                        fetchTasks();
                    })
                    .catch(err => SysAlert('Error: ' + err.message, 'Error', 'danger'));
            }, 'Approve Activity', 'info', 'Approve');
        }

        function handleApproveEdit(requestId) {
            SysConfirm('Approve these changes and update the activity?', () => {
                fetch(`{{ url('/edit-requests') }}/${requestId}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                    .then(res => {
                        if (!res.ok) throw new Error('Approval failed');
                        return res.json();
                    })
                    .then(data => {
                        SysAlert('Changes applied!', 'Success', 'success');
                        closeTaskDetailsModal();
                        fetchTasks();
                        window.dispatchEvent(new CustomEvent('refresh-notifications'));
                    })
                    .catch(err => SysAlert('Error: ' + err.message, 'Error', 'danger'));
            }, 'Approve Changes', 'success', 'Approve');
        }

        function handleRejectEdit(requestId) {
            SysConfirm('Reject these changes?', () => {
                fetch(`{{ url('/edit-requests') }}/${requestId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                    .then(res => {
                        if (!res.ok) throw new Error('Rejection failed');
                        return res.json();
                    })
                    .then(() => {
                        SysAlert('Edit request rejected.', 'Rejected', 'info');
                        closeTaskDetailsModal();
                        fetchTasks();
                    })
                    .catch(err => SysAlert('Error: ' + err.message, 'Error', 'danger'));
            }, 'Reject Changes', 'danger', 'Reject');
        }

        function deleteProgressUpdate(taskId, updateId) {
            if (!confirm('Are you sure you want to delete this specific progress update? The task and project progress will be automatically recalculated.')) return;

            fetch(`{{ url('/tasks') }}/${taskId}/progress/${updateId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Delete failed');
                    return res.json();
                })
                .then(data => {
                    SysAlert('Update deleted and progress recalculated!', 'Success', 'success');

                    // Update the local task data
                    if (data.task) {
                        const idx = currentTasks.findIndex(t => t.id == data.task.id);
                        if (idx !== -1) {
                            currentTasks[idx] = data.task;
                            // Refresh the modal content to show the remaining history
                            openTaskDetailsModal(currentTasks[idx]);
                        }
                    }

                    fetchTasks(); // Reload dashboard numbers
                })
                .catch(err => SysAlert('Error: ' + err.message, 'Error', 'danger'));
        }

        function handleAddTaskRemark(e) {
            e.preventDefault();
            const taskId = document.getElementById('remarkTaskId').value;
            const remarkText = document.getElementById('newTaskRemark').value;
            const submitBtn = e.target.querySelector('button[type="submit"]');

            if (!remarkText.trim()) return;

            submitBtn.disabled = true;
            submitBtn.innerText = '...';

            fetch(`{{ url('/tasks') }}/${taskId}/remarks`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ remark: remarkText })
            })
                .then(res => {
                    if (!res.ok) throw new Error('Failed to add remark');
                    return res.json();
                })
                .then(newRemark => {
                    // Update local task state
                    const idx = currentTasks.findIndex(t => t.id == taskId);
                    if (idx !== -1) {
                        if (!currentTasks[idx].remarks) currentTasks[idx].remarks = [];
                        currentTasks[idx].remarks.push(newRemark);

                        // Re-render modal to show new remark
                        openTaskDetailsModal(currentTasks[idx]);
                    }
                    document.getElementById('newTaskRemark').value = '';
                })
                .catch(err => SysAlert('Error adding remark: ' + err.message, 'Error', 'danger'))
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Add';
                });
        }

        // Add Task Logic (restoring generic handling)
        const addTaskModal = document.getElementById('addTaskModal');
        function openAddTaskModal() {
            if (isPhaseLocked) {
                SysAlert('Cannot add activity. This phase is currently locked.', 'Phase Locked', 'warning');
                return;
            }
            // Populate predecessors
            const predSelect = document.getElementById('newTaskPredecessors');
            if (predSelect) {
                predSelect.innerHTML = currentTasks.map(t =>
                    `<option value="${t.id}">${t.item_no || ''} ${t.title || t.description}</option>`
                ).join('');
            }
            addTaskModal.style.display = 'block';
        }
        function closeAddTaskModal() {
            addTaskModal.style.display = 'none';
            // Reset custom displays and hidden inputs
            document.getElementById('newTaskItemNoDisplay').innerHTML = 'Select from DPWH...';
            document.getElementById('newTaskItemNo').value = '';
            document.getElementById('newTaskDescDisplay').innerText = 'Select from DPWH...';
            document.getElementById('newTaskDesc').value = '';
            document.getElementById('newTaskUnitDisplay').innerText = 'Unit';
            document.getElementById('newTaskUnit').value = '';
        }

        function handleNewTask(e) {
            e.preventDefault();
            const predSelect = document.getElementById('newTaskPredecessors');
            const selectedPreds = Array.from(predSelect.selectedOptions).map(o => o.value);

            const taskData = {
                phase_id: document.getElementById('newTaskPhase').value,
                item_no: document.getElementById('newTaskItemNo').value,
                description: document.getElementById('newTaskDesc').value,
                qty: cleanNumberInput(document.getElementById('newTaskQty').value),
                unit: document.getElementById('newTaskUnit').value,
                amount: cleanNumberInput(document.getElementById('newTaskAmount').value),
                assigned_date: document.getElementById('newTaskAssignedDate').value,
                due_date: document.getElementById('newTaskDueDate').value,
                status: 'todo',
                progress: 0,
                is_spl: document.getElementById('newTaskIsSpl').checked,
                dependencies: selectedPreds
            };

            fetch(storeTaskUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(taskData)
            })
                .then(async res => {
                    if (!res.ok) {
                        const errData = await res.json().catch(() => ({}));
                        let errMsg = 'Create failed';
                        if (errData.errors) {
                            errMsg = Object.values(errData.errors).flat().join('\n');
                        } else if (errData.message) {
                            errMsg = errData.message;
                        } else {
                            errMsg = `Server error (${res.status})`;
                        }
                        throw new Error(errMsg);
                    }
                    return res.json();
                })
                .then(() => {
                    SysAlert('Activity Created', 'Success', 'success');
                    activitiesConfirmed = false; // Reset confirmation if data changed
                    closeAddTaskModal();
                    fetchTasks();
                    e.target.reset();
                })
                .catch(err => SysAlert(err.message, 'Error', 'danger'));
        }

        const addPhaseModal = document.getElementById('addPhaseModal');
        function openAddPhaseModal() {
            addPhaseModal.style.display = 'block';
        }
        function closeAddPhaseModal() {
            addPhaseModal.style.display = 'none';
        }

        function handleAddPhase(e) {
            e.preventDefault();
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerText = 'Creating...';

            const phaseData = {
                name: document.getElementById('newPhaseName').value,
                start_date: document.getElementById('newPhaseStartDate').value || null,
                end_date: document.getElementById('newPhaseEndDate').value || null
            };

            fetch('{{ route('workspace.api.phases.store', $project) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(phaseData)
            })
                .then(res => {
                    if (!res.ok) throw new Error('Failed to create phase');
                    return res.json();
                })
                .then(() => {
                    SysAlert('Phase created successfully!', 'Success', 'success');
                    closeAddPhaseModal();
                    fetchTasks(); // Refresh list to get new phases
                    e.target.reset();
                })
                .catch(err => SysAlert(err.message, 'Error', 'danger'))
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Create Phase';
                });
        }

        window.onclick = function (event) {
            // Disabled click outside to close as per requirement
        }

        // --- DPWH Browser Logic ---
        let browserData = {
            step: 1, volumes: [], divisions: [], parts: [], items: [], payItems: [], searchTimer: null,
            selection: { volume: null, division: null, part: null, item_no: null }
        };

        async function openBrowser() {
            document.getElementById('dpwhBrowserModal').style.display = 'flex';
            document.getElementById('dpwhBrowserModal').style.alignItems = 'center';
            document.getElementById('dpwhBrowserModal').style.justifyContent = 'center';
            setBrowserStep(1);
            if (browserData.volumes.length === 0) {
                const res = await fetch('{{ route('api.dpwh-items.volumes') }}', {
                    headers: { 'Accept': 'application/json' }
                });
                browserData.volumes = await res.json().catch(() => []);
                renderBrowserList('volume', browserData.volumes, selectVolume);
            } else {
                renderBrowserList('volume', browserData.volumes, selectVolume);
            }
        }

        function closeBrowser() {
            document.getElementById('dpwhBrowserModal').style.display = 'none';
            document.getElementById('dpwhSearchQuery').value = '';
            document.getElementById('dpwhSearchResults').style.display = 'none';
        }

        let searchTimeout;
        window.debounceSearch = function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(window.searchDPWH, 500);
        }

        window.searchDPWH = async function () {
            const query = document.getElementById('dpwhSearchQuery').value.trim();
            const resultsContainer = document.getElementById('dpwhSearchResults');
            if (query.length < 2) {
                resultsContainer.style.display = 'none';
                // Show the default browsing steps again if search is cleared
                document.getElementById('browser-step-' + browserData.step).style.display = 'block';
                document.querySelector('.browser-nav-header').style.display = 'block';
                return;
            }

            // Hide normal browsing view while searching
            for (let i = 1; i <= 5; i++) {
                document.getElementById('browser-step-' + i).style.display = 'none';
            }
            document.querySelector('.browser-nav-header').style.display = 'none';

            resultsContainer.innerHTML = '<div style="padding: 10px; text-align: center; color: #999;">Searching...</div>';
            resultsContainer.style.display = 'block';

            try {
                const res = await fetch(`{{ route('api.dpwh-items.search') }}?q=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const items = await res.json().catch(() => []);

                resultsContainer.innerHTML = '';
                if (items.length === 0) {
                    resultsContainer.innerHTML = '<div style="padding: 10px; text-align: center; color: #999;">No items found.</div>';
                    return;
                }

                items.forEach(item => {
                    const div = document.createElement('div');
                    div.style.padding = '10px';
                    div.style.borderBottom = '1px solid #eee';
                    div.style.cursor = 'pointer';
                    div.style.display = 'flex';
                    div.style.justifyContent = 'space-between';
                    div.style.alignItems = 'center';

                    const extra = getExtraDetails(item);
                    let infoHtml = '';
                    if (item.part || item.division) {
                        let partText = item.part ? 'Part ' + item.part : '';
                        let separator = (item.part && item.division) ? ' - ' : '';
                        let divText = item.division ? item.division : '';
                        infoHtml += '<br><small style="color:var(--brand-orange); font-weight:bold;">' + partText + separator + divText + '</small>';
                    }
                    if (extra.thickness) infoHtml += `<br><small style="color:#555">Thickness/Size: ${extra.thickness}</small>`;
                    if (extra.material) infoHtml += `<br><small style="color:#555">Material: ${extra.material}</small>`;

                    div.innerHTML = `<div><strong>${formatItemNo(getFullItemNo(item, 'pay_item_no'))}</strong><br><small>${item.description}</small>${infoHtml}<br><small style="color:#666">Unit: ${item.unit || 'N/A'}</small></div><span style="color:var(--brand-blue); font-weight:bold;">+ Add</span>`;

                    div.onclick = () => {
                        addActivityFromBrowser(item);
                        closeBrowser();
                    };

                    div.onmouseover = () => div.style.backgroundColor = '#f1f5f9';
                    div.onmouseout = () => div.style.backgroundColor = 'transparent';

                    resultsContainer.appendChild(div);
                });
            } catch (error) {
                console.error('Search error:', error);
                resultsContainer.innerHTML = '<div style="padding: 10px; text-align: center; color: red;">Error searching items.</div>';
            }
        }

        async function handleDpwhUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const uploadBtn = event.target.nextElementSibling;
            const originalText = uploadBtn.innerHTML;

            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading & Importing...';

            const formData = new FormData();
            formData.append('file', file);

            try {
                const response = await fetch('{{ route('api.dpwh-items.upload') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    SysAlert('DPWH data updated successfully!', 'Success', 'success');
                    // Reset the browser state to force a reload from the new data
                    browserData.volumes = [];
                    setBrowserStep(1);
                    closeBrowser();
                    openBrowser(); // Re-open to fetch fresh volumes
                } else {
                    throw new Error(result.message || 'Failed to upload and import data.');
                }
            } catch (error) {
                console.error('Upload Error:', error);
                SysAlert('Error: ' + error.message, 'Error', 'danger');
            } finally {
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = originalText;
                event.target.value = ''; // Reset input
            }
        }

        function setBrowserStep(step) {
            browserData.step = step;
            for (let i = 1; i <= 5; i++) {
                document.getElementById('browser-step-' + i).style.display = i === step ? 'block' : 'none';
            }
            // Update Nav
            document.getElementById('nav-volume').style.display = step > 1 ? 'inline' : 'none';
            if (step > 1) document.getElementById('nav-volume').querySelector('span').innerText = browserData.selection.volume;

            if (browserData.selection.volume === 'III') {
                document.getElementById('nav-division').style.display = step > 2 ? 'inline' : 'none';
                if (step > 2) document.getElementById('nav-division').querySelector('span').innerText = browserData.selection.division?.substring(0, 20) + '...';
                document.getElementById('nav-part').style.display = step > 3 ? 'inline' : 'none';
                if (step > 3) document.getElementById('nav-part').querySelector('span').innerText = browserData.selection.part?.substring(0, 20) + '...';
            } else {
                document.getElementById('nav-division').style.display = 'none';
                document.getElementById('nav-part').style.display = step > 3 ? 'inline' : 'none';
                if (step > 3) document.getElementById('nav-part').querySelector('span').innerText = browserData.selection.part?.substring(0, 20) + '...';
            }
        }

        function renderBrowserList(type, items, clickHandler) {
            const container = document.getElementById('browser-list-' + type);
            container.innerHTML = '';
            if (items.length === 0) {
                container.innerHTML = '<div style="padding: 20px; text-align: center; color: #999;">Loading...</div>';
                return;
            }
            items.forEach(item => {
                const div = document.createElement('div');
                div.style.padding = '10px';
                div.style.border = '1px solid #ddd';
                div.style.borderRadius = '4px';
                div.style.cursor = 'pointer';
                div.style.display = 'flex';
                div.style.justifyContent = 'space-between';
                div.style.alignItems = 'center';

                if (type === 'item') {
                    div.innerHTML = `<div><strong>Item ${formatItemNo(getFullItemNo(item, 'item_no'))}</strong><br><small>${item.item_title}</small></div><span>&rarr;</span>`;
                    div.onclick = () => clickHandler(item.item_no);
                } else if (type === 'payitem') {
                    // Extract extra details (thickness/size) to show before the unit
                    const extra = getExtraDetails(item);
                    let infoHtml = '';
                    if (extra.thickness) infoHtml += `<br><small style="color:#555">Thickness/Size: ${extra.thickness}</small>`;
                    if (extra.material) infoHtml += `<br><small style="color:#555">Material: ${extra.material}</small>`;

                    div.innerHTML = `<div><strong>${formatItemNo(getFullItemNo(item, 'pay_item_no'))}</strong><br><small>${item.description}</small>${infoHtml}<br><small style="color:#666">Unit: ${item.unit || 'N/A'}</small></div><span style="color:var(--brand-blue); font-weight:bold;">+ Add</span>`;
                    div.onclick = () => clickHandler(item);
                } else {
                    const text = type === 'volume' ? 'Volume ' + item : item;
                    div.innerHTML = `<span>${text}</span><span>&rarr;</span>`;
                    div.onclick = () => clickHandler(item);
                }

                div.onmouseover = () => div.style.backgroundColor = '#f1f5f9';
                div.onmouseout = () => div.style.backgroundColor = 'transparent';
                container.appendChild(div);
            });
        }

        async function selectVolume(vol) {
            browserData.selection.volume = vol;
            if (vol === 'III') {
                setBrowserStep(2);
                renderBrowserList('division', [], null);
                const res = await fetch(`{{ route('api.dpwh-items.divisions') }}?volume=${vol}`, {
                    headers: { 'Accept': 'application/json' }
                });
                browserData.divisions = await res.json().catch(() => []);
                renderBrowserList('division', browserData.divisions, selectDivision);
            } else {
                setBrowserStep(3);
                renderBrowserList('part', [], null);
                const res = await fetch(`{{ route('api.dpwh-items.parts') }}?volume=${vol}`, {
                    headers: { 'Accept': 'application/json' }
                });
                browserData.parts = await res.json().catch(() => []);
                renderBrowserList('part', browserData.parts, selectPart);
            }
        }

        async function selectDivision(div) {
            browserData.selection.division = div;
            setBrowserStep(3);
            renderBrowserList('part', [], null);
            const res = await fetch(`{{ route('api.dpwh-items.parts') }}?volume=${browserData.selection.volume}&division=${encodeURIComponent(div)}`, {
                headers: { 'Accept': 'application/json' }
            });
            browserData.parts = await res.json().catch(() => []);
            renderBrowserList('part', browserData.parts, selectPart);
        }

        async function selectPart(part) {
            browserData.selection.part = part;
            const res = await fetch(`{{ route('api.dpwh-items.items') }}?volume=${browserData.selection.volume}&part=${encodeURIComponent(part)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const fetchedItems = await res.json().catch(() => []);

            if (fetchedItems.length === 0) {
                setBrowserStep(5);
                renderBrowserList('payitem', [], null);
                const payRes = await fetch(`{{ route('api.dpwh-items.pay-items') }}?volume=${browserData.selection.volume}&part=${encodeURIComponent(part)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                browserData.payItems = await payRes.json().catch(() => []);
                renderBrowserList('payitem', browserData.payItems, addActivityFromBrowser);
            } else {
                setBrowserStep(4);
                browserData.items = fetchedItems;
                renderBrowserList('item', browserData.items, selectItem);
            }
        }

        async function selectItem(itemNo) {
            browserData.selection.item_no = itemNo;
            setBrowserStep(5);
            renderBrowserList('payitem', [], null);
            const res = await fetch(`{{ route('api.dpwh-items.pay-items') }}?volume=${browserData.selection.volume}&part=${encodeURIComponent(browserData.selection.part)}&item_no=${itemNo}`, {
                headers: { 'Accept': 'application/json' }
            });
            browserData.payItems = await res.json().catch(() => []);
            renderBrowserList('payitem', browserData.payItems, addActivityFromBrowser);
        }

        function addActivityFromBrowser(item) {
            const fullNo = getFullItemNo(item, 'pay_item_no');

            // Build the description from its base plus extra details for the input field
            const extra = getExtraDetails(item);
            let descParts = [item.description || item.item_title || ''];
            if (extra.thickness) descParts.push(extra.thickness);
            if (extra.material) descParts.push(extra.material);
            const desc = descParts.join(' ');

            const unit = item.unit || '';

            // Update Hidden Inputs for form submission
            document.getElementById('newTaskItemNo').value = fullNo;
            document.getElementById('newTaskDesc').value = desc;
            document.getElementById('newTaskUnit').value = unit;

            // Update Visual Displays
            document.getElementById('newTaskItemNoDisplay').innerHTML = formatItemNo(fullNo);
            document.getElementById('newTaskDescDisplay').innerText = desc;
            document.getElementById('newTaskUnitDisplay').innerText = unit;

            closeBrowser();
        }

        function getFullItemNo(item, defaultField = 'pay_item_no') {
            let itemNo = (item[defaultField] || item.item_no || '').trim();
            if (item.raw_data) {
                // Suffix is typically in index 1 of the row.
                // Handle both Array and Object (JSON might decode to object if indices are sparse)
                const raw = item.raw_data;
                const baseItemNo = (raw[0] || '').toString().trim();
                const suffix = (raw[1] || '').toString().trim();

                // If we have a suffix and it's a short string (usually 1-2 chars)
                if (suffix && suffix.length <= 2 && /[a-z]/i.test(suffix)) {
                    // Use baseItemNo from raw[0] if it looks valid, otherwise use the itemNo we already have
                    const base = (baseItemNo && baseItemNo.length > 1) ? baseItemNo : itemNo;
                    return base + suffix;
                }
            }
            return itemNo;
        }

        function getExtraDetails(item) {
            let thickness = '';
            let material = '';

            // If we have raw_data, map precisely to indices: 3 = Thickness/Size, 4 & 5 = Material
            if (item.raw_data) {
                const raw = item.raw_data;
                thickness = (raw[3] || '').toString().trim();

                const mat1 = (raw[4] || '').toString().trim();
                const mat2 = (raw[5] || '').toString().trim();

                let mats = [];
                if (mat1) mats.push(mat1);
                if (mat2) mats.push(mat2);
                if (mats.length > 0) material = mats.join(' ');
            }
            return { thickness, material };
        }

        function formatItemNo(itemNo) {
            if (!itemNo) return 'N/A';
            // Regex to find only trailing letters and wrap them in <sub>
            return itemNo.replace(/([a-z]+)$/i, '<sub>$1</sub>');
        }

        function debounceSearch() {
            clearTimeout(browserData.searchTimer);
            browserData.searchTimer = setTimeout(searchDpwhItems, 300);
        }

        async function searchDpwhItems() {
            const query = document.getElementById('dpwhSearchQuery').value;
            const resultsDiv = document.getElementById('dpwhSearchResults');
            if (query.length < 2) {
                resultsDiv.style.display = 'none';
                return;
            }
            const res = await fetch(`{{ route('api.dpwh-items.search') }}?q=${encodeURIComponent(query)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const results = await res.json().catch(() => []);

            resultsDiv.innerHTML = '';
            if (results.length > 0) {
                resultsDiv.style.display = 'block';
                results.forEach(item => {
                    const div = document.createElement('div');
                    div.style.padding = '8px 10px';
                    div.style.borderBottom = '1px solid #eee';
                    div.style.cursor = 'pointer';
                    const fullNo = getFullItemNo(item, 'pay_item_no');
                    const extra = getExtraDetails(item);
                    let descParts = [item.description || item.item_title || ''];
                    if (extra.thickness) descParts.push(`(${extra.thickness})`);
                    if (extra.material) descParts.push(`[${extra.material}]`);
                    const compiledDesc = descParts.join(' ');

                    div.innerHTML = `<strong>${formatItemNo(fullNo)}</strong>: <span style="font-size: 0.85em">${compiledDesc}</span> <span style="float:right; color:#999; font-size: 0.8em">${item.volume} - ${item.part}</span>`;
                    div.onclick = () => {
                        addActivityFromBrowser(item);
                        resultsDiv.style.display = 'none';
                        document.getElementById('dpwhSearchQuery').value = '';
                    };
                    div.onmouseover = () => div.style.backgroundColor = '#f1f5f9';
                    div.onmouseout = () => div.style.backgroundColor = 'transparent';
                    resultsDiv.appendChild(div);
                });
            } else {
                resultsDiv.style.display = 'none';
            }
        }

        // --- Restored Edit/Delete Functions ---
        function enableEditMode() {
            if (isPhaseLocked) {
                SysAlert('Cannot edit activity details. This phase is currently locked.', 'Phase Locked', 'warning');
                return;
            }
            document.getElementById('taskViewMode').style.display = 'none';
            document.getElementById('taskEditMode').style.display = 'block';

            // Populate Edit Form
            if (selectedTask) {
                // Populate predecessors (exclude self)
                const predSelect = document.getElementById('editTaskPredecessors');
                if (predSelect) {
                    const currentPredIds = (selectedTask.predecessors || []).map(p => p.id);
                    predSelect.innerHTML = currentTasks
                        .filter(t => t.id !== selectedTask.id)
                        .map(t =>
                            `<option value="${t.id}" ${currentPredIds.includes(t.id) ? 'selected' : ''}>${t.item_no || ''} ${t.title || t.description}</option>`
                        ).join('');
                }

                const phaseSelect = document.getElementById('editTaskPhase');
                if (phaseSelect) {
                    phaseSelect.innerHTML = currentPhases.map(p =>
                        `<option value="${p.id}" style="background: #1a202c;" ${selectedTask.phase_id == p.id ? 'selected' : ''}>${p.name}</option>`
                    ).join('');
                }

                document.getElementById('editTaskItemNo').value = selectedTask.item_no || '';
                document.getElementById('editTaskStatus').value = selectedTask.status;
                document.getElementById('editTaskDesc').value = selectedTask.description || '';
                document.getElementById('editTaskQty').value = selectedTask.qty || 0;
                
                // Accumulated Qty Placeholder
                const currentCumQty = parseFloat(selectedTask.cumulative_accomplished_qty || 0);
                const cumQtyInput = document.getElementById('editTaskCumulativeQty');
                if (cumQtyInput) {
                    cumQtyInput.value = '';
                    cumQtyInput.placeholder = currentCumQty.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                document.getElementById('editTaskUnit').value = selectedTask.unit || 'lot';
                document.getElementById('editTaskAmount').value = selectedTask.amount || 0;
                document.getElementById('editTaskAssignedDate').value = selectedTask.assigned_date ? selectedTask.assigned_date.substring(0, 10) : '';
                document.getElementById('editTaskDueDate').value = selectedTask.due_date ? selectedTask.due_date.substring(0, 10) : '';

                // Trigger constraints calculation immediately so hints show for existing predecessors
                const editSelectElement = document.getElementById('editTaskPredecessors');
                if (editSelectElement) {
                    calculatePredecessorConstraints(editSelectElement, 'edit');
                }

                document.getElementById('deleteTaskBtn').onclick = () => deleteTask(selectedTask.id);
                document.getElementById('editTaskForm').onsubmit = (e) => {
                    e.preventDefault();
                    saveTaskChanges(selectedTask.id);
                };
            }
        }

        function disableEditMode() {
            document.getElementById('taskViewMode').style.display = 'block';
            document.getElementById('taskEditMode').style.display = 'none';
        }

        function saveTaskChanges(taskId) {
            const predSelect = document.getElementById('editTaskPredecessors');
            const selectedPreds = Array.from(predSelect.selectedOptions).map(o => o.value);

            const taskData = {
                phase_id: document.getElementById('editTaskPhase').value,
                item_no: document.getElementById('editTaskItemNo').value,
                status: document.getElementById('editTaskStatus').value,
                description: document.getElementById('editTaskDesc').value,
                qty: cleanNumberInput(document.getElementById('editTaskQty').value),
                cumulative_accomplished_qty: cleanNumberInput(document.getElementById('editTaskCumulativeQty').value),
                unit: document.getElementById('editTaskUnit').value,
                amount: cleanNumberInput(document.getElementById('editTaskAmount').value),
                assigned_date: document.getElementById('editTaskAssignedDate').value,
                due_date: document.getElementById('editTaskDueDate').value,
                dependencies: selectedPreds
            };

            // Check if sensitive fields changed
            const oldQty = parseFloat(selectedTask.qty || 0);
            const newQty = parseFloat(taskData.qty || 0);
            const oldCumQty = parseFloat(selectedTask.cumulative_accomplished_qty || 0);
            const newCumQty = taskData.cumulative_accomplished_qty === "" ? oldCumQty : parseFloat(taskData.cumulative_accomplished_qty || 0);
            const oldAmount = parseFloat(selectedTask.amount || 0);
            const newAmount = parseFloat(taskData.amount || 0);

            const sensitiveChanged = 
                Math.abs(newQty - oldQty) > 0.001 ||
                Math.abs(newCumQty - oldCumQty) > 0.001 ||
                Math.abs(newAmount - oldAmount) > 0.001;

            console.log('Change detection:', {
                isSuperAdmin,
                sensitiveChanged,
                oldQty, newQty,
                oldCumQty, newCumQty,
                oldAmount, newAmount
            });

            if (sensitiveChanged) {
                SysPrompt('You modified sensitive data (Quantity or Budget). This requires administrator approval. Please provide a reason for this edit:', (reason) => {
                    const requestData = {
                        new_data: taskData,
                        reason: reason || 'Manual adjustment'
                    };

                    fetch(`{{ url('/tasks') }}/${taskId}/edit-request`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(requestData)
                    })
                        .then(async res => {
                            if (!res.ok) throw new Error('Failed to submit edit request');
                            return res.json();
                        })
                        .then(data => {
                            SysAlert('Edit request submitted for approval.', 'Success', 'success');
                            closeTaskDetailsModal();
                            fetchTasks();
                            window.dispatchEvent(new CustomEvent('refresh-notifications'));
                        })
                        .catch(err => SysAlert('Error: ' + err.message, 'Error', 'danger'));
                }, 'Approval Required', 'info', 'Submit Request', 'e.g., Error in initial quantity estimation...');
                return;
            }

            fetch(`{{ url('/tasks') }}/${taskId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(taskData)
            })
                .then(async res => {
                    if (!res.ok) {
                        const errData = await res.json().catch(() => ({}));
                        let errMsg = 'Update failed';
                        if (errData.errors) {
                            errMsg = Object.values(errData.errors).flat().join('\n');
                        } else if (errData.message) {
                            errMsg = errData.message;
                        } else {
                            errMsg = `Server error (${res.status})`;
                        }
                        throw new Error(errMsg);
                    }
                    return res.json();
                })
                .then(() => {
                    closeTaskDetailsModal();
                    fetchTasks();
                })
                .catch(err => SysAlert('Error updating activity: ' + err.message, 'Error', 'danger'));
        }

        function deleteTask(taskId) {
            if (isPhaseLocked) {
                SysAlert('Cannot delete activity. This phase is currently locked.', 'Phase Locked', 'warning');
                return;
            }
            SysConfirm('Are you sure you want to delete this activity? This will also remove any linked budget transactions.', () => {
                fetch(`{{ url('/tasks') }}/${taskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                    .then(res => {
                        if (!res.ok) throw new Error('Delete failed');
                        return res.json();
                    })
                    .then(() => {
                        activitiesConfirmed = false; // Reset confirmation if data changed
                        closeTaskDetailsModal();
                        fetchTasks();
                    })
                    .catch(err => SysAlert('Error deleting activity: ' + err.message, 'Error', 'danger'));
            }, 'Delete Activity', 'danger', 'Delete', true, 'DELETE');
        }
    </script>
</x-workspace>