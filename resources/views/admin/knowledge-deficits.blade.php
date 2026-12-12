@extends('layouts.admin')

@section('page_title', 'Knowledge Gaps & Deficits')
@section('breadcrumbs', 'Admin / Knowledge Gaps')

@section('content')
<div class="space-y-6">
    {{-- Compact 1-Row Toolbar --}}
    <div class="flex flex-col gap-3 border-b border-edge pb-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-xs leading-relaxed text-copy-sub">
            Review customer queries that missed RAG similarity thresholds or received negative feedback. Add verified chunks to keep the assistant accurate.
        </p>

        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.knowledge-base') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-edge bg-panel px-3.5 py-2 text-xs font-semibold text-copy transition-colors hover:border-edge-strong hover:bg-panel-alt">
                <svg class="h-4 w-4 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                Open Knowledge Base
            </a>
        </div>
    </div>

    {{-- Toast Notification Banner --}}
    <div id="deficit-toast" class="hidden items-center justify-between gap-3 rounded-xl border px-4 py-3 text-xs font-semibold">
        <span id="deficit-toast-text"></span>
        <button type="button" onclick="document.getElementById('deficit-toast').classList.add('hidden')" class="opacity-70 transition-opacity hover:opacity-100" aria-label="Dismiss notification">✕</button>
    </div>

    {{-- KPI Summary Strip --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border {{ $kpis['open'] > 0 ? 'border-accent-red-border bg-accent-red-soft text-accent-red' : 'border-edge bg-panel-alt text-copy-sub' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ number_format($kpis['open']) }}</div>
                <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Open Gaps</div>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ number_format($kpis['resolved']) }}</div>
                <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Resolved</div>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ number_format($kpis['retrievalMiss']) }}</div>
                <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Low-Similarity Misses</div>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 15h2.25m8.024-9.75c.011.05.028.1.052.148.591 1.2.924 2.55.924 3.977a8.96 8.96 0 0 1-.999 4.125m.023-8.25c-.076-.365.183-.75.575-.75h.908c.889 0 1.713.518 1.972 1.368.339 1.11.521 2.287.521 3.507 0 1.553-.295 3.036-.831 4.398-.306.774-1.086 1.227-1.918 1.227h-1.053c-.472 0-.745-.556-.5-.96a8.95 8.95 0 0 0 .303-.54m.023-8.25H16.48a4.5 4.5 0 0 1-1.423-.23l-3.114-1.04a4.5 4.5 0 0 0-1.423-.23H6.504c-.618 0-1.217.247-1.605.729A11.95 11.95 0 0 0 2.25 12c0 .434.023.863.068 1.285C2.427 14.306 3.346 15 4.372 15h3.126c.616 0 1.12.488 1.12 1.088a11.01 11.01 0 0 0 1.078 4.748c.245.524.835.814 1.384.664.62-.169 1.028-.763.93-1.404a6.453 6.453 0 0 1 .486-3.79c.14-.28.43-.306.71-.306h1.294" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ number_format($kpis['negativeFeedback']) }}</div>
                <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Dislike Feedback</div>
            </div>
        </div>
    </section>

    {{-- Deficits Table Section --}}
    <section class="overflow-hidden rounded-xl border border-edge bg-panel">
        <div class="border-b border-edge p-5 sm:p-6">
            <form method="GET" action="{{ route('admin.knowledge-deficits') }}" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-copy">Flagged Queries &amp; Missing Context</h2>
                    <p class="mt-0.5 text-xs text-copy-muted">Filter by lifecycle status, business unit, or search query text.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[220px]">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Search query or details..." aria-label="Search query or details"
                            class="w-full rounded-lg border border-edge bg-panel-alt py-2 pl-9 pr-3.5 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none" />
                    </div>

                    <select name="business_unit_id" onchange="this.form.submit()" aria-label="Filter by business unit"
                        class="rounded-lg border border-edge bg-panel-alt px-3 py-2 text-xs font-semibold text-copy transition focus:border-accent-red focus:outline-none">
                        <option value="">All Business Units</option>
                        @foreach ($businessUnits as $unit)
                            <option value="{{ $unit->id }}" @selected($selectedBusinessUnitId === $unit->id)>{{ $unit->name }}</option>
                        @endforeach
                    </select>

                    <input type="hidden" name="status" value="{{ $statusFilter }}">

                    <div class="inline-flex items-center gap-0.5 rounded-lg border border-edge bg-panel-alt p-1">
                        @foreach (['all' => 'All', 'open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed'] as $key => $label)
                            <a href="{{ route('admin.knowledge-deficits', array_filter(['status' => $key, 'business_unit_id' => $selectedBusinessUnitId, 'q' => $search])) }}"
                                class="rounded-md px-3 py-1 text-xs font-semibold transition-colors {{ $statusFilter === $key ? 'bg-panel border border-edge-strong text-copy' : 'border border-transparent text-copy-sub hover:text-copy' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-edge bg-panel-alt/60 text-[11px] font-semibold uppercase tracking-wider text-copy-muted">
                        <th class="px-6 py-3">Flagged</th>
                        <th class="px-6 py-3">Customer Query &amp; Context</th>
                        <th class="px-6 py-3">Source</th>
                        <th class="px-6 py-3">Division</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-edge">
                    @forelse ($deficits as $deficit)
                        @php
                            $hasFeedback = $deficit->chat_feedback_id !== null;
                            $hasRagMiss = str_contains((string) $deficit->missing_context_details, 'RAG retrieval miss');
                            $sourceLabel = match (true) {
                                $hasFeedback && $hasRagMiss => 'Low Similarity + Dislike',
                                $hasFeedback => 'Negative Feedback',
                                default => 'Low Similarity',
                            };
                            $customerComment = $deficit->feedback?->comment;
                        @endphp
                        <tr class="deficit-row group transition-colors hover:bg-panel-alt/60"
                            data-id="{{ $deficit->id }}"
                            data-query="{{ $deficit->customer_query }}"
                            data-bot-reply="{{ $deficit->chatMessage?->message_text ?? '—' }}"
                            data-comment="{{ $customerComment ?? '' }}"
                            data-details="{{ $deficit->missing_context_details ?? '—' }}"
                            data-division="{{ $deficit->businessUnit?->name ?? 'General' }}"
                            data-bu-id="{{ $deficit->business_unit_id ?? ($businessUnits->first()?->id ?? '') }}"
                            data-status="{{ $deficit->status }}"
                            data-flagged="{{ $deficit->flagged_at?->format('M d, Y · g:i A') ?? '—' }}">

                            <td class="whitespace-nowrap px-6 py-4 text-xs text-copy-sub">
                                <div class="font-semibold text-copy tabular-nums">
                                    {{ $deficit->flagged_at?->isToday() ? 'Today at '.$deficit->flagged_at->format('g:i A') : ($deficit->flagged_at?->format('M d, Y') ?? '—') }}
                                </div>
                                <div class="text-[11px] text-copy-muted">{{ $deficit->flagged_at?->diffForHumans() ?? '—' }}</div>
                            </td>

                            <td class="max-w-md px-6 py-4">
                                <div class="line-clamp-2 text-xs font-semibold text-copy">{{ $deficit->customer_query }}</div>
                                @if ($customerComment)
                                    <div class="mt-1 line-clamp-1 text-[11px] font-medium text-accent-red">
                                        Note: {{ $customerComment }}
                                    </div>
                                @elseif ($deficit->missing_context_details)
                                    <div class="mt-1 line-clamp-1 text-[11px] text-copy-muted">{{ $deficit->missing_context_details }}</div>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($hasFeedback)
                                    <span class="text-xs font-semibold" style="color: var(--status-info-text);">
                                        {{ $sourceLabel }}
                                    </span>
                                @else
                                    <span class="text-xs font-semibold" style="color: var(--status-warn-text);">
                                        {{ $sourceLabel }}
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="text-xs font-medium text-copy-sub">
                                    {{ $deficit->businessUnit?->name ?? 'General' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($deficit->status === 'open')
                                    <span class="deficit-status-pill text-xs font-semibold" style="color: var(--status-err-text);">
                                        Open
                                    </span>
                                @elseif ($deficit->status === 'resolved')
                                    <span class="deficit-status-pill text-xs font-semibold" style="color: var(--status-ok-text);">
                                        Resolved
                                    </span>
                                @else
                                    <span class="deficit-status-pill text-xs font-medium text-copy-muted">
                                        Dismissed
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openDeficitInspectModal(this)"
                                        class="rounded-lg border border-edge bg-panel-alt px-3 py-1.5 text-xs font-semibold text-copy transition-colors hover:border-edge-strong hover:bg-panel-hover">
                                        Inspect
                                    </button>
                                    @if ($deficit->status !== 'resolved')
                                        <button type="button" onclick="openResolveWithKbModal(this)"
                                            class="rounded-lg bg-accent-red px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                                            Add KB &amp; Resolve
                                        </button>
                                    @endif
                                    @if ($deficit->status === 'open')
                                        <button type="button" onclick="updateDeficitStatus({{ $deficit->id }}, 'dismissed', this)"
                                            class="rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy">
                                            Dismiss
                                        </button>
                                    @else
                                        <button type="button" onclick="updateDeficitStatus({{ $deficit->id }}, 'open', this)"
                                            class="rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:border-accent-red-border hover:bg-accent-red-soft hover:text-accent-red">
                                            Reopen
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-sm text-copy-muted">
                                <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl border border-edge bg-panel-alt"
                                    style="color: var(--status-ok-text);">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <p class="font-semibold text-copy">No knowledge gaps match this filter.</p>
                                <p class="mt-1 text-xs text-copy-muted">Low-similarity RAG misses and negative customer feedback will appear here automatically.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($deficits->hasPages())
            <div class="border-t border-edge p-4 sm:px-6">
                {{ $deficits->links() }}
            </div>
        @endif
    </section>
</div>

{{-- Inspect Modal --}}
<div id="deficit-inspect-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-xs" onclick="closeDeficitInspectModal()"></div>
    <div class="relative w-full max-w-2xl overflow-hidden rounded-xl border border-edge bg-panel shadow-xl">
        <div class="flex items-center justify-between border-b border-edge px-6 py-4">
            <div>
                <h3 class="text-base font-semibold text-copy">Knowledge Gap Details</h3>
                <p class="mt-0.5 text-xs text-copy-muted"><span id="inspect-division">—</span> · <span id="inspect-flagged">—</span></p>
            </div>
            <button type="button" onclick="closeDeficitInspectModal()" class="rounded-lg p-1.5 text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy" aria-label="Close modal">✕</button>
        </div>

        <div class="max-h-[70vh] space-y-4 overflow-y-auto p-6 text-xs">
            <div class="rounded-xl border border-edge bg-panel-alt p-4">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Customer Query</span>
                <p id="inspect-query" class="whitespace-pre-wrap text-sm font-semibold text-copy"></p>
            </div>

            <div id="inspect-comment-wrap" class="hidden rounded-xl border border-accent-red-border bg-accent-red-soft p-4">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-accent-red">Customer Feedback Comment</span>
                <p id="inspect-comment" class="whitespace-pre-wrap text-xs font-medium text-copy"></p>
            </div>

            <div class="rounded-xl border border-edge bg-panel-alt p-4">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Bot Response Given</span>
                <p id="inspect-bot-reply" class="whitespace-pre-wrap text-xs leading-relaxed text-copy-sub"></p>
            </div>

            <div class="rounded-xl border border-edge bg-panel-alt p-4">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Diagnostic Details</span>
                <p id="inspect-details" class="whitespace-pre-wrap font-mono text-[11px] leading-relaxed text-copy-sub"></p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 border-t border-edge px-6 py-4">
            <button type="button" onclick="closeDeficitInspectModal()"
                class="rounded-lg border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy transition-colors hover:border-edge-strong hover:bg-panel-hover">
                Close
            </button>
        </div>
    </div>
</div>

{{-- Resolve With Knowledge Modal --}}
<div id="resolve-kb-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-xs" onclick="closeResolveWithKbModal()"></div>
    <div class="relative w-full max-w-xl overflow-hidden rounded-xl border border-edge bg-panel shadow-xl">
        <div class="flex items-center justify-between border-b border-edge px-6 py-4">
            <div>
                <h3 class="text-base font-semibold text-copy">Add Knowledge Chunk &amp; Resolve Gap</h3>
                <p class="mt-0.5 text-xs text-copy-muted">Index a verified answer into pgvector and mark this gap resolved.</p>
            </div>
            <button type="button" onclick="closeResolveWithKbModal()" class="rounded-lg p-1.5 text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy" aria-label="Close modal">✕</button>
        </div>

        <form id="resolve-kb-form" class="space-y-4 p-6">
            <input type="hidden" id="resolve-deficit-id" value="">

            <div class="rounded-xl border border-edge bg-panel-alt p-3.5">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Unanswered / Flagged Customer Question</span>
                <p id="resolve-customer-query" class="text-xs font-semibold text-copy"></p>
            </div>

            <div>
                <label for="resolve-bu-id" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Target Business Unit</label>
                <select id="resolve-bu-id" required
                    class="w-full rounded-lg border border-edge bg-panel-alt p-2.5 text-xs font-semibold text-copy focus:border-accent-red focus:outline-none">
                    @foreach ($businessUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="resolve-content" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Authoritative Knowledge Entry</label>
                <textarea id="resolve-content" rows="6" required
                    class="w-full resize-y rounded-lg border border-edge bg-panel-alt p-3.5 font-mono text-xs leading-relaxed text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none"
                    placeholder="Write the exact policy, pricing, or FAQ answer the AI should return for this question..."></textarea>
            </div>

            <p id="resolve-kb-error" class="hidden text-xs font-semibold" style="color: var(--status-err-text);"></p>

            <div class="flex items-center justify-end gap-2.5 border-t border-edge pt-4">
                <button type="button" onclick="closeResolveWithKbModal()"
                    class="rounded-lg border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-sub transition-colors hover:border-edge-strong hover:text-copy">
                    Cancel
                </button>
                <button type="submit" id="resolve-kb-submit"
                    class="rounded-lg bg-accent-red px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover disabled:opacity-50">
                    Index Knowledge &amp; Mark Resolved
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const csrfToken = @json(csrf_token());
    const statusUrlTemplate = @json(route('admin.knowledge-deficits.status', ['deficit' => '__ID__']));
    const resolveKbUrlTemplate = @json(route('admin.knowledge-deficits.resolve-with-knowledge', ['deficit' => '__ID__']));

    function showDeficitToast(message, isError = false) {
        const toast = document.getElementById('deficit-toast');
        const text = document.getElementById('deficit-toast-text');
        if (!toast || !text) return;

        text.textContent = message;
        toast.className = 'flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-xs font-semibold';
        toast.style.backgroundColor = isError ? 'var(--status-err-bg)' : 'var(--status-ok-bg)';
        toast.style.borderColor = isError ? 'var(--status-err-border)' : 'var(--status-ok-border)';
        toast.style.color = isError ? 'var(--status-err-text)' : 'var(--status-ok-text)';
    }

    function openDeficitInspectModal(btn) {
        const row = btn.closest('.deficit-row');
        if (!row) return;

        document.getElementById('inspect-division').textContent = row.dataset.division || 'General';
        document.getElementById('inspect-flagged').textContent = row.dataset.flagged || '—';
        document.getElementById('inspect-query').textContent = row.dataset.query || '—';
        document.getElementById('inspect-bot-reply').textContent = row.dataset.botReply || '—';
        document.getElementById('inspect-details').textContent = row.dataset.details || '—';

        const commentWrap = document.getElementById('inspect-comment-wrap');
        const commentEl = document.getElementById('inspect-comment');
        if (row.dataset.comment && row.dataset.comment.trim() !== '') {
            commentEl.textContent = row.dataset.comment;
            commentWrap.classList.remove('hidden');
        } else {
            commentWrap.classList.add('hidden');
        }

        const modal = document.getElementById('deficit-inspect-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeficitInspectModal() {
        const modal = document.getElementById('deficit-inspect-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openResolveWithKbModal(btn) {
        const row = btn.closest('.deficit-row');
        if (!row) return;

        document.getElementById('resolve-deficit-id').value = row.dataset.id;
        document.getElementById('resolve-customer-query').textContent = row.dataset.query || '';
        const buSelect = document.getElementById('resolve-bu-id');
        if (row.dataset.buId && buSelect) {
            buSelect.value = row.dataset.buId;
        }
        document.getElementById('resolve-content').value = `Question: ${row.dataset.query || ''}\nAnswer: `;
        document.getElementById('resolve-kb-error').classList.add('hidden');

        const modal = document.getElementById('resolve-kb-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('resolve-content').focus();
    }

    function closeResolveWithKbModal() {
        const modal = document.getElementById('resolve-kb-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    async function updateDeficitStatus(id, status, btn) {
        if (btn) btn.disabled = true;
        try {
            const response = await fetch(statusUrlTemplate.replace('__ID__', String(id)), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ status }),
            });

            if (!response.ok) {
                throw new Error('Failed to update gap status.');
            }

            window.location.reload();
        } catch (error) {
            if (btn) btn.disabled = false;
            showDeficitToast(error.message || 'Unable to update status.', true);
        }
    }

    document.getElementById('resolve-kb-form')?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const id = document.getElementById('resolve-deficit-id').value;
        const businessUnitId = document.getElementById('resolve-bu-id').value;
        const content = document.getElementById('resolve-content').value.trim();
        const errorEl = document.getElementById('resolve-kb-error');
        const submitBtn = document.getElementById('resolve-kb-submit');

        if (!content) {
            errorEl.textContent = 'Please provide knowledge content before saving.';
            errorEl.classList.remove('hidden');
            return;
        }

        errorEl.classList.add('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Indexing...';

        try {
            const response = await fetch(resolveKbUrlTemplate.replace('__ID__', String(id)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    business_unit_id: Number(businessUnitId),
                    content,
                }),
            });

            const payload = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(payload.message || 'Failed to index knowledge entry.');
            }

            closeResolveWithKbModal();
            window.location.reload();
        } catch (error) {
            errorEl.textContent = error.message || 'Failed to save knowledge chunk.';
            errorEl.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Index Knowledge & Mark Resolved';
        }
    });
</script>
@endsection
