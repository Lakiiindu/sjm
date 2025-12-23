@extends('layouts.admin')

@section('title', 'Backup & Restore')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-serif font-bold text-[#d4af37] mb-2">Backup & Restore</h1>
        <p class="text-[#a0a0a0] font-mono text-sm">Manage system backups and restore operations</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="glass-panel p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-white">System Backup</h2>
                <svg class="w-8 h-8 text-[#d4af37]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                </svg>
            </div>

            @if($latestBackup)
            <div class="mb-6 p-4 bg-[#1a1a1a]/50 rounded-lg border border-[#d4af37]/10">
                <p class="text-xs text-[#a0a0a0] font-mono mb-1">LAST BACKUP</p>
                <p class="text-white font-semibold mb-1">{{ $latestBackup->created_at->format('F d, Y h:i A') }}</p>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $latestBackup->status === 'success' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                        {{ strtoupper($latestBackup->status) }}
                    </span>
                    <span class="text-xs text-[#666] font-mono">{{ number_format($latestBackup->size / 1024 / 1024, 2) }} MB</span>
                </div>
            </div>
            @else
            <div class="mb-6 p-4 bg-[#1a1a1a]/50 rounded-lg border border-[#d4af37]/10">
                <p class="text-[#a0a0a0] text-sm">No backups available</p>
            </div>
            @endif

            <button onclick="createBackup()" id="backupBtn" class="w-full bg-[#d4af37] hover:bg-[#e4bf47] text-black font-semibold px-6 py-4 rounded-lg transition-smooth gold-glow-hover flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Create Manual Backup</span>
            </button>

            <div id="backupProgress" class="hidden mt-4">
                <div class="flex items-center space-x-3">
                    <div class="inline-block animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-[#d4af37]"></div>
                    <span class="text-[#a0a0a0]">Creating backup...</span>
                </div>
            </div>

            <div id="backupSuccess" class="hidden mt-4 p-4 bg-green-500/10 border border-green-500/30 rounded-lg">
                <p class="text-green-400 font-semibold">Backup created successfully!</p>
            </div>

            <div id="backupError" class="hidden mt-4 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                <p class="text-red-400 font-semibold">Backup failed. Please try again.</p>
            </div>
        </div>

        <div class="glass-panel p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-white">Restore System</h2>
                <svg class="w-8 h-8 text-[#d4af37]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </div>

            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-red-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <p class="text-red-400 font-semibold text-sm">Warning: Destructive Action</p>
                        <p class="text-red-300/70 text-xs mt-1">Restoring will overwrite current system data. This action cannot be undone.</p>
                    </div>
                </div>
            </div>

            @if($backups->count() > 0)
            <div class="mb-4">
                <label class="block text-sm font-medium text-[#a0a0a0] mb-2">Select Backup</label>
                <select id="backupSelect" class="w-full bg-[#1a1a1a] border border-[#d4af37]/20 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#d4af37] transition-smooth">
                    @foreach($backups as $backup)
                    @if($backup->status === 'success')
                    <option value="{{ $backup->id }}">
                        {{ $backup->created_at->format('Y-m-d H:i') }} - {{ number_format($backup->size / 1024 / 1024, 2) }} MB
                    </option>
                    @endif
                    @endforeach
                </select>
            </div>

            <button onclick="showRestoreConfirmation()" class="w-full bg-red-500/20 hover:bg-red-500/30 text-red-400 font-semibold px-6 py-4 rounded-lg border border-red-500/30 transition-smooth flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Restore from Backup</span>
            </button>
            @else
            <p class="text-[#a0a0a0] text-center py-8">No backups available for restore</p>
            @endif
        </div>
    </div>

    <div class="glass-panel p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Backup History</h2>
        <div class="overflow-x-auto scrollbar-luxury">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-[#d4af37]/20">
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">DATE</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">TYPE</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">SIZE</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">STATUS</th>
                        <th class="px-4 py-3 text-[#d4af37] font-semibold text-sm font-mono">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                    <tr class="border-b border-[#d4af37]/10 hover:bg-[#1a1a1a]/50 transition-smooth">
                        <td class="px-4 py-3 text-white font-mono text-sm">{{ $backup->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-[#d4af37]/20 text-[#d4af37]">
                                {{ strtoupper($backup->type) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-[#a0a0a0] font-mono text-sm">{{ number_format($backup->size / 1024 / 1024, 2) }} MB</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $backup->status === 'success' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                {{ strtoupper($backup->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($backup->status === 'success')
                            <a href="{{ route('admin.backup.download', $backup->id) }}" class="text-[#d4af37] hover:text-[#e4bf47] transition-smooth text-sm font-semibold">
                                Download
                            </a>
                            @else
                            <span class="text-[#666] text-sm">N/A</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-[#a0a0a0]">No backup history available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="restoreModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="glass-panel p-8 max-w-md w-full">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2">Confirm System Restore</h3>
            <p class="text-[#a0a0a0] text-sm">This will overwrite all current data. Are you absolutely sure?</p>
        </div>

        <div class="flex space-x-3">
            <button onclick="hideRestoreConfirmation()" class="flex-1 bg-[#1a1a1a] hover:bg-[#2a2a2a] text-white font-semibold px-6 py-3 rounded-lg transition-smooth">
                Cancel
            </button>
            <button onclick="performRestore()" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-3 rounded-lg transition-smooth">
                Restore Now
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    async function createBackup() {
        const btn = document.getElementById('backupBtn');
        const progress = document.getElementById('backupProgress');
        const success = document.getElementById('backupSuccess');
        const error = document.getElementById('backupError');

        btn.disabled = true;
        progress.classList.remove('hidden');
        success.classList.add('hidden');
        error.classList.add('hidden');

        try {
            const response = await fetch('{{ route("admin.backup.create") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                success.classList.remove('hidden');
                setTimeout(() => window.location.reload(), 2000);
            } else {
                error.classList.remove('hidden');
            }
        } catch (err) {
            error.classList.remove('hidden');
        } finally {
            progress.classList.add('hidden');
            btn.disabled = false;
        }
    }

    function showRestoreConfirmation() {
        document.getElementById('restoreModal').classList.remove('hidden');
    }

    function hideRestoreConfirmation() {
        document.getElementById('restoreModal').classList.add('hidden');
    }

    async function performRestore() {
        const backupId = document.getElementById('backupSelect').value;

        try {
            const response = await fetch('{{ route("admin.backup.restore") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ backup_id: backupId })
            });

            const result = await response.json();

            if (result.success) {
                alert('System restored successfully!');
                window.location.reload();
            } else {
                alert('Restore failed: ' + result.message);
            }
        } catch (err) {
            alert('Restore failed. Please try again.');
        } finally {
            hideRestoreConfirmation();
        }
    }
</script>
@endpush
@endsection
