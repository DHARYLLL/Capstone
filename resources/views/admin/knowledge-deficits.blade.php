@extends('layouts.admin')

@section('page_title', 'Knowledge Gaps & Deficits')
@section('breadcrumbs', 'Admin / Knowledge Gaps')

@section('content')
<div class="space-y-6">
    {{-- Page Header Banner --}}
    <section class="relative overflow-hidden rounded-2xl border border-[#232934] bg-[#14181F] p-5 sm:p-6 lg:p-7 shadow-sm">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between relative z-10">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D8210B]/10 border border-[#D8210B]/30 text-[#EE4E56] text-xs font-bold tracking-wide uppercase mb-3">
                    <span class="w-2 h-2 rounded-full bg-[#D8210B]"></span>
                    RAG Deficits &amp; Negative Feedback
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-[#F0EDE8]">Knowledge Gaps &amp; Deficits</h1>
                <p class="mt-1 max-w-2xl text-xs font-medium leading-relaxed text-[#9AA0AB]">
                    Review customer queries that missed RAG similarity thresholds or received unhelpful feedback. Add verified knowledge chunks to resolve gaps and keep the assistant accurate.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.knowledge-base') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#232934] bg-[#1A1F29] px-4 py-2 text-xs font-semibold text-[#F0EDE8] shadow-sm transition hover:border-[#D8210B] hover:text-[#EE4E56]">
                    <svg class="h-4 w-4 text-[#9AA0AB]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    Open Knowledge Base
                </a>
            </div>
        </div>
    </section>

    {{-- Toast Notification Banner --}}
    <div id="deficit-toast" class="hidden items-center justify-between gap-3 rounded-2xl border px-5 py-3.5 text-xs font-bold shadow-sm">
        <span id="deficit-toast-text"></span>
        <button type="button" onclick="document.getElementById('deficit-toast').classList.add('hidden')" class="opacity-70 hover:opacity-100">✕</button>
    </div>

    {{-- KPI Summary Strip --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#D8210B]/60 text-[#EE4E56]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ number_format($kpis['open']) }}</div>
                <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Open Gaps</div>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-emerald-500/60 text-emerald-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ number_format($kpis['resolved']) }}</div>
                <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Resolved</div>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#F2D742]/60 text-[#F2D742]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ number_format($kpis['retrievalMiss']) }}</div>
                <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Low-Similarity Misses</div>
            </div>
        </div>

        <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-blue-500/60 text-blue-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 15h2.25m8.024-9.75c.011.05.028.1.052.148.591 1.2.924 2.55.924 3.977a8.96 8.96 0 0 1-.999 4.125m.023-8.25c-.076-.365.183-.75.575-.75h.908c.889 0 1.713.518 1.972 1.368.339 1.11.521 2.287.521 3.507 0 1.553-.295 3.036-.831 4.398-.306.774-1.086 1.227-1.918 1.227h-1.053c-.472 0-.745-.556-.5-.96a8.95 8.95 0 0 0 .303-.54m.023-8.25H16.48a4.5 4.5 0 0 1-1.423-.23l-3.114-1.04a4.5 4.5 0 0 0-1.423-.23H6.504c-.618 0-1.217.247-1.605.729A11.95 11.95 0 0 0 2.25 12c0 .434.023.863.068 1.285C2.427 14.306 3.346 15 4.372 15h3.126c.616 0 1.12.488 1.12 1.088a11.01 11.01 0 0 0 1.078 4.748c.245.524.835.814 1.384.664.62-.169 1.028-.763.93-1.404a6.453 6.453 0 0 1 .486-3.79c.14-.28.43-.306.71-.306h1.294" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ number_format($kpis['negativeFeedback']) }}</div>
                <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Dislike Feedback</div>
            </div>
        </div>
    </section>

    {{-- Deficits Table Section --}}
    <section class="rounded-2xl border border-[#232934] bg-[#14181F] shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#232934]">
            <form method="GET" action="{{ route('admin.knowledge-deficits') }}" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#F0EDE8]">Flagged Queries &amp; Missing Context</h2>
                    <p class="mt-0.5 text-xs text-[#6B7280]">Filter by lifecycle status, business unit, or search query text.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[220px]">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#6B7280]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Search query or details..."
                            class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] py-2 pl-9 pr-4 text-xs text-[#F0EDE8] placeholder-[#6B7280] transition focus:border-[#D8210B] focus:outline-none" />
                    </div>

                    <select name="business_unit_id" onchange="this.form.submit()"
                        class="rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2 text-xs font-bold text-[#F0EDE8] transition focus:border-[#D8210B] focus:outline-none">
                        <option value="">All Business Units</option>
                        @foreach ($businessUnits as $unit)
                            <option value="{{ $unit->id }}" @selected($selectedBusinessUnitId === $unit->id)>{{ $unit->name }}</option>
                        @endforeach
                    </select>

                    <input type="hidden" name="status" value="{{ $statusFilter }}">

                    <div class="inline-flex rounded-xl bg-[#1A1F29] border border-[#232934] p-1">
                        @foreach (['all' => 'All', 'open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed'] as $key => $label)
                            <a href="{{ route('admin.knowledge-deficits', array_filter(['status' => $key, 'business_unit_id' => $selectedBusinessUnitId, 'q' => $search])) }}"
                                class="px-3 py-1 text-xs font-bold rounded-lg transition-all {{ $statusFilter === $key ? 'bg-[#D8210B] text-white shadow-sm' : 'text-[#9AA0AB] hover:text-[#F0EDE8]' }}">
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
                    <tr class="border-b border-[#232934] bg-[#1A1F29]/60 text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">
                        <th class="px-6 py-3.5">Flagged</th>
                        <th class="px-6 py-3.5">Customer Query &amp; Context</th>
                        <th class="px-6 py-3.5">Source</th>
                        <th class="px-6 py-3.5">Division</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#232934]">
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
                        <tr class="deficit-row group transition-colors hover:bg-[#1A1F29]/70"
                            data-id="{{ $deficit->id }}"
                            data-query="{{ $deficit->customer_query }}"
                            data-bot-reply="{{ $deficit->chatMessage?->message_text ?? '—' }}"
                            data-comment="{{ $customerComment ?? '' }}"
                            data-details="{{ $deficit->missing_context_details ?? '—' }}"
                            data-division="{{ $deficit->businessUnit?->name ?? 'General' }}"
                            data-bu-id="{{ $deficit->business_unit_id ?? ($businessUnits->first()?->id ?? '') }}"
                            data-status="{{ $deficit->status }}"
                            data-flagged="{{ $deficit->flagged_at?->format('M d, Y · g:i A') ?? '—' }}">

                            <td class="px-6 py-4 whitespace-nowrap text-xs text-[#9AA0AB]">
                                <div class="font-semibold text-[#F0EDE8]">
                                    {{ $deficit->flagged_at?->isToday() ? 'Today at '.$deficit->flagged_at->format('g:i A') : ($deficit->flagged_at?->format('M d, Y') ?? '—') }}
                                </div>
                                <div class="text-[11px] text-[#6B7280]">{{ $deficit->flagged_at?->diffForHumans() ?? '—' }}</div>
                            </td>

                            <td class="px-6 py-4 max-w-md">
                                <div class="text-xs font-bold text-[#F0EDE8] line-clamp-2">{{ $deficit->customer_query }}</div>
                                @if ($customerComment)
                                    <div class="mt-1.5 inline-flex items-center gap-1.5 rounded-lg bg-[#D8210B]/10 border border-[#D8210B]/30 px-2 py-0.5 text-[11px] font-medium text-[#EE4E56]">
                                        <span>Note:</span>
                                        <span class="line-clamp-1">{{ $customerComment }}</span>
                                    </div>
                                @elseif ($deficit->missing_context_details)
                                    <div class="mt-1 text-[11px] text-[#6B7280] line-clamp-1">{{ $deficit->missing_context_details }}</div>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold
                                    {{ $hasFeedback ? 'border-blue-500/30 bg-blue-500/10 text-blue-400' : 'border-[#F2D742]/30 bg-[#F2D742]/10 text-[#F2D742]' }}">
                                    {{ $sourceLabel }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full bg-[#1A1F29] border border-[#232934] px-2.5 py-1 text-xs font-semibold text-[#9AA0AB]">
                                    {{ $deficit->businessUnit?->name ?? 'General' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($deficit->status === 'open')
                                    <span class="deficit-status-pill inline-flex items-center gap-1.5 rounded-full bg-[#D8210B]/10 border border-[#D8210B]/30 px-2.5 py-1 text-xs font-bold text-[#EE4E56]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D8210B] animate-pulse"></span>
                                        Open
                                    </span>
                                @elseif ($deficit->status === 'resolved')
                                    <span class="deficit-status-pill inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 px-2.5 py-1 text-xs font-bold text-emerald-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Resolved
                                    </span>
                                @else
                                    <span class="deficit-status-pill inline-flex items-center gap-1.5 rounded-full bg-[#1A1F29] border border-[#2B313D] px-2.5 py-1 text-xs font-bold text-[#9AA0AB]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#6B7280]"></span>
                                        Dismissed
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openDeficitInspectModal(this)"
                                        class="rounded-xl border border-[#232934] bg-[#1A1F29] px-3 py-1.5 text-xs font-bold text-[#F0EDE8] transition hover:border-[#2B313D] hover:bg-[#202632]">
                                        Inspect
                                    </button>
                                    @if ($deficit->status !== 'resolved')
                                        <button type="button" onclick="openResolveWithKbModal(this)"
                                            class="rounded-xl bg-[#D8210B] px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#EE4E56]">
                                            Add KB &amp; Resolve
                                        </button>
                                    @endif
                                    @if ($deficit->status === 'open')
                                        <button type="button" onclick="updateDeficitStatus({{ $deficit->id }}, 'dismissed', this)"
                                            class="rounded-xl border border-[#232934] bg-[#14181F] px-2.5 py-1.5 text-xs font-semibold text-[#9AA0AB] transition hover:border-[#2B313D] hover:text-[#F0EDE8]">
                                            Dismiss
                                        </button>
                                    @else
                                        <button type="button" onclick="updateDeficitStatus({{ $deficit->id }}, 'open', this)"
                                            class="rounded-xl border border-[#232934] bg-[#14181F] px-2.5 py-1.5 text-xs font-semibold text-[#9AA0AB] transition hover:border-[#D8210B] hover:text-[#EE4E56]">
                                            Reopen
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-sm text-[#6B7280]">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1A1F29] border border-[#232934] text-emerald-400 mb-3">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <p class="font-bold text-[#F0EDE8]">No knowledge gaps match this filter.</p>
                                <p class="text-xs text-[#6B7280] mt-1">Low-similarity RAG misses and negative customer feedback will appear here automatically.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($deficits->hasPages())
            <div class="border-t border-[#232934] p-4 sm:px-6">
                {{ $deficits->links() }}
            </div>
        @endif
    </section>
</div>

{{-- Inspect Modal --}}
<div id="deficit-inspect-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-xs" onclick="closeDeficitInspectModal()"></div>
    <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-[#232934] bg-[#14181F] shadow-2xl">
        <div class="border-b border-[#232934] px-6 py-4 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-[#F0EDE8]">Knowledge Gap Details</h3>
                <p class="text-xs text-[#6B7280] mt-0.5"><span id="inspect-division">—</span> · <span id="inspect-flagged">—</span></p>
            </div>
            <button type="button" onclick="closeDeficitInspectModal()" class="rounded-xl p-1.5 text-[#6B7280] hover:bg-[#1A1F29] hover:text-[#F0EDE8]">✕</button>
        </div>

        <div class="p-6 space-y-4 text-xs max-h-[70vh] overflow-y-auto">
            <div class="rounded-xl border border-[#232934] bg-[#1A1F29] p-4">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6B7280] block mb-1">Customer Query</span>
                <p id="inspect-query" class="text-sm font-bold text-[#F0EDE8] whitespace-pre-wrap"></p>
            </div>

            <div id="inspect-comment-wrap" class="hidden rounded-xl border border-[#D8210B]/30 bg-[#D8210B]/10 p-4">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#EE4E56] block mb-1">Customer Feedback Comment</span>
                <p id="inspect-comment" class="text-xs font-medium text-[#F0EDE8] whitespace-pre-wrap"></p>
            </div>

            <div class="rounded-xl border border-[#232934] bg-[#1A1F29] p-4">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6B7280] block mb-1">Bot Response Given</span>
                <p id="inspect-bot-reply" class="text-xs text-[#9AA0AB] leading-relaxed whitespace-pre-wrap"></p>
            </div>

            <div class="rounded-xl border border-[#232934] bg-[#1A1F29] p-4">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6B7280] block mb-1">Diagnostic Details</span>
                <p id="inspect-details" class="font-mono text-[11px] text-[#9AA0AB] leading-relaxed whitespace-pre-wrap"></p>
            </div>
        </div>

        <div class="border-t border-[#232934] px-6 py-4 flex items-center justify-end gap-2">
            <button type="button" onclick="closeDeficitInspectModal()"
                class="rounded-xl border border-[#232934] bg-[#1A1F29] px-4 py-2 text-xs font-bold text-[#F0EDE8] hover:border-[#D8210B]">
                Close
            </button>
        </div>
    </div>
</div>

{{-- Resolve With Knowledge Modal --}}
<div id="resolve-kb-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-xs" onclick="closeResolveWithKbModal()"></div>
    <div class="relative w-full max-w-xl overflow-hidden rounded-2xl border border-[#232934] bg-[#14181F] shadow-2xl">
        <div class="border-b border-[#232934] px-6 py-4 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-[#F0EDE8]">Add Knowledge Chunk &amp; Resolve Gap</h3>
                <p class="text-xs text-[#6B7280] mt-0.5">Index a verified answer into pgvector and mark this gap resolved.</p>
            </div>
            <button type="button" onclick="closeResolveWithKbModal()" class="rounded-xl p-1.5 text-[#6B7280] hover:bg-[#1A1F29] hover:text-[#F0EDE8]">✕</button>
        </div>

        <form id="resolve-kb-form" class="p-6 space-y-4">
            <input type="hidden" id="resolve-deficit-id" value="">

            <div class="rounded-xl border border-[#232934] bg-[#1A1F29] p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6B7280] block mb-1">Unanswered / Flagged Customer Question</span>
                <p id="resolve-customer-query" class="text-xs font-bold text-[#F0EDE8]"></p>
            </div>

            <div>
                <label for="resolve-bu-id" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-[#6B7280]">Target Business Unit</label>
                <select id="resolve-bu-id" required
                    class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] p-2.5 text-xs font-bold text-[#F0EDE8] focus:border-[#D8210B] focus:outline-none">
                    @foreach ($businessUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="resolve-content" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-[#6B7280]">Authoritative Knowledge Entry</label>
                <textarea id="resolve-content" rows="6" required
                    class="w-full resize-y rounded-xl border border-[#232934] bg-[#1A1F29] p-3.5 font-mono text-xs leading-relaxed text-[#F0EDE8] placeholder-[#6B7280] focus:border-[#D8210B] focus:outline-none"
                    placeholder="Write the exact policy, pricing, or FAQ answer the AI should return for this question..."></textarea>
            </div>

            <p id="resolve-kb-error" class="hidden text-xs font-semibold text-rose-400"></p>

            <div class="flex items-center justify-end gap-2.5 border-t border-[#232934] pt-4">
                <button type="button" onclick="closeResolveWithKbModal()"
                    class="rounded-xl border border-[#232934] bg-[#1A1F29] px-4 py-2 text-xs font-semibold text-[#9AA0AB] hover:text-[#F0EDE8]">
                    Cancel
                </button>
                <button type="submit" id="resolve-kb-submit"
                    class="rounded-xl bg-[#D8210B] px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#EE4E56] disabled:opacity-50">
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
        toast.className = isError
            ? 'flex items-center justify-between gap-3 rounded-2xl border border-rose-500/40 bg-rose-500/10 px-5 py-3.5 text-xs font-bold text-rose-300 shadow-sm'
            : 'flex items-center justify-between gap-3 rounded-2xl border border-emerald-500/40 bg-emerald-500/10 px-5 py-3.5 text-xs font-bold text-emerald-300 shadow-sm';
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
