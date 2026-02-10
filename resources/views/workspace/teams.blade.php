<x-workspace header="Team Directory" :project="$project">
    <x-slot name="buttons">
        @can('create', [\App\Models\TeamMember::class, $project])
            <button class="btn btn-add" onclick="openInviteModal()">
                <span style="font-size: 1.1em; margin-right: 5px;">+</span> Invite New Member
            </button>
            <button class="btn btn-primary" onclick="openManageRolesModal()">Manage Roles</button>
        @endcan
    </x-slot>

    <style>
        .section-header {
            margin-bottom: 25px;
            border-bottom: 1px solid var(--card-bg);
            padding-bottom: 15px;
        }

        .member-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .member-card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
        }

        .member-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed var(--task-bg);
        }

        .member-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--task-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--accent-color);
            margin-right: 15px;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .member-info h4 {
            margin: 0;
            font-size: 1.2rem;
        }

        .member-info p {
            margin: 2px 0 0;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .role-tag {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-top: 10px;
        }

        .role-pm { background-color: var(--accent-color); color: var(--light-color); }
        .role-engineer { background-color: var(--progress-color); color: var(--light-color); }
        .role-contractor { background-color: var(--warning-color); color: var(--primary-color); }
        .role-client { background-color: var(--success-color); color: var(--primary-color); }

        .access-details {
            margin: 15px 0;
        }

        .access-details strong {
            color: var(--accent-color);
            font-size: 0.9rem;
        }

        .member-actions {
            margin-top: auto;
            display: flex;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid var(--task-bg);
        }
        
        /* Modal Styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 2000; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.7);
        }
        .modal-content {
            background-color: var(--card-bg);
            margin: 10% auto;
            padding: 30px;
            border-radius: 8px;
            width: 500px;
            max-width: 90%;
        }
    </style>

    <div class="section-header">
        <h2>Project Team Members (<span id="memberCount">0</span> Active)</h2>
    </div>

    <div class="member-grid" id="memberGrid">
        <!-- Members injected here -->
        <p style="text-align:center; opacity:0.7;">Loading team members...</p>
    </div>

    <!-- Invite Modal -->
    <div id="inviteModal" class="modal">
        <div class="modal-content">
            <div style="display:flex; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--primary-color); padding-bottom:10px;">
                <h3 style="color:var(--accent-color);">Invite New Member</h3>
                <button onclick="closeInviteModal()" style="background:none; border:none; color:var(--light-color); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            
            <form onsubmit="handleInvite(event)">
                <label>Email Address:</label>
                <input type="email" id="inviteEmail" required placeholder="colleague@example.com">
                
                <label>Role:</label>
                <select id="inviteRole" required>
                    <option value="engineer">Engineer</option>
                    <option value="contractor">Contractor</option>
                    <option value="client">Client / Stakeholder</option>
                    <option value="pm">Project Manager (Admin)</option>
                    <option value="viewer">Viewer (Read Only)</option>
                </select>

                <button type="submit" class="btn btn-add" style="width:100%; margin-top:20px;">Send Invitation</button>
            </form>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div id="editRoleModal" class="modal">
        <div class="modal-content">
            <div style="display:flex; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--primary-color); padding-bottom:10px;">
                <h3 style="color:var(--accent-color);">Edit Team Role</h3>
                <button onclick="closeEditRoleModal()" style="background:none; border:none; color:var(--light-color); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            
            <form id="editRoleForm" onsubmit="handleUpdateRole(event)">
                <input type="hidden" id="editMemberId">
                <p id="editMemberName" style="margin-bottom: 15px; font-weight: bold;"></p>
                
                <label>Select New Role:</label>
                <select id="editRoleSelect" required>
                    <option value="engineer">Engineer</option>
                    <option value="contractor">Contractor</option>
                    <option value="client">Client / Stakeholder</option>
                    <option value="pm">Project Manager (Admin)</option>
                    <option value="viewer">Viewer (Read Only)</option>
                </select>

                <button type="submit" class="btn btn-primary" style="width:100%; margin-top:20px;">Update Role</button>
            </form>
        </div>
    </div>

    <!-- Manage Roles Modal -->
    <div id="manageRolesModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--primary-color); padding-bottom:10px;">
                <h3 style="color:var(--accent-color);">Manage Project Roles</h3>
                <button onclick="closeManageRolesModal()" style="background:none; border:none; color:var(--light-color); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            <div style="opacity:0.9; line-height:1.6;">
                <p>Define what each role can access within this project. Customizing permissions is available in the Pro version.</p>
                <ul style="margin-top:15px; list-style: none; padding:0;">
                    <li style="margin-bottom:10px;"><strong>PM:</strong> Full control over activities, budget, and team.</li>
                    <li style="margin-bottom:10px;"><strong>Engineer:</strong> Can manage activities and view budget.</li>
                    <li style="margin-bottom:10px;"><strong>Contractor:</strong> Can update assigned activities.</li>
                    <li style="margin-bottom:10px;"><strong>Client:</strong> View-only access to progress and reports.</li>
                </ul>
            </div>
            <button class="btn btn-secondary" style="width:100%; margin-top:20px;" onclick="closeManageRolesModal()">Done</button>
        </div>
    </div>

    <script>
        const membersUrl = "{{ route('workspace.team.data', $project) }}";
        const inviteUrl = "{{ route('workspace.team.store', $project) }}";
        const removeUrlBase = "{{ url('/team-members') }}"; 

        let allMembers = [];

        document.addEventListener('DOMContentLoaded', fetchMembers);

        function fetchMembers() {
            fetch(membersUrl)
                .then(res => res.json())
                .then(members => {
                    allMembers = members;
                    renderMembers(members);
                    document.getElementById('memberCount').innerText = members.length;
                })
                .catch(err => console.error('Error fetching members:', err));
        }

        function renderMembers(members) {
            const container = document.getElementById('memberGrid');
            container.innerHTML = '';

            if (members.length === 0) {
                container.innerHTML = '<p style="text-align:center; opacity:0.7;">No team members found.</p>';
                return;
            }

            const canManage = @json(auth()->user()->can('create', [\App\Models\TeamMember::class, $project]));

            members.forEach(member => {
                const user = member.user; 
                const role = member.role;
                
                const card = document.createElement('div');
                card.className = 'member-card';
                
                const initials = user.name.split(' ').map(n => n[0]).join('').substring(0, 2);
                
                let roleClass = 'role-engineer';
                if(role === 'pm') roleClass = 'role-pm';
                if(role === 'contractor') roleClass = 'role-contractor';
                if(role === 'client') roleClass = 'role-client';

                let actionsHtml = '';
                if (canManage) {
                    actionsHtml = `
                        <div class="member-actions">
                            <button class="btn btn-primary" onclick="openEditRoleModal('${member.id}')">Edit Role</button>
                            <button class="btn btn-secondary" onclick="removeMember('${member.id}')" style="color: var(--danger-color);">Remove</button>
                        </div>
                    `;
                }

                const statusBadge = member.status === 'pending' 
                    ? `<span style="font-size: 0.7rem; background: #ffc107; color: #000; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">PENDING</span>` 
                    : '';

                card.innerHTML = `
                    <div class="member-header">
                        <div class="member-avatar">${initials}</div>
                        <div class="member-info">
                            <h4 style="display:flex; align-items:center;">${user.name} ${statusBadge}</h4>
                            <p>${user.email}</p>
                        </div>
                    </div>
                    <span class="role-tag ${roleClass}">${role.toUpperCase()}</span>
                    <div class="access-details">
                        <strong>${member.status === 'pending' ? 'Invited:' : 'Joined:'}</strong> ${new Date(member.created_at).toLocaleDateString()}
                    </div>
                    ${actionsHtml}
                `;
                container.appendChild(card);
            });
        }

        // Modals management
        function openEditRoleModal(memberId) {
            const member = allMembers.find(m => m.id == memberId);
            if (!member) return;
            
            document.getElementById('editMemberId').value = member.id;
            document.getElementById('editMemberName').innerText = 'Updating role for ' + member.user.name;
            document.getElementById('editRoleSelect').value = member.role;
            document.getElementById('editRoleModal').style.display = 'block';
        }

        function closeEditRoleModal() { document.getElementById('editRoleModal').style.display = 'none'; }
        
        function openManageRolesModal() { document.getElementById('manageRolesModal').style.display = 'block'; }
        function closeManageRolesModal() { document.getElementById('manageRolesModal').style.display = 'none'; }

        const inviteModal = document.getElementById('inviteModal');
        const editRoleModal = document.getElementById('editRoleModal');
        const manageRolesModal = document.getElementById('manageRolesModal');

        function openInviteModal() { inviteModal.style.display = 'block'; }
        function closeInviteModal() { inviteModal.style.display = 'none'; }
        
        window.onclick = function(e) { 
            if(e.target === inviteModal) closeInviteModal();
            if(e.target === editRoleModal) closeEditRoleModal();
            if(e.target === manageRolesModal) closeManageRolesModal();
        }

        function handleUpdateRole(e) {
            e.preventDefault();
            const memberId = document.getElementById('editMemberId').value;
            const role = document.getElementById('editRoleSelect').value;

            fetch(`${removeUrlBase}/${memberId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ role })
            })
            .then(res => { 
                if(!res.ok) return res.json().then(d => { throw new Error(d.message || 'Update failed'); });
                return res.json(); 
            })
            .then(() => {
                closeEditRoleModal();
                fetchMembers();
            })
            .catch(err => alert('Error updating role: ' + err.message));
        }

        function handleInvite(e) {
            e.preventDefault();
            
            const email = document.getElementById('inviteEmail').value;
            const role = document.getElementById('inviteRole').value;

            fetch(inviteUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email, role })
            })
            .then(res => {
                if(!res.ok) {
                    return res.json().then(d => { throw new Error(d.message || 'Invite failed'); });
                }
                return res.json();
            })
            .then(() => {
                alert('Member invited successfully!');
                closeInviteModal();
                fetchMembers();
                e.target.reset();
            })
            .catch(err => {
                console.error(err);
                alert(err.message || 'Error inviting member.');
            });
        }

        function removeMember(id) {
            if(!confirm('Are you sure you want to remove this member?')) return;

            fetch(`${removeUrlBase}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => {
                if(!res.ok) return res.json().then(d => { throw new Error(d.message || 'Delete failed'); });
                return res.json();
            })
            .then(() => {
                fetchMembers();
            })
            .catch(err => alert('Error removing member: ' + err.message));
        }
    </script>
</x-workspace>
