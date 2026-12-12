@extends('layouts.admin')

@section('page_title', 'Activity & Ingestion Logs')
@section('breadcrumbs', 'Admin / Activity Logs')

@section('content')
<div class="space-y-6">

    {{-- Compact 1-Line Toolbar Header --}}
    <div class="flex flex-col gap-3 rounded-xl border border-edge bg-panel px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs font-medium text-copy-sub">
            Chronological audit ledger of document staging, vector embedding generations, knowledge index updates, and operator interactions.
        </p>
        <div class="flex items-center shrink-0">
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold"
                style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                <span class="h-1.5 w-1.5 rounded-full" style="background-color: var(--status-ok-text);"></span>
                Live Audit Stream
            </span>
        </div>
    </div>

    {{-- Stats Cards Strip (Neutral-First Horizontal KPI Cards) --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $statsCards = [
                [
                    'label' => 'Total Uploads',
                    'value' => $totalUploads,
                    'sub' => 'All time files logged',
                    'iconClass' => 'border-edge bg-panel-alt text-copy-sub',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />',
                ],
                [
                    'label' => 'Indexed Today',
                    'value' => $indexedToday,
                    'sub' => 'Active vector embeddings',
                    'iconClass' => 'border-edge bg-panel-alt text-copy-sub',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
                ],
                [
                    'label' => 'Pending Staged',
                    'value' => $pendingCount,
                    'sub' => 'Awaiting approval/training',
                    'iconClass' => 'border-edge bg-panel-alt text-copy-sub',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
                ],
                [
                    'label' => 'Failed / Rejected',
                    'value' => $failedCount,
                    'sub' => 'Ingestion review required',
                    'iconClass' => $failedCount > 0 ? 'border-accent-red-border bg-accent-red-soft text-accent-red' : 'border-edge bg-panel-alt text-copy-sub',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />',
                ],
            ];
        @endphp

        @foreach ($statsCards as $stat)
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border {{ $stat['iconClass'] }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        {!! $stat['icon'] !!}
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums">{{ $stat['value'] }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">{{ $stat['label'] }}</div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- Log Table Section --}}
    <section class="rounded-xl border border-edge bg-panel overflow-hidden">
        {{-- Table Toolbar --}}
        <div class="p-5 sm:p-6 border-b border-edge">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-base font-bold text-copy">Event Audit Trail</h2>
                    <p class="mt-0.5 text-xs text-copy-muted">Filter records by processing status or search specific file names.</p>
                </div>

                {{-- Status Filter Chips & Search Bar --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- Search Input --}}
                    <div class="relative min-w-[220px]">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="log-search-input" placeholder="Search file or division..." aria-label="Search file or division"
                            class="w-full rounded-xl border border-edge bg-panel-alt py-2 pl-9 pr-4 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none" />
                    </div>

                    {{-- Filter Tabs --}}
                    <div class="inline-flex rounded-xl bg-panel-alt border border-edge p-1">
                        @foreach (['All' => null, 'Indexed' => 'indexed', 'Staged' => 'staged', 'Failed' => 'failed', 'Deleted' => 'deleted'] as $label => $filterKey)
                            @php
                                $isActiveFilter = $filter === $filterKey || ($filterKey === null && $filter === '');
                            @endphp
                            <a href="{{ route('admin.logs', $filterKey ? ['filter' => $filterKey] : []) }}"
                                class="px-3 py-1 text-xs font-semibold rounded-lg transition-colors {{ $isActiveFilter ? 'bg-panel border border-edge-strong text-copy shadow-none' : 'border border-transparent text-copy-sub hover:text-copy' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Element --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm" id="logs-table">
                <thead>
                    <tr class="border-b border-edge bg-panel-alt text-[11px] font-bold uppercase tracking-wider text-copy-muted">
                        <th class="px-6 py-3.5">Timestamp</th>
                        <th class="px-6 py-3.5">Target Document</th>
                        <th class="px-6 py-3.5">Business Unit / Division</th>
                        <th class="px-6 py-3.5">Action Event</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Actor</th>
                        <th class="px-6 py-3.5 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-edge">
                    @forelse ($logs as $log)
                        <tr class="log-row group transition-colors hover:bg-panel-alt/60"
                            data-log-id="{{ $log->id }}"
                            data-filename="{{ $log->file_name ?? '—' }}"
                            data-division="{{ $log->division }}"
                            data-event="{{ $log->event }}"
                            data-status="{{ $log->status }}"
                            data-user="{{ $log->user?->name ?? 'System Automated' }}"
                            data-time="{{ $log->created_at->format('M d, Y · g:i:s A') }}"
                            data-diff="{{ $log->created_at->diffForHumans() }}">

                            <td class="px-6 py-4 whitespace-nowrap text-xs text-copy-sub font-medium tabular-nums">
                                <div class="font-semibold text-copy">{{ $log->created_at->isToday() ? 'Today at '.$log->created_at->format('g:i A') : $log->created_at->format('M d, Y') }}</div>
                                <div class="text-[11px] text-copy-muted">{{ $log->created_at->diffForHumans() }}</div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-panel-alt border border-edge text-copy-sub">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-copy line-clamp-1 max-w-[240px] text-xs">
                                        {{ $log->file_name ?? 'Direct Manual Knowledge Entry' }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium text-copy-sub">
                                    {{ $log->division ?: 'General' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium text-copy">
                                    {{ $log->event }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($log->status === 'Done')
                                    <span class="text-xs font-semibold" style="color: var(--status-ok-text);">
                                        Completed
                                    </span>
                                @elseif ($log->status === 'Pending')
                                    <span class="text-xs font-semibold" style="color: var(--status-warn-text);">
                                        Processing
                                    </span>
                                @else
                                    <span class="text-xs font-semibold" style="color: var(--status-err-text);">
                                        {{ $log->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-xs text-copy-sub font-medium">
                                <div class="flex items-center gap-1.5">
                                    <div class="h-5 w-5 rounded-full bg-panel-alt border border-edge text-copy-sub font-semibold text-[10px] flex items-center justify-center">
                                        {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <span class="text-copy">{{ $log->user?->name ?? 'System AI' }}</span>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <button type="button" onclick="openLogModal(this)"
                                    class="inline-flex items-center gap-1 rounded-xl border border-edge bg-panel-alt px-3 py-1.5 text-xs font-semibold text-copy transition hover:border-edge-strong hover:bg-panel-hover">
                                    <span>Inspect</span>
                                    <svg class="h-3.5 w-3.5 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-sm text-copy-muted">
                                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-panel-alt border border-edge text-copy-sub mb-3">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <p class="font-semibold text-copy">No activity logs found for this filter criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="border-t border-edge p-4 sm:px-6">
                {{ $logs->links() }}
            </div>
        @endif
    </section>
</div>

{{-- Log Detail Inspection Modal --}}
<div id="log-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-xs transition-opacity" onclick="closeLogModal()"></div>

    <div class="relative w-full max-w-lg overflow-hidden rounded-xl border border-edge bg-panel">
        <div class="border-b border-edge bg-panel px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-panel-alt border border-edge text-copy-sub">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-copy">Log Entry Details</h3>
            </div>
            <button type="button" onclick="closeLogModal()" class="rounded-xl p-1.5 text-copy-muted hover:bg-panel-alt hover:text-copy transition">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-edge bg-panel-alt p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-copy-muted block">Log Reference ID</span>
                    <span id="modal-log-id" class="mt-1 font-mono font-bold text-copy text-sm block tabular-nums">#0</span>
                </div>
                <div class="rounded-xl border border-edge bg-panel-alt p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-copy-muted block">Current Status</span>
                    <span id="modal-log-status" class="mt-1 font-bold text-copy text-sm block">Done</span>
                </div>
            </div>

            <div class="rounded-xl border border-edge bg-panel-alt p-3.5 space-y-2.5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-copy-muted block">Document Name</span>
                    <span id="modal-log-file" class="font-semibold text-copy text-sm block mt-0.5 break-all">—</span>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-edge">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-copy-muted block">Division / Scope</span>
                        <span id="modal-log-division" class="font-semibold text-copy block mt-0.5">—</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-copy-muted block">Initiated By</span>
                        <span id="modal-log-user" class="font-semibold text-copy block mt-0.5">—</span>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-edge bg-panel-alt p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-copy-muted block mb-1">Pipeline Lifecycle &amp; Timestamp</span>
                <div class="flex items-center justify-between gap-2 text-copy-sub">
                    <span id="modal-log-event" class="font-semibold text-copy">Event</span>
                    <span id="modal-log-time" class="text-copy-muted font-mono text-[11px] tabular-nums">Timestamp</span>
                </div>
            </div>
        </div>

        <div class="border-t border-edge bg-panel px-6 py-4 flex justify-end">
            <button type="button" onclick="closeLogModal()"
                class="rounded-xl bg-accent-red px-5 py-2 text-xs font-semibold text-white transition hover:bg-accent-red-hover">
                Close Inspection
            </button>
        </div>
    </div>
</div>

<script>
    // Live Search Filter for Logs Table
    document.getElementById('log-search-input')?.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.log-row');

        rows.forEach(row => {
            const filename = (row.dataset.filename || '').toLowerCase();
            const division = (row.dataset.division || '').toLowerCase();
            const event = (row.dataset.event || '').toLowerCase();
            const user = (row.dataset.user || '').toLowerCase();

            if (filename.includes(query) || division.includes(query) || event.includes(query) || user.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    function openLogModal(btn) {
        const row = btn.closest('.log-row');
        if (!row) return;

        document.getElementById('modal-log-id').innerText = '#' + row.dataset.logId;
        document.getElementById('modal-log-status').innerText = row.dataset.status;
        document.getElementById('modal-log-file').innerText = row.dataset.filename;
        document.getElementById('modal-log-division').innerText = row.dataset.division || 'General';
        document.getElementById('modal-log-user').innerText = row.dataset.user;
        document.getElementById('modal-log-event').innerText = row.dataset.event;
        document.getElementById('modal-log-time').innerText = row.dataset.time;

        const modal = document.getElementById('log-detail-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLogModal() {
        const modal = document.getElementById('log-detail-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
