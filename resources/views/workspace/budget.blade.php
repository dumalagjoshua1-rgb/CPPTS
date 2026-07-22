<x-workspace header="Activities Budget Tracker" :project="$project">
    <x-slot name="buttons">
        <button
            class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-white bg-cppts-blue rounded-lg hover:bg-blue-800 focus:outline-none shadow-sm transition-colors"
            onclick="window.open('{{ route('workspace.budget.report', $project) }}', '_blank')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                </path>
            </svg>
            Generate Report
        </button>
    </x-slot>

    <div class="p-4 sm:p-6 md:p-8 max-w-7xl mx-auto w-full">
        <!-- Summary Statistics Grid -->
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8 w-full">
            <!-- Total Budget Card -->
            <div
                class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-cppts-blue relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-cppts-blue/5 rounded-full blur-xl group-hover:bg-cppts-blue/10 transition-colors pointer-events-none">
                </div>
                <div class="flex flex-col relative z-10">
                    <h4 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5">Total
                        Project Budget</h4>
                    <div class="text-base sm:text-2xl lg:text-3xl font-black text-gray-900 tracking-tight"
                        id="totalProjectBudget">₱0</div>
                </div>
            </div>

            <!-- Allocated Card -->
            <div
                class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-cppts-orange relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-cppts-orange/5 rounded-full blur-xl group-hover:bg-cppts-orange/10 transition-colors pointer-events-none">
                </div>
                <div class="flex flex-col relative z-10">
                    <h4 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5">
                        Allocated to Activities</h4>
                    <div class="text-base sm:text-2xl lg:text-3xl font-black text-gray-900 tracking-tight"
                        id="totalAllocated">₱0</div>
                </div>
            </div>

            <!-- Total Spent Card -->
            <div
                class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-red-500 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-red-500/5 rounded-full blur-xl group-hover:bg-red-500/10 transition-colors pointer-events-none">
                </div>
                <div class="flex flex-col relative z-10">
                    <h4 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5">Total
                        Actual Amount</h4>
                    <div class="text-base sm:text-2xl lg:text-3xl font-black text-gray-900 tracking-tight"
                        id="totalSpent">₱0</div>
                </div>
            </div>

            <!-- Project Balance Card -->
            <div
                class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-green-500 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-green-500/5 rounded-full blur-xl group-hover:bg-green-500/10 transition-colors pointer-events-none">
                </div>
                <div class="flex flex-col relative z-10">
                    <h4 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5">Project
                        Balance</h4>
                    <div class="text-base sm:text-2xl lg:text-3xl font-black text-gray-900 tracking-tight"
                        id="projectBalance">₱0</div>
                </div>
            </div>
        </div>

        <!-- Budget Table Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-8">
            <div class="mb-4 sm:mb-5 flex justify-between items-center border-b border-gray-100 pb-3 sm:pb-4">
                <h3 class="text-base sm:text-xl font-black text-cppts-blue tracking-tight">Activities Budget Overview
                </h3>
            </div>

            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="w-full text-left border-collapse min-w-[560px]">
                    <thead>
                        <tr class="bg-gray-50 border-y border-gray-200">
                            <th
                                class="py-2.5 px-3 sm:py-3 sm:px-4 text-[10px] sm:text-xs font-bold text-cppts-blue uppercase tracking-wider">
                                Item No</th>
                            <th
                                class="py-2.5 px-3 sm:py-3 sm:px-4 text-[10px] sm:text-xs font-bold text-cppts-blue uppercase tracking-wider">
                                Activity</th>
                            <th
                                class="py-2.5 px-3 sm:py-3 sm:px-4 text-[10px] sm:text-xs font-bold text-cppts-blue uppercase tracking-wider text-right">
                                Budgeted (₱)</th>
                            <th
                                class="py-2.5 px-3 sm:py-3 sm:px-4 text-[10px] sm:text-xs font-bold text-cppts-blue uppercase tracking-wider text-right">
                                Actual (₱)</th>
                            <th
                                class="py-2.5 px-3 sm:py-3 sm:px-4 text-[10px] sm:text-xs font-bold text-cppts-blue uppercase tracking-wider text-right">
                                Variance (₱)</th>
                            <th
                                class="py-2.5 px-3 sm:py-3 sm:px-4 text-[10px] sm:text-xs font-bold text-cppts-blue uppercase tracking-wider text-center">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody id="budgetTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-medium">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-8 h-8 animate-spin text-cppts-blue/50" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    <span>Loading activities budget data...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>{{-- end outer wrapper --}}

    <script>
        const budgetDataUrl = "{{ route('workspace.budget.data', $project) }}";

        const formatPHP = (amount) => {
            const num = parseFloat(amount) || 0;
            const formatted = new Intl.NumberFormat('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(Math.abs(num));
            return (num < 0 ? '-' : '') + '\u20B1' + formatted;
        };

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
                    document.getElementById('budgetTableBody').innerHTML = `<tr><td colspan="6" class="py-12 text-center text-red-500 font-bold bg-red-50/50 rounded-lg">${err.message}</td></tr>`;
                });
        }

        function renderSummary(summary, tasks) {
            const totalProjectBudget = summary.total_project_budget || 0;
            const totalAllocated = summary.total_allocated || 0;
            const totalSpent = summary.total_spent || 0;
            const balance = totalProjectBudget - totalSpent;

            document.getElementById('totalProjectBudget').innerText = formatPHP(totalProjectBudget);
            document.getElementById('totalAllocated').innerText = formatPHP(totalAllocated);
            document.getElementById('totalSpent').innerText = formatPHP(totalSpent);

            const balEl = document.getElementById('projectBalance');
            balEl.innerText = formatPHP(balance);
            if (balance >= 0) {
                balEl.classList.add('text-green-600');
                balEl.classList.remove('text-red-500');
            } else {
                balEl.classList.add('text-red-500');
                balEl.classList.remove('text-green-600');
            }
        }

        function renderTable(tasks) {
            const tbody = document.getElementById('budgetTableBody');
            tbody.innerHTML = '';

            if (!tasks || tasks.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="py-12 text-center text-gray-500 font-medium bg-gray-50/50">No activities found.</td></tr>';
                return;
            }

            tasks.forEach(t => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50/50 transition-colors group';

                const budgeted = parseFloat(t.amount) || 0;
                const actual = parseFloat(t.cumulative_actual_amount) || 0;
                const variance = budgeted - actual;

                let statusBadge = '';

                if (variance < 0) {
                    statusBadge = '<span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-red-700 bg-red-100 rounded-lg whitespace-nowrap">Over Budget</span>';
                } else if (variance < (budgeted * 0.1) && budgeted > 0) {
                    statusBadge = '<span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-orange-700 bg-orange-100 rounded-lg whitespace-nowrap">Near Limit</span>';
                } else {
                    statusBadge = '<span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-green-700 bg-green-100 rounded-lg whitespace-nowrap">On Target</span>';
                }

                row.innerHTML = `
                    <td class="py-3 px-3 sm:py-4 sm:px-4 font-black text-cppts-orange text-xs sm:text-sm whitespace-nowrap">${t.item_no || 'N/A'}</td>
                    <td class="py-3 px-3 sm:py-4 sm:px-4 text-gray-800 font-medium text-xs sm:text-sm leading-snug max-w-[160px] sm:max-w-none">${t.title || t.description}</td>
                    <td class="py-3 px-3 sm:py-4 sm:px-4 text-right text-gray-600 font-medium text-xs sm:text-sm whitespace-nowrap">${formatPHP(budgeted)}</td>
                    <td class="py-3 px-3 sm:py-4 sm:px-4 text-right text-gray-600 font-medium text-xs sm:text-sm whitespace-nowrap">${formatPHP(actual)}</td>
                    <td class="py-3 px-3 sm:py-4 sm:px-4 text-right font-bold text-xs sm:text-sm whitespace-nowrap ${variance >= 0 ? 'text-green-600' : 'text-red-600'}">${formatPHP(variance)}</td>
                    <td class="py-3 px-3 sm:py-4 sm:px-4 text-center">${statusBadge}</td>
                `;
                tbody.appendChild(row);
            });
        }
    </script>
</x-workspace>