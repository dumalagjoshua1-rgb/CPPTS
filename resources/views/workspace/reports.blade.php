<x-workspace header="Performance Reports" :project="$project">
    <x-slot name="buttons">
        <button
            class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 focus:outline-none shadow-sm transition-colors print:hidden"
            onclick="openFilterModal()">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                </path>
            </svg>
            Set Filters
        </button>
        <button
            class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-white bg-cppts-orange rounded-lg hover:bg-orange-600 focus:outline-none shadow-sm transition-colors print:hidden"
            onclick="const range = document.getElementById('reportRangeSelect') ? document.getElementById('reportRangeSelect').value : 'all'; window.open('{{ route('workspace.reports.print', $project) }}?range=' + range, '_blank');">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                </path>
            </svg>
            Generate PDF
        </button>
    </x-slot>

    <style>
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .kpi-card,
            .chart-card {
                break-inside: avoid;
                border: 1px solid #e5e7eb !important;
                box-shadow: none !important;
            }
        }
    </style>

    <!-- Dedicated Print Header (Only visible on print) -->
    <div class="hidden print:block mb-8 pb-4 border-b-2 border-gray-200">
        <h1 class="text-3xl font-black text-gray-900">Project Performance Report</h1>
        <h2 class="text-xl font-bold text-cppts-blue mt-2">{{ $project->name }}</h2>
        <div class="flex justify-between items-center mt-4 text-sm font-medium text-gray-500">
            <span>Generated: {{ now()->format('F j, Y h:i A') }}</span>
            <span>Printed by: {{ Auth::user()->name }}</span>
        </div>
    </div>


    <div class="p-4 sm:p-6 md:p-8 max-w-7xl mx-auto w-full print:p-0">

    <!-- Header Section (Hidden on Print) -->
    <div
        class="bg-white p-4 sm:p-5 md:p-6 rounded-2xl mb-5 sm:mb-6 shadow-sm border border-gray-100 border-l-4 border-l-cppts-blue relative overflow-hidden group w-full flex justify-between items-center print:hidden">
        <div
            class="absolute -right-6 -top-6 w-24 h-24 bg-cppts-blue/5 rounded-full blur-xl group-hover:bg-cppts-blue/10 transition-colors pointer-events-none">
        </div>
        <div class="relative z-10">
            <h2 class="text-xl font-black text-gray-900 tracking-tight">Project Overview Dashboard</h2>
            <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-wider">Key performance indicators &
                financials</p>
        </div>
        <div class="relative z-10 flex flex-col items-end">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                Active View
            </span>
            <span class="text-sm font-black text-cppts-blue tracking-tight" id="activeFilterLabel">All Time</span>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 print:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
        <!-- Schedule KPI -->
        <div
            class="kpi-card bg-white p-5 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-green-500 flex flex-col relative overflow-hidden group">
            <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-12 h-12 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <h4 class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 relative z-10">Schedule
                Variance</h4>
            <div class="text-3xl font-black text-gray-900 tracking-tight relative z-10" id="kpiScheduleVar">--%</div>
            <div class="text-xs font-bold mt-2 relative z-10 flex items-center gap-1" id="kpiScheduleTrend">
                <span class="text-gray-400">Fetching data...</span>
            </div>
        </div>

        <!-- Budget KPI -->
        <div
            class="kpi-card bg-white p-5 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-red-500 flex flex-col relative overflow-hidden group">
            <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                    <path fill-rule="evenodd"
                        d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <h4 class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 relative z-10">Budget Variance
            </h4>
            <div class="text-2xl xl:text-3xl font-black text-gray-900 tracking-tighter relative z-10"
                style="word-break: break-word;" id="kpiBudgetVar">--
            </div>
            <div class="text-xs font-medium text-gray-400 mt-2 relative z-10">Total Budget - Actuals</div>
        </div>

        <!-- Quality/Completion KPI -->
        <div
            class="kpi-card bg-white p-5 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-cppts-blue flex flex-col relative overflow-hidden group">
            <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-12 h-12 text-cppts-blue" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <h4 class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 relative z-10">Task Completion
            </h4>
            <div class="text-3xl font-black text-gray-900 tracking-tight relative z-10" id="kpiCompletion">--%</div>
            <div class="text-xs font-medium text-gray-400 mt-2 relative z-10">Overall Progress</div>
        </div>

        <!-- Risk/Issues KPI -->
        <div
            class="kpi-card bg-white p-5 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-cppts-orange flex flex-col relative overflow-hidden group cursor-pointer hover:bg-orange-50/30 transition-colors"
            onclick="fetchActivityList('issues', 'Open Issues')">
            <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-12 h-12 text-cppts-orange" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <h4 class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 relative z-10">Open Issues
            </h4>
            <div class="text-3xl font-black text-gray-900 tracking-tight relative z-10" id="kpiIssues">--</div>
            <div class="text-xs font-medium text-gray-400 mt-2 relative z-10">Active/Pending Tasks</div>
        </div>
    </div>

    <!-- Data Lists Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 print:grid-cols-2 gap-6 lg:gap-8">

        <!-- Budget Breakdown -->
        <div
            class="chart-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full">
            <div class="p-5 md:p-6 border-b border-gray-50 bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-lg font-black text-gray-900 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-cppts-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Budget Breakdown
                </h3>
            </div>
            <div class="p-5 md:p-6 flex-grow">
                <ul class="flex flex-col space-y-1" id="budgetBreakdownList">
                    <li class="py-8 text-center text-gray-400 font-medium flex justify-center items-center gap-2">
                        <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                            </path>
                        </svg>
                        Loading financials...
                    </li>
                </ul>
            </div>
        </div>

        <!-- Task Status Distribution -->
        <div
            class="chart-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full">
            <div class="p-5 md:p-6 border-b border-gray-50 bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-lg font-black text-gray-900 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-cppts-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                    Task Status Distribution
                </h3>
            </div>
            <div class="p-5 md:p-6 flex-grow">
                <ul class="flex flex-col gap-3" id="taskStatusList">
                    <li class="py-8 text-center text-gray-400 font-medium flex justify-center items-center gap-2">
                        <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                            </path>
                        </svg>
                        Loading distribution...
                    </li>
                </ul>
            </div>
        </div>
    </div>
    </div>{{-- end outer wrapper --}}

    <!-- Filter Modal (Hidden on Print) -->
    <div id="filterModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 backdrop-blur-sm print:hidden"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div
                class="relative w-full max-w-sm p-6 mx-auto bg-white rounded-2xl shadow-xl transform transition-all text-left">

                <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-black text-gray-900 tracking-tight" id="modal-title">Set Report Filters</h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition-colors focus:ring-2 focus:ring-cppts-blue/20"
                        onclick="closeFilterModal()">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Time
                            Range</label>
                        <select id="reportRangeSelect"
                            class="block w-full px-4 py-2.5 text-sm font-semibold text-gray-900 bg-gray-50 border border-gray-300 rounded-xl focus:ring-cppts-blue focus:border-cppts-blue transition-colors cursor-pointer">
                            <option value="all">All Time</option>
                            <option value="daily">Daily (Today)</option>
                            <option value="weekly">Weekly (This Week)</option>
                            <option value="monthly">Monthly (This Month)</option>
                        </select>
                    </div>

                    <button type="button"
                        class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-bold text-white bg-cppts-blue hover:bg-blue-800 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cppts-blue transition-all"
                        onclick="applyFilters()">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity List Modal -->
    <div id="activityListModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 backdrop-blur-sm print:hidden"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div
                class="relative w-full max-w-2xl p-0 mx-auto bg-white rounded-2xl shadow-2xl transform transition-all text-left overflow-hidden">
                
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight" id="activityModalTitle">Activities</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5" id="activityModalSubtitle">Filtered listing</p>
                    </div>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex items-center transition-colors focus:ring-2 focus:ring-cppts-blue/20"
                        onclick="closeActivityModal()">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <div class="max-h-[60vh] overflow-y-auto overflow-x-auto p-0">
                    <table class="w-full text-left border-collapse min-w-[480px]">
                        <thead class="sticky top-0 bg-white border-b border-gray-100 z-10">
                            <tr>
                                <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Activity</th>
                                <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Phase</th>
                                <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Progress</th>
                                <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Due Date</th>
                            </tr>
                        </thead>
                        <tbody id="activityTableBody" class="divide-y divide-gray-50">
                            <!-- Rows injected here -->
                        </tbody>
                    </table>
                    <div id="activityModalEmpty" class="hidden p-12 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <p class="text-gray-400 font-medium">No activities found for this filter.</p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-colors text-sm shadow-sm" onclick="closeActivityModal()">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const reportsDataUrl = "{{ route('workspace.reports.data', $project) }}";
        const reportsActivitiesUrl = "{{ route('workspace.reports.activities', $project) }}";

        const formatPHP = (amount) => {
            const num = parseFloat(amount) || 0;
            const formatted = new Intl.NumberFormat('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(Math.abs(num));
            return (num < 0 ? '-' : '') + '\u20B1' + formatted;
        };

        document.addEventListener('DOMContentLoaded', () => fetchReportsData());

        function fetchReportsData(range = 'all') {
            // Update Label
            const select = document.getElementById('reportRangeSelect');
            const rangeText = Array.from(select.options).find(opt => opt.value === range)?.text || 'All Time';
            document.getElementById('activeFilterLabel').innerText = rangeText;

            fetch(`${reportsDataUrl}?range=${range}`)
                .then(res => res.json())
                .then(data => {
                    renderKPIs(data);
                    renderBudgetList(data);
                    renderTaskStats(data.task_stats);
                })
                .catch(err => {
                    console.error('Error fetching reports:', err);
                    SysAlert("Failed to load report data.", 'Error', 'danger');
                });
        }

        const filterModal = document.getElementById('filterModal');
        function openFilterModal() { filterModal.classList.remove('hidden'); }
        function closeFilterModal() { filterModal.classList.add('hidden'); }

        function applyFilters() {
            const range = document.getElementById('reportRangeSelect').value;
            fetchReportsData(range);
            closeFilterModal();
        }

        window.onclick = function (e) {
            // Disabled click outside to close as per requirement
        }

        function renderKPIs(data) {
            // Schedule KPI (SV)
            const sv = data.project_kpis.schedule_variance || 0;
            const svEl = document.getElementById('kpiScheduleVar');
            svEl.innerText = (sv > 0 ? '+' : '') + sv + '%';

            // Adjust Card Border based on Value
            const svCard = svEl.closest('.kpi-card');
            if (sv >= 0) {
                svEl.className = 'text-3xl font-black tracking-tight relative z-10 text-green-600';
                svCard.className = svCard.className.replace(/border-l-\w+-500/, 'border-l-green-500');
            } else {
                svEl.className = 'text-3xl font-black tracking-tight relative z-10 text-red-600';
                svCard.className = svCard.className.replace(/border-l-\w+-500/, 'border-l-red-500');
            }

            const trendEl = document.getElementById('kpiScheduleTrend');
            if (sv >= 0) {
                trendEl.innerHTML = `<svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> <span class="text-green-600">Ahead of Schedule</span>`;
            } else {
                trendEl.innerHTML = `<svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg> <span class="text-red-600">Behind Schedule</span>`;
            }

            // Budget KPI
            const variance = data.project_kpis.budget_variance;
            const budgetEl = document.getElementById('kpiBudgetVar');
            const budgetCard = budgetEl.closest('.kpi-card');
            budgetEl.innerText = formatPHP(Math.abs(variance)); // Show abs value, sign via color

            if (variance >= 0) {
                // Under budget is good (green)
                budgetEl.className = 'text-lg sm:text-2xl xl:text-3xl font-black tracking-tighter relative z-10 text-green-600 font-mono';
                budgetCard.className = budgetCard.className.replace(/border-l-\w+-500/, 'border-l-green-500');
            } else {
                // Over budget is bad (red)
                budgetEl.innerText = formatPHP(-Math.abs(variance));
                budgetEl.className = 'text-lg sm:text-2xl xl:text-3xl font-black tracking-tighter relative z-10 text-red-600 font-mono';
                budgetCard.className = budgetCard.className.replace(/border-l-\w+-500/, 'border-l-red-500');
            }

            // Actual Progress (Weighted)
            const actualProgress = data.project_kpis.actual_progress || 0;
            document.getElementById('kpiCompletion').innerText = actualProgress + '%';

            // Issues (using open tasks)
            const openTasks = data.task_stats.total - data.task_stats.completed;
            document.getElementById('kpiIssues').innerText = openTasks;
        }

        function renderBudgetList(data) {
            const list = document.getElementById('budgetBreakdownList');

            list.innerHTML = `
                <li class="flex justify-between items-center py-3 border-b border-gray-50 group hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                     <span class="text-xs sm:text-sm font-semibold text-gray-600 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                        Total Project Budget
                     </span>
                     <span class="font-mono font-bold text-xs sm:text-sm text-gray-900">${formatPHP(data.project_kpis.total_budget)}</span>
                </li>
                <li class="flex justify-between items-center py-3 border-b border-gray-50 group hover:bg-gray-50/50 px-2 rounded-lg transition-colors">
                     <span class="text-xs sm:text-sm font-semibold text-gray-600 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-cppts-orange"></span>
                        Total Actual Expenditure
                     </span>
                     <span class="font-mono font-bold text-xs sm:text-sm text-gray-900">${formatPHP(data.project_kpis.total_spent)}</span>
                </li>
                <li class="flex justify-between items-center py-3 mt-2 bg-gray-50/80 px-4 rounded-xl border border-gray-100">
                     <span class="text-xs sm:text-sm font-bold text-gray-700">Planned Progress (Time)</span>
                     <span class="font-black text-xs sm:text-sm text-gray-900 bg-white px-2 py-0.5 rounded border border-gray-200">${data.project_kpis.planned_progress}%</span>
                </li>
                <li class="flex justify-between items-center py-3 mb-2 bg-blue-50/50 px-4 rounded-xl border border-blue-100 mt-2">
                     <span class="text-xs sm:text-sm font-bold text-cppts-blue">Actual Progress (Weighted)</span>
                     <span class="font-black text-xs sm:text-sm text-cppts-blue bg-white px-2 py-0.5 rounded border border-blue-100 shadow-sm">${data.project_kpis.actual_progress}%</span>
                </li>
                <li class="flex justify-between items-center py-3 mt-4 bg-gray-900 text-white px-4 rounded-xl shadow-md border border-gray-800 relative overflow-hidden group">
                     <div class="absolute inset-0 bg-gradient-to-r from-gray-800 to-gray-900 z-0"></div>
                     <strong class="text-xs font-bold tracking-wider uppercase relative z-10 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Variance
                     </strong>
                     <strong class="font-mono text-xs sm:text-sm font-black relative z-10 ${data.project_kpis.budget_variance >= 0 ? 'text-green-400' : 'text-red-400'}">
                        ${data.project_kpis.budget_variance >= 0 ? '+' : ''}${formatPHP(data.project_kpis.budget_variance)}
                     </strong>
                </li>
            `;
        }

        function renderTaskStats(stats) {
            const list = document.getElementById('taskStatusList');
            list.innerHTML = '';

            const total = stats.total || 1; // prevent div by zero

            const items = [
                { label: 'Completed', count: stats.completed, color: 'bg-green-500', bg: 'bg-green-50', status: 'complete' },
                { label: 'In Progress', count: stats.in_progress, color: 'bg-blue-500', bg: 'bg-blue-50', status: 'in_progress' },
                { label: 'For Review', count: stats.review, color: 'bg-yellow-500', bg: 'bg-yellow-50', status: 'review' },
                { label: 'To Do', count: stats.todo, color: 'bg-gray-400', bg: 'bg-gray-50', status: 'todo' }
            ];

            items.forEach(item => {
                const percentage = Math.round((item.count / total) * 100) || 0;
                const li = document.createElement('li');
                li.className = `flex flex-col gap-2 p-3 sm:p-4 rounded-xl border border-gray-100 ${item.bg} hover:shadow-md transition-all cursor-pointer group/item`;
                li.onclick = () => fetchActivityList(item.status, item.label);

                li.innerHTML = `
                    <div class="flex justify-between items-center w-full">
                        <span class="text-sm font-bold text-gray-700 flex items-center gap-2 group-hover/item:text-gray-900 transition-colors">
                            <span class="w-3 h-3 rounded-full ${item.color} shadow-sm"></span>
                            ${item.label}
                        </span>
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-black text-gray-900 group-hover/item:scale-110 transition-transform">${item.count}</span>
                            <svg class="w-4 h-4 text-gray-300 group-hover/item:text-gray-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                    <div class="w-full bg-white/60 rounded-full h-1.5 overflow-hidden">
                        <div class="${item.color} h-1.5 rounded-full" style="width: ${percentage}%"></div>
                    </div>
                `;
                list.appendChild(li);
            });
        }

        const activityModal = document.getElementById('activityListModal');
        const activityBody = document.getElementById('activityTableBody');
        const activityEmpty = document.getElementById('activityModalEmpty');

        function fetchActivityList(filter, label) {
            document.getElementById('activityModalTitle').innerText = label;
            document.getElementById('activityModalSubtitle').innerText = `Viewing ${label.toLowerCase()} activities`;
            
            activityBody.innerHTML = `<tr><td colspan="4" class="px-6 py-12 text-center text-gray-400 font-medium"><svg class="w-6 h-6 animate-spin mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Fetching activities...</td></tr>`;
            activityEmpty.classList.add('hidden');
            activityModal.classList.remove('hidden');

            const param = isNaN(filter) ? (['overdue', 'critical', 'issues'].includes(filter) ? `type=${filter}` : `status=${filter}`) : `status=${filter}`;
            
            fetch(`${reportsActivitiesUrl}?${param}`)
                .then(res => res.json())
                .then(data => {
                    renderActivityTable(data);
                })
                .catch(err => {
                    console.error('Error fetching activities:', err);
                    SysAlert("Failed to load activities.", 'Error', 'danger');
                    closeActivityModal();
                });
        }

        function renderActivityTable(activities) {
            activityBody.innerHTML = '';
            
            if (activities.length === 0) {
                activityEmpty.classList.remove('hidden');
                return;
            }

            activityEmpty.classList.add('hidden');
            activities.forEach(activity => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-gray-50/50 transition-colors";
                
                const statusColor = activity.status === 'complete' ? 'bg-green-100 text-green-700' : 
                                  activity.status === 'review' ? 'bg-yellow-100 text-yellow-700' : 
                                  activity.status === 'todo' ? 'bg-gray-100 text-gray-700' : 'bg-blue-100 text-blue-700';

                tr.innerHTML = `
                    <td class="px-4 py-3">
                        <div class="text-sm font-bold text-gray-900">${activity.name || 'N/A'}</div>
                        ${activity.is_overdue ? '<span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-600 mt-1 uppercase tracking-tighter">Overdue</span>' : ''}
                        ${activity.is_critical ? '<span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-600 mt-1 uppercase tracking-tighter ml-1">Critical</span>' : ''}
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-xs font-medium text-gray-500 whitespace-nowrap">${activity.phase || 'N/A'}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-12 bg-gray-100 rounded-full h-1 overflow-hidden">
                                <div class="bg-cppts-blue h-full" style="width: ${activity.progress || 0}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-700">${activity.progress || 0}%</span>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold ${statusColor} mt-1 uppercase tracking-widest">${(activity.status || 'todo').replace('_', ' ')}</span>
                    </td>
                    <td class="px-4 py-3 text-xs font-bold text-gray-600 whitespace-nowrap">${activity.due_date || 'N/A'}</td>
                `;
                activityBody.appendChild(tr);
            });
        }

        function closeActivityModal() { activityModal.classList.add('hidden'); }
    </script>
</x-workspace>