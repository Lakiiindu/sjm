@extends('layouts.admin')

@section('title', 'System Logs')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-serif font-bold text-[#d4af37] mb-2">System Logs</h1>
        <p class="text-[#a0a0a0] font-mono text-sm">Monitor and analyze system activity</p>
    </div>

    <div class="glass-panel p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">Search</label>
                <input type="text" id="searchInput" placeholder="Search logs..." class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white placeholder-[#666] focus:outline-none focus:border-[#d4af37] transition-smooth">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">Level</label>
                <select id="levelFilter" class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#d4af37] transition-smooth">
                    <option value="">All Levels</option>
                    <option value="info">Info</option>
                    <option value="warning">Warning</option>
                    <option value="error">Error</option>
                    <option value="critical">Critical</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">Module</label>
                <select id="moduleFilter" class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#d4af37] transition-smooth">
                    <option value="">All Modules</option>
                    <option value="authentication">Authentication</option>
                    <option value="authorization">Authorization</option>
                    <option value="backup">Backup</option>
                    <option value="reports">Reports</option>
                    <option value="system">System</option>
                    <option value="security">Security</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2 opacity-0">Action</label>
                <button onclick="applyFilters()" class="w-full bg-[#d4af37] hover:bg-[#e4bf47] text-black font-semibold px-6 py-3 rounded-lg transition-smooth gold-glow-hover">
                    Apply Filters
                </button>
            </div>
        </div>
    </div>

    <div class="glass-panel p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-white">Log Entries</h2>
            <div class="flex items-center space-x-3">
                <span id="totalLogs" class="text-sm text-[#a0a0a0] font-mono">Loading...</span>
                <button onclick="refreshLogs()" class="text-[#d4af37] hover:text-[#e4bf47] transition-smooth">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="logsTable" class="overflow-x-auto scrollbar-luxury">
            <div id="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-[#d4af37]"></div>
                <p class="text-[#a0a0a0] mt-4">Loading logs...</p>
            </div>
        </div>

        <div id="pagination" class="flex justify-between items-center mt-6 hidden">
            <button onclick="previousPage()" id="prevBtn" class="bg-[#1a1a1a] hover:bg-[#2a2a2a] text-[#d4af37] font-semibold px-4 py-2 rounded-lg transition-smooth disabled:opacity-50 disabled:cursor-not-allowed">
                Previous
            </button>
            <span id="pageInfo" class="text-[#a0a0a0] font-mono text-sm"></span>
            <button onclick="nextPage()" id="nextBtn" class="bg-[#1a1a1a] hover:bg-[#2a2a2a] text-[#d4af37] font-semibold px-4 py-2 rounded-lg transition-smooth disabled:opacity-50 disabled:cursor-not-allowed">
                Next
            </button>
        </div>
    </div>
</div>

<div id="logDetailModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="glass-panel p-8 max-w-3xl w-full max-h-[90vh] overflow-y-auto scrollbar-luxury">
        <div class="flex justify-between items-start mb-6">
            <h3 class="text-2xl font-bold text-[#d4af37]">Log Details</h3>
            <button onclick="hideLogDetail()" class="text-[#a0a0a0] hover:text-white transition-smooth">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="logDetailContent" class="space-y-4">
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentPage = 1;
    let totalPages = 1;

    async function fetchLogs(page = 1) {
        const search = document.getElementById('searchInput').value;
        const level = document.getElementById('levelFilter').value;
        const module = document.getElementById('moduleFilter').value;

        const params = new URLSearchParams({
            page,
            per_page: 25,
            ...(search && { search }),
            ...(level && { level }),
            ...(module && { module })
        });

        try {
            const response = await fetch(`{{ route('admin.logs.fetch') }}?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            renderLogs(data);
            updatePagination(data);
        } catch (error) {
            console.error('Failed to fetch logs:', error);
        }
    }

    function renderLogs(data) {
        const container = document.getElementById('logsTable');
        const loading = document.getElementById('loading');

        loading.classList.add('hidden');

        if (data.data.length === 0) {
            container.innerHTML = `
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-[#d4af37]/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-[#a0a0a0]">No logs found</p>
                </div>
            `;
            return;
        }

        document.getElementById('totalLogs').textContent = `${data.total} total logs`;

        const html = `
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-[#d4af37]/20">
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">TIME</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">LEVEL</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">MODULE</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">ACTION</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">MESSAGE</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">USER</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    ${data.data.map(log => `
                        <tr class="border-b border-[#d4af37]/10 hover:bg-[#1a1a1a]/50 transition-smooth">
                            <td class="px-4 py-3 text-[#a0a0a0] font-mono text-xs whitespace-nowrap">
                                ${new Date(log.created_at).toLocaleString()}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold ${getLevelColor(log.level)}">
                                    ${log.level.toUpperCase()}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-white text-sm">${log.module}</td>
                            <td class="px-4 py-3 text-[#a0a0a0] text-sm font-mono">${log.action}</td>
                            <td class="px-4 py-3 text-white text-sm max-w-md truncate">${log.message}</td>
                            <td class="px-4 py-3 text-[#a0a0a0] text-sm">${log.user ? log.user.name : 'System'}</td>
                            <td class="px-4 py-3">
                                <button onclick="showLogDetail(${log.id})" class="text-[#d4af37] hover:text-[#e4bf47] transition-smooth text-sm font-semibold">
                                    View
                                </button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;

        container.innerHTML = html;
    }

    function getLevelColor(level) {
        const colors = {
            info: 'bg-blue-500/20 text-blue-400',
            warning: 'bg-yellow-500/20 text-yellow-400',
            error: 'bg-red-500/20 text-red-400',
            critical: 'bg-red-700/20 text-red-300'
        };
        return colors[level] || 'bg-[#d4af37]/20 text-[#d4af37]';
    }

    function updatePagination(data) {
        currentPage = data.current_page;
        totalPages = data.last_page;

        const pagination = document.getElementById('pagination');
        const pageInfo = document.getElementById('pageInfo');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        if (totalPages > 1) {
            pagination.classList.remove('hidden');
            pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === totalPages;
        } else {
            pagination.classList.add('hidden');
        }
    }

    function applyFilters() {
        currentPage = 1;
        fetchLogs(currentPage);
    }

    function refreshLogs() {
        fetchLogs(currentPage);
    }

    function previousPage() {
        if (currentPage > 1) {
            fetchLogs(currentPage - 1);
        }
    }

    function nextPage() {
        if (currentPage < totalPages) {
            fetchLogs(currentPage + 1);
        }
    }

    async function showLogDetail(id) {
        try {
            const response = await fetch(`{{ url('admin/logs') }}/${id}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const log = await response.json();

            const content = document.getElementById('logDetailContent');
            content.innerHTML = `
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[#a0a0a0] text-xs font-mono mb-1">LEVEL</p>
                        <span class="px-3 py-1 rounded text-sm font-semibold ${getLevelColor(log.level)}">
                            ${log.level.toUpperCase()}
                        </span>
                    </div>
                    <div>
                        <p class="text-[#a0a0a0] text-xs font-mono mb-1">MODULE</p>
                        <p class="text-white font-semibold">${log.module}</p>
                    </div>
                    <div>
                        <p class="text-[#a0a0a0] text-xs font-mono mb-1">ACTION</p>
                        <p class="text-white font-mono text-sm">${log.action}</p>
                    </div>
                    <div>
                        <p class="text-[#a0a0a0] text-xs font-mono mb-1">TIMESTAMP</p>
                        <p class="text-white font-mono text-sm">${new Date(log.created_at).toLocaleString()}</p>
                    </div>
                    <div>
                        <p class="text-[#a0a0a0] text-xs font-mono mb-1">USER</p>
                        <p class="text-white">${log.user ? log.user.name : 'System'}</p>
                    </div>
                    <div>
                        <p class="text-[#a0a0a0] text-xs font-mono mb-1">IP ADDRESS</p>
                        <p class="text-white font-mono text-sm">${log.ip_address || 'N/A'}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-[#a0a0a0] text-xs font-mono mb-2">MESSAGE</p>
                    <p class="text-white bg-[#1a1a1a] p-4 rounded-lg">${log.message}</p>
                </div>
                ${log.metadata ? `
                <div class="mt-4">
                    <p class="text-[#a0a0a0] text-xs font-mono mb-2">METADATA</p>
                    <pre class="text-white bg-[#1a1a1a] p-4 rounded-lg overflow-x-auto font-mono text-xs">${JSON.stringify(log.metadata, null, 2)}</pre>
                </div>
                ` : ''}
            `;

            document.getElementById('logDetailModal').classList.remove('hidden');
        } catch (error) {
            console.error('Failed to fetch log details:', error);
        }
    }

    function hideLogDetail() {
        document.getElementById('logDetailModal').classList.add('hidden');
    }

    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    fetchLogs(1);
</script>
@endpush
@endsection
