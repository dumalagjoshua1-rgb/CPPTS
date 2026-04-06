<x-workspace header="Activities Budget Tracker" :project="$project">
    <x-slot name="buttons">
        <button class="btn btn-primary"
            onclick="window.open('{{ route('workspace.budget.report', $project) }}', '_blank')">Generate Report</button>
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

        .card-budget {
            border-left-color: var(--accent-color);
        }

        .card-spent {
            border-left-color: var(--warning-color);
        }

        .card-variance {
            border-left-color: var(--danger-color);
        }

        .card-remaining {
            border-left-color: var(--success-color);
        }

        .value.positive {
            color: var(--success-color);
        }

        .value.negative {
            color: var(--danger-color);
        }

        .expense-section h3 {
            font-size: 1.5rem;
            color: var(--brand-blue);
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding-bottom: 10px;
        }

        .budget-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--card-bg);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .budget-table th,
        .budget-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        .budget-table th {
            background-color: #f8fafc;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: var(--brand-blue);
            font-weight: bold;
        }

        .status-cell.safe {
            color: var(--success-color);
        }

        .status-cell.warning {
            color: var(--warning-color);
        }

        .status-cell.over {
            color: var(--danger-color);
            font-weight: bold;
        }
    </style>

    <div class="summary-grid">
        <div class="summary-card card-budget">
            <h4>Total Project Budget</h4>
            <div class="value" id="totalProjectBudget">₱0</div>
        </div>

        <div class="summary-card card-spent">
            <h4>Allocated to Activities</h4>
            <div class="value" id="totalAllocated">₱0</div>
        </div>

        <div class="summary-card card-variance">
            <h4>Total Actual Amount</h4>
            <div class="value" id="totalSpent">₱0</div>
        </div>

        <div class="summary-card card-remaining">
            <h4>Project Balance</h4>
            <div class="value" id="projectBalance">₱0</div>
        </div>
    </div>

    <div class="expense-section">
        <h3>Activities Budget Overview</h3>

        <table class="budget-table">
            <thead>
                <tr>
                    <th>Item No</th>
                    <th>Activity Description</th>
                    <th>Budgeted (₱)</th>
                    <th>Actual (₱)</th>
                    <th>Variance (₱)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="budgetTableBody">
                <tr>
                    <td colspan="6" style="text-align:center; padding: 20px;">Loading activities budget data...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        const budgetDataUrl = "{{ route('workspace.budget.data', $project) }}";

        document.addEventListener('DOMContentLoaded', fetchBudgetData);

        function fetchBudgetData() {
            fetch(budgetDataUrl)
                .then(res => {
                    if (!res.ok) throw new Error('Failed to fetch budget data.');
                    return res.json();
                })
                .then(data => {
                    renderSummary(data.summary, data.tasks);
                    renderTable(data.tasks);
                })
                .catch(err => {
                    console.error('Error fetching budget:', err);
                    document.getElementById('budgetTableBody').innerHTML = `<tr><td colspan="6" style="text-align:center; padding: 20px; color: var(--danger-color);">${err.message}</td></tr>`;
                });
        }

        function renderSummary(summary, tasks) {
            const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });

            const totalProjectBudget = summary.total_project_budget || 0;
            const totalAllocated = summary.total_allocated || 0;
            const totalSpent = summary.total_spent || 0;
            const balance = totalProjectBudget - totalSpent;

            document.getElementById('totalProjectBudget').innerText = formatter.format(totalProjectBudget);
            document.getElementById('totalAllocated').innerText = formatter.format(totalAllocated);
            document.getElementById('totalSpent').innerText = formatter.format(totalSpent);

            const balEl = document.getElementById('projectBalance');
            balEl.innerText = formatter.format(balance);
            balEl.className = 'value ' + (balance >= 0 ? 'positive' : 'negative');
        }

        function renderTable(tasks) {
            const tbody = document.getElementById('budgetTableBody');
            tbody.innerHTML = '';

            if (!tasks || tasks.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding: 20px;">No activities found.</td></tr>';
                return;
            }

            const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });

            tasks.forEach(t => {
                const row = document.createElement('tr');
                const budgeted = parseFloat(t.amount) || 0;
                const actual = parseFloat(t.cumulative_actual_amount) || 0;
                const variance = budgeted - actual;

                let statusClass = 'safe';
                let statusText = 'On Target';

                if (variance < 0) {
                    statusClass = 'over';
                    statusText = 'Over Budget';
                } else if (variance < (budgeted * 0.1) && budgeted > 0) {
                    statusClass = 'warning';
                    statusText = 'Near Limit';
                }

                row.innerHTML = `
                    <td style="font-weight:bold; color:var(--brand-orange)">${t.item_no || 'N/A'}</td>
                    <td>${t.title || t.description}</td>
                    <td>${formatter.format(budgeted)}</td>
                    <td>${formatter.format(actual)}</td>
                    <td class="${variance >= 0 ? 'positive' : 'negative'}">${formatter.format(variance)}</td>
                    <td class="status-cell ${statusClass}">${statusText}</td>
                `;
                tbody.appendChild(row);
            });
        }
    </script>
</x-workspace>