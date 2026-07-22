<x-workspace header="Team Directory" :project="$project">
    <x-slot name="buttons">
        @can('create', [\App\Models\TeamMember::class, $project])
            <button
                class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-white bg-cppts-orange rounded-lg hover:bg-orange-600 focus:outline-none shadow-sm transition-colors"
                onclick="openInviteModal()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                Invite New Member
            </button>
        @endcan
    </x-slot>

    <!-- Header Section -->
    <div
        class="bg-white p-5 md:p-6 rounded-2xl mb-6 shadow-sm border border-gray-100 border-l-4 border-l-cppts-blue relative overflow-hidden group w-full flex justify-between items-center">
        <div
            class="absolute -right-6 -top-6 w-24 h-24 bg-cppts-blue/5 rounded-full blur-xl group-hover:bg-cppts-blue/10 transition-colors pointer-events-none">
        </div>
        <div class="relative z-10">
            <h2 class="text-xl font-black text-gray-900 tracking-tight">Project Team Members</h2>
            <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-wider">Manage access and roles</p>
        </div>
        <div class="relative z-10 flex flex-col items-end">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Active Members</span>
            <span class="text-3xl font-black text-cppts-blue tracking-tight leading-none" id="memberCount">0</span>
        </div>
    </div>

    <!-- Members Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 w-full" id="memberGrid">
        <!-- Members injected here -->
        <div
            class="col-span-full py-12 text-center text-gray-400 font-medium flex flex-col items-center justify-center gap-2">
            <svg class="w-8 h-8 animate-spin text-cppts-blue/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                </path>
            </svg>
            <span>Loading team members...</span>
        </div>
    </div>

    <!-- Modals Logic Area -->

    <!-- Invite Modal -->
    <div id="inviteModal" class="hidden fixed inset-0 overflow-y-auto bg-gray-900/50 backdrop-blur-sm" style="z-index: 9999;"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div
                class="relative w-full max-w-lg p-6 mx-auto bg-white rounded-2xl shadow-xl transform transition-all text-left">

                <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-black text-gray-900 tracking-tight" id="modal-title">Invite New Member</h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition-colors focus:ring-2 focus:ring-cppts-blue/20"
                        onclick="closeInviteModal()">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <form onsubmit="handleInvite(event)" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Email
                            Address</label>
                        <input type="email" id="inviteEmail" required placeholder="colleague@example.com"
                            class="block w-full px-4 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-xl focus:ring-cppts-blue focus:border-cppts-blue transition-colors placeholder-gray-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Role
                            Name</label>
                        <input type="text" id="inviteRole" required placeholder="e.g. Quality Assurance"
                            class="block w-full px-4 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-xl focus:ring-cppts-blue focus:border-cppts-blue transition-colors placeholder-gray-400">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Permissions</label>
                        <div class="grid grid-cols-2 gap-3" id="invitePermissionsGrid">
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="create_phase"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Create Phase
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="create_activity"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Create Activity
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="update_activity"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Update Activity
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="approve_activity"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Approve Activity
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="view_only"
                                    class="w-4 h-4 text-gray-500 rounded border-gray-300 focus:ring-gray-500"
                                    onchange="toggleViewOnly(this, 'invitePermissionsGrid')">
                                <span class="text-gray-500 font-medium">View Only</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            Send Invitation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div id="editRoleModal" class="hidden fixed inset-0 overflow-y-auto bg-gray-900/50 backdrop-blur-sm" style="z-index: 9999;"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div
                class="relative w-full max-w-lg p-6 mx-auto bg-white rounded-2xl shadow-xl transform transition-all text-left">

                <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-black text-gray-900 tracking-tight" id="modal-title">Edit Team Role</h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition-colors focus:ring-2 focus:ring-cppts-blue/20"
                        onclick="closeEditRoleModal()">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <form id="editRoleForm" onsubmit="handleUpdateRole(event)" class="space-y-4">
                    <input type="hidden" id="editMemberId">
                    <div class="p-3 bg-blue-50 rounded-xl mb-4 border border-blue-100">
                        <p id="editMemberName" class="text-sm font-bold text-cppts-blue"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Role
                            Name</label>
                        <input type="text" id="editRoleInput" required placeholder="e.g. Quality Assurance"
                            class="block w-full px-4 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-xl focus:ring-cppts-blue focus:border-cppts-blue transition-colors placeholder-gray-400">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Permissions</label>
                        <div class="grid grid-cols-2 gap-3" id="editPermissionsGrid">
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="create_phase"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Create Phase
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="create_activity"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Create Activity
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="update_activity"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Update Activity
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="approve_activity"
                                    class="w-4 h-4 text-cppts-blue rounded border-gray-300 focus:ring-cppts-blue">
                                Approve Activity
                            </label>
                            <label
                                class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-50 p-2 rounded-lg border border-transparent hover:border-gray-100 transition-colors">
                                <input type="checkbox" value="view_only"
                                    class="w-4 h-4 text-gray-500 rounded border-gray-300 focus:ring-gray-500"
                                    onchange="toggleViewOnly(this, 'editPermissionsGrid')">
                                <span class="text-gray-500 font-medium">View Only</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-bold text-white bg-cppts-blue hover:bg-blue-800 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cppts-blue transition-all">
                            Update Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Manage Roles Modal -->
    <div id="manageRolesModal" class="hidden fixed inset-0 overflow-y-auto bg-gray-900/50 backdrop-blur-sm" style="z-index: 9999;"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div
                class="relative w-full max-w-xl p-6 mx-auto bg-white rounded-2xl shadow-xl transform transition-all text-left">

                <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-black text-gray-900 tracking-tight" id="modal-title">Manage Project Roles
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition-colors focus:ring-2 focus:ring-cppts-blue/20"
                        onclick="closeManageRolesModal()">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <div class="opacity-90 leading-relaxed text-sm text-gray-600 mb-6 space-y-4">
                    <p class="font-medium bg-gray-50 p-3 rounded-xl border border-gray-100 text-gray-500 text-xs">Define
                        what each role can access within this project. Customizing permissions is available in the Pro
                        version.</p>
                    <ul class="space-y-3">
                        <li
                            class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                            <span
                                class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-cppts-blue bg-blue-100 rounded-lg shrink-0 mt-0.5 whitespace-nowrap w-24 text-center">PM</span>
                            <span class="text-gray-700">Full control over activities, budget, and team structure.</span>
                        </li>
                        <li
                            class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                            <span
                                class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 rounded-lg shrink-0 mt-0.5 whitespace-nowrap w-24 text-center">Engineer</span>
                            <span class="text-gray-700">Can manage activities and view the project budget.</span>
                        </li>
                        <li
                            class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                            <span
                                class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-orange-700 bg-orange-100 rounded-lg shrink-0 mt-0.5 whitespace-nowrap w-24 text-center">Contractor</span>
                            <span class="text-gray-700">Can only update activities assigned directly to them.</span>
                        </li>
                        <li
                            class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                            <span
                                class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-green-700 bg-green-100 rounded-lg shrink-0 mt-0.5 whitespace-nowrap w-24 text-center">Client</span>
                            <span class="text-gray-700">View-only access to progress and generated reports.</span>
                        </li>
                    </ul>
                </div>
                <button
                    class="w-full flex justify-center items-center px-4 py-2.5 text-sm font-bold text-gray-700 bg-gray-100 border border-gray-200 hover:bg-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-all"
                    onclick="closeManageRolesModal()">
                    Done
                </button>
            </div>
        </div>
    </div>

    <script>
        const membersUrl = "{{ route('workspace.team.data', $project) }}";
        const inviteUrl = "{{ route('workspace.team.store', $project) }}";
        const removeUrlBase = "{{ url('/team-members') }}";

        let allMembers = [];

        document.addEventListener('DOMContentLoaded', fetchMembers);

        // Helper to handle View Only checkbox behavior
        function toggleViewOnly(checkbox, gridId) {
            const grid = document.getElementById(gridId);
            const otherCheckboxes = grid.querySelectorAll('input[type="checkbox"]:not([value="view_only"])');
            if (checkbox.checked) {
                otherCheckboxes.forEach(cb => { cb.checked = false; cb.disabled = true; });
            } else {
                otherCheckboxes.forEach(cb => { cb.disabled = false; });
            }
        }

        // Helper to extract permissions
        function getSelectedPermissions(gridId) {
            const grid = document.getElementById(gridId);
            const selected = Array.from(grid.querySelectorAll('input[type="checkbox"]:checked')).map(cb => cb.value);
            return selected;
        }

        // Helper to set permissions
        function setPermissions(gridId, permsArray) {
            const grid = document.getElementById(gridId);
            const checkboxes = grid.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = false);
            toggleViewOnly({ checked: false }, gridId);

            if (!permsArray) return;

            permsArray.forEach(perm => {
                const cb = grid.querySelector(`input[value="${perm}"]`);
                if (cb) cb.checked = true;
            });

            const viewOnlyCb = grid.querySelector(`input[value="view_only"]`);
            if (viewOnlyCb && viewOnlyCb.checked) {
                toggleViewOnly(viewOnlyCb, gridId);
            }
        }

        function fetchMembers() {
            fetch(membersUrl)
                .then(res => res.json())
                .then(members => {
                    allMembers = members;
                    renderMembers(members);
                    document.getElementById('memberCount').innerText = members.length;
                })
                .catch(err => {
                    console.error('Error fetching members:', err);
                    document.getElementById('memberGrid').innerHTML = `<div class="col-span-full py-12 text-center text-red-500 font-bold bg-red-50/50 rounded-lg">Error loading team: ${err.message}</div>`;
                });
        }

        function renderMembers(members) {
            const container = document.getElementById('memberGrid');
            container.innerHTML = '';

            if (members.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-16 flex flex-col items-center justify-center text-center bg-gray-50/50 rounded-xl border border-dashed border-gray-200">
                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="text-gray-500 font-medium">No team members found.</span>
                        <p class="text-xs text-gray-400 mt-1">Invite members to collaborate on this project.</p>
                    </div>`;
                return;
            }

            const canManage = @json(auth()->user()->can('create', [\App\Models\TeamMember::class, $project]));

            members.forEach(member => {
                const user = member.user;
                const role = member.role;

                const card = document.createElement('div');
                card.className = 'bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow group relative overflow-hidden';

                const initials = user.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();

                let roleBadge = '';
                let avatarColor = 'bg-blue-50 text-cppts-blue';

                if (role.toLowerCase() === 'admin') {
                    roleBadge = '<span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-cppts-blue bg-blue-100 rounded-lg ml-auto">Admin</span>';
                    avatarColor = 'bg-blue-100 text-cppts-blue';
                }
                else {
                    roleBadge = `<span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 rounded-lg ml-auto">${role}</span>`;
                }

                let permsHtml = '';
                if (member.permissions && member.permissions.length > 0) {
                    const mappedPerms = member.permissions.map(p => {
                        const niceName = p.split('_').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
                        return `<span class="bg-gray-100 text-gray-500 text-[9px] px-1.5 py-0.5 rounded border border-gray-200">${niceName}</span>`;
                    }).join('');
                    permsHtml = `<div class="flex flex-wrap gap-1 mt-2 w-full justify-end relative z-10">${mappedPerms}</div>`;
                }

                let actionsHtml = '';
                if (canManage) {
                    actionsHtml = `
                        <div class="mt-auto pt-4 flex gap-2 border-t border-gray-50 transition-opacity relative z-10">
                            <button class="flex-1 py-1.5 px-3 text-xs font-bold text-cppts-blue bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-transparent shadow-sm" onclick="openEditRoleModal('${member.id}')">Edit Role</button>
                            <button class="flex-1 py-1.5 px-3 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors border border-transparent shadow-sm" onclick="removeMember('${member.id}')">Remove</button>
                        </div>
                    `;
                }

                const statusBadge = member.status === 'pending'
                    ? `<span class="px-2 py-0.5 text-[9px] font-black uppercase tracking-wider flex items-center gap-1 text-yellow-800 bg-yellow-100 rounded-md border border-yellow-200 mt-1 w-fit"><span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>PENDING</span>`
                    : '';

                card.innerHTML = `
                    <div class="flex items-start mb-4 pb-4 border-b border-gray-50 border-dashed relative z-10">
                        <div class="w-12 h-12 rounded-full flex justify-center items-center font-black text-lg shadow-inner shrink-0 mr-4 ${avatarColor}">
                            ${initials}
                        </div>
                        <div class="flex flex-col min-w-0 pr-2">
                            <h4 class="font-bold text-gray-800 text-sm truncate flex items-center">${user.name}</h4>
                            <p class="text-xs text-gray-500 truncate mt-0.5">${user.email}</p>
                            ${statusBadge}
                        </div>
                    </div>
                    
                    <div class="flex items-center mb-4 relative z-10 w-full">
                         ${roleBadge}
                    </div>
                    
                    <div class="text-xs text-gray-400 mb-2 relative z-10 w-full flex justify-between items-center">
                        <span class="text-gray-600 font-medium">${new Date(member.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</span>
                        <strong class="font-bold text-gray-500">${member.status === 'pending' ? 'Invited' : 'Joined'}</strong> 
                    </div>
                    ${permsHtml}
                    ${actionsHtml}
                `;
                container.appendChild(card);
            });
        }

        // Modals management styling mapping
        function openEditRoleModal(memberId) {
            const member = allMembers.find(m => m.id == memberId);
            if (!member) return;

            document.getElementById('editMemberId').value = member.id;
            document.getElementById('editMemberName').innerText = 'Updating role for ' + member.user.name;
            document.getElementById('editRoleInput').value = member.role;
            setPermissions('editPermissionsGrid', member.permissions);
            document.getElementById('editRoleModal').classList.remove('hidden');
        }

        function closeEditRoleModal() { document.getElementById('editRoleModal').classList.add('hidden'); }

        function openManageRolesModal() { document.getElementById('manageRolesModal').classList.remove('hidden'); }
        function closeManageRolesModal() { document.getElementById('manageRolesModal').classList.add('hidden'); }

        const inviteModal = document.getElementById('inviteModal');
        const editRoleModal = document.getElementById('editRoleModal');
        const manageRolesModal = document.getElementById('manageRolesModal');

        function openInviteModal() { inviteModal.classList.remove('hidden'); }
        function closeInviteModal() { inviteModal.classList.add('hidden'); }

        window.onclick = function (e) {
            // Disabled click outside to close as per requirement
        }

        function handleUpdateRole(e) {
            e.preventDefault();
            const memberId = document.getElementById('editMemberId').value;
            const role = document.getElementById('editRoleInput').value;
            const permissions = getSelectedPermissions('editPermissionsGrid');
            const submitBtn = e.target.querySelector('button[type="submit"]');

            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = 'Updating...';
            submitBtn.disabled = true;

            fetch(`${removeUrlBase}/${memberId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ role, permissions })
            })
                .then(res => {
                    if (!res.ok) return res.json().then(d => { throw new Error(d.message || 'Update failed'); });
                    return res.json();
                })
                .then(() => {
                    closeEditRoleModal();
                    fetchMembers();
                })
                .catch(err => SysAlert('Error updating role: ' + err.message, 'Error', 'danger'))
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        }

        function handleInvite(e) {
            e.preventDefault();

            const email = document.getElementById('inviteEmail').value;
            const role = document.getElementById('inviteRole').value;
            const permissions = getSelectedPermissions('invitePermissionsGrid');
            const submitBtn = e.target.querySelector('button[type="submit"]');

            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = 'Sending...';
            submitBtn.disabled = true;

            fetch(inviteUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email, role, permissions })
            })
                .then(res => {
                    if (!res.ok) {
                        return res.json().then(d => { throw new Error(d.message || 'Invite failed'); });
                    }
                    return res.json();
                })
                .then(() => {
                    closeInviteModal();
                    fetchMembers();
                    e.target.reset();
                })
                .catch(err => {
                    console.error(err);
                    SysAlert(err.message || 'Error inviting member.', 'Error', 'danger');
                })
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        }

        function removeMember(id) {
            SysConfirm('Are you sure you want to remove this member from the project?', () => {
                fetch(`${removeUrlBase}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(res => {
                        if (!res.ok) return res.json().then(d => { throw new Error(d.message || 'Delete failed'); });
                        return res.json();
                    })
                    .then(() => {
                        SysAlert('Member removed successfully.', 'Success', 'success');
                        fetchMembers();
                    })
                    .catch(err => SysAlert('Error removing member: ' + err.message, 'Error', 'danger'));
            }, 'Remove Member', 'danger', 'Remove');
        }
    </script>
</x-workspace>