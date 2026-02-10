<x-workspace header="Budget Tracker" :project="$project">
    <x-slot name="buttons">
        <button class="btn btn-add" onclick="openAddTransactionModal()">+ Add Transaction</button>
        <button class="btn btn-primary" onclick="alert('Generating Full Budget Report...')">Generate Report</button>
    </x-slot>

    <style>
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .summary-card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .summary-card h4 {
            font-size: 0.9rem;
            text-transform: uppercase;
            opacity: 0.7;
            margin-bottom: 10px;
        }

        .summary-card .value {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .card-budget { border-left-color: var(--accent-color); }
        .card-spent { border-left-color: var(--warning-color); }
        .card-variance { border-left-color: var(--danger-color); }
        .card-remaining { border-left-color: var(--success-color); }

        .value.positive { color: var(--success-color); }
        .value.negative { color: var(--danger-color); }

        .expense-section h3 {
            font-size: 1.5rem;
            color: var(--light-color);
            margin-bottom: 20px;
            border-bottom: 1px solid var(--card-bg);
            padding-bottom: 10px;
        }

        .budget-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--card-bg);
            border-radius: 8px;
            overflow: hidden;
        }

        .budget-table th, .budget-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--task-bg);
        }

        .budget-table th {
            background-color: var(--task-bg);
            font-size: 0.9rem;
            text-transform: uppercase;
            color: var(--accent-color);
        }

        .budget-table tr:hover {
            background-color: var(--task-bg);
        }

        .status-cell.safe { color: var(--success-color); }
        .status-cell.warning { color: var(--warning-color); }
        .status-cell.over { color: var(--danger-color); font-weight: bold; }

        .progress-bar-container {
            background-color: var(--primary-color);
            border-radius: 4px;
            height: 8px;
            width: 100%;
            max-width: 150px;
        }

        .progress-bar {
            height: 8px;
            border-radius: 4px;
        }
        
        /* Modal - Reuse styles from workspace component or global if possible, 
           but defining here since scoped styles in other files might not reach */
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

    <div class="summary-grid">
        <div class="summary-card card-budget">
            <h4>Total Budget</h4>
            <div class="value" id="totalBudget">₱0</div>
        </div>

        <div class="summary-card card-spent">
            <h4>Total Spent (Actuals)</h4>
            <div class="value" id="totalSpent">₱0</div>
        </div>

        <div class="summary-card card-variance">
            <h4>Budget Variance</h4>
            <div class="value" id="budgetVariance">₱0</div>
        </div>

        <div class="summary-card card-remaining">
            <h4>Remaining Funds</h4>
            <div class="value" id="remainingFunds">₱0</div>
        </div>
    </div>

    <div class="expense-section">
        <h3>Transaction History & Cost Breakdown</h3>

        <table class="budget-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Activity Description</th>
                    <th>Budgeted Amount</th>
                    <th>Actual Amount</th>
                    <th>Variance (%)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="budgetTableBody">
                <!-- Rows will be injected by JS -->
                <tr><td colspan="6" style="text-align:center; padding: 20px;">Loading budget data...</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Add Transaction Modal -->
    <div id="addTransactionModal" class="modal">
        <div class="modal-content">
            <div style="display:flex; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--primary-color); padding-bottom:10px;">
                <h3 style="color:var(--accent-color);">Add New Transaction</h3>
                <button onclick="closeAddTransactionModal()" style="background:none; border:none; color:var(--light-color); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            
            <form onsubmit="handleNewTransaction(event)">
                <label>Choose an Activity:</label>
                <input list="activityOptions" id="transActivityInput" placeholder="Type to search activity..." required style="width: 100%; padding: 10px; margin-bottom: 15px; background: var(--task-bg); border: 1px solid rgba(255,255,255,0.1); color: black; border-radius: 4px;">
                <datalist id="activityOptions">
                    <!-- Options populated by JS -->
                </datalist>
                <input type="hidden" id="transTaskId">

                <label>Date:</label>
                <input type="date" id="transDate" required>
                
                <label>Actual Amount (₱):</label>
                <input type="number" id="transActual" step="0.01" required>

                <button type="submit" class="btn btn-add" style="width:100%; margin-top:20px;">Save Transaction</button>
            </form>
        </div>
    </div>

    <script>
        const projectBudget = {{ $project->budget ?? 0 }};
        const budgetDataUrl = "{{ route('workspace.budget.data', $project) }}";
        const storeTransUrl = "{{ route('workspace.budget.store', $project) }}";
        const deleteTransUrlBase = "{{ url('/budget-transactions') }}"; // corrected base path

        document.addEventListener('DOMContentLoaded', fetchBudgetData);

        let projectTasks = [];

        function fetchBudgetData() {
            fetch(budgetDataUrl)
                .then(res => {
                    if (!res.ok) {
                        if (res.status === 403) throw new Error('You do not have permission to view budget data.');
                        throw new Error('Failed to fetch budget data.');
                    }
                    return res.json();
                })
                .then(data => {
                    projectTasks = data.tasks;
                    populateActivityOptions(data.tasks);
                    renderSummary(data.summary);
                    renderTable(data.transactions);
                })
                .catch(err => {
                    console.error('Error fetching budget:', err);
                    document.getElementById('budgetTableBody').innerHTML = `<tr><td colspan="6" style="text-align:center; padding: 20px; color: var(--danger-color);">${err.message}</td></tr>`;
                });
        }

        function populateActivityOptions(tasks) {
            const datalist = document.getElementById('activityOptions');
            datalist.innerHTML = '';
            tasks.forEach(task => {
                const option = document.createElement('option');
                option.value = task.description;
                option.dataset.id = task.id;
                datalist.appendChild(option);
            });

            // Handle input selection to set hidden ID
            const input = document.getElementById('transActivityInput');
            input.oninput = function() {
                const selectedTask = tasks.find(t => t.description === this.value);
                document.getElementById('transTaskId').value = selectedTask ? selectedTask.id : '';
            };
        }

        function renderSummary(summary) {
            const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
            
            // Recalculate based on fetched summary if needed, or use controller data if complete
            // Controller returns: total_budget (project budget), total_spent (sum actuals)
            
            const totalBudget = summary.total_budget || 0;
            const totalSpent = summary.total_spent || 0;
            const variance = totalBudget - totalSpent;

            document.getElementById('totalBudget').innerText = formatter.format(totalBudget);
            document.getElementById('totalSpent').innerText = formatter.format(totalSpent);
            
            const varEl = document.getElementById('budgetVariance');
            varEl.innerText = formatter.format(variance);
            varEl.className = 'value ' + (variance >= 0 ? 'positive' : 'negative');

            const remEl = document.getElementById('remainingFunds');
            remEl.innerText = formatter.format(Math.max(0, variance)); // Assuming remaining can't be negative for display "funds" logic, or just show variance
        }

        function renderTable(transactions) {
            const tbody = document.getElementById('budgetTableBody');
            tbody.innerHTML = '';

            if (transactions.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding: 20px;">No transactions recorded.</td></tr>';
                return;
            }

            const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });

            transactions.forEach(t => {
                const row = document.createElement('tr');
                const budgeted = t.budgeted_amount || 0;
                const actual = t.actual_amount || 0;
                
                let variancePercent = 0;
                if (budgeted > 0) {
                    variancePercent = ((actual - budgeted) / budgeted) * 100;
                }
                
                let varianceClass = 'safe';
                if (variancePercent > 0) varianceClass = 'over';
                else if (variancePercent > -10) varianceClass = 'warning'; 

                row.innerHTML = `
                    <td>${new Date(t.date).toLocaleDateString()}</td>
                    <td>
                        <strong>${t.description}</strong>
                        ${t.task ? `<br><span style="font-size:0.75rem; color:var(--brand-orange)">${t.task.item_no || ''}</span>` : ''}
                    </td>
                    <td>${formatter.format(budgeted)}</td>
                    <td>${formatter.format(actual)}</td>
                    <td class="status-cell ${varianceClass}">${variancePercent.toFixed(2)}%</td>
                    <td>
                        <button onclick="deleteTransaction('${t.id}')" style="color:var(--danger-color); background:none; border:none; cursor:pointer;" title="Delete">🗑️</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Modal Logic
        const modal = document.getElementById('addTransactionModal');
        function openAddTransactionModal() { modal.style.display = 'block'; }
        function closeAddTransactionModal() { modal.style.display = 'none'; }
        window.onclick = function(e) { if(e.target === modal) closeAddTransactionModal(); }

        function handleNewTransaction(e) {
            e.preventDefault();
            
            const taskId = document.getElementById('transTaskId').value;
            if (!taskId) {
                alert('Please select a valid activity from the dropdown.');
                return;
            }

            const data = {
                task_id: taskId,
                date: document.getElementById('transDate').value,
                actual_amount: document.getElementById('transActual').value
            };

            fetch(storeTransUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
            .then(res => {
                if(!res.ok) throw new Error('Failed to save');
                return res.json();
            })
            .then(() => {
                alert('Transaction saved!');
                closeAddTransactionModal();
                fetchBudgetData();
                e.target.reset();
            })
            .catch(err => {
                console.error(err);
                alert('Error saving transaction.');
            });
        }

        function deleteTransaction(id) {
            if(!confirm('Are you sure you want to delete this transaction?')) return;

            fetch(`${deleteTransUrlBase}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => {
                if(!res.ok) throw new Error('Failed to delete');
                return res.json();
            })
            .then(() => {
                fetchBudgetData();
            })
            .catch(err => alert('Error deleting transaction.'));
        }
    </script>
</x-workspace>
