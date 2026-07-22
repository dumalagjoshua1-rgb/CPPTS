<x-workspace header="Activities" :project="$project">
    <x-slot name="buttons">
        @can('create', [\App\Models\Phase::class, $project])
            <button @click="$dispatch('open-extension-modal')"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Extension of Timeline</span>
            </button>
            <button @click="$dispatch('open-add-phase-modal')"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-white bg-cppts-blue rounded-xl hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Add Phase</span>
            </button>
        @endcan
    </x-slot>

    <div class="p-4 sm:p-6 md:p-8 max-w-7xl mx-auto w-full" x-data="phaseManager()">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3">
                <svg class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($phases as $phase)
                <div class="relative flex flex-col justify-between p-4 sm:p-6 bg-white rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-cppts-blue hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer min-h-[200px] overflow-hidden group"
                    onclick="window.location.href='{{ route('workspace.activity', [$project, $phase]) }}'">

                    <!-- Background Decoration -->
                    <div
                        class="absolute -right-10 -top-10 w-32 h-32 bg-cppts-blue/5 rounded-full blur-2xl group-hover:bg-cppts-blue/10 transition-colors pointer-events-none">
                    </div>

                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4 gap-4">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-900 leading-tight">{{ $phase->name }}</h3>
                            <div class="flex items-center gap-2 flex-wrap">
                                @if($phase->has_anomaly)
                                    <span title="Suspicious activity detected in this phase"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-500 text-white animate-pulse shadow-sm whitespace-nowrap">
                                        ⚠️ ALERT
                                    </span>
                                @endif
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-cppts-blue border border-blue-100 whitespace-nowrap">
                                    {{ $phase->status }}
                                </span>
                                @can('update', [$phase, $project])
                                                        <button type="button" @click.stop="openEditPhase({{ json_encode([
                                        'id' => $phase->id,
                                        'name' => $phase->name,
                                        'start_date' => $phase->start_date ? \Carbon\Carbon::parse($phase->start_date)->format('Y-m-d') : '',
                                        'end_date' => $phase->end_date ? \Carbon\Carbon::parse($phase->end_date)->format('Y-m-d') : '',
                                        'assigned_to' => $phase->users->pluck('id')->toArray(),
                                        'update_url' => route('workspace.api.phases.update', [$project, $phase]),
                                    ]) }})"
                                                            class="text-gray-400 hover:text-cppts-blue hover:bg-blue-50 p-1.5 rounded-lg transition-colors z-10"
                                                            title="Edit Phase">
                                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </button>
                                @endcan
                                @can('delete', [$phase, $project])
                                    <button type="button"
                                        @click.stop="SysConfirm('Are you sure you want to delete this phase? All associated activities will be lost.', () => { 
                                                                                                    fetch('{{ route('workspace.api.phases.destroy', [$project, $phase]) }}', {
                                                                                                        method: 'DELETE',
                                                                                                        headers: {
                                                                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                                                                            'Accept': 'application/json'
                                                                                                        }
                                                                                                    }).then(res => {
                                                                                                        if (res.ok) window.location.reload();
                                                                                                        else res.json().then(data => SysAlert(data.message || 'Error deleting phase', 'Error', 'danger'));
                                                                                                    }).catch(err => SysAlert('Error deleting phase: ' + err.message, 'Error', 'danger'));
                                                                                                }, 'Delete Phase', 'danger', 'Delete phase', true, 'DELETE')"
                                        class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-lg transition-colors z-10"
                                        title="Delete Phase">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                @endcan
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap text-xs sm:text-sm font-medium text-gray-500">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ $phase->start_date ? \Carbon\Carbon::parse($phase->start_date)->format('M d, Y') : 'TBD' }}
                            &mdash;
                            {{ $phase->end_date ? \Carbon\Carbon::parse($phase->end_date)->format('M d, Y') : 'TBD' }}
                        </div>
                        @if($phase->users->count() > 0)
                            <div class="flex items-center gap-2 mt-2 text-xs sm:text-sm text-gray-500">
                                <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate">{{ $phase->users->pluck('name')->join(', ') }}</span>
                            </div>
                        @endif
                        @if($phase->liquidated_damages > 0)
                            <div
                                class="mt-3 text-[11px] font-bold text-red-600 flex items-center gap-1 flex-wrap bg-red-50 p-1.5 rounded-lg border border-red-100">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Liquidated Damages: ₱{{ number_format($phase->liquidated_damages, 2) }}
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 relative z-10">
                        <div class="flex justify-between items-end mb-2">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2 mb-1">
                                    <span
                                        class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Progress</span>
                                    @php $status = $phase->schedule_status; @endphp
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-black text-white leading-none"
                                        style="background: {{ $status['color'] }}">
                                        {{ strtoupper($status['label']) }}
                                    </span>
                                </div>
                                <span class="text-sm font-bold text-cppts-blue">{{ round($phase->progress ?? 0) }}%</span>
                            </div>
                            <div class="text-right">
                                <span
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Activities</span>
                                <span class="text-sm font-bold text-gray-700">{{ $phase->tasks->count() }}</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-cppts-accent to-orange-400 h-2.5 rounded-full transition-all duration-500 ease-out"
                                style="width: {{ round($phase->progress ?? 0) }}%"></div>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full py-16 px-6 text-center bg-white rounded-3xl border border-gray-100 border-dashed shadow-sm flex flex-col items-center justify-center">
                    <div class="h-20 w-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <span class="text-4xl text-gray-300">🚧</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No phases found</h3>
                    <p class="text-gray-500 max-w-sm mb-6">Get started by creating the first project phase to begin tracking
                        activities.</p>
                    @can('create', [\App\Models\Phase::class, $project])
                        <button @click="$dispatch('open-add-phase-modal')"
                            class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-bold text-white bg-cppts-blue rounded-xl hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Create First Phase
                        </button>
                    @endcan
                </div>
            @endforelse
        </div>

        @php
            $pendingExtensions = \App\Models\TimelineExtension::whereHas('phase', function ($q) use ($project) {
                $q->where('project_id', $project->id);
            })->where('status', 'pending')->with('phase', 'user')->get();

            $canApprove = auth()->user()->id === $project->workspace->user_id ||
                $project->workspace->teamMembers()->where('user_id', auth()->user()->id)
                    ->where(function ($q) {
                        $q->where('role', 'Admin')
                            ->orWhereJsonContains('permissions', 'approve_activity');
                    })->exists();
        @endphp

        @if($pendingExtensions->count() > 0 && $canApprove)
            <div class="mt-12 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div
                    class="px-4 sm:px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row gap-3 sm:items-center justify-between">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Pending Extension Requests
                    </h3>
                    <span
                        class="w-fit px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-600 border border-orange-200">
                        {{ $pendingExtensions->count() }} action required
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/30">
                                <th class="px-6 py-4">Phase & Requester</th>
                                <th class="px-6 py-4">Suspension Period</th>
                                <th class="px-6 py-4">Reasons</th>
                                <th class="px-6 py-4">Remarks</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($pendingExtensions as $ext)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">{{ $ext->phase->name }}</div>
                                        <div class="text-xs text-gray-500">Requested by {{ $ext->user->name }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-700">
                                            {{ $ext->suspension_date->format('M d') }} -
                                            {{ $ext->resumption_date->format('M d, Y') }}
                                        </div>
                                        <div class="text-[10px] font-bold text-blue-600">
                                            {{ $ext->suspension_date->diffInDays($ext->resumption_date) }} days duration
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($ext->reasons as $reason)
                                                <span
                                                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600">{{ $reason }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600 max-w-xs truncate" title="{{ $ext->remarks }}">
                                            {{ $ext->remarks ?? 'N/A' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button @click="processExtension({{ $ext->id }}, 'reject')"
                                                class="px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                Reject
                                            </button>
                                            <button @click="processExtension({{ $ext->id }}, 'approve')"
                                                class="px-4 py-1.5 text-xs font-bold text-white bg-green-600 hover:bg-green-700 rounded-lg shadow-sm transition-colors">
                                                Approve
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Add Phase Modal -->
        <div x-show="isAddPhaseOpen" @open-add-phase-modal.window="isAddPhaseOpen = true"
            style="display: none; z-index: 9999;" class="fixed inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">

            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="isAddPhaseOpen" x-transition.opacity.scale.95
                    class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-white/20">

                    <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900" id="modal-title">Add New Phase</h3>
                        <button @click="isAddPhaseOpen = false" type="button"
                            class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2 transition-colors focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="handleAddPhase">
                        <div class="px-6 py-6 pb-4 bg-white/50 space-y-5">
                            <div>
                                <label for="newPhaseName" class="block text-sm font-bold text-gray-700 mb-1">Phase Name
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="newPhaseName" x-model="form.name" required
                                    placeholder="e.g., Phase 2: Structural Work"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="newPhaseStartDate"
                                        class="block text-sm font-bold text-gray-700 mb-1">Start Date <span
                                            class="text-red-500">*</span></label>
                                    <input type="date" id="newPhaseStartDate" x-model="form.start_date" required
                                        min="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}"
                                        max="{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '' }}"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                                <div>
                                    <label for="newPhaseEndDate" class="block text-sm font-bold text-gray-700 mb-1">End
                                        Date <span class="text-red-500">*</span></label>
                                    <input type="date" id="newPhaseEndDate" x-model="form.end_date" required
                                        min="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}"
                                        max="{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '' }}"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                            </div>

                            <div>
                                <label for="newPhaseBudget"
                                    class="block text-sm font-bold text-gray-700 mb-1">Additional Project Budget
                                    (Optional)</label>
                                <div class="relative mt-2 rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">₱</span>
                                    </div>
                                    <input type="number" id="newPhaseBudget" x-model="form.additional_budget" min="0"
                                        step="0.01" placeholder="0.00"
                                        class="w-full rounded-xl border-gray-300 pl-8 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                                <p class="mt-1 text-xs text-gray-500">This amount will be added to the overall project
                                    budget.</p>
                            </div>

                            <div>
                                <label for="newPhaseAssigned"
                                    class="block text-sm font-bold text-gray-700 mb-1">Assigned To
                                    <span class="text-red-500">*</span></label>
                                <select id="newPhaseAssigned" x-model="form.assigned_to" multiple required
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all min-h-[90px]">
                                    @foreach($project->workspace->teamMembers as $member)
                                        <option value="{{ $member->user_id }}">
                                            {{ $member->user->name }} ({{ $member->user->email }}) - {{ $member->role }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div
                            class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 rounded-b-3xl">
                            <button type="button" @click="isAddPhaseOpen = false"
                                class="inline-flex w-full justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                                Cancel
                            </button>
                            <button type="submit" :disabled="isSubmitting"
                                class="inline-flex w-full justify-center rounded-xl bg-cppts-blue px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-800 disabled:opacity-50 disabled:cursor-not-allowed sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
                                <span x-show="!isSubmitting">Create Phase</span>
                                <span x-show="isSubmitting">Creating...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Phase Modal -->
        <div x-show="isEditPhaseOpen" style="display: none; z-index: 9999;" class="fixed inset-0 overflow-y-auto"
            aria-labelledby="edit-modal-title" role="dialog" aria-modal="true">

            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="isEditPhaseOpen" x-transition.opacity.scale.95
                    class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-white/20">

                    <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900" id="edit-modal-title">Edit Phase</h3>
                        <button @click="isEditPhaseOpen = false" type="button"
                            class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2 transition-colors focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="handleEditPhase">
                        <div class="px-6 py-6 pb-4 bg-white/50 space-y-5">
                            <div>
                                <label for="editPhaseName" class="block text-sm font-bold text-gray-700 mb-1">Phase Name
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="editPhaseName" x-model="editForm.name" required
                                    placeholder="e.g., Phase 2: Structural Work"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="editPhaseStartDate"
                                        class="block text-sm font-bold text-gray-700 mb-1">Start Date</label>
                                    <input type="date" id="editPhaseStartDate" x-model="editForm.start_date"
                                        min="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}"
                                        max="{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '' }}"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                                <div>
                                    <label for="editPhaseEndDate" class="block text-sm font-bold text-gray-700 mb-1">End
                                        Date</label>
                                    <input type="date" id="editPhaseEndDate" x-model="editForm.end_date"
                                        min="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}"
                                        max="{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '' }}"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                            </div>

                            <div>
                                <label for="editPhaseAssigned"
                                    class="block text-sm font-bold text-gray-700 mb-1">Assigned To
                                    <span class="text-red-500">*</span></label>
                                <select id="editPhaseAssigned" multiple required x-ref="editAssignedSelect"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all min-h-[100px]">
                                    @foreach($project->workspace->teamMembers as $member)
                                        <option value="{{ $member->user_id }}">
                                            {{ $member->user->name }} ({{ $member->user->email }}) - {{ $member->role }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple</p>
                            </div>
                        </div>

                        <div
                            class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 rounded-b-3xl">
                            <button type="button" @click="isEditPhaseOpen = false"
                                class="inline-flex w-full justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                                Cancel
                            </button>
                            <button type="submit" :disabled="isEditSubmitting"
                                class="inline-flex w-full justify-center rounded-xl bg-cppts-blue px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-800 disabled:opacity-50 disabled:cursor-not-allowed sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
                                <span x-show="!isEditSubmitting">Save Changes</span>
                                <span x-show="isEditSubmitting">Saving...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Extension of Timeline Modal -->
        <div x-show="isExtensionModalOpen" @open-extension-modal.window="isExtensionModalOpen = true"
            style="display: none; z-index: 9999;" class="fixed inset-0 overflow-y-auto"
            aria-labelledby="extension-modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"></div>
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="isExtensionModalOpen" x-transition.opacity.scale.95
                    class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-white/20">

                    <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900" id="extension-modal-title">Request Extension of
                            Timeline</h3>
                        <button @click="isExtensionModalOpen = false" type="button"
                            class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2 transition-colors focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="handleRequestExtension">
                        <div class="px-6 py-6 space-y-6">
                            <div>
                                <label for="extPhase" class="block text-sm font-bold text-gray-700 mb-1">Select Phase
                                    <span class="text-red-500">*</span></label>
                                <select id="extPhase" x-model="extensionForm.phase_id" required
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                    <option value="">Select a phase...</option>
                                    @foreach($phases as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-3">Reasons for Extension <span
                                        class="text-red-500">*</span></label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <template
                                        x-for="reason in ['Weather Condition', 'Right-of-Way Issue', 'Funding Delay', 'Variation Order', 'Security Concerns', 'Others']">
                                        <label
                                            class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 cursor-pointer hover:bg-gray-50 transition-colors">
                                            <input type="checkbox" :value="reason" x-model="extensionForm.reasons"
                                                class="rounded text-cppts-blue focus:ring-cppts-blue">
                                            <span class="text-sm font-medium text-gray-700" x-text="reason"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="extSuspDate" class="block text-sm font-bold text-gray-700 mb-1">Date of
                                        Suspension <span class="text-red-500">*</span></label>
                                    <input type="date" id="extSuspDate" x-model="extensionForm.suspension_date" required
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                                <div>
                                    <label for="extResuDate" class="block text-sm font-bold text-gray-700 mb-1">Date of
                                        Resumption <span class="text-red-500">*</span></label>
                                    <input type="date" id="extResuDate" x-model="extensionForm.resumption_date" required
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all">
                                </div>
                            </div>

                            <div>
                                <label for="extRemarks" class="block text-sm font-bold text-gray-700 mb-1">Remarks
                                    (Optional)</label>
                                <textarea id="extRemarks" x-model="extensionForm.remarks" rows="3"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all"
                                    placeholder="Provide additional details or justification..."></textarea>
                            </div>
                        </div>

                        <div
                            class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 rounded-b-3xl">
                            <button type="button" @click="isExtensionModalOpen = false"
                                class="bg-white text-gray-900 border border-gray-300 px-4 py-2.5 rounded-xl font-bold text-sm hover:bg-gray-50 transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                                Cancel
                            </button>
                            <button type="submit" :disabled="isExtSubmitting"
                                class="bg-cppts-blue text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-blue-800 disabled:opacity-50 disabled:cursor-not-allowed transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
                                <span x-show="!isExtSubmitting">Submit Request</span>
                                <span x-show="isExtSubmitting">Submitting...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('phaseManager', () => ({
                isAddPhaseOpen: false,
                isSubmitting: false,
                form: {
                    name: '',
                    start_date: '',
                    end_date: '',
                    assigned_to: [],
                    additional_budget: ''
                },

                isEditPhaseOpen: false,
                isEditSubmitting: false,
                editForm: {
                    name: '',
                    start_date: '',
                    end_date: '',
                    update_url: '',
                },

                isExtensionModalOpen: false,
                isExtSubmitting: false,
                extensionForm: {
                    phase_id: '',
                    reasons: [],
                    suspension_date: '',
                    resumption_date: '',
                    remarks: ''
                },

                openEditPhase(phase) {
                    this.editForm.name = phase.name;
                    this.editForm.start_date = phase.start_date;
                    this.editForm.end_date = phase.end_date;
                    this.editForm.update_url = phase.update_url;
                    this.isEditPhaseOpen = true;

                    // Pre-select assigned users after the modal renders
                    this.$nextTick(() => {
                        const select = this.$refs.editAssignedSelect;
                        if (select) {
                            Array.from(select.options).forEach(opt => {
                                opt.selected = phase.assigned_to.includes(parseInt(opt.value));
                            });
                        }
                    });
                },

                handleEditPhase() {
                    this.isEditSubmitting = true;

                    const select = this.$refs.editAssignedSelect;
                    const assignedTo = select
                        ? Array.from(select.selectedOptions).map(o => parseInt(o.value))
                        : [];

                    fetch(this.editForm.update_url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            name: this.editForm.name,
                            start_date: this.editForm.start_date || null,
                            end_date: this.editForm.end_date || null,
                            assigned_to: assignedTo
                        })
                    })
                        .then(async res => {
                            let data;
                            try {
                                data = await res.json();
                            } catch (e) {
                                throw new Error('A server error occurred. Check error logs.');
                            }

                            if (!res.ok) {
                                let errorMessage = data.message || 'Failed to update phase';
                                if (data.errors) {
                                    errorMessage = Object.values(data.errors).flat().join('\n');
                                }
                                throw new Error(errorMessage);
                            }
                            window.location.reload();
                        })
                        .catch(err => {
                            SysAlert(err.message, 'Error', 'danger');
                            this.isEditSubmitting = false;
                        });
                },

                handleAddPhase() {
                    this.isSubmitting = true;

                    fetch('{{ route('workspace.api.phases.store', $project) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            name: this.form.name,
                            start_date: this.form.start_date || null,
                            end_date: this.form.end_date || null,
                            assigned_to: this.form.assigned_to,
                            additional_budget: this.form.additional_budget ? parseFloat(this.form.additional_budget) : null
                        })
                    })
                        .then(async res => {
                            let data;
                            try {
                                data = await res.json();
                            } catch (e) {
                                throw new Error('A server error occurred (Response not JSON). Check error logs.');
                            }

                            if (!res.ok) {
                                let errorMessage = data.message || 'Failed to create phase';
                                if (data.errors) {
                                    errorMessage = Object.values(data.errors).flat().join('\n');
                                }
                                throw new Error(errorMessage);
                            }
                            window.location.reload();
                        })
                        .catch(err => {
                            SysAlert(err.message, 'Error', 'danger');
                            this.isSubmitting = false;
                        });
                },

                handleRequestExtension() {
                    if (this.extensionForm.reasons.length === 0) {
                        SysAlert('Please select at least one reason for extension.', 'Validation Error', 'warning');
                        return;
                    }

                    this.isExtSubmitting = true;
                    fetch(`/projects/{{ $project->id }}/phases/${this.extensionForm.phase_id}/extensions`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.extensionForm)
                    })
                        .then(async res => {
                            const data = await res.json();
                            if (!res.ok) throw new Error(data.message || 'Failed to submit extension request');

                            SysAlert('Extension request submitted successfully!', 'Success', 'success');
                            this.isExtensionModalOpen = false;
                            // Optionally reload or update UI to show pending request
                            window.location.reload();
                        })
                        .catch(err => {
                            SysAlert(err.message, 'Error', 'danger');
                            this.isExtSubmitting = false;
                        });
                },

                processExtension(extensionId, action) {
                    const confirmMsg = action === 'approve'
                        ? 'Approving this will automatically push all activity dates forward for the selected phase. This cannot be undone. Continue?'
                        : 'Are you sure you want to reject this extension request?';

                    SysConfirm(confirmMsg, () => {
                        fetch(`/extensions/${extensionId}/${action}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                            .then(async res => {
                                const data = await res.json();
                                if (!res.ok) throw new Error(data.message || `Failed to ${action} extension`);

                                SysAlert(`Extension request ${action}d successfully!`, 'Success', 'success');
                                window.location.reload();
                            })
                            .catch(err => SysAlert(err.message, 'Error', 'danger'));
                    }, action === 'approve' ? 'Approve Extension' : 'Reject Extension', action === 'approve' ? 'success' : 'danger', action === 'approve' ? 'Approve' : 'Reject');
                }
            }));
        });
    </script>
</x-workspace>