<x-workspace header="Performance Reports" :project="$project">
    <x-slot name="buttons">
        <button class="btn btn-primary" onclick="openFilterModal()">Set Filters</button>
        <button class="btn btn-add" onclick="window.print()">Print</button>
    </x-slot>

    <style>
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .kpi-card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .kpi-card h4 {
            font-size: 0.9rem;
            text-transform: uppercase;
            opacity: 0.7;
            margin-bottom: 5px;
        }

        .kpi-card .value {
            font-size: 2.2rem;
            font-weight: bold;
        }

        .kpi-trend {
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .kpi-schedule {
            border-left-color: var(--success-color);
        }

        .kpi-budget {
            border-left-color: var(--danger-color);
        }

        .kpi-quality {
            border-left-color: var(--accent-color);
        }

        .kpi-risk {
            border-left-color: var(--warning-color);
        }

        .kpi-trend.positive {
            color: var(--success-color);
        }

        .kpi-trend.negative {
            color: var(--danger-color);
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .chart-card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .chart-card h3 {
            font-size: 1.3rem;
            color: var(--light-color);
            margin-bottom: 15px;
            border-bottom: 1px dashed var(--task-bg);
            padding-bottom: 10px;
        }

        .data-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .data-list li {
            padding: 10px 0;
            border-bottom: 1px solid var(--task-bg);
            display: flex;
            justify-content: space-between;
        }

        .data-list li:last-child {
            border-bottom: none;
        }

        @media print {

            .sidebar,
            .top-bar,
            .btn-primary,
            .btn-add,
            .btn-secondary,
            .modal-actions,
            .slot-buttons {
                display: none !important;
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important;
            }

            .kpi-card,
            .chart-card {
                break-inside: avoid;
                box-shadow: none !important;
                border: 1px solid #eee !important;
            }
        }
    </style>

    <div class="kpi-grid">
        <div class="kpi-card kpi-schedule">
            <h4>Schedule Variance</h4>
            <div class="value" id="kpiScheduleVar">--%</div>
            <div class="kpi-trend" id="kpiScheduleTrend">Fetching data...</div>
        </div>

        <div class="kpi-card kpi-budget">
            <h4>Budget Variance</h4>
            <div class="value" id="kpiBudgetVar">--</div>
            <div class="kpi-trend">Total Budget - Actuals</div>
        </div>

        <div class="kpi-card kpi-quality">
            <h4>Task Completion</h4>
            <div class="value" id="kpiCompletion">--%</div>
            <div class="kpi-trend">Overall Progress</div>
        </div>

        <div class="kpi-card kpi-risk">
            <h4>Open Issues</h4>
            <div class="value" id="kpiIssues">--</div>
            <div class="kpi-trend">Active Tasks</div>
        </div>
    </div>

    <div class="chart-grid">
        <div class="chart-card">
            <h3>Budget Breakdown</h3>
            <ul class="data-list" id="budgetBreakdownList">
                <li>Loading...</li>
            </ul>
        </div>

        <div class="chart-card">
            <h3>Task Status Distribution</h3>
            <ul class="data-list" id="taskStatusList">
                <li>Loading...</li>
            </ul>
        </div>
    </div>

    <!-- Filter Modal -->
    <div id="filterModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <div
                style="display:flex; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--primary-color); padding-bottom:10px;">
                <h3 style="color:var(--accent-color);">Set Report Filters</h3>
                <button onclick="closeFilterModal()"
                    style="background:none; border:none; color:var(--light-color); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Time Range:</label>
                <select id="reportRangeSelect"
                    style="width: 100%; padding: 10px; background: var(--task-bg); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 4px;">
                    <option value="all">All Time</option>
                    <option value="daily">Daily (Today)</option>
                    <option value="weekly">Weekly (This Week)</option>
                    <option value="monthly">Monthly (This Month)</option>
                </select>
            </div>

            <button class="btn btn-primary" style="width:100%;" onclick="applyFilters()">Apply Filters</button>
        </div>
    </div>

    <script>
        const reportsDataUrl = "{{ route('workspace.reports.data', $project) }}";

        document.addEventListener('DOMContentLoaded', () => fetchReportsData());

        function fetchReportsData(range = 'all') {
            fetch(`${reportsDataUrl}?range=${range}`)
                .then(res => res.json())
                .then(data => {
                    renderKPIs(data);
                    renderBudgetList(data);
                    renderTaskStats(data.task_stats);
                })
                .catch(err => console.error('Error fetching reports:', err));
        }

        const filterModal = document.getElementById('filterModal');
        function openFilterModal() { filterModal.style.display = 'block'; }
        function closeFilterModal() { filterModal.style.display = 'none'; }

        function applyFilters() {
            const range = document.getElementById('reportRangeSelect').value;
            fetchReportsData(range);
            closeFilterModal();
        }

        window.onclick = function (e) {
            if (e.target === filterModal) closeFilterModal();
        }

        function renderKPIs(data) {
            const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });

            // Schedule KPI (SV)
            const sv = data.project_kpis.schedule_variance || 0;
            const svEl = document.getElementById('kpiScheduleVar');
            svEl.innerText = (sv > 0 ? '+' : '') + sv + '%';
            svEl.className = 'value ' + (sv >= 0 ? 'positive' : 'negative');

            const trendEl = document.getElementById('kpiScheduleTrend');
            trendEl.innerText = sv >= 0 ? 'Ahead of Schedule' : 'Behind Schedule';
            trendEl.className = 'kpi-trend ' + (sv >= 0 ? 'positive' : 'negative');

            // Budget KPI
            const variance = data.project_kpis.budget_variance;
            const budgetEl = document.getElementById('kpiBudgetVar');
            budgetEl.innerText = formatter.format(variance);
            budgetEl.className = 'value ' + (variance >= 0 ? 'positive' : 'negative');

            // Actual Progress (Weighted)
            const actualProgress = data.project_kpis.actual_progress || 0;
            document.getElementById('kpiCompletion').innerText = actualProgress + '%';

            // Issues (using open tasks)
            const openTasks = data.task_stats.total - data.task_stats.completed;
            document.getElementById('kpiIssues').innerText = openTasks;
        }

        function renderBudgetList(data) {
            const list = document.getElementById('budgetBreakdownList');
            const formatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });

            list.innerHTML = `
                <li>
                     <span>Total Project Budget</span>
                     <span>${formatter.format(data.project_kpis.total_budget)}</span>
                </li>
                <li>
                     <span>Total Actual Expenditure</span>
                     <span>${formatter.format(data.project_kpis.total_spent)}</span>
                </li>
                <li style="border-top: 1px solid var(--task-bg); margin-top: 10px; padding-top: 10px;">
                     <span>Planned Progress (Calendar)</span>
                     <span>${data.project_kpis.planned_progress}%</span>
                </li>
                <li>
                     <span>Actual Progress (Weighted)</span>
                     <span>${data.project_kpis.actual_progress}%</span>
                </li>
                <li style="border-top: 2px solid var(--task-bg); margin-top: 10px; padding-top: 10px;">
                     <strong style="color:var(--accent-color)">Budget Variance</strong>
                     <strong style="color: ${data.project_kpis.budget_variance >= 0 ? 'var(--success-color)' : 'var(--danger-color)'}">
                        ${formatter.format(data.project_kpis.budget_variance)}
                     </strong>
                </li>
            `;
        }

        function renderTaskStats(stats) {
            const list = document.getElementById('taskStatusList');
            list.innerHTML = '';

            const items = [
                { label: 'To Do', count: stats.todo, color: '#95a5a6' },
                { label: 'In Progress', count: stats.in_progress, color: '#3498db' },
                { label: 'Review', count: stats.review, color: '#f1c40f' },
                { label: 'Complete', count: stats.completed, color: '#2ecc71' }
            ];

            items.forEach(item => {
                const li = document.createElement('li');
                li.innerHTML = `
                    <span style="border-left: 4px solid ${item.color}; padding-left: 10px;">${item.label}</span>
                    <span style="font-weight:bold;">${item.count}</span>
                `;
                list.appendChild(li);
            });
        }
    </script>
</x-workspace>