@extends('layouts.admin')

@section('page_title', 'Knowledge Base & Document Training')
@section('breadcrumbs', 'Admin / Knowledge Base')

@section('content')
<div class="space-y-6">
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    {{-- ── Compact Top Action Toolbar ───────────────────────────────────── --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-edge pb-4">
        <p class="max-w-2xl text-xs font-medium leading-relaxed text-copy-sub">
            Ingest policy PDFs, CSV pricing sheets, or manual knowledge chunks into the vector search database.
        </p>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button" id="add-chunk-btn"
                class="inline-flex items-center gap-2 rounded-xl bg-accent-red px-4 py-2 text-xs font-semibold text-white transition hover:bg-accent-red-hover active:scale-95 cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Knowledge Manually
            </button>
        </div>
    </div>

    {{-- ── Active Background Processing Banner ──────────────────────────── --}}
    <div id="kb-processing-banner"
        class="hidden items-center gap-3 rounded-xl border border-accent-red-border bg-accent-red-soft px-4 py-3 text-xs font-semibold text-accent-red">
        <span class="h-4 w-4 animate-spin rounded-full border-2 border-accent-red-border border-t-accent-red"></span>
        <span id="kb-processing-banner-text">Training AI bot and vectorizing parsed content in background...</span>
    </div>

    {{-- ── Drag & Drop Upload Zone + Status KPIs ─────────────────────────── --}}
    <section class="space-y-6">
        <input type="file" id="kb-file-input" accept=".pdf,.csv,application/pdf,text/csv" class="sr-only" aria-label="Upload knowledge base file">

        <div id="kb-drop-zone"
            class="group cursor-pointer rounded-xl border-2 border-dashed border-edge-strong bg-panel p-7 text-center transition-colors duration-200 hover:border-accent-red hover:bg-panel-alt/60"
            role="button" tabindex="0" aria-label="Click or drag to upload a file">
            <div class="flex flex-col items-center gap-3">
                <div id="kb-plus-btn"
                    class="flex h-12 w-12 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub transition-colors duration-200 group-hover:border-accent-red-border group-hover:bg-accent-red group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-copy group-hover:text-accent-red transition-colors">
                        Drop PDF specification docs or CSV pricing tables here
                    </h2>
                    <p class="mt-1 text-xs text-copy-muted">Supports PDF &amp; CSV documents up to 25 MB per upload</p>
                    <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-edge bg-panel-alt px-3.5 py-1 text-[11px] font-medium text-copy-sub">
                        <span>Click anywhere inside to browse local files</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI Summary Strip (Horizontal alignment matching dashboard) --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- 1. Queued -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums" id="kpi-queued">0</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">Queued Files</div>
                </div>
            </div>

            <!-- 2. Processing -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums" id="kpi-processing">0</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">OCR Ingestion</div>
                </div>
            </div>

            <!-- 3. Indexed Chunks -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums" id="kpi-indexed">{{ $chunks->total() }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">Indexed Chunks</div>
                </div>
            </div>

            <!-- 4. Total Records -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums" id="kpi-total">{{ $chunks->total() }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">Total Records</div>
                </div>
            </div>
        </div>

        {{-- Active Queue Status Card --}}
        <div class="rounded-xl border border-edge bg-panel p-5 sm:p-6" id="staged-files-panel">
            <div class="flex items-center justify-between gap-3 border-b border-edge pb-4">
                <div>
                    <h2 class="text-base font-semibold text-copy">Ingestion Pipeline Monitor</h2>
                    <p class="mt-0.5 text-xs text-copy-muted">Files appear here automatically while OCR tokenization and vector embeddings run.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-edge bg-panel-alt px-3 py-1 text-xs font-semibold text-copy-sub">
                    <span class="h-1.5 w-1.5 rounded-full" style="background-color: var(--status-ok-text);" aria-hidden="true"></span>
                    Auto-Polling Enabled
                </span>
            </div>
            <div class="mt-4 space-y-3" id="processing-queue-container">
                <div class="py-4 text-center text-xs text-copy-muted" id="queue-empty-msg">
                    No active ingestion tasks in the pipeline queue.
                </div>
            </div>
        </div>
    </section>

    {{-- ── Indexed Knowledge Repository Explorer (Split Card / Table View) ── --}}
    <section class="rounded-xl border border-edge bg-panel overflow-hidden">
        {{-- Header & View Toggle Toolbar --}}
        <div class="p-5 sm:p-6 border-b border-edge">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-semibold text-copy">Indexed Knowledge Entries</h2>
                        <span class="inline-flex items-center rounded-full border border-edge bg-panel-alt px-2.5 py-0.5 text-xs font-semibold text-copy-sub tabular-nums">
                            <span id="chunks-total-badge">{{ $chunks->total() }} chunks active</span>
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-copy-muted">Search and manage vectorized text chunks referenced by the AI assistant.</p>
                </div>

                {{-- Toolbar Actions (Search, Category Filter & View Mode) --}}
                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- Quick Search Input --}}
                    <div class="relative min-w-[220px]">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="chunk-search-input" placeholder="Search chunk content..." aria-label="Search chunk content"
                            class="w-full rounded-xl border border-edge bg-panel-alt py-2 pl-9 pr-4 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none" />
                    </div>

                    {{-- Business Unit Filter Select --}}
                    <select id="bu-filter-select" aria-label="Filter by division"
                        class="rounded-xl border border-edge bg-panel-alt px-3.5 py-2 text-xs font-semibold text-copy transition focus:border-accent-red focus:outline-none">
                        <option value="all">All Divisions</option>
                        @foreach($businessUnits as $bu)
                            <option value="{{ strtolower($bu->name) }}">{{ $bu->name }}</option>
                        @endforeach
                    </select>

                    {{-- View Mode Switcher (Card Grid vs Dense Table) --}}
                    <div class="inline-flex rounded-xl border border-edge bg-panel-alt p-1">
                        <button type="button" id="view-card-btn" class="view-toggle-btn active rounded-lg px-3 py-1 text-xs font-semibold bg-accent-red text-white transition cursor-pointer">
                            Cards
                        </button>
                        <button type="button" id="view-table-btn" class="view-toggle-btn rounded-lg px-3 py-1 text-xs font-semibold text-copy-sub hover:text-copy transition cursor-pointer">
                            Table
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- View Option 1: Modern Split / Card Grid View (Default) --}}
        <div id="chunks-card-grid" class="p-5 sm:p-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($chunks as $chunk)
                <div class="chunk-card group relative flex flex-col justify-between rounded-xl border border-edge bg-panel-alt p-4 transition-colors duration-200 hover:border-edge-strong hover:bg-panel-hover"
                    data-chunk-id="{{ $chunk->id }}"
                    data-bu="{{ strtolower($chunk->businessUnit?->name ?? 'general') }}"
                    data-content="{{ $chunk->content }}">
                    
                    <div>
                        <div class="flex items-center justify-between gap-2 border-b border-edge pb-3">
                            <span class="inline-flex items-center rounded-full border border-edge bg-panel px-2.5 py-0.5 text-[11px] font-semibold text-copy-sub">
                                {{ $chunk->businessUnit?->name ?? 'General' }}
                            </span>
                            <span class="font-mono text-[11px] text-copy-muted font-semibold tabular-nums">#{{ $chunk->id }}</span>
                        </div>

                        <p class="chunk-text mt-3 text-xs leading-relaxed text-copy-sub font-normal line-clamp-4">
                            {{ $chunk->content }}
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-edge flex items-center justify-between text-[11px]">
                        <span class="text-copy-muted font-medium tabular-nums">{{ $chunk->created_at->format('M d, Y') }}</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                class="btn-edit-chunk rounded-lg border border-edge bg-panel px-2.5 py-1 text-xs font-semibold text-copy hover:border-accent-red-border hover:text-accent-red transition cursor-pointer"
                                data-id="{{ $chunk->id }}"
                                data-content="{{ $chunk->content }}">
                                Edit
                            </button>
                            <button type="button"
                                class="btn-delete-chunk rounded-lg border border-accent-red-border bg-accent-red-soft px-2.5 py-1 text-xs font-semibold text-accent-red hover:bg-accent-red hover:text-white transition cursor-pointer"
                                data-id="{{ $chunk->id }}">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-copy-muted text-xs">
                    No indexed chunks found. Upload a file above or click "+ Add Knowledge Manually" to create your first chunk.
                </div>
            @endforelse
        </div>

        {{-- View Option 2: Dense Table View (Hidden by default) --}}
        <div id="chunks-table-view" class="hidden overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-edge bg-panel-alt text-[11px] font-semibold uppercase tracking-wider text-copy-muted">
                        <th class="px-6 py-3.5">#</th>
                        <th class="px-6 py-3.5">Division / Scope</th>
                        <th class="px-6 py-3.5">Content Excerpt</th>
                        <th class="px-6 py-3.5">Indexed At</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-edge" id="chunks-tbody">
                    @forelse ($chunks as $chunk)
                        <tr class="chunk-table-row group transition-colors hover:bg-panel-alt/70"
                            data-chunk-id="{{ $chunk->id }}"
                            data-bu="{{ strtolower($chunk->businessUnit?->name ?? 'general') }}"
                            data-content="{{ $chunk->content }}">
                            
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-copy-muted tabular-nums">#{{ $chunk->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium text-copy-sub">
                                    {{ $chunk->businessUnit?->name ?? 'General' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-xs text-copy-sub max-w-xl truncate">{{ $chunk->content }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-copy-muted font-medium tabular-nums">
                                {{ $chunk->created_at->format('M d, Y · H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                        class="btn-edit-chunk rounded-lg border border-edge bg-panel px-3 py-1 text-xs font-semibold text-copy transition hover:border-accent-red-border hover:text-accent-red cursor-pointer"
                                        data-id="{{ $chunk->id }}"
                                        data-content="{{ $chunk->content }}">
                                        Edit
                                    </button>
                                    <button type="button"
                                        class="btn-delete-chunk rounded-lg border border-accent-red-border bg-accent-red-soft px-3 py-1 text-xs font-semibold text-accent-red transition hover:bg-accent-red hover:text-white cursor-pointer"
                                        data-id="{{ $chunk->id }}">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-xs text-copy-muted">
                                No indexed chunks yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['paginator' => $chunks, 'label' => 'chunks'])
    </section>
</div>

{{-- ════════════════════════════════════════════════════════════════════════
UPLOAD WIZARD MODAL (3-Step Pipeline)
════════════════════════════════════════════════════════════════════════ --}}
<div id="kb-upload-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div id="kb-modal-backdrop" class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity"></div>

    <div class="relative flex h-[88vh] w-full max-w-5xl flex-col overflow-hidden rounded-xl bg-panel border border-edge shadow-2xl">
        {{-- Modal Header --}}
        <div class="flex items-start justify-between gap-4 border-b border-edge bg-panel-alt/60 px-6 py-5 sm:px-8">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-red">RAG Document Ingestion</span>
                </div>
                <h2 id="modal-title" class="mt-1 truncate text-xl font-bold tracking-tight text-copy">-</h2>
                <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-copy-sub">
                    <span id="modal-file-status"
                        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                        style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        Parsed Successfully
                    </span>
                    <span id="modal-file-summary">-</span>
                </div>
            </div>
            <button type="button" id="kb-modal-close" class="rounded-lg p-1.5 text-copy-muted hover:bg-panel-hover hover:text-copy transition cursor-pointer" aria-label="Close">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- 3-Step Wizard Navigation Pills --}}
        <div class="border-b border-edge px-6 py-3.5 sm:px-8 bg-panel">
            <div class="grid gap-3 sm:grid-cols-3">
                <div id="phase-pill-1" class="rounded-xl border border-accent-red bg-accent-red px-4 py-2 text-xs font-semibold text-white flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white/20 text-[10px] tabular-nums">1</span>
                    Upload &amp; Detect
                </div>
                <div id="phase-pill-2" class="rounded-xl border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-muted flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-panel text-[10px] tabular-nums">2</span>
                    Verify Extracted Text
                </div>
                <div id="phase-pill-3" class="rounded-xl border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-muted flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-panel text-[10px] tabular-nums">3</span>
                    Vectorize &amp; Train
                </div>
            </div>
        </div>

        {{-- Step 1: Upload & Detect --}}
        <div id="modal-step-review" class="hide-scrollbar flex-1 min-h-0 grid gap-6 overflow-y-auto px-6 py-6 sm:px-8 lg:grid-cols-[1fr_1.3fr]">
            <div class="space-y-4">
                <div class="rounded-xl border border-edge bg-panel-alt/60 p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-copy-muted block mb-2">Document Snapshot</span>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-panel p-3 border border-edge">
                            <span class="text-copy-muted text-[10px] uppercase font-semibold block">File Name</span>
                            <p id="modal-file-name" class="mt-1 truncate font-semibold text-copy">-</p>
                        </div>
                        <div class="rounded-xl bg-panel p-3 border border-edge">
                            <span class="text-copy-muted text-[10px] uppercase font-semibold block">Size &amp; Type</span>
                            <p id="modal-file-meta" class="mt-1 font-semibold text-copy tabular-nums">-</p>
                        </div>
                    </div>
                    <div id="modal-type-error"
                        class="mt-3 hidden rounded-xl border px-3.5 py-2.5 text-xs font-semibold"
                        style="background-color: var(--status-err-bg); border-color: var(--status-err-border); color: var(--status-err-text);">
                        Unsupported file format. Only PDF and CSV files are accepted.
                    </div>
                </div>

                <div class="rounded-xl border border-edge bg-panel-alt/60 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-copy-muted block">Browser Parsing</span>
                            <h3 class="mt-0.5 text-xs font-semibold text-copy">OCR &amp; Token Extraction</h3>
                        </div>
                        <span id="modal-size-badge"
                            class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                            style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            Within limit
                        </span>
                    </div>

                    <div class="mt-3 rounded-xl bg-panel p-3 border border-edge">
                        <div class="flex items-center justify-between text-[11px] font-semibold text-copy-sub mb-1.5">
                            <span id="upload-progress-message">Reading file...</span>
                            <span id="upload-progress-text" class="text-accent-red font-mono font-semibold tabular-nums">0%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-panel-alt overflow-hidden">
                            <div id="upload-progress-bar" class="h-full w-0 rounded-full bg-accent-red transition-all duration-300"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Text Preview Chunks --}}
            <div class="rounded-xl border border-edge bg-panel p-4 flex flex-col">
                <div class="flex items-center justify-between pb-3 border-b border-edge">
                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-accent-red block">Live Parser Output</span>
                        <h3 class="text-xs font-semibold text-copy">Detected Chunk Sections</h3>
                    </div>
                    <span class="rounded-full border border-edge bg-panel-alt px-2.5 py-0.5 text-[10px] font-semibold text-copy-sub">Preview</span>
                </div>
                <div id="modal-preview-chunks" class="hide-scrollbar mt-3 max-h-[48vh] space-y-3 overflow-y-auto pr-1"></div>
            </div>
        </div>

        {{-- Step 2: Verify Content --}}
        <div id="modal-step-verify" class="hide-scrollbar hidden flex-1 min-h-0 overflow-y-auto px-6 py-6 sm:px-8">
            <div class="space-y-4 max-w-3xl mx-auto">
                <div class="rounded-xl border border-edge bg-panel-alt/60 p-5">
                    <h3 class="text-sm font-semibold text-copy">Review &amp; Edit Content Before Vectorization</h3>
                    <p class="mt-1 text-xs text-copy-sub">
                        Verify the parsed text below. You can refine formatting or fix OCR misreads before training the vector model.
                    </p>

                    <label for="confirm-edit-box" class="mt-4 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Extracted Text Content</label>
                    <textarea id="confirm-edit-box" rows="12"
                        class="mt-1.5 w-full rounded-xl border border-edge bg-panel p-4 font-mono text-xs leading-relaxed text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none"
                        placeholder="Edit parsed text..."></textarea>

                    <div class="mt-4">
                        <label for="ingestion-mode" class="block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Ingestion Mode</label>
                        <select id="ingestion-mode"
                            class="mt-1.5 w-full rounded-xl border border-edge bg-panel p-2.5 text-xs font-semibold text-copy focus:border-accent-red focus:outline-none">
                            <option value="append">Append to existing business knowledge</option>
                            <option value="overwrite">Overwrite this business unit's existing knowledge</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <button type="button" id="wizard-back-2"
                        class="rounded-xl border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy hover:bg-panel-hover transition cursor-pointer">
                        &larr; Back
                    </button>
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="kb-modal-cancel-2"
                            class="rounded-xl border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-sub hover:text-copy transition cursor-pointer">
                            Cancel
                        </button>
                        <button type="button" id="kb-modal-confirm"
                            class="rounded-xl bg-accent-red px-5 py-2 text-xs font-semibold text-white hover:bg-accent-red-hover transition cursor-pointer">
                            Approve &amp; Train AI
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Step 3: Training / Success --}}
        <div id="modal-step-training" class="hidden flex-1 min-h-0 overflow-y-auto px-6 py-8 sm:px-8">
            <div class="max-w-xl mx-auto space-y-6">
                {{-- In Progress Panel --}}
                <div id="training-progress-panel" class="rounded-xl border border-edge bg-panel-alt/60 p-6 text-center space-y-4">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-accent-red text-white">
                        <svg class="h-6 w-6 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-copy">Vectorizing &amp; Indexing Knowledge</h3>
                        <p class="text-xs text-copy-sub mt-1">Staging document chunks and computing embeddings in the background...</p>
                    </div>

                    <div class="space-y-2 text-left text-xs">
                        <div class="flex items-center gap-2.5 rounded-xl bg-panel p-3 border border-edge" id="processing-step-1">
                            <span class="h-2 w-2 rounded-full bg-accent-red"></span>
                            <span class="font-medium text-copy">Uploading &amp; staging file...</span>
                        </div>
                        <div class="flex items-center gap-2.5 rounded-xl bg-panel p-3 border border-edge" id="processing-step-2">
                            <span class="h-2 w-2 rounded-full bg-copy-faint"></span>
                            <span class="font-medium text-copy-sub">Generating vector embeddings...</span>
                        </div>
                        <div class="flex items-center gap-2.5 rounded-xl bg-panel p-3 border border-edge" id="processing-step-3">
                            <span class="h-2 w-2 rounded-full bg-copy-faint"></span>
                            <span class="font-medium text-copy-sub">Syncing live chatbot index...</span>
                        </div>
                    </div>
                </div>

                {{-- Success Panel --}}
                <div id="training-success-panel"
                    class="hidden rounded-xl border p-6 text-center space-y-4"
                    style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border);">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border bg-panel"
                        style="border-color: var(--status-ok-border); color: var(--status-ok-text);">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-copy">Successfully Queued &amp; Trained!</h3>
                        <p class="text-xs mt-1" style="color: var(--status-ok-text);">Your document has been sent to the vector pipeline and will be live in seconds.</p>
                    </div>
                    <div class="flex justify-center gap-3 pt-2">
                        <button type="button" id="kb-success-close" class="rounded-xl bg-accent-red px-5 py-2 text-xs font-semibold text-white hover:bg-accent-red-hover transition cursor-pointer">
                            Done
                        </button>
                    </div>
                </div>

                {{-- Error Panel --}}
                <div id="training-error-panel"
                    class="hidden rounded-xl border p-6 text-center space-y-3"
                    style="background-color: var(--status-err-bg); border-color: var(--status-err-border);">
                    <p class="text-xs font-semibold uppercase tracking-wider" style="color: var(--status-err-text);">Ingestion Error</p>
                    <p class="text-xs font-medium" style="color: var(--status-err-text);" id="training-error-message">An unexpected error occurred.</p>
                    <button type="button" id="training-retry-btn" class="rounded-xl border border-edge bg-panel px-4 py-2 text-xs font-semibold text-copy hover:bg-panel-hover transition cursor-pointer">
                        &larr; Try Again
                    </button>
                </div>
            </div>
        </div>

        {{-- Step 1 Footer Action --}}
        <div class="border-t border-edge bg-panel-alt/60 px-6 py-4 sm:px-8 flex justify-between items-center" id="modal-review-actions">
            <button type="button" id="kb-modal-cancel" class="rounded-xl border border-edge bg-panel px-4 py-2 text-xs font-semibold text-copy-sub hover:text-copy transition cursor-pointer">
                Cancel
            </button>
            <button type="button" id="wizard-next-1" class="rounded-xl bg-accent-red px-5 py-2 text-xs font-semibold text-white hover:bg-accent-red-hover transition cursor-pointer">
                Continue to Verification &rarr;
            </button>
        </div>
    </div>
</div>

{{-- ── Edit Chunk Modal ──────────────────────────────────────────────────── --}}
<div id="edit-chunk-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" id="edit-chunk-backdrop"></div>
    <div class="relative w-full max-w-lg overflow-hidden rounded-xl bg-panel border border-edge shadow-2xl">
        <div class="flex items-center justify-between border-b border-edge bg-panel-alt/60 px-6 py-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-copy">Edit Knowledge Chunk</h3>
            </div>
            <button type="button" id="edit-chunk-modal-close" class="rounded-lg p-1.5 text-copy-muted hover:bg-panel-hover hover:text-copy transition cursor-pointer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <input type="hidden" id="edit-chunk-id">
            <div>
                <label for="edit-chunk-content" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Content</label>
                <textarea id="edit-chunk-content" rows="6"
                    class="w-full resize-y rounded-xl border border-edge bg-panel-alt p-3.5 font-mono text-xs leading-relaxed text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none"
                    placeholder="Edit chunk content..."></textarea>
            </div>
            <p id="edit-chunk-error" class="hidden text-xs font-semibold" style="color: var(--status-err-text);"></p>
        </div>
        <div class="flex items-center justify-end gap-2.5 border-t border-edge bg-panel-alt/60 px-6 py-3.5">
            <button type="button" id="edit-chunk-cancel" class="rounded-xl border border-edge bg-panel px-4 py-2 text-xs font-semibold text-copy-sub hover:text-copy transition cursor-pointer">
                Cancel
            </button>
            <button type="button" id="edit-chunk-submit" class="rounded-xl bg-accent-red px-5 py-2 text-xs font-semibold text-white hover:bg-accent-red-hover transition cursor-pointer">
                Save Changes
            </button>
        </div>
    </div>
</div>

{{-- ── Add Chunk Modal ──────────────────────────────────────────────────── --}}
<div id="add-chunk-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" id="add-chunk-backdrop"></div>
    <div class="relative w-full max-w-lg overflow-hidden rounded-xl bg-panel border border-edge shadow-2xl">
        <div class="flex items-center justify-between border-b border-edge bg-panel-alt/60 px-6 py-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-copy">Add Knowledge Chunk Manually</h3>
            </div>
            <button type="button" id="add-chunk-modal-close" class="rounded-lg p-1.5 text-copy-muted hover:bg-panel-hover hover:text-copy transition cursor-pointer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label for="chunk-business-unit" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Target Business Unit</label>
                <select id="chunk-business-unit"
                    class="w-full rounded-xl border border-edge bg-panel-alt p-2.5 text-xs font-semibold text-copy focus:border-accent-red focus:outline-none">
                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="chunk-content" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Knowledge Content</label>
                <textarea id="chunk-content" rows="6"
                    class="w-full resize-y rounded-xl border border-edge bg-panel-alt p-3.5 font-mono text-xs leading-relaxed text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none"
                    placeholder="Enter precise policies, FAQs, or operational specs..."></textarea>
            </div>
            <p id="add-chunk-error" class="hidden text-xs font-semibold" style="color: var(--status-err-text);"></p>
        </div>
        <div class="flex items-center justify-end gap-2.5 border-t border-edge bg-panel-alt/60 px-6 py-3.5">
            <button type="button" id="add-chunk-cancel" class="rounded-xl border border-edge bg-panel px-4 py-2 text-xs font-semibold text-copy-sub hover:text-copy transition cursor-pointer">
                Cancel
            </button>
            <button type="button" id="add-chunk-submit" class="rounded-xl bg-accent-red px-5 py-2 text-xs font-semibold text-white hover:bg-accent-red-hover transition cursor-pointer">
                Save &amp; Index
            </button>
        </div>
    </div>
</div>

{{-- PDF.js for Client-Side Extraction --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // ── Global references & tokens ──────────────────────────────────────────
    const csrfToken          = @json(csrf_token());
    const uploadUrl          = @json(route('admin.knowledge.upload'));
    const approveUrlTemplate = @json(route('admin.knowledge.approve', ['stagedDocument' => '__ID__']));
    const stagedUrl          = @json(route('admin.knowledge.staged'));
    const storeUrl           = @json(route('admin.knowledge.chunks.store'));
    const updateUrlTemplate  = @json(route('admin.knowledge.chunks.update', ['knowledge' => '__ID__']));
    const destroyUrlTemplate = @json(route('admin.knowledge.chunks.destroy', ['knowledge' => '__ID__']));

    // Upload wizard elements
    const fileInput             = document.getElementById('kb-file-input');
    const dropZone              = document.getElementById('kb-drop-zone');
    const modal                 = document.getElementById('kb-upload-modal');
    const backdrop              = document.getElementById('kb-modal-backdrop');
    const modalClose            = document.getElementById('kb-modal-close');
    const modalCancel           = document.getElementById('kb-modal-cancel');
    const modalCancel2          = document.getElementById('kb-modal-cancel-2');
    const modalConfirm          = document.getElementById('kb-modal-confirm');
    const wizardNext1           = document.getElementById('wizard-next-1');
    const wizardBack2           = document.getElementById('wizard-back-2');
    const trainingRetryBtn      = document.getElementById('training-retry-btn');
    const modalTitle            = document.getElementById('modal-title');
    const modalStatus           = document.getElementById('modal-file-status');
    const modalFileName         = document.getElementById('modal-file-name');
    const modalFileSummary      = document.getElementById('modal-file-summary');
    const modalSizeBadge        = document.getElementById('modal-size-badge');
    const modalTypeError        = document.getElementById('modal-type-error');
    const modalPreviewChunks    = document.getElementById('modal-preview-chunks');
    const modalStepReview       = document.getElementById('modal-step-review');
    const modalStepVerify       = document.getElementById('modal-step-verify');
    const modalStepTraining     = document.getElementById('modal-step-training');
    const modalReviewActions    = document.getElementById('modal-review-actions');
    const uploadProgressBar     = document.getElementById('upload-progress-bar');
    const uploadProgressText    = document.getElementById('upload-progress-text');
    const uploadProgressMessage = document.getElementById('upload-progress-message');
    const phasePill1            = document.getElementById('phase-pill-1');
    const phasePill2            = document.getElementById('phase-pill-2');
    const phasePill3            = document.getElementById('phase-pill-3');
    const confirmEditBox        = document.getElementById('confirm-edit-box');
    const ingestionModeField    = document.getElementById('ingestion-mode');
    const trainingProgressPanel = document.getElementById('training-progress-panel');
    const trainingSuccessPanel  = document.getElementById('training-success-panel');
    const trainingErrorPanel    = document.getElementById('training-error-panel');
    const trainingErrorMessage  = document.getElementById('training-error-message');
    const successClose          = document.getElementById('kb-success-close');
    const queueCont             = document.getElementById('processing-queue-container');
    const kpiQueued             = document.getElementById('kpi-queued');
    const processingBanner      = document.getElementById('kb-processing-banner');
    const processingBannerText  = document.getElementById('kb-processing-banner-text');
    const processingStep1       = document.getElementById('processing-step-1');
    const processingStep2       = document.getElementById('processing-step-2');
    const processingStep3       = document.getElementById('processing-step-3');

    let currentFile       = null;
    let currentParsedText = '';
    const maxFileSize     = 25 * 1024 * 1024;

    // View toggle (Cards vs Table) with localStorage persistence across pagination
    const viewCardBtn  = document.getElementById('view-card-btn');
    const viewTableBtn = document.getElementById('view-table-btn');
    const cardGrid     = document.getElementById('chunks-card-grid');
    const tableView    = document.getElementById('chunks-table-view');
    const VIEW_MODE_KEY = 'project_red_kb_view_mode';

    function setKnowledgeViewMode(mode) {
        const isTable = mode === 'table';
        viewCardBtn?.classList.toggle('active', !isTable);
        viewCardBtn?.classList.toggle('bg-accent-red', !isTable);
        viewCardBtn?.classList.toggle('text-white', !isTable);
        viewCardBtn?.classList.toggle('text-copy-sub', isTable);
        viewCardBtn?.classList.toggle('hover:text-copy', isTable);

        viewTableBtn?.classList.toggle('active', isTable);
        viewTableBtn?.classList.toggle('bg-accent-red', isTable);
        viewTableBtn?.classList.toggle('text-white', isTable);
        viewTableBtn?.classList.toggle('text-copy-sub', !isTable);
        viewTableBtn?.classList.toggle('hover:text-copy', !isTable);

        cardGrid?.classList.toggle('hidden', isTable);
        tableView?.classList.toggle('hidden', !isTable);

        try {
            localStorage.setItem(VIEW_MODE_KEY, isTable ? 'table' : 'cards');
        } catch (e) {}
    }

    try {
        if (localStorage.getItem(VIEW_MODE_KEY) === 'table') {
            setKnowledgeViewMode('table');
        }
    } catch (e) {}

    viewCardBtn?.addEventListener('click', () => setKnowledgeViewMode('cards'));
    viewTableBtn?.addEventListener('click', () => setKnowledgeViewMode('table'));

    // Client-side Search & BU filtering
    const searchInput = document.getElementById('chunk-search-input');
    const buFilter    = document.getElementById('bu-filter-select');

    function filterKnowledge() {
        const query = (searchInput?.value || '').toLowerCase().trim();
        const bu    = (buFilter?.value || 'all').toLowerCase();

        // Cards filter
        document.querySelectorAll('.chunk-card').forEach(card => {
            const content = (card.dataset.content || '').toLowerCase();
            const cardBu  = (card.dataset.bu || '').toLowerCase();
            const matchesQuery = !query || content.includes(query);
            const matchesBu    = bu === 'all' || cardBu.includes(bu);
            card.style.display = matchesQuery && matchesBu ? '' : 'none';
        });

        // Table rows filter
        document.querySelectorAll('.chunk-table-row').forEach(row => {
            const content = (row.dataset.content || '').toLowerCase();
            const rowBu   = (row.dataset.bu || '').toLowerCase();
            const matchesQuery = !query || content.includes(query);
            const matchesBu    = bu === 'all' || rowBu.includes(bu);
            row.style.display = matchesQuery && matchesBu ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', filterKnowledge);
    buFilter?.addEventListener('change', filterKnowledge);

    // ── Upload Wizard Steps ────────────────────────────────────────────────
    function setModalStep(step) {
        modalStepReview?.classList.toggle('hidden', step !== 1);
        modalStepVerify?.classList.toggle('hidden', step !== 2);
        modalStepTraining?.classList.toggle('hidden', step !== 3);
        modalReviewActions?.classList.toggle('hidden', step !== 1);

        const pills = [phasePill1, phasePill2, phasePill3];
        pills.forEach((pill, idx) => {
            if (!pill) return;
            const active   = step === idx + 1;
            const complete = step > idx + 1;
            pill.className = active
                ? 'rounded-xl border border-accent-red bg-accent-red px-4 py-2 text-xs font-semibold text-white flex items-center gap-2'
                : complete
                    ? 'rounded-xl border px-4 py-2 text-xs font-semibold flex items-center gap-2'
                    : 'rounded-xl border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-muted flex items-center gap-2';
            pill.style.backgroundColor = complete ? 'var(--status-ok-bg)' : '';
            pill.style.borderColor     = complete ? 'var(--status-ok-border)' : '';
            pill.style.color           = complete ? 'var(--status-ok-text)' : '';
        });

        if (step === 2 && confirmEditBox) confirmEditBox.value = currentParsedText || '';
    }

    const openFilePicker = () => fileInput.click();
    dropZone?.addEventListener('click', openFilePicker);
    dropZone?.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-accent-red', 'bg-panel-alt'); });
    dropZone?.addEventListener('dragleave', () => dropZone.classList.remove('border-accent-red', 'bg-panel-alt'));
    dropZone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-accent-red', 'bg-panel-alt');
        if (e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
    });
    fileInput?.addEventListener('change', () => { if (fileInput.files.length) handleFile(fileInput.files[0]); });

    function handleFile(file) {
        currentFile = file;
        currentParsedText = '';
        const isCsv = file.type === 'text/csv' || file.name.toLowerCase().endsWith('.csv');
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
        const isAllowed = isCsv || isPdf;
        const isWithinLimit = file.size <= maxFileSize;

        if (modalTitle) modalTitle.textContent = file.name;
        if (modalFileName) modalFileName.textContent = file.name;
        if (modalFileSummary) modalFileSummary.textContent = `${formatBytes(file.size)} · ${isCsv ? 'CSV' : 'PDF'}`;
        if (uploadProgressText) uploadProgressText.textContent = '15%';
        if (uploadProgressBar) uploadProgressBar.style.width = '15%';

        if (!isAllowed || !isWithinLimit) {
            renderPreviewChunks(file, 'Unsupported file format or exceeds 25 MB limit.');
            openModal();
            return;
        }

        const reader = new FileReader();
        if (isCsv) {
            reader.onload = (e) => {
                currentParsedText = e.target.result || '';
                renderPreviewChunks(file, currentParsedText);
                if (uploadProgressText) uploadProgressText.textContent = '100%';
                if (uploadProgressBar) uploadProgressBar.style.width = '100%';
                openModal();
            };
            reader.readAsText(file);
        } else {
            reader.onload = async (e) => {
                try {
                    const pdfjsLib = window['pdfjs-dist/build/pdf'];
                    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                    const typedArray = new Uint8Array(e.target.result);
                    const pdf = await pdfjsLib.getDocument({ data: typedArray }).promise;
                    const pageTexts = [];
                    for (let i = 1; i <= pdf.numPages; i++) {
                        const page = await pdf.getPage(i);
                        const content = await page.getTextContent();
                        const text = content.items.map(item => item.str).join(' ');
                        if (text.trim()) pageTexts.push(text.trim());
                    }
                    currentParsedText = pageTexts.join('\n\n');
                    renderPreviewChunks(file, currentParsedText);
                    if (uploadProgressText) uploadProgressText.textContent = '100%';
                    if (uploadProgressBar) uploadProgressBar.style.width = '100%';
                } catch (err) {
                    renderPreviewChunks(file, 'PDF OCR preview unavailable.');
                }
                openModal();
            };
            reader.readAsArrayBuffer(file);
        }
    }

    function renderPreviewChunks(file, parsedText) {
        if (!modalPreviewChunks) return;
        const cleaned = String(parsedText || '').trim();
        const chunks = cleaned.split(/\n{2,}/).filter(Boolean).slice(0, 8);
        modalPreviewChunks.innerHTML = chunks.map((c, i) => `
            <div class="rounded-xl border border-edge bg-panel-alt p-3 text-xs">
                <span class="font-semibold text-accent-red text-[10px] uppercase tabular-nums">Chunk ${i + 1}</span>
                <p class="mt-1 text-copy-sub line-clamp-3">${escHtml(c)}</p>
            </div>
        `).join('');
    }

    function resetTrainingPanels() {
        trainingProgressPanel?.classList.remove('hidden');
        trainingSuccessPanel?.classList.add('hidden');
        trainingErrorPanel?.classList.add('hidden');
    }

    async function parseJsonResponse(res, fallbackMessage) {
        if (res.redirected && res.url.includes('/login')) {
            throw new Error('Your session has expired. Please sign in again.');
        }

        const statusLabel = res.statusText ? `HTTP ${res.status} ${res.statusText}` : `HTTP ${res.status}`;
        const statusFallbackMessage = () => {
            if (res.status === 413) {
                return `The uploaded file exceeds the server upload size limit (${statusLabel}).`;
            }
            if (res.status === 419) {
                return `Your session token expired. Please refresh the page and try again (${statusLabel}).`;
            }
            return `${fallbackMessage} (${statusLabel})`;
        };

        const contentType = (res.headers.get('content-type') || '').toLowerCase();
        const isJson = contentType.includes('application/json') || contentType.includes('+json');

        if (!isJson) {
            throw new Error(statusFallbackMessage());
        }

        let payload;
        try {
            payload = await res.json();
        } catch (err) {
            throw new Error(statusFallbackMessage(), { cause: err });
        }

        if (!res.ok || payload?.success === false) {
            const firstValidationError = payload?.errors && typeof payload.errors === 'object'
                ? Object.values(payload.errors).flat().find(Boolean)
                : null;
            const detail = firstValidationError || payload?.message;
            throw new Error(detail ? `${detail} (${statusLabel})` : statusFallbackMessage());
        }

        return payload;
    }

    function openModal() {
        resetTrainingPanels();
        if (modalConfirm) modalConfirm.disabled = false;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setModalStep(1);
    }
    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        fileInput.value = '';
    }

    modalClose?.addEventListener('click', closeModal);
    modalCancel?.addEventListener('click', closeModal);
    modalCancel2?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    successClose?.addEventListener('click', () => { closeModal(); window.location.reload(); });
    wizardNext1?.addEventListener('click', () => setModalStep(2));
    wizardBack2?.addEventListener('click', () => setModalStep(1));
    trainingRetryBtn?.addEventListener('click', () => {
        const editedText = confirmEditBox ? confirmEditBox.value : undefined;
        resetTrainingPanels();
        if (modalConfirm) modalConfirm.disabled = false;
        setModalStep(2);
        if (confirmEditBox && editedText !== undefined) {
            confirmEditBox.value = editedText;
        }
    });

    // Confirm & Train
    modalConfirm?.addEventListener('click', async () => {
        if (!currentFile) return;
        modalConfirm.disabled = true;
        resetTrainingPanels();
        setModalStep(3);

        try {
            const formData = new FormData();
            formData.append('file', currentFile);
            formData.append('edited_content', confirmEditBox ? confirmEditBox.value.trim() : '');
            formData.append('ingestion_mode', ingestionModeField ? ingestionModeField.value : 'append');

            const res = await fetch(uploadUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            });
            const payload = await parseJsonResponse(res, 'Upload failed.');

            const stagedId = payload.data.id;
            const approveUrl = approveUrlTemplate.replace('__ID__', encodeURIComponent(stagedId));
            const approveRes = await fetch(approveUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            });
            await parseJsonResponse(approveRes, 'Approval failed.');

            trainingProgressPanel.classList.add('hidden');
            trainingSuccessPanel.classList.remove('hidden');
            setTimeout(() => window.location.reload(), 1500);
        } catch (err) {
            trainingProgressPanel.classList.add('hidden');
            trainingErrorPanel.classList.remove('hidden');
            if (trainingErrorMessage) trainingErrorMessage.textContent = err.message || 'Pipeline failed.';
            modalConfirm.disabled = false;
        }
    });

    // ── Add Chunk Modal Logic ──────────────────────────────────────────────
    const addModal = document.getElementById('add-chunk-modal');
    const addBtn   = document.getElementById('add-chunk-btn');
    const addClose = document.getElementById('add-chunk-modal-close');
    const addCancel= document.getElementById('add-chunk-cancel');
    const addBackdrop = document.getElementById('add-chunk-backdrop');
    const addSubmit= document.getElementById('add-chunk-submit');
    const buSelect = document.getElementById('chunk-business-unit');
    const addContent = document.getElementById('chunk-content');
    const addError = document.getElementById('add-chunk-error');

    function openAddModal() {
        if (addContent) addContent.value = '';
        addError?.classList.add('hidden');
        addModal?.classList.remove('hidden');
        addModal?.classList.add('flex');
    }
    function closeAddModal() {
        addModal?.classList.add('hidden');
        addModal?.classList.remove('flex');
    }

    addBtn?.addEventListener('click', openAddModal);
    addClose?.addEventListener('click', closeAddModal);
    addCancel?.addEventListener('click', closeAddModal);
    addBackdrop?.addEventListener('click', closeAddModal);

    addSubmit?.addEventListener('click', async () => {
        const content = addContent?.value.trim();
        const buId = buSelect?.value;
        if (!content) {
            addError.textContent = 'Please enter chunk content.';
            addError.classList.remove('hidden');
            return;
        }
        addSubmit.disabled = true;
        try {
            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ content, business_unit_id: buId })
            });
            await parseJsonResponse(res, 'Failed to save.');
            window.location.reload();
        } catch (e) {
            addError.textContent = e.message;
            addError.classList.remove('hidden');
            addSubmit.disabled = false;
        }
    });

    // ── Edit & Delete Chunk Bindings ─────────────────────────────────────────
    const editModal = document.getElementById('edit-chunk-modal');
    const editClose = document.getElementById('edit-chunk-modal-close');
    const editCancel= document.getElementById('edit-chunk-cancel');
    const editBackdrop = document.getElementById('edit-chunk-backdrop');
    const editSubmit= document.getElementById('edit-chunk-submit');
    const editId    = document.getElementById('edit-chunk-id');
    const editContent = document.getElementById('edit-chunk-content');
    const editError = document.getElementById('edit-chunk-error');

    function openEdit(id, content) {
        if (editId) editId.value = id;
        if (editContent) editContent.value = content;
        editError?.classList.add('hidden');
        editModal?.classList.remove('hidden');
        editModal?.classList.add('flex');
    }
    function closeEdit() {
        editModal?.classList.add('hidden');
        editModal?.classList.remove('flex');
    }

    editClose?.addEventListener('click', closeEdit);
    editCancel?.addEventListener('click', closeEdit);
    editBackdrop?.addEventListener('click', closeEdit);

    document.querySelectorAll('.btn-edit-chunk').forEach(btn => {
        btn.addEventListener('click', () => openEdit(btn.dataset.id, btn.dataset.content));
    });

    editSubmit?.addEventListener('click', async () => {
        const id = editId.value;
        const content = editContent.value.trim();
        if (!content) return;
        editSubmit.disabled = true;
        try {
            const url = updateUrlTemplate.replace('__ID__', encodeURIComponent(id));
            const res = await fetch(url, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ content })
            });
            await parseJsonResponse(res, 'Update failed.');
            window.location.reload();
        } catch (e) {
            editError.textContent = e.message;
            editError.classList.remove('hidden');
            editSubmit.disabled = false;
        }
    });

    document.querySelectorAll('.btn-delete-chunk').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (!confirm('Are you sure you want to delete this knowledge chunk?')) return;
            const id = btn.dataset.id;
            const url = destroyUrlTemplate.replace('__ID__', encodeURIComponent(id));
            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' }
                });
                await parseJsonResponse(res, 'Could not delete chunk.');
                window.location.reload();
            } catch (e) {
                alert(e.message || 'Could not delete chunk.');
            }
        });
    });

    function formatBytes(b) {
        if (b < 1024) return b + ' B';
        if (b < 1048576) return (b / 1024).toFixed(1) + ' KB';
        return (b / 1048576).toFixed(2) + ' MB';
    }

    function escHtml(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
});
</script>
@endsection
