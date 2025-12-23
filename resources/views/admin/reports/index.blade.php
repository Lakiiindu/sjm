@extends('layouts.admin')

@section('title', 'Reports Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-serif font-bold text-[#d4af37] mb-2">Reports Dashboard</h1>
        <p class="text-[#a0a0a0] font-mono text-sm">Generate and export comprehensive system reports</p>
    </div>

    <div class="glass-panel p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">Generate Report</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">Report Type</label>
                <select id="reportType" class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#d4af37] transition-smooth">
                    <option value="inventory">Inventory Report</option>
                    <option value="sales">Sales Report</option>
                    <option value="valuation">Valuation Report</option>
                    <option value="users">User Activity Report</option>
                    <option value="security">Security Report</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">Start Date</label>
                <input type="date" id="startDate" value="{{ date('Y-m-d', strtotime('-30 days')) }}" class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#d4af37] transition-smooth">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">End Date</label>
                <input type="date" id="endDate" value="{{ date('Y-m-d') }}" class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#d4af37] transition-smooth">
            </div>
        </div>

        <div class="flex space-x-3">
            <button onclick="generateReport()" class="bg-[#d4af37] hover:bg-[#e4bf47] text-black font-semibold px-6 py-3 rounded-lg transition-smooth gold-glow-hover">
                Generate Report
            </button>
            <button onclick="exportPdf()" class="bg-[#1a1a1a] hover:bg-[#2a2a2a] text-[#d4af37] font-semibold px-6 py-3 rounded-lg border border-[#d4af37]/20 transition-smooth">
                Export PDF
            </button>
            <button onclick="exportCsv()" class="bg-[#1a1a1a] hover:bg-[#2a2a2a] text-[#d4af37] font-semibold px-6 py-3 rounded-lg border border-[#d4af37]/20 transition-smooth">
                Export CSV
            </button>
        </div>
    </div>

    <div id="loading" class="hidden glass-panel p-8 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-[#d4af37]"></div>
        <p class="text-[#a0a0a0] mt-4">Generating report...</p>
    </div>

    <div id="reportContent" class="hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="glass-panel p-6 border-l-4 border-[#d4af37]">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[#a0a0a0] text-sm font-mono mb-1">METRIC 1</p>
                        <p id="metric1Value" class="text-3xl font-bold text-[#d4af37]">0</p>
                        <p id="metric1Label" class="text-xs text-[#666] mt-1">Loading...</p>
                    </div>
                    <svg class="w-8 h-8 text-[#d4af37]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>

            <div class="glass-panel p-6 border-l-4 border-[#d4af37]">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[#a0a0a0] text-sm font-mono mb-1">METRIC 2</p>
                        <p id="metric2Value" class="text-3xl font-bold text-[#d4af37]">0</p>
                        <p id="metric2Label" class="text-xs text-[#666] mt-1">Loading...</p>
                    </div>
                    <svg class="w-8 h-8 text-[#d4af37]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>

            <div class="glass-panel p-6 border-l-4 border-[#d4af37]">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[#a0a0a0] text-sm font-mono mb-1">METRIC 3</p>
                        <p id="metric3Value" class="text-3xl font-bold text-[#d4af37]">0</p>
                        <p id="metric3Label" class="text-xs text-[#666] mt-1">Loading...</p>
                    </div>
                    <svg class="w-8 h-8 text-[#d4af37]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-panel p-6 mb-6">
            <h3 class="text-xl font-semibold text-white mb-4">Report Visualization</h3>
            <canvas id="reportChart" height="80"></canvas>
        </div>

        <div class="glass-panel p-6">
            <h3 class="text-xl font-semibold text-white mb-4">Detailed Data</h3>
            <div id="reportData" class="overflow-x-auto scrollbar-luxury">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-[#d4af37]/20">
                            <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">KEY</th>
                            <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">VALUE</th>
                        </tr>
                    </thead>
                    <tbody id="reportTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="emptyState" class="glass-panel p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-[#d4af37]/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
        <h3 class="text-xl font-semibold text-[#a0a0a0] mb-2">No Report Generated</h3>
        <p class="text-[#666] mb-6">Select report parameters above and click Generate Report</p>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    let currentChart = null;

    async function generateReport() {
        const type = document.getElementById('reportType').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        document.getElementById('loading').classList.remove('hidden');
        document.getElementById('emptyState').classList.add('hidden');
        document.getElementById('reportContent').classList.add('hidden');

        try {
            const response = await fetch('{{ route("admin.reports.generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ type, start_date: startDate, end_date: endDate })
            });

            const result = await response.json();

            if (result.success) {
                displayReport(result.data, type);
            }
        } catch (error) {
            console.error('Failed to generate report:', error);
            alert('Failed to generate report');
        } finally {
            document.getElementById('loading').classList.add('hidden');
        }
    }

    function displayReport(data, type) {
        document.getElementById('reportContent').classList.remove('hidden');

        const keys = Object.keys(data).filter(k => !['period'].includes(k) && typeof data[k] !== 'object');
        const values = keys.map(k => data[k]);

        if (keys.length >= 1) {
            document.getElementById('metric1Value').textContent = formatValue(values[0]);
            document.getElementById('metric1Label').textContent = formatLabel(keys[0]);
        }
        if (keys.length >= 2) {
            document.getElementById('metric2Value').textContent = formatValue(values[1]);
            document.getElementById('metric2Label').textContent = formatLabel(keys[1]);
        }
        if (keys.length >= 3) {
            document.getElementById('metric3Value').textContent = formatValue(values[2]);
            document.getElementById('metric3Label').textContent = formatLabel(keys[2]);
        }

        const tbody = document.getElementById('reportTableBody');
        tbody.innerHTML = keys.map((key, index) => `
            <tr class="border-b border-[#d4af37]/10 hover:bg-[#1a1a1a]/50 transition-smooth">
                <td class="px-4 py-3 text-[#a0a0a0] font-mono text-sm">${formatLabel(key)}</td>
                <td class="px-4 py-3 text-white font-semibold">${formatValue(values[index])}</td>
            </tr>
        `).join('');

        renderChart(keys, values, type);
    }

    function renderChart(labels, data, type) {
        const ctx = document.getElementById('reportChart');

        if (currentChart) {
            currentChart.destroy();
        }

        currentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.map(formatLabel),
                datasets: [{
                    label: 'Report Data',
                    data: data,
                    backgroundColor: 'rgba(212, 175, 55, 0.2)',
                    borderColor: 'rgba(212, 175, 55, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(212, 175, 55, 0.1)'
                        },
                        ticks: {
                            color: '#a0a0a0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#a0a0a0'
                        }
                    }
                }
            }
        });
    }

    async function exportPdf() {
        const type = document.getElementById('reportType').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.reports.export-pdf") }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
            <input type="hidden" name="type" value="${type}">
            <input type="hidden" name="start_date" value="${startDate}">
            <input type="hidden" name="end_date" value="${endDate}">
        `;
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }

    async function exportCsv() {
        const type = document.getElementById('reportType').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.reports.export-csv") }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
            <input type="hidden" name="type" value="${type}">
            <input type="hidden" name="start_date" value="${startDate}">
            <input type="hidden" name="end_date" value="${endDate}">
        `;
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }

    function formatValue(value) {
        if (typeof value === 'number' && value > 999) {
            return value.toLocaleString();
        }
        return value;
    }

    function formatLabel(label) {
        return label.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
    }
</script>
@endpush
@endsection
