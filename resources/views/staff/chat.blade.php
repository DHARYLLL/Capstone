@extends('layouts.staff')

@section('page_title', 'Live Chat & Handoff')
@section('breadcrumbs', 'Operator / Live Chat')
@section('full_bleed', true)

@section('content')
    <div class="relative flex h-full min-h-0 w-full bg-canvas overflow-hidden">

        <!-- Left Column: Queue Pane -->
        <aside id="queue-pane" class="w-full lg:w-72 xl:w-[300px] shrink-0 flex flex-col border-r border-edge bg-shell min-h-0">
            <!-- Compact Queue Header -->
            <div class="px-4 py-3 border-b border-edge flex items-center justify-between gap-2 shrink-0">
                <div class="flex items-center gap-2 min-w-0">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-copy">Queue</h2>
                    <span id="queue-count" class="inline-flex items-center rounded-md border border-edge bg-panel-alt px-2 py-0.5 text-[11px] font-medium tabular-nums text-copy-sub">0 chats</span>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button"
                            id="sound-toggle-btn"
                            onclick="toggleSoundAlerts()"
                            aria-pressed="true"
                            title="Toggle audio alerts for waiting chats"
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg border border-edge bg-panel px-2.5 py-1 text-[11px] font-medium text-copy-sub hover:border-edge-strong hover:bg-panel-alt hover:text-copy transition-colors cursor-pointer">
                        <svg id="sound-icon-on" class="h-3.5 w-3.5 text-accent-red" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        <svg id="sound-icon-off" class="hidden h-3.5 w-3.5 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.143 17.082a24.248 24.248 0 0 0 3.844.148m-3.844-.148a23.856 23.856 0 0 1-5.455-1.31 8.964 8.964 0 0 0 2.3-5.542m3.155 6.852a3 3 0 0 0 5.667 1.97m1.965-2.277L21 21m-4.225-4.225a23.81 23.81 0 0 0 3.536-1.003A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6.53 6.596m10.245 10.179L6.53 6.596M3 3l3.53 3.53" />
                        </svg>
                        <span id="sound-label">Sound On</span>
                    </button>

                    <button type="button"
                            onclick="refreshQueue()"
                            title="Refresh queue"
                            aria-label="Refresh queue"
                            class="inline-flex h-7 w-7 min-h-[44px] min-w-[44px] md:min-h-0 md:min-w-0 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub hover:border-edge-strong hover:bg-panel-alt hover:text-copy transition-colors cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Status Summary Strip -->
            <div class="px-4 py-2 border-b border-edge flex items-center gap-2 text-[11px] font-medium shrink-0">
                <span id="header-waiting-badge"
                      class="inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 tabular-nums"
                      style="background-color: var(--status-warn-bg); color: var(--status-warn-text); border-color: var(--status-warn-border);">
                    <span class="h-1.5 w-1.5 rounded-full" style="background-color: var(--status-warn-text);"></span>
                    <span id="header-waiting-count">0 Waiting</span>
                </span>
                <span id="header-active-badge"
                      class="inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 tabular-nums"
                      style="background-color: var(--status-info-bg); color: var(--status-info-text); border-color: var(--status-info-border);">
                    <span class="h-1.5 w-1.5 rounded-full" style="background-color: var(--status-info-text);"></span>
                    <span id="header-active-count">0 Active</span>
                </span>
            </div>

            <!-- Queue Search -->
            <div class="px-3 py-2.5 border-b border-edge shrink-0">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="search"
                           id="queue-search"
                           oninput="filterQueue(this.value)"
                           placeholder="Search customer or message..."
                           aria-label="Search queue"
                           class="w-full rounded-lg border border-edge bg-panel-alt pl-8 pr-3 py-1.5 text-xs text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none transition-colors">
                </div>
            </div>

            <!-- Scrollable Queue List -->
            <div class="flex-1 overflow-y-auto p-2.5 space-y-1.5" id="queue-list">
                <!-- Populated dynamically via JS -->
            </div>
        </aside>

        <!-- Center Column: Conversation Pane -->
        <section id="chat-pane" class="hidden lg:flex flex-1 min-w-0 flex-col bg-canvas relative min-h-0">

            <!-- Chat Header -->
            <div class="px-4 sm:px-6 py-3 border-b border-edge bg-shell flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            id="mobile-back-btn"
                            onclick="showMobileQueue()"
                            class="lg:hidden inline-flex min-h-[44px] md:min-h-0 items-center gap-1 rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub hover:border-edge-strong hover:bg-panel-alt hover:text-copy transition-colors cursor-pointer shrink-0">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        <span>Back</span>
                    </button>

                    <div id="active-client-avatar" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub text-xs font-semibold">
                        <svg id="active-client-icon" class="h-4 w-4 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                        <span id="active-client-initials" class="hidden"></span>
                    </div>

                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 id="active-client-name" class="text-sm font-semibold text-copy truncate">No Active Conversation</h3>
                            <span id="session-badge" class="hidden rounded-md border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide shrink-0"></span>
                        </div>
                        <p id="active-client-status" class="text-xs text-copy-muted truncate mt-0.5">Select a conversation from the queue to monitor or reply</p>
                    </div>
                </div>

                <!-- Consolidated Header Controls -->
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            onclick="claimActiveChat()"
                            id="header-claim-btn"
                            disabled
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg bg-accent-red px-3 py-1.5 text-xs font-semibold text-white hover:bg-accent-red-hover transition-colors cursor-pointer disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span id="header-claim-label">Claim Chat</span>
                    </button>

                    <button type="button"
                            onclick="resolveActiveChat()"
                            id="header-resolve-btn"
                            disabled
                            style="background-color: var(--status-ok-bg); color: var(--status-ok-text); border-color: var(--status-ok-border);"
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition-opacity hover:opacity-90 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Resolve</span>
                    </button>

                    <button type="button"
                            id="toggle-dossier-btn"
                            onclick="toggleDossier()"
                            aria-expanded="false"
                            aria-controls="session-dossier-panel"
                            title="Toggle session details"
                            class="inline-flex min-h-[44px] min-w-[44px] md:min-h-0 md:min-w-0 items-center justify-center gap-1.5 rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub hover:border-edge-strong hover:bg-panel-alt hover:text-copy transition-colors cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h12A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6ZM15 3.75v16.5" />
                        </svg>
                        <span class="hidden sm:inline">Details</span>
                    </button>
                </div>
            </div>

            <!-- Timeline Wrapper -->
            <div class="relative flex-1 min-h-0 flex flex-col">
                <!-- Empty State Prompt (stays inside timeline wrapper so header remains accessible) -->
                <div id="chat-empty-state" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-canvas p-8 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-edge bg-panel text-copy-muted mb-3">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-copy">Select a Conversation</h3>
                    <p class="text-xs text-copy-muted mt-1 max-w-xs leading-relaxed">Pick an incoming customer inquiry from the queue to monitor AI handoff or respond live.</p>
                </div>

                <!-- Scrollable Message Timeline -->
                <div id="chat-timeline" class="flex-1 overflow-y-auto px-4 sm:px-6 py-5 space-y-4">
                    <!-- Dynamic messages injected via JS -->
                </div>

                <!-- Live Typing Indicator -->
                <div id="typing-indicator" class="hidden px-5 py-2 text-xs text-copy-sub bg-shell/80 flex items-center gap-2 border-t border-edge shrink-0">
                    <span class="inline-flex gap-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-copy-muted animate-bounce"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-copy-muted animate-bounce [animation-delay:0.2s]"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-copy-muted animate-bounce [animation-delay:0.4s]"></span>
                    </span>
                    <span class="font-medium">Client is typing a response...</span>
                </div>
            </div>

            <!-- Composer Footer -->
            <div class="relative border-t border-edge bg-shell px-4 sm:px-6 py-3 shrink-0" id="input-container">
                <!-- Quick Reply Popover Menu -->
                <div id="canned-menu" class="hidden absolute bottom-full left-4 sm:left-6 mb-2 w-72 rounded-xl border border-edge bg-panel p-1.5 shadow-lg z-20" role="menu" aria-label="Quick replies">
                    <div class="px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Quick Replies</div>
                    <button type="button"
                            role="menuitem"
                            onclick="insertCanned('Hello! I am reviewing your case now.')"
                            class="w-full text-left rounded-lg px-2.5 py-2 text-xs font-medium text-copy hover:bg-panel-alt transition-colors cursor-pointer">
                        Reviewing your case
                    </button>
                    <button type="button"
                            role="menuitem"
                            onclick="insertCanned('Could you upload or send a photo of the area?')"
                            class="w-full text-left rounded-lg px-2.5 py-2 text-xs font-medium text-copy hover:bg-panel-alt transition-colors cursor-pointer">
                        Request area photos
                    </button>
                    <button type="button"
                            role="menuitem"
                            onclick="insertCanned('We can schedule an on-site inspection for you.')"
                            class="w-full text-left rounded-lg px-2.5 py-2 text-xs font-medium text-copy hover:bg-panel-alt transition-colors cursor-pointer">
                        Schedule on-site inspection
                    </button>
                    <button type="button"
                            role="menuitem"
                            onclick="insertCanned('Our estimator will email your official quotation today.')"
                            class="w-full text-left rounded-lg px-2.5 py-2 text-xs font-medium text-copy hover:bg-panel-alt transition-colors cursor-pointer">
                        Send email quotation
                    </button>
                </div>

                <form id="operator-reply-form" class="flex items-center gap-2">
                    <button type="button"
                            id="canned-toggle-btn"
                            disabled
                            onclick="toggleCannedMenu()"
                            aria-expanded="false"
                            aria-controls="canned-menu"
                            title="Insert quick reply"
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg border border-edge bg-panel-alt px-3 py-2 text-xs font-medium text-copy-sub hover:border-edge-strong hover:text-copy transition-colors cursor-pointer disabled:cursor-not-allowed disabled:opacity-40 shrink-0">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                        </svg>
                        <span>Quick</span>
                    </button>

                    <input type="text"
                           id="reply-input"
                           disabled
                           placeholder="Claim this conversation to reply..."
                           aria-label="Reply message"
                           class="flex-1 rounded-lg border border-edge bg-panel-alt px-3.5 py-2 text-xs text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none transition-colors disabled:opacity-50">

                    <button type="submit"
                            id="send-btn"
                            disabled
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 bg-accent-red hover:bg-accent-red-hover text-white rounded-lg px-4 py-2 text-xs font-semibold transition-colors cursor-pointer disabled:cursor-not-allowed disabled:opacity-40 shrink-0">
                        <span>Send</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            </div>
        </section>

        <!-- Right Column: Collapsible Session Dossier -->
        <aside id="session-dossier-panel" class="hidden 2xl:flex w-72 shrink-0 flex-col border-l border-edge bg-shell min-h-0 absolute right-0 top-0 bottom-0 z-30 shadow-lg 2xl:static 2xl:shadow-none">
            <div class="px-4 py-3 border-b border-edge flex items-center justify-between gap-2 shrink-0">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-copy">Session Details</h2>
                <button type="button"
                        onclick="toggleDossier(false)"
                        aria-label="Close session details"
                        class="2xl:hidden inline-flex h-7 w-7 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub hover:border-edge-strong hover:bg-panel-alt hover:text-copy transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-4 flex-1 overflow-y-auto space-y-4" id="control-panel">
                <!-- Customer Profile -->
                <div class="rounded-xl border border-edge bg-panel p-3.5">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-copy-muted block mb-1">Customer Profile</span>
                    <div class="text-sm font-semibold text-copy truncate" id="dossier-name">Anonymous Client</div>
                    <div class="text-xs text-copy-sub mt-0.5 tabular-nums" id="dossier-session-id">Session #—</div>
                </div>

                <!-- Organization & Session Metadata -->
                <div class="rounded-xl border border-edge bg-panel p-3.5 space-y-2.5 text-xs">
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-copy-muted">Tenant</span>
                        <span class="font-medium text-copy text-right">DARIV Waterproofing</span>
                    </div>
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-copy-muted">Channel</span>
                        <span class="font-medium text-copy text-right">Web Chat Widget</span>
                    </div>
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-copy-muted">Assigned To</span>
                        <span class="font-medium text-accent-red text-right truncate" id="dossier-operator">Unassigned</span>
                    </div>
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-copy-muted">Intent</span>
                        <span class="rounded-md border border-edge bg-panel-alt px-2 py-0.5 text-[11px] font-medium text-copy-sub truncate" id="dossier-intent">Unclassified</span>
                    </div>
                </div>

                <!-- AI Escalation Summary -->
                <div class="rounded-xl border border-accent-red-border bg-accent-red-soft p-3.5">
                    <div class="flex items-center gap-1.5 text-accent-red text-xs font-semibold mb-1.5">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        <span>AI Escalation Reason</span>
                    </div>
                    <p class="text-xs text-copy-sub leading-relaxed" id="dossier-ai-summary">
                        Customer requested human operator support. AI answered prior questions using uploaded knowledge docs.
                    </p>
                </div>
            </div>
        </aside>

    </div>

    <!-- Script for Live Queue Polling & Handling -->
    <script>
        const chatRoutes = {
            sessions: @json(route('staff.chats.index')),
            messages: @json(route('staff.chats.messages', ['sessionId' => '__SESSION__'])),
            claim: @json(route('staff.chats.claim', ['sessionId' => '__SESSION__'])),
            resolve: @json(route('staff.chats.resolve', ['sessionId' => '__SESSION__'])),
            typing: @json(route('staff.chats.typing', ['sessionId' => '__SESSION__']))
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let activeId = null;
        let activeSession = null;
        let activeHistoryLoaded = false;
        let highestRenderedMessageId = 0;
        let allSessions = [];
        let searchQuery = '';
        let soundAlerts = true;
        let previousPendingCount = 0;

        function sessionUrl(template, id) {
            return template.replace('__SESSION__', id);
        }

        function messagesPollingUrl(id) {
            const params = new URLSearchParams({
                after_id: String(highestRenderedMessageId),
            });
            return `${sessionUrl(chatRoutes.messages, id)}?${params}`;
        }

        async function requestJson(url, options = {}) {
            const response = await fetch(url, {
                ...options,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    ...(options.headers || {})
                }
            });
            if (!response.ok) {
                const error = await response.json().catch(() => ({}));
                throw new Error(error.message || 'Request failed.');
            }
            return response.json();
        }

        function toggleSoundAlerts() {
            soundAlerts = !soundAlerts;
            document.getElementById('sound-icon-on').classList.toggle('hidden', !soundAlerts);
            document.getElementById('sound-icon-off').classList.toggle('hidden', soundAlerts);
            document.getElementById('sound-label').textContent = soundAlerts ? 'Sound On' : 'Sound Off';
            document.getElementById('sound-toggle-btn').setAttribute('aria-pressed', soundAlerts ? 'true' : 'false');
        }

        function playDing() {
            if (!soundAlerts) return;
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(800, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(400, ctx.currentTime + 0.15);
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.15);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.15);
            } catch (e) {}
        }

        function showMobileQueue() {
            const queuePane = document.getElementById('queue-pane');
            const chatPane = document.getElementById('chat-pane');
            queuePane.classList.remove('hidden');
            queuePane.classList.add('flex');
            chatPane.classList.add('hidden');
            chatPane.classList.remove('flex');
        }

        function showMobileChat() {
            const queuePane = document.getElementById('queue-pane');
            const chatPane = document.getElementById('chat-pane');
            queuePane.classList.add('hidden', 'lg:flex');
            queuePane.classList.remove('flex');
            chatPane.classList.remove('hidden');
            chatPane.classList.add('flex');
        }

        function toggleDossier(forceState) {
            const panel = document.getElementById('session-dossier-panel');
            const btn = document.getElementById('toggle-dossier-btn');
            const is2xl = window.matchMedia('(min-width: 1536px)').matches;

            let isOpen;
            if (is2xl) {
                const currentlyOpen = !panel.classList.contains('2xl:hidden');
                isOpen = typeof forceState === 'boolean' ? forceState : !currentlyOpen;
                panel.classList.toggle('2xl:hidden', !isOpen);
                panel.classList.toggle('2xl:flex', isOpen);
            } else {
                const currentlyOpen = !panel.classList.contains('hidden');
                isOpen = typeof forceState === 'boolean' ? forceState : !currentlyOpen;
                panel.classList.toggle('hidden', !isOpen);
                panel.classList.toggle('flex', isOpen);
            }

            if (btn) {
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        }

        function filterQueue(query) {
            searchQuery = (query || '').trim().toLowerCase();
            renderQueue(allSessions);
        }

        async function refreshQueue() {
            try {
                const payload = await requestJson(chatRoutes.sessions);
                allSessions = payload.data || [];

                if (payload.pending_count > previousPendingCount) {
                    playDing();
                }
                previousPendingCount = payload.pending_count;

                document.getElementById('header-waiting-count').textContent = `${payload.pending_count} Waiting`;
                document.getElementById('header-active-count').textContent = `${payload.active_count} Active`;
                document.getElementById('queue-count').textContent = `${allSessions.length} chats`;

                renderQueue(allSessions);

                if (activeId) {
                    activeSession = allSessions.find(s => s.id === activeId) || activeSession;
                    if (activeSession) {
                        updateHeader();
                        updateControls();
                        updateDossier();
                    }
                }
            } catch (err) {
                console.error(err);
            }
        }

        function renderQueue(sessions = []) {
            const list = document.getElementById('queue-list');
            list.innerHTML = '';

            const filtered = searchQuery
                ? sessions.filter(s => {
                    const name = (s.customer_name || '').toLowerCase();
                    const msg = (s.latest_message || '').toLowerCase();
                    return name.includes(searchQuery) || msg.includes(searchQuery);
                })
                : sessions;

            if (filtered.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'flex flex-col items-center justify-center text-center py-12 px-4 text-copy-muted';
                empty.innerHTML = `
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-edge bg-panel mb-2.5 text-copy-muted">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-copy">${sessions.length === 0 ? 'Queue is clear' : 'No matching conversations'}</p>
                    <p class="text-[11px] text-copy-muted mt-0.5">${sessions.length === 0 ? 'No escalated tickets waiting for response.' : 'Try adjusting your search filter.'}</p>
                `;
                list.appendChild(empty);
                return;
            }

            filtered.forEach(session => {
                const item = document.createElement('button');
                item.type = 'button';
                const waiting = session.status === 'waiting';
                const isSelected = session.id === activeId;
                const initials = (session.customer_name || 'CL').substring(0, 2).toUpperCase();

                item.className = `w-full p-3 rounded-xl border transition-colors duration-150 cursor-pointer text-left ${
                    isSelected
                        ? 'bg-panel-alt border-accent-red'
                        : 'bg-panel border-edge hover:border-edge-strong hover:bg-panel-alt'
                }`;
                item.onclick = () => selectChat(session.id);

                const row = document.createElement('div');
                row.className = 'flex items-start gap-2.5';

                const avatar = document.createElement('div');
                avatar.className = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border text-[11px] font-semibold';
                avatar.style.backgroundColor = waiting ? 'var(--status-warn-bg)' : 'var(--status-info-bg)';
                avatar.style.color = waiting ? 'var(--status-warn-text)' : 'var(--status-info-text)';
                avatar.style.borderColor = waiting ? 'var(--status-warn-border)' : 'var(--status-info-border)';
                avatar.textContent = initials;

                const body = document.createElement('div');
                body.className = 'min-w-0 flex-1';

                const topRow = document.createElement('div');
                topRow.className = 'flex justify-between items-center gap-1.5';

                const nameEl = document.createElement('span');
                nameEl.className = 'font-semibold text-copy text-xs truncate';
                nameEl.textContent = session.customer_name || 'Anonymous Client';

                const statusBadge = document.createElement('span');
                statusBadge.className = 'inline-flex shrink-0 rounded-md border px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide';
                statusBadge.style.backgroundColor = waiting ? 'var(--status-warn-bg)' : 'var(--status-info-bg)';
                statusBadge.style.color = waiting ? 'var(--status-warn-text)' : 'var(--status-info-text)';
                statusBadge.style.borderColor = waiting ? 'var(--status-warn-border)' : 'var(--status-info-border)';
                statusBadge.textContent = waiting ? 'WAITING' : 'ACTIVE';

                topRow.appendChild(nameEl);
                topRow.appendChild(statusBadge);

                const previewEl = document.createElement('p');
                previewEl.className = 'text-[11px] text-copy-muted truncate mt-0.5';
                previewEl.textContent = session.latest_message || 'No messages yet';

                body.appendChild(topRow);
                body.appendChild(previewEl);

                if (!waiting && session.assigned_user_name) {
                    const assignedEl = document.createElement('p');
                    assignedEl.className = 'text-[10px] font-medium truncate mt-1';
                    assignedEl.style.color = 'var(--status-info-text)';
                    assignedEl.textContent = `Assigned: ${session.assigned_user_name}`;
                    body.appendChild(assignedEl);
                }

                row.appendChild(avatar);
                row.appendChild(body);
                item.appendChild(row);
                list.appendChild(item);
            });
        }

        async function selectChat(id) {
            activeId = id;
            activeHistoryLoaded = false;
            highestRenderedMessageId = 0;
            document.getElementById('chat-empty-state').classList.add('hidden');
            showMobileChat();

            try {
                const [queue, messages] = await Promise.all([
                    requestJson(chatRoutes.sessions),
                    requestJson(sessionUrl(chatRoutes.messages, id))
                ]);
                allSessions = queue.data || [];
                activeSession = allSessions.find(s => s.id === id);
                renderQueue(allSessions);
                updateHeader();
                renderTimeline(messages.data);
                activeHistoryLoaded = true;
                updateControls();
                updateDossier();
            } catch (err) {
                console.error(err);
            }
        }

        function updateHeader() {
            if (!activeSession) return;
            document.getElementById('active-client-name').textContent = activeSession.customer_name;
            document.getElementById('active-client-status').textContent = activeSession.latest_message || 'Active conversation';

            const initials = (activeSession.customer_name || 'CL').substring(0, 2).toUpperCase();
            document.getElementById('active-client-icon').classList.add('hidden');
            const initialsEl = document.getElementById('active-client-initials');
            initialsEl.textContent = initials;
            initialsEl.classList.remove('hidden');

            const badge = document.getElementById('session-badge');
            badge.classList.remove('hidden');
            const isWaiting = activeSession.status === 'waiting';
            badge.style.backgroundColor = isWaiting ? 'var(--status-warn-bg)' : 'var(--status-info-bg)';
            badge.style.color = isWaiting ? 'var(--status-warn-text)' : 'var(--status-info-text)';
            badge.style.borderColor = isWaiting ? 'var(--status-warn-border)' : 'var(--status-info-border)';
            badge.textContent = isWaiting ? 'WAITING HANDOFF' : 'OPERATOR ACTIVE';
        }

        function updateDossier() {
            if (!activeSession) return;
            document.getElementById('dossier-name').textContent = activeSession.customer_name;
            document.getElementById('dossier-session-id').textContent = `Session #${activeSession.id}`;
            document.getElementById('dossier-operator').textContent = activeSession.assigned_user_name || 'Unassigned (Waiting)';
        }

        function updateControls() {
            const claimed = activeSession?.assigned_user_id !== null && activeSession?.assigned_user_id !== undefined;
            document.getElementById('header-claim-label').textContent = claimed ? 'Assigned' : 'Claim Chat';
            document.getElementById('reply-input').disabled = !claimed;
            document.getElementById('send-btn').disabled = !claimed;
            document.getElementById('header-claim-btn').disabled = !activeSession || claimed;
            document.getElementById('header-resolve-btn').disabled = !claimed;

            const cannedBtn = document.getElementById('canned-toggle-btn');
            if (cannedBtn) {
                cannedBtn.disabled = !claimed;
                if (!claimed) {
                    closeCannedMenu();
                }
            }

            document.getElementById('reply-input').placeholder = claimed
                ? 'Type a live message (Enter to send)...'
                : 'Claim this conversation to reply...';
        }

        function renderTimeline(messages = [], appendOnly = false) {
            const timeline = document.getElementById('chat-timeline');
            if (!appendOnly) {
                timeline.innerHTML = '';
                highestRenderedMessageId = 0;
            }
            const latestIntent = [...messages].reverse().find(m => m.intent)?.intent;
            const dossierIntent = document.getElementById('dossier-intent');
            if (dossierIntent && (latestIntent || !appendOnly)) {
                dossierIntent.textContent = latestIntent || 'Unclassified';
            }

            messages.forEach(message => {
                const messageId = Number(message.id);
                if (appendOnly && Number.isFinite(messageId) && messageId <= highestRenderedMessageId) {
                    return;
                }

                const time = message.created_at ? new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';
                const sender = message.sender_type;
                const element = document.createElement('div');

                if (sender === 'system') {
                    element.className = 'flex justify-center my-2';
                    const pill = document.createElement('span');
                    pill.className = 'rounded-full border border-edge bg-panel px-3 py-1 text-[10px] font-medium uppercase tracking-wider text-copy-sub';
                    pill.textContent = message.message_text || '';
                    element.appendChild(pill);
                } else if (sender === 'bot' || sender === 'ai') {
                    element.className = 'flex justify-start items-end gap-2.5 max-w-[75%] sm:max-w-[70%]';
                    element.innerHTML = `
                        <div class="h-7 w-7 rounded-lg border border-accent-red-border bg-accent-red-soft text-accent-red flex items-center justify-center shrink-0">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                            </svg>
                        </div>
                        <div class="bg-panel border border-edge px-3.5 py-2.5 rounded-2xl rounded-bl-sm text-xs text-copy leading-relaxed">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-accent-red mb-1">RED AI</p>
                            <div class="message-text"></div>
                            <span class="block text-[10px] text-copy-muted mt-1.5 text-right tabular-nums">${time}</span>
                        </div>
                    `;
                    element.querySelector('.message-text').textContent = message.message_text;
                } else if (sender === 'operator' || sender === 'staff' || sender === 'agent') {
                    element.className = 'flex justify-end gap-2.5 max-w-[75%] sm:max-w-[70%] ml-auto';
                    element.innerHTML = `
                        <div class="bg-accent-red text-white px-3.5 py-2.5 rounded-2xl rounded-br-sm text-xs leading-relaxed">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-white/85 mb-1">Operator (You)</p>
                            <div class="message-text"></div>
                            <span class="block text-[10px] text-white/75 mt-1.5 text-right tabular-nums">${time}</span>
                        </div>
                    `;
                    element.querySelector('.message-text').textContent = message.message_text;
                } else {
                    element.className = 'flex justify-start items-end gap-2.5 max-w-[75%] sm:max-w-[70%]';
                    element.innerHTML = `
                        <div class="h-7 w-7 rounded-lg border border-edge bg-panel-alt text-copy flex items-center justify-center text-[11px] font-semibold shrink-0">CL</div>
                        <div class="bg-panel-alt border border-edge px-3.5 py-2.5 rounded-2xl rounded-tl-sm text-xs text-copy leading-relaxed">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-copy-sub">Customer</p>
                                <span class="intent-badge hidden rounded-md border border-accent-red-border bg-accent-red-soft px-1.5 py-0.5 text-[9px] font-semibold text-accent-red"></span>
                            </div>
                            <div class="message-text"></div>
                            <span class="block text-[10px] text-copy-muted mt-1.5 tabular-nums">${time}</span>
                        </div>
                    `;
                    element.querySelector('.message-text').textContent = message.message_text;
                    if (message.intent) {
                        const badge = element.querySelector('.intent-badge');
                        badge.textContent = message.intent;
                        badge.classList.remove('hidden');
                    }
                }
                timeline.appendChild(element);
                if (Number.isFinite(messageId)) {
                    highestRenderedMessageId = Math.max(highestRenderedMessageId, messageId);
                }
            });
            timeline.scrollTop = timeline.scrollHeight;
        }

        function resetChat() {
            activeId = null;
            activeSession = null;
            activeHistoryLoaded = false;
            highestRenderedMessageId = 0;
            document.getElementById('chat-empty-state').classList.remove('hidden');
            document.getElementById('active-client-name').textContent = 'No Active Conversation';
            document.getElementById('active-client-status').textContent = 'Select a conversation from the queue to monitor or reply';
            document.getElementById('active-client-icon').classList.remove('hidden');
            const initialsEl = document.getElementById('active-client-initials');
            initialsEl.textContent = '';
            initialsEl.classList.add('hidden');
            document.getElementById('session-badge').classList.add('hidden');
            document.getElementById('chat-timeline').innerHTML = '';
            document.getElementById('dossier-name').textContent = 'Anonymous Client';
            document.getElementById('dossier-session-id').textContent = 'Session #—';
            document.getElementById('dossier-operator').textContent = 'Unassigned';
            const dossierIntent = document.getElementById('dossier-intent');
            if (dossierIntent) dossierIntent.textContent = 'Unclassified';
            updateControls();
            showMobileQueue();
        }

        async function claimActiveChat() {
            if (!activeId) return;
            try {
                await requestJson(sessionUrl(chatRoutes.claim, activeId), { method: 'POST' });
                await selectChat(activeId);
            } catch (err) {
                alert(err.message);
            }
        }

        async function resolveActiveChat() {
            if (!activeId) return;
            const id = activeId;
            try {
                await requestJson(sessionUrl(chatRoutes.resolve, id), { method: 'POST' });
                resetChat();
                await refreshQueue();
            } catch (err) {
                alert(err.message);
            }
        }

        function closeCannedMenu() {
            const menu = document.getElementById('canned-menu');
            const btn = document.getElementById('canned-toggle-btn');
            if (menu) menu.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }

        function toggleCannedMenu() {
            const menu = document.getElementById('canned-menu');
            const btn = document.getElementById('canned-toggle-btn');
            if (!menu || !btn || btn.disabled) return;
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        }

        function insertCanned(text) {
            const input = document.getElementById('reply-input');
            input.value = text;
            closeCannedMenu();
            input.focus();
        }

        document.addEventListener('click', function (e) {
            const menu = document.getElementById('canned-menu');
            const btn = document.getElementById('canned-toggle-btn');
            if (!menu || menu.classList.contains('hidden')) return;
            if (!menu.contains(e.target) && (!btn || !btn.contains(e.target))) {
                closeCannedMenu();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeCannedMenu();
            }
        });

        document.getElementById('operator-reply-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const input = document.getElementById('reply-input');
            const message = input.value.trim();
            if (!message || !activeId) return;

            input.value = '';
            closeCannedMenu();
            try {
                await requestJson(sessionUrl(chatRoutes.messages, activeId), {
                    method: 'POST',
                    body: JSON.stringify({ message })
                });
                const response = await requestJson(messagesPollingUrl(activeId));
                renderTimeline(response.data, true);
            } catch (err) {
                alert(err.message);
            }
        });

        // Initialize and poll every 3 seconds
        refreshQueue();
        setInterval(async () => {
            await refreshQueue();
            if (activeId && activeHistoryLoaded) {
                try {
                    const response = await requestJson(messagesPollingUrl(activeId));
                    renderTimeline(response.data, true);
                } catch (err) {
                    console.error(err);
                }
            }
        }, 3000);
    </script>
@endsection
