@extends('layouts.admin')

@section('page_title', 'Live Chat Console')
@section('breadcrumbs', 'Admin / Live Chat')
@section('full_bleed', true)

@section('content')
    <div class="relative flex h-full min-h-0 w-full bg-canvas overflow-hidden">

        <!-- 1. Left Queue Pane -->
        <aside id="queue-pane" class="w-full lg:w-72 xl:w-[300px] shrink-0 flex flex-col border-r border-edge bg-shell min-h-0">
            <!-- Compact Queue Header -->
            <div class="px-4 py-3 border-b border-edge flex items-center justify-between gap-2 shrink-0">
                <div class="flex items-center gap-2 min-w-0">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-copy">Queue</h2>
                    <span id="queue-count" class="inline-flex items-center justify-center rounded-md border border-accent-red-border bg-accent-red-soft px-1.5 py-0.5 text-[11px] font-semibold text-accent-red tabular-nums">
                        {{ $sessions->count() }}
                    </span>
                </div>
                <button type="button" onclick="refreshQueue()" aria-label="Refresh Queue" title="Refresh Queue"
                        class="inline-flex h-11 w-11 md:h-8 md:w-8 items-center justify-center rounded-lg border border-transparent text-copy-muted hover:border-edge hover:bg-panel-alt hover:text-copy transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </button>
            </div>

            <!-- Compact Status Summary Strip -->
            <div class="px-4 py-2 border-b border-edge flex items-center gap-2 text-[11px] font-medium shrink-0">
                <span id="header-waiting-badge"
                      class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 tabular-nums"
                      style="background-color: var(--status-warn-bg); color: var(--status-warn-text); border-color: var(--status-warn-border);">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    <span>{{ $waitingCount }} Waiting</span>
                </span>
                <span id="header-active-badge"
                      class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 tabular-nums"
                      style="background-color: var(--status-info-bg); color: var(--status-info-text); border-color: var(--status-info-border);">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    <span>{{ $activeCount }} Active</span>
                </span>
            </div>

            <!-- Queue Filter / Search -->
            <div class="px-3 py-2.5 border-b border-edge shrink-0">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="text" id="queue-search" oninput="filterQueue(this.value)" placeholder="Filter conversations..." aria-label="Filter conversations"
                           class="w-full rounded-lg border border-edge bg-panel-alt pl-8 pr-3 py-1.5 text-xs text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none transition">
                </div>
            </div>

            <!-- Scrollable Queue List -->
            <div id="queue-list" class="flex-1 overflow-y-auto p-2.5 space-y-1.5">
                <!-- Populated by renderQueue() -->
            </div>
        </aside>

        <!-- 2. Center Conversation Pane -->
        <section id="chat-pane" class="hidden lg:flex flex-1 min-w-0 flex-col bg-canvas relative min-h-0">
            <!-- Chat Header -->
            <header id="chat-header" class="px-4 sm:px-6 py-3 border-b border-edge bg-shell flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="mobile-back-btn" onclick="handleMobileBack()" aria-label="Back to Queue"
                            class="lg:hidden inline-flex h-8 w-8 min-h-[44px] min-w-[44px] md:min-h-0 md:min-w-0 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub hover:bg-panel-alt hover:text-copy transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </button>

                    <div id="active-client-avatar" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub text-xs font-semibold">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <div class="flex items-center gap-2 min-w-0">
                            <h3 id="active-client-name" class="text-sm font-semibold text-copy truncate">No Chat Selected</h3>
                            <span id="session-badge" class="hidden shrink-0 rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide"></span>
                        </div>
                        <p id="active-client-status" class="text-xs text-copy-muted truncate mt-0.5">Select an active conversation from the queue to begin</p>
                    </div>
                </div>

                <!-- Consolidated Header Controls -->
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="claimActiveChat()" id="header-claim-btn" disabled
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg bg-accent-red px-3 py-1.5 text-xs font-semibold text-white hover:bg-accent-red-hover disabled:opacity-40 transition cursor-pointer disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span id="header-claim-label">Claim Session</span>
                    </button>

                    <button type="button" onclick="resolveActiveChat()" id="header-resolve-btn" disabled
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold disabled:opacity-40 transition cursor-pointer disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40"
                            style="background-color: var(--status-ok-bg); color: var(--status-ok-text); border-color: var(--status-ok-border);">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Resolve</span>
                    </button>

                    <button type="button" id="toggle-dossier-btn" onclick="toggleDossier()" aria-expanded="false" aria-controls="session-dossier-panel"
                            class="2xl:hidden inline-flex min-h-[44px] min-w-[44px] md:min-h-0 md:min-w-0 items-center justify-center gap-1.5 rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub hover:bg-panel-alt hover:text-copy transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        <span class="hidden sm:inline">Details</span>
                    </button>
                </div>
            </header>

            <!-- Timeline Wrapper -->
            <div class="relative flex-1 min-h-0 flex flex-col">
                <!-- Empty State Placeholder (scoped strictly inside timeline wrapper) -->
                <div id="chat-empty-state" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-canvas p-8 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-edge bg-panel text-accent-red mb-3">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-copy">Select a Conversation</h3>
                    <p class="text-xs text-copy-muted mt-1 max-w-xs leading-relaxed">Pick a waiting client inquiry from the queue to review context or take over live.</p>
                </div>

                <!-- Chat Timeline Stream -->
                <div id="chat-timeline" class="flex-1 overflow-y-auto px-4 sm:px-6 py-5 space-y-4">
                    <!-- Messages injected dynamically -->
                </div>
            </div>

            <!-- Composer Footer -->
            <footer class="relative border-t border-edge bg-shell px-4 sm:px-6 py-3 shrink-0">
                <!-- Canned Replies Popover -->
                <div id="canned-menu" class="hidden absolute bottom-full left-4 sm:left-6 mb-2 w-72 rounded-xl border border-edge bg-panel p-1.5 shadow-lg z-20" role="menu" aria-label="Quick responses">
                    <button type="button" onclick="selectCanned('Hello! I am reviewing your case now.')" role="menuitem"
                            class="w-full text-left rounded-lg px-3 py-2 text-xs text-copy hover:bg-panel-alt transition cursor-pointer">
                        <span class="block font-medium">Reviewing case</span>
                        <span class="block text-[11px] text-copy-muted truncate">Hello! I am reviewing your case now.</span>
                    </button>
                    <button type="button" onclick="selectCanned('Could you upload or send a photo of the area?')" role="menuitem"
                            class="w-full text-left rounded-lg px-3 py-2 text-xs text-copy hover:bg-panel-alt transition cursor-pointer">
                        <span class="block font-medium">Request photos</span>
                        <span class="block text-[11px] text-copy-muted truncate">Could you upload or send a photo of the area?</span>
                    </button>
                    <button type="button" onclick="selectCanned('We can schedule an on-site inspection for you.')" role="menuitem"
                            class="w-full text-left rounded-lg px-3 py-2 text-xs text-copy hover:bg-panel-alt transition cursor-pointer">
                        <span class="block font-medium">Schedule inspection</span>
                        <span class="block text-[11px] text-copy-muted truncate">We can schedule an on-site inspection for you.</span>
                    </button>
                    <button type="button" onclick="selectCanned('Our estimator will email your official quotation today.')" role="menuitem"
                            class="w-full text-left rounded-lg px-3 py-2 text-xs text-copy hover:bg-panel-alt transition cursor-pointer">
                        <span class="block font-medium">Send email quote</span>
                        <span class="block text-[11px] text-copy-muted truncate">Our estimator will email your official quotation today.</span>
                    </button>
                </div>

                <form id="operator-reply-form" class="flex items-center gap-2">
                    <button type="button" id="canned-toggle-btn" onclick="toggleCannedMenu()" disabled aria-expanded="false" aria-controls="canned-menu"
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg border border-edge bg-panel-alt px-3 py-2 text-xs font-medium text-copy-sub hover:bg-panel-hover hover:text-copy disabled:opacity-40 transition cursor-pointer disabled:cursor-not-allowed shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                        </svg>
                        <span>Quick</span>
                    </button>

                    <input type="text" id="reply-input" disabled placeholder="Claim this conversation to reply..." aria-label="Reply message"
                           class="flex-1 min-w-0 rounded-lg border border-edge bg-panel-alt px-3.5 py-2 text-xs text-copy placeholder:text-copy-muted focus:border-accent-red focus:outline-none transition disabled:opacity-50">

                    <button type="submit" id="send-btn" disabled
                            class="inline-flex min-h-[44px] md:min-h-0 items-center gap-1.5 rounded-lg bg-accent-red px-4 py-2 text-xs font-semibold text-white hover:bg-accent-red-hover disabled:opacity-40 transition cursor-pointer disabled:cursor-not-allowed shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40">
                        <span>Send</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            </footer>
        </section>

        <!-- 3. Right Collapsible Session Dossier -->
        <aside id="session-dossier-panel" class="hidden 2xl:flex w-72 shrink-0 flex-col border-l border-edge bg-shell min-h-0 absolute right-0 top-0 bottom-0 z-30 shadow-lg 2xl:static 2xl:shadow-none">
            <div class="px-4 py-3 border-b border-edge flex items-center justify-between gap-2 shrink-0">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-copy">Session Details</h2>
                <button type="button" onclick="toggleDossier(false)" aria-label="Close Session Details"
                        class="2xl:hidden inline-flex h-7 w-7 items-center justify-center rounded-lg border border-transparent text-copy-muted hover:border-edge hover:bg-panel-alt hover:text-copy transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-4 flex-1 overflow-y-auto space-y-4">
                <!-- Customer Profile -->
                <div class="rounded-xl border border-edge bg-panel p-3.5">
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-copy-muted mb-1">Customer</span>
                    <div id="dossier-name" class="text-sm font-semibold text-copy truncate">Anonymous Client</div>
                    <div id="dossier-session-id" class="text-xs text-copy-sub mt-0.5 tabular-nums">Session #—</div>
                </div>

                <!-- Session Metadata -->
                <div class="rounded-xl border border-edge bg-panel p-3.5 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-copy-muted">Tenant</span>
                        <span class="font-medium text-copy text-right">DARIV Waterproofing</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-copy-muted">Channel</span>
                        <span class="font-medium text-copy text-right">Web Chat Widget</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-copy-muted">Assigned To</span>
                        <span id="dossier-operator" class="font-medium text-accent-red text-right truncate">Unassigned</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-copy-muted">Intent</span>
                        <span id="dossier-intent" class="rounded-full border border-edge bg-panel-alt px-2 py-0.5 text-[10px] font-medium text-copy-sub">Unclassified</span>
                    </div>
                </div>

                <!-- AI Assistant Routing Summary -->
                <div class="rounded-xl border border-accent-red-border bg-accent-red-soft p-3.5">
                    <div class="flex items-center gap-1.5 text-accent-red text-xs font-semibold mb-1.5">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        <span>AI Assistant Routing</span>
                    </div>
                    <p id="dossier-ai-summary" class="text-xs text-copy-sub leading-relaxed">
                        Customer requested human operator support. AI answered prior questions using uploaded knowledge docs.
                    </p>
                </div>
            </div>
        </aside>

    </div>

    <!-- Script: Realtime Queue & Chat Logic -->
    <script>
        const chatRoutes = {
            sessions: @json(route('admin.chat.sessions')),
            messages: @json(route('admin.chat.messages', ['sessionId' => '__SESSION__'])),
            claim: @json(route('admin.chat.claim', ['sessionId' => '__SESSION__'])),
            reply: @json(route('admin.chat.reply', ['sessionId' => '__SESSION__'])),
            resolve: @json(route('admin.chat.resolve', ['sessionId' => '__SESSION__']))
        };
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta?.getAttribute('content') || '{{ csrf_token() }}';
        let activeId = null;
        let activeSession = null;
        let activeHistoryLoaded = false;
        let highestRenderedMessageId = 0;
        let allSessions = [];

        const emptyAvatarSvg = `
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
            </svg>
        `;

        function sessionUrl(template, id) {
            return template.replace('__SESSION__', id);
        }

        function messagesPollingUrl(id) {
            const params = new URLSearchParams({
                after_id: String(highestRenderedMessageId),
            });
            return `${sessionUrl(chatRoutes.messages, id)}?${params}`;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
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
                const responseText = await response.text();
                let payload = {};

                try {
                    payload = responseText ? JSON.parse(responseText) : {};
                } catch {
                    payload = { raw_response: responseText };
                }

                console.error('Chat request failed', {
                    url,
                    status: response.status,
                    statusText: response.statusText,
                    response: payload
                });

                throw new Error(payload.message || `Chat request failed (${response.status}).`);
            }
            return response.json();
        }

        function toggleDossier(forceState) {
            const panel = document.getElementById('session-dossier-panel');
            const toggleBtn = document.getElementById('toggle-dossier-btn');
            if (!panel) return;

            const isHidden = panel.classList.contains('hidden');
            const shouldOpen = typeof forceState === 'boolean' ? forceState : isHidden;

            panel.classList.toggle('hidden', !shouldOpen);
            panel.classList.toggle('flex', shouldOpen);
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            }
        }

        function toggleCannedMenu(forceState) {
            const menu = document.getElementById('canned-menu');
            const btn = document.getElementById('canned-toggle-btn');
            if (!menu || !btn || btn.disabled) return;

            const shouldOpen = typeof forceState === 'boolean' ? forceState : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !shouldOpen);
            btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        }

        function selectCanned(text) {
            insertCanned(text);
            toggleCannedMenu(false);
        }

        function handleMobileBack() {
            resetChat();
        }

        function showMobileChatPane() {
            const queuePane = document.getElementById('queue-pane');
            const chatPane = document.getElementById('chat-pane');
            if (window.innerWidth < 1024) {
                queuePane?.classList.add('hidden');
                chatPane?.classList.remove('hidden');
                chatPane?.classList.add('flex');
            }
        }

        function showMobileQueuePane() {
            const queuePane = document.getElementById('queue-pane');
            const chatPane = document.getElementById('chat-pane');
            queuePane?.classList.remove('hidden');
            chatPane?.classList.add('hidden');
            chatPane?.classList.remove('flex');
        }

        function renderQueue(sessions = []) {
            const list = document.getElementById('queue-list');
            if (!list) return;
            list.innerHTML = '';

            if (sessions.length === 0) {
                list.innerHTML = `
                    <div class="text-center py-10 px-4 text-copy-muted">
                        <svg class="mx-auto h-8 w-8 text-copy-faint mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 0 1 1.037-.443 48.282 48.282 0 0 0 5.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                        <p class="text-xs font-semibold text-copy">Queue is Clear</p>
                        <p class="text-[11px] text-copy-muted mt-0.5">No active handoffs waiting.</p>
                    </div>
                `;
                return;
            }

            sessions.forEach(session => {
                const item = document.createElement('button');
                item.type = 'button';
                const sessionId = session.id;
                const waiting = ['waiting', 'pending', 'queued'].includes(session.raw_status);
                const isSelected = String(sessionId) === String(activeId);
                const customerName = session.customer_name || 'Anonymous Client';
                const initials = customerName.substring(0, 2).toUpperCase();

                if (sessionId === undefined || sessionId === null || sessionId === '') {
                    console.error('Skipping queue item without a database session ID.', { session });
                    return;
                }

                item.dataset.sessionId = String(sessionId);
                item.setAttribute('data-session-id', String(sessionId));
                item.className = `w-full p-3 rounded-xl border transition duration-150 cursor-pointer text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-red/40 ${
                    isSelected
                        ? 'bg-panel-alt border-accent-red ring-1 ring-accent-red'
                        : 'bg-panel border-edge hover:border-edge-strong hover:bg-panel-alt'
                }`;
                item.addEventListener('click', (event) => {
                    const selectedSessionId = event.currentTarget.dataset.sessionId;
                    if (!selectedSessionId) {
                        console.error('Cannot select queue item without a database session ID.', { session });
                        return;
                    }
                    selectChat(selectedSessionId);
                });

                const avatarStyle = waiting
                    ? 'background-color: var(--status-warn-bg); color: var(--status-warn-text); border-color: var(--status-warn-border);'
                    : 'background-color: var(--status-info-bg); color: var(--status-info-text); border-color: var(--status-info-border);';
                const statusBadgeStyle = avatarStyle;

                item.innerHTML = `
                    <div class="flex items-start gap-2.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border text-xs font-semibold" style="${avatarStyle}">
                            ${escapeHtml(initials)}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex justify-between items-center gap-1.5">
                                <span class="font-semibold text-copy text-xs truncate">${escapeHtml(customerName)}</span>
                                <span class="inline-flex shrink-0 rounded-full border px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide" style="${statusBadgeStyle}">
                                    ${waiting ? 'Waiting' : 'Active'}
                                </span>
                            </div>
                            <p class="text-[11px] text-copy-muted truncate mt-0.5">${escapeHtml(session.latest_message || 'No messages yet')}</p>
                            ${!waiting && session.assigned_user_name ? `<p class="text-[10px] font-medium truncate mt-1" style="color: var(--status-info-text);">Assigned: ${escapeHtml(session.assigned_user_name)}</p>` : ''}
                        </div>
                    </div>
                `;
                list.appendChild(item);
            });
        }

        function filterQueue(query) {
            if (!query.trim()) {
                renderQueue(allSessions);
                return;
            }
            const q = query.toLowerCase();
            const filtered = allSessions.filter(s =>
                (s.customer_name || '').toLowerCase().includes(q) ||
                (s.latest_message || '').toLowerCase().includes(q)
            );
            renderQueue(filtered);
        }

        async function refreshQueue() {
            try {
                const payload = await requestJson(chatRoutes.sessions);
                allSessions = payload.data || [];

                const searchInput = document.getElementById('queue-search');
                if (searchInput && searchInput.value.trim()) {
                    filterQueue(searchInput.value);
                } else {
                    renderQueue(allSessions);
                }

                const queueCountEl = document.getElementById('queue-count');
                if (queueCountEl) {
                    queueCountEl.textContent = String(allSessions.length);
                }

                const waitingBadge = document.getElementById('header-waiting-badge');
                if (waitingBadge) {
                    waitingBadge.innerHTML = `<span class="h-1.5 w-1.5 rounded-full bg-current"></span><span>${Number(payload.waiting_count || 0)} Waiting</span>`;
                }

                const activeBadge = document.getElementById('header-active-badge');
                if (activeBadge) {
                    activeBadge.innerHTML = `<span class="h-1.5 w-1.5 rounded-full bg-current"></span><span>${Number(payload.active_count || 0)} Active</span>`;
                }

                if (activeId && !allSessions.some(session => String(session.id) === String(activeId))) {
                    resetChat();
                }
                if (activeId) {
                    activeSession = allSessions.find(session => String(session.id) === String(activeId)) || activeSession;
                    if (activeSession) {
                        updateHeader();
                        updateControls();
                        updateDossier();
                    }
                }
            } catch (error) {
                console.error(error);
            }
        }

        async function selectChat(id) {
            const sessionId = String(id ?? '').trim();

            if (!/^\d+$/.test(sessionId) || Number(sessionId) < 1) {
                console.error('Cannot select chat: invalid database session ID.', { id });
                return;
            }

            activeId = sessionId;
            activeSession = null;
            activeHistoryLoaded = false;
            highestRenderedMessageId = 0;
            showMobileChatPane();
            document.getElementById('chat-empty-state')?.classList.add('hidden');

            try {
                const [queue, messages] = await Promise.all([
                    requestJson(chatRoutes.sessions),
                    requestJson(sessionUrl(chatRoutes.messages, sessionId))
                ]);
                allSessions = queue.data || [];
                activeSession = allSessions.find(session => String(session.id) === sessionId);
                renderQueue(allSessions);
                updateHeader();
                renderTimeline(messages.data);
                activeHistoryLoaded = true;
                updateControls();
                updateDossier();
            } catch (error) {
                console.error(error);
            }
        }

        function updateHeader() {
            if (!activeSession) return;
            const customerName = activeSession.customer_name || 'Anonymous Client';
            document.getElementById('active-client-name').textContent = customerName;
            document.getElementById('active-client-status').textContent = activeSession.latest_message || 'Active conversation';

            const initials = customerName.substring(0, 2).toUpperCase();
            const avatar = document.getElementById('active-client-avatar');
            if (avatar) {
                avatar.textContent = initials;
            }

            const badge = document.getElementById('session-badge');
            if (badge) {
                badge.classList.remove('hidden');
                const isWaiting = activeSession.status === 'waiting' || ['waiting', 'pending', 'queued'].includes(activeSession.raw_status);
                if (isWaiting) {
                    badge.style.backgroundColor = 'var(--status-warn-bg)';
                    badge.style.color = 'var(--status-warn-text)';
                    badge.style.borderColor = 'var(--status-warn-border)';
                    badge.textContent = 'Waiting Handoff';
                } else {
                    badge.style.backgroundColor = 'var(--status-info-bg)';
                    badge.style.color = 'var(--status-info-text)';
                    badge.style.borderColor = 'var(--status-info-border)';
                    badge.textContent = 'Operator Active';
                }
            }
        }

        function updateDossier() {
            if (!activeSession) return;
            document.getElementById('dossier-name').textContent = activeSession.customer_name || 'Anonymous Client';
            document.getElementById('dossier-session-id').textContent = `Session #${activeSession.id}`;
            document.getElementById('dossier-operator').textContent = activeSession.assigned_user_name || 'Unassigned (Waiting)';
        }

        function updateControls() {
            const claimed = activeSession?.assigned_user_id !== null && activeSession?.assigned_user_id !== undefined;

            const headerClaimLabel = document.getElementById('header-claim-label');
            if (headerClaimLabel) {
                headerClaimLabel.textContent = claimed ? 'Assigned' : 'Claim Session';
            }

            const headerClaimBtn = document.getElementById('header-claim-btn');
            if (headerClaimBtn) {
                headerClaimBtn.disabled = !activeSession || claimed;
            }

            const headerResolveBtn = document.getElementById('header-resolve-btn');
            if (headerResolveBtn) {
                headerResolveBtn.disabled = !claimed;
            }

            const replyInput = document.getElementById('reply-input');
            if (replyInput) {
                replyInput.disabled = !claimed;
                replyInput.placeholder = claimed ? 'Type a live message (Enter to send)...' : 'Claim this conversation to reply...';
            }

            const sendBtn = document.getElementById('send-btn');
            if (sendBtn) {
                sendBtn.disabled = !claimed;
            }

            const cannedToggleBtn = document.getElementById('canned-toggle-btn');
            if (cannedToggleBtn) {
                cannedToggleBtn.disabled = !claimed;
            }
            if (!claimed) {
                toggleCannedMenu(false);
            }
        }

        function renderTimeline(messages = [], appendOnly = false) {
            const timeline = document.getElementById('chat-timeline');
            if (!timeline) return;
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
                    pill.className = 'rounded-full border border-edge bg-panel px-3 py-1 text-[11px] font-medium text-copy-sub';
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
                        <div class="bg-panel border border-edge p-3.5 rounded-2xl rounded-bl-sm text-xs text-copy leading-relaxed">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-accent-red mb-1">RED AI</p>
                            <div class="message-text whitespace-pre-wrap break-words"></div>
                            <span class="block text-[10px] text-copy-muted mt-1.5 text-right tabular-nums">${escapeHtml(time)}</span>
                        </div>
                    `;
                    element.querySelector('.message-text').textContent = message.message_text || '';
                } else if (sender === 'operator' || sender === 'staff' || sender === 'agent') {
                    element.className = 'flex justify-end gap-2.5 max-w-[75%] sm:max-w-[70%] ml-auto';
                    element.innerHTML = `
                        <div class="bg-accent-red text-white p-3.5 rounded-2xl rounded-br-sm text-xs leading-relaxed">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-white/85 mb-1">Operator (You)</p>
                            <div class="message-text whitespace-pre-wrap break-words"></div>
                            <span class="block text-[10px] text-white/75 mt-1.5 text-right tabular-nums">${escapeHtml(time)}</span>
                        </div>
                    `;
                    element.querySelector('.message-text').textContent = message.message_text || '';
                } else {
                    element.className = 'flex justify-start items-end gap-2.5 max-w-[75%] sm:max-w-[70%]';
                    element.innerHTML = `
                        <div class="h-7 w-7 rounded-lg border border-edge-strong bg-panel-alt text-copy flex items-center justify-center text-[11px] font-semibold shrink-0">CL</div>
                        <div class="bg-panel-alt border border-edge p-3.5 rounded-2xl rounded-tl-sm text-xs text-copy leading-relaxed">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-copy-sub">Customer</p>
                                <span class="intent-badge hidden rounded-full border border-accent-red-border bg-accent-red-soft px-2 py-0.5 text-[9px] font-semibold text-accent-red"></span>
                            </div>
                            <div class="message-text whitespace-pre-wrap break-words"></div>
                            <span class="block text-[10px] text-copy-muted mt-1.5 tabular-nums">${escapeHtml(time)}</span>
                        </div>
                    `;
                    element.querySelector('.message-text').textContent = message.message_text || '';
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
            showMobileQueuePane();
            document.getElementById('chat-empty-state')?.classList.remove('hidden');
            document.getElementById('active-client-name').textContent = 'No Chat Selected';
            document.getElementById('active-client-status').textContent = 'Select an active conversation from the queue to begin';

            const avatar = document.getElementById('active-client-avatar');
            if (avatar) {
                avatar.innerHTML = emptyAvatarSvg;
            }

            document.getElementById('session-badge')?.classList.add('hidden');
            const timeline = document.getElementById('chat-timeline');
            if (timeline) timeline.innerHTML = '';

            document.getElementById('dossier-name').textContent = 'Anonymous Client';
            document.getElementById('dossier-session-id').textContent = 'Session #—';
            document.getElementById('dossier-operator').textContent = 'Unassigned';
            const dossierIntent = document.getElementById('dossier-intent');
            if (dossierIntent) dossierIntent.textContent = 'Unclassified';

            toggleDossier(false);
            updateControls();
            renderQueue(allSessions);
        }

        async function claimActiveChat() {
            const sessionId = activeSession?.id;
            if (sessionId === undefined || sessionId === null) {
                console.error('Cannot claim chat: active session has no database ID.', { activeSession, activeId });
                alert('Unable to claim this chat because its session ID is missing.');
                return;
            }

            try {
                await requestJson(sessionUrl(chatRoutes.claim, sessionId), {
                    method: 'POST',
                    body: JSON.stringify({ session_id: sessionId })
                });
                await selectChat(sessionId);
            } catch (error) {
                console.error('Claim session failed:', error);
                alert(error.message);
            }
        }

        async function resolveActiveChat() {
            if (!activeId) return;
            const id = activeId;
            try {
                await requestJson(sessionUrl(chatRoutes.resolve, id), { method: 'POST' });
                resetChat();
                await refreshQueue();
            } catch (error) {
                console.error('Resolve session failed:', error);
                alert(error.message);
            }
        }

        function insertCanned(text) {
            const input = document.getElementById('reply-input');
            if (!input || input.disabled) return;
            input.value = text;
            input.focus();
        }

        document.addEventListener('click', (event) => {
            const menu = document.getElementById('canned-menu');
            const toggleBtn = document.getElementById('canned-toggle-btn');
            if (!menu || menu.classList.contains('hidden')) return;
            if (!menu.contains(event.target) && !toggleBtn?.contains(event.target)) {
                toggleCannedMenu(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                toggleCannedMenu(false);
            }
        });

        document.getElementById('operator-reply-form').addEventListener('submit', async function (event) {
            event.preventDefault();
            const input = document.getElementById('reply-input');
            const text = input.value.trim();
            if (!text || !activeId) return;
            try {
                await requestJson(sessionUrl(chatRoutes.reply, activeId), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: text })
                });
                input.value = '';
                const messages = await requestJson(messagesPollingUrl(activeId));
                renderTimeline(messages.data, true);
            } catch (error) {
                console.error('Reply failed:', error);
                alert(error.message);
            }
        });

        refreshQueue();
        setInterval(async () => {
            await refreshQueue();
            const selectedSessionId = activeSession?.id ?? activeId;

            if (!selectedSessionId || !activeHistoryLoaded) return;

            try {
                const response = await requestJson(
                    messagesPollingUrl(selectedSessionId)
                );
                renderTimeline(response.data, true);
            } catch (error) {
                console.error(error);
            }
        }, 3000);
    </script>
@endsection
