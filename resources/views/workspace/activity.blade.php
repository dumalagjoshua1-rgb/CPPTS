<x-workspace header="Activity Board" :project="$project">
    <x-slot name="buttons">
        @can('create', [\App\Models\Task::class, $project])
            <button class="btn btn-add" onclick="openAddTaskModal()">+ Add Activity</button>
        @endcan
    </x-slot>

    <div class="status-bar" style="justify-content: space-between; align-items: center;">
        <div>
            View: 
            <span class="status-filter all" id="filter-all">All Activity (0)</span>
            <span class="status-filter" id="filter-overdue">Overdue (0)</span>
            <span class="status-filter" id="filter-assigned" style="margin-right: 15px;">Assigned to Me (0)</span>
        </div>
    </div>

    <div class="task-board-container">
        <div class="task-columns">
            
            <div class="task-column" id="column-todo">
                <div class="column-header" style="color: #7f8c8d;">TO DO <span class="count"></span></div>
            </div>

            <div class="task-column" id="column-progress">
                <div class="column-header" style="color: var(--progress-color);">IN PROGRESS <span class="count"></span></div>
            </div>

            <div class="task-column" id="column-review">
                <div class="column-header" style="color: var(--warning-color);">READY FOR REVIEW <span class="count"></span></div>
            </div>

            <div class="task-column" id="column-complete">
                <div class="column-header" style="color: var(--success-color);">COMPLETE <span class="count"></span></div>
            </div>

        </div>
    </div>

    <!-- Task Details Modal -->
    <div id="taskDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="taskModalTitle">Activity Details</h3>
                <button class="close-btn" onclick="closeTaskDetailsModal()">&times;</button>
            </div>
            <div id="taskViewMode">
                <div class="modal-details" id="taskModalContent">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <p><strong>Item No.:</strong> <span id="taskModalItemNo"></span></p>
                        <p><strong>Priority:</strong> <span id="taskModalPriority" style="font-weight: bold; padding: 2px 8px; border-radius: 4px; color: white;"></span></p>
                    </div>
                    
                    <p><strong>Status:</strong> <span id="taskModalStatus" class="status-tag">To Do</span></p>
                    
                    <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                        <div>
                            <p><strong>Qty:</strong> <span id="taskModalQty"></span> <span id="taskModalUnit"></span></p>
                            <p><strong>Amount:</strong> <span id="taskModalAmount"></span></p>
                        </div>
                        <div>
                            <p><strong>%Wt:</strong> <span id="taskModalWeight"></span></p>
                            <p><strong>Progress:</strong> <span id="taskModalProgress"></span>%</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                        <p><strong>Start:</strong> <span id="taskModalAssignedDate"></span></p>
                        <p><strong>Due:</strong> <span id="taskModalDueDate"></span></p>
                    </div>

                    <p><strong>Assigned To:</strong> <span id="taskModalAssigned"></span></p>
                    
                    <hr style="border-color: var(--primary-color); margin: 20px 0;">
                    
                    <p><strong>Description:</strong></p>
                    <p id="taskModalDescription" style="opacity: 0.9; margin-bottom: 20px; white-space: pre-wrap;"></p>
                </div>

                <div class="modal-actions" style="margin-top: 20px; display: flex; gap: 10px;">
                    <button class="btn btn-secondary" onclick="closeTaskDetailsModal()">Close</button>
                    <button class="btn btn-secondary" id="deleteTaskBtn" style="color: var(--danger-color);">Delete</button>
                    <button class="btn btn-primary" onclick="enableEditMode()">Edit Activity</button>
                </div>
            </div>

            <div id="taskEditMode" style="display: none;">
                <form id="editTaskForm">
                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <label>Item No.:</label>
                            <input type="text" id="editTaskItemNo">
                        </div>
                        <div style="flex: 1;">
                            <label>Status:</label>
                            <select id="editTaskStatus">
                                <option value="todo">To Do</option>
                                <option value="in_progress">In Progress</option>
                                <option value="review">Review</option>
                                <option value="complete">Complete</option>
                            </select>
                        </div>
                    </div>

                    <label>Description:</label>
                    <textarea id="editTaskDesc" style="min-height: 80px;"></textarea>

                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <label>Qty:</label>
                            <input type="number" id="editTaskQty" step="0.01">
                        </div>
                        <div style="flex: 1;">
                            <label>Unit:</label>
                            <select id="editTaskUnit">
                                <option value="cub.m">cub.m</option>
                                <option value="sqr.m">sqr.m</option>
                                <option value="l.s">l.s</option>
                                <option value="kg">kg</option>
                            </select>
                        </div>
                        <div style="flex: 1;">
                            <label>Amount:</label>
                            <input type="number" id="editTaskAmount" step="0.01">
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <label>Assigned To:</label>
                            <select id="editTaskAssigned">
                                <option value="">Unassigned</option>
                                @foreach($project->teamMembers as $member)
                                    <option value="{{ $member->user_id }}">{{ $member->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <label>Assigned Date:</label>
                            <input type="date" id="editTaskAssignedDate">
                        </div>
                        <div style="flex: 1;">
                            <label>Due Date:</label>
                            <input type="date" id="editTaskDueDate">
                        </div>
                    </div>

                    <div class="modal-actions" style="margin-top: 20px;">
                        <button type="button" class="btn btn-secondary" onclick="disableEditMode()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Task Modal -->
    <div id="addTaskModal" class="modal">
        <div class="modal-content" style="max-width: 550px;">
            <div class="modal-header">
                <h3>Add Activity</h3>
                <button class="close-btn" onclick="closeAddTaskModal()">&times;</button>
            </div>
            
            <form onsubmit="handleNewTask(event)">
                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="newTaskItemNo">Item No.:</label>
                        <input type="text" id="newTaskItemNo" placeholder="e.g., 101(1)a">
                    </div>
                </div>
                
                <label for="newTaskDesc">Activity Description:</label>
                <textarea id="newTaskDesc" required placeholder="Detailed steps and requirements..." style="min-height: 100px;"></textarea>
                
                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="newTaskQty">Qty:</label>
                        <input type="number" id="newTaskQty" step="0.01" value="0.00">
                    </div>
                    <div style="flex: 1;">
                        <label for="newTaskUnit">Unit:</label>
                        <select id="newTaskUnit">
                            <option value="cub.m">cub.m</option>
                            <option value="sqr.m">sqr.m</option>
                            <option value="l.s">l.s</option>
                            <option value="kg">kg</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label for="newTaskAmount">Amount:</label>
                        <input type="number" id="newTaskAmount" step="0.01" value="0.00">
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="newTaskAssigned">Assigned To:</label>
                        <select id="newTaskAssigned">
                            <option value="">Unassigned</option>
                            @foreach($project->teamMembers as $member)
                                <option value="{{ $member->user_id }}">{{ $member->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="newTaskAssignedDate">Assigned Date:</label>
                        <input type="date" id="newTaskAssignedDate" value="{{ date('Y-m-d') }}">
                    </div>
                    <div style="flex: 1;">
                        <label for="newTaskDueDate">Due Date:</label>
                        <input type="date" id="newTaskDueDate" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-add" style="width: 100%; margin-top: 10px;">Create Activity</button>
            </form>
        </div>
    </div>

    <script>
        const projectId = "{{ $project->id }}";
        const projectBudget = {{ $project->budget ?? 1 }}; // Avoid division by zero
        const tasksUrl = "{{ route('workspace.tasks.index', $project) }}";
        const storeTaskUrl = "{{ route('workspace.tasks.store', $project) }}";

        // Fetch Tasks on Load
        document.addEventListener('DOMContentLoaded', fetchTasks);

        function fetchTasks() {
            const urlWithCacheBuster = `${tasksUrl}?t=${new Date().getTime()}`;
            fetch(urlWithCacheBuster)
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    // Safety check if data is an object instead of array (sometimes Laravel returns objects with numeric keys)
                    let tasks = Array.isArray(data) ? data : Object.values(data);
                    
                    console.log(`Fetched ${tasks.length} tasks for project ${projectId}`, tasks);
                    renderTasks(tasks);
                    updateTaskCounts(tasks);
                })
                .catch(error => {
                    console.error('Error fetching tasks:', error);
                    alert('Failed to load activities. Please check the console for details.');
                });
        }

        function renderTasks(tasks) {
            console.log('Rendering tasks to board...');
            // Clear columns
            ['todo', 'progress', 'review', 'complete'].forEach(status => {
                const column = document.getElementById(`column-${status}`);
                if (!column) {
                    console.warn(`Column column-${status} not found in DOM`);
                    return;
                }
                const header = column.querySelector('.column-header');
                column.innerHTML = '';
                if (header) column.appendChild(header);
            });

            if (!tasks || tasks.length === 0) {
                console.log('No tasks to render.');
                return;
            }

            tasks.forEach(task => {
                try {
                    let domStatus = task.status;
                    if(task.status === 'in_progress') domStatus = 'progress';
                    else if(task.status === 'review' || task.status === 'ready_for_review') domStatus = 'review'; 
                    else if(task.status === 'todo' || !task.status) domStatus = 'todo';

                    const column = document.getElementById(`column-${domStatus}`);
                    if (column) {
                        column.appendChild(createTaskCard(task));
                    } else {
                        console.error(`Status "${task.status}" has no matching column ID "column-${domStatus}"`, task);
                    }
                } catch (e) {
                    console.error('Critical error rendering individual task:', task, e);
                }
            });
        }

        function calculateActivityLevel(task) {
            try {
                if (task.status === 'complete') return { level: 'Low', color: '#2ecc71', score: 0 };
                
                // Critical Sticky Logic
                if (task.is_sticky_critical) return { level: 'Critical', color: '#e74c3c', score: 7 };

                const today = new Date();
                today.setHours(0,0,0,0);
                
                let due = null;
                if (task.due_date) {
                    due = new Date(task.due_date);
                    if (isNaN(due.getTime())) due = null;
                }

                let start = null;
                if (task.assigned_date) {
                    start = new Date(task.assigned_date);
                } else if (task.created_at) {
                    start = new Date(task.created_at);
                }
                if (start && isNaN(start.getTime())) start = null;
                
                // 1. Float Score
                let floatScore = 1;
                if (due) {
                    const floatDays = Math.ceil((due - today) / (1000 * 60 * 60 * 24));
                    if (floatDays <= 0) {
                        // Update sticky critical in DB if not already set
                        if (!task.is_sticky_critical) markStickyCritical(task.id);
                        return { level: 'Critical', color: '#e74c3c', score: 7 };
                    }
                    if (floatDays <= 3) floatScore = 2;
                }

                // 2. Weight Score
                let weightScore = 1;
                if (projectBudget > 0 && task.amount) {
                    const weightPercent = (task.amount / projectBudget) * 100;
                    if (weightPercent > 10) weightScore = 2;
                }

                // 3. Progress Deviation Score
                let deviationScore = 1;
                if (due && start && task.status !== 'complete') {
                    const totalDuration = (due - start) / (1000 * 60 * 60 * 24);
                    if (totalDuration > 0) {
                        const elapsed = (today - start) / (1000 * 60 * 60 * 24);
                        const plannedProgress = Math.min(100, Math.max(0, (elapsed / totalDuration) * 100));
                        const actualProgress = task.progress || 0;
                        if ((plannedProgress - actualProgress) >= 10) deviationScore = 2;
                    }
                }

                const totalScore = floatScore + weightScore + deviationScore;
                
                if (totalScore >= 6) return { level: 'High', color: '#e74c3c', score: totalScore };
                if (totalScore >= 4) return { level: 'Medium', color: '#f39c12', score: totalScore };
                return { level: 'Low', color: '#27ae60', score: totalScore };
            } catch (err) {
                console.error('Error calculating priority for task:', task, err);
                return { level: 'Low', color: '#27ae60', score: 3 };
            }
        }

        function markStickyCritical(taskId) {
            fetch(`/tasks/${taskId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ is_sticky_critical: true })
            }).catch(err => console.error('Error marking critical:', err));
        }
        
        function updateTaskCounts(tasks) {
            const counts = { todo: 0, progress: 0, review: 0, complete: 0, overdue: 0, myTasks: 0 };
            const currentUserId = "{{ Auth::id() }}";
            const today = new Date();
            today.setHours(0,0,0,0);

            tasks.forEach(task => {
                // Column counts
                let domStatus = task.status;
                if(task.status === 'in_progress') domStatus = 'progress';
                else if(task.status === 'review' || task.status === 'ready_for_review') domStatus = 'review';
                
                if (counts.hasOwnProperty(domStatus)) {
                    counts[domStatus]++;
                }

                // Status bar counts
                if (task.due_date && new Date(task.due_date) < today && task.status !== 'complete') {
                    counts.overdue++;
                }
                if (task.assigned_to == currentUserId) {
                    counts.myTasks++;
                }
            });

            // Update column header counts
            ['todo', 'progress', 'review', 'complete'].forEach(status => {
                const column = document.getElementById(`column-${status}`);
                if (column) {
                    const countSpan = column.querySelector('.count');
                    if (countSpan) countSpan.innerText = counts[status];
                }
            });

            // Update status bar
            document.getElementById('filter-all').innerText = `All Activity (${tasks.length})`;
            document.getElementById('filter-overdue').innerText = `Overdue (${counts.overdue})`;
            document.getElementById('filter-assigned').innerText = `Assigned to Me (${counts.myTasks})`;
        }

        function createTaskCard(task) {
            const div = document.createElement('div');
            div.className = 'task-card';
            
            const priorityInfo = calculateActivityLevel(task);
            div.style.borderLeft = `5px solid ${priorityInfo.color}`;
            div.onclick = () => openTaskDetailsModal(task);

            const weight = task.amount ? ((task.amount / projectBudget) * 100).toFixed(2) : '0.00';
            const amountFormatted = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(task.amount || 0);

            div.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <span style="font-size: 0.7rem; font-weight: bold; color: var(--brand-orange);">${task.item_no || 'NO ITEM'}</span>
                    <span style="font-size: 0.7rem; font-weight: bold; background: ${priorityInfo.color}; color: white; padding: 2px 6px; border-radius: 3px;">${priorityInfo.level.toUpperCase()}</span>
                </div>
                <h4 style="margin-bottom: 8px; font-size: 0.95rem;">${task.title}</h4>
                <div style="font-size: 0.8rem; opacity: 0.8; margin-bottom: 8px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr><td style="padding: 1px 0;">%Wt:</td><td style="text-align: right; font-weight: 500;">${weight}%</td></tr>
                        <tr><td style="padding: 1px 0;">Qty/Unit:</td><td style="text-align: right;">${task.qty || 0} ${task.unit || ''}</td></tr>
                        <tr><td style="padding: 1px 0;">Amount:</td><td style="text-align: right;">${amountFormatted}</td></tr>
                    </table>
                </div>
                <div style="font-size: 0.75rem; margin-top: 5px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 5px; display: flex; justify-content: space-between; opacity: 0.7;">
                    <span>S: ${task.assigned_date ? new Date(task.assigned_date).toLocaleDateString('en-US', {month:'short', day:'numeric'}) : '-'}</span>
                    <span>D: ${task.due_date ? new Date(task.due_date).toLocaleDateString('en-US', {month:'short', day:'numeric'}) : '-'}</span>
                </div>
                <div style="margin-top: 8px; background: rgba(255,255,255,0.05); height: 4px; border-radius: 2px; overflow: hidden;">
                    <div style="width: ${task.progress || 0}%; height: 100%; background: ${priorityInfo.color};"></div>
                </div>
            `;
            return div;
        }

        function getPriorityColor(priority) {
            if(priority === 'high') return '#e74c3c';
            if(priority === 'medium') return '#f1c40f';
            return '#3498db'; // low
        }

        function getStatusClass(status) {
            if(status === 'todo') return 'status-todo';
            if(status === 'in_progress') return 'status-progress';
            if(status === 'review') return 'status-review';
            if(status === 'complete') return 'status-complete';
            return '';
        }

        function formatStatus(status) {
            if(status === 'todo') return 'To Do';
            if(status === 'in_progress') return 'In Progress';
            if(status === 'review') return 'Review';
            if(status === 'complete') return 'Complete';
            return status;
        }

        // Task Details Modal
        const detailsModal = document.getElementById('taskDetailsModal');

        function openTaskDetailsModal(task) {
            const priorityInfo = calculateActivityLevel(task);
            const weight = task.amount ? ((task.amount / projectBudget) * 100).toFixed(2) : '0.00';
            const amountFormatted = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(task.amount || 0);

            // Populate View Mode
            document.getElementById('taskModalTitle').innerText = 'Activity Details: ' + task.title;
            document.getElementById('taskModalItemNo').innerText = task.item_no || 'N/A';
            
            const prioSpan = document.getElementById('taskModalPriority');
            prioSpan.innerText = priorityInfo.level.toUpperCase();
            prioSpan.style.backgroundColor = priorityInfo.color;
            
            document.getElementById('taskModalWeight').innerText = weight + '%';
            document.getElementById('taskModalProgress').innerText = task.progress || 0;
            document.getElementById('taskModalQty').innerText = task.qty || 0;
            document.getElementById('taskModalUnit').innerText = task.unit || '';
            document.getElementById('taskModalAmount').innerText = amountFormatted;
            document.getElementById('taskModalAssigned').innerText = task.assigned_user ? task.assigned_user.name : 'Unassigned';
            document.getElementById('taskModalAssignedDate').innerText = task.assigned_date ? new Date(task.assigned_date).toLocaleDateString() : 'N/A';
            document.getElementById('taskModalDueDate').innerText = task.due_date ? new Date(task.due_date).toLocaleDateString() : 'N/A';
            document.getElementById('taskModalDescription').innerText = task.description || 'No description provided.';
            
            const statusSpan = document.getElementById('taskModalStatus');
            statusSpan.innerText = formatStatus(task.status);
            statusSpan.className = 'status-tag ' + getStatusClass(task.status);

            // Populate Edit Mode
            document.getElementById('editTaskItemNo').value = task.item_no || '';
            document.getElementById('editTaskStatus').value = task.status;
            document.getElementById('editTaskDesc').value = task.description || '';
            document.getElementById('editTaskQty').value = task.qty || 0;
            document.getElementById('editTaskUnit').value = task.unit || 'cub.m';
            document.getElementById('editTaskAmount').value = task.amount || 0;
            document.getElementById('editTaskAssigned').value = task.assigned_to || '';
            document.getElementById('editTaskAssignedDate').value = task.assigned_date ? task.assigned_date.substring(0, 10) : '';
            document.getElementById('editTaskDueDate').value = task.due_date ? task.due_date.substring(0, 10) : '';

            document.getElementById('deleteTaskBtn').onclick = () => deleteTask(task.id);

            document.getElementById('editTaskForm').onsubmit = (e) => {
                e.preventDefault();
                saveTaskChanges(task.id);
            };

            disableEditMode();
            detailsModal.style.display = 'block';
        }

        function enableEditMode() {
            document.getElementById('taskViewMode').style.display = 'none';
            document.getElementById('taskEditMode').style.display = 'block';
        }

        function disableEditMode() {
            document.getElementById('taskViewMode').style.display = 'block';
            document.getElementById('taskEditMode').style.display = 'none';
        }

        function saveTaskChanges(taskId) {
            const taskData = {
                item_no: document.getElementById('editTaskItemNo').value,
                status: document.getElementById('editTaskStatus').value,
                description: document.getElementById('editTaskDesc').value,
                qty: document.getElementById('editTaskQty').value,
                unit: document.getElementById('editTaskUnit').value,
                amount: document.getElementById('editTaskAmount').value,
                assigned_to: document.getElementById('editTaskAssigned').value || null,
                assigned_date: document.getElementById('editTaskAssignedDate').value,
                due_date: document.getElementById('editTaskDueDate').value,
            };

            fetch(`/tasks/${taskId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(taskData)
            })
            .then(res => {
                if(!res.ok) throw new Error('Update failed');
                return res.json();
            })
            .then(() => {
                closeTaskDetailsModal();
                fetchTasks();
            })
            .catch(err => alert('Error updating activity: ' + err.message));
        }

        function deleteTask(taskId) {
            if(!confirm('Are you sure you want to delete this activity? This will also remove any linked budget transactions.')) return;

            fetch(`/tasks/${taskId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => {
                if(!res.ok) throw new Error('Delete failed');
                return res.json();
            })
            .then(() => {
                closeTaskDetailsModal();
                fetchTasks();
            })
            .catch(err => alert('Error deleting activity: ' + err.message));
        }

        function closeTaskDetailsModal() {
            detailsModal.style.display = 'none';
        }

        // Add Task Modal
        const addTaskModal = document.getElementById('addTaskModal');

        function openAddTaskModal() {
            addTaskModal.style.display = 'block';
        }

        function closeAddTaskModal() {
            addTaskModal.style.display = 'none';
        }

        function handleNewTask(event) {
            event.preventDefault();
            
            const taskData = {
                item_no: document.getElementById('newTaskItemNo').value,
                description: document.getElementById('newTaskDesc').value,
                qty: document.getElementById('newTaskQty').value,
                unit: document.getElementById('newTaskUnit').value,
                amount: document.getElementById('newTaskAmount').value,
                assigned_to: document.getElementById('newTaskAssigned').value || null,
                assigned_date: document.getElementById('newTaskAssignedDate').value,
                due_date: document.getElementById('newTaskDueDate').value,
                status: 'todo',
                progress: 0
            };

            fetch(storeTaskUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(taskData)
            })
            .then(response => {
                if (!response.ok) throw new Error('Failed to create task');
                return response.json();
            })
            .then(newTask => {
                alert(`Activity "${newTask.title}" created successfully!`);
                closeAddTaskModal();
                fetchTasks(); // Refresh board
                event.target.reset();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating task. Please try again.');
            });
        }

        // Close modals on outside click
        window.onclick = function(event) {
            if (event.target === detailsModal) {
                closeTaskDetailsModal();
            }
            if (event.target === addTaskModal) {
                closeAddTaskModal();
            }
        }
    </script>
</x-workspace>
