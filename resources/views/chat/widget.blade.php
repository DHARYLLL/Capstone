<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Project RED — Support Assistant</title>

    <script>
        (function () {
            var KEY = 'project_red_widget_theme';
            var params = new URLSearchParams(window.location.search);
            var urlTheme = params.get('theme');
            var urlAccent = params.get('accent');

            function applyTheme(t) {
                var norm = t === 'dark' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', norm);
                document.documentElement.classList.toggle('dark', norm === 'dark');
                return norm;
            }

            try {
                var storedTheme = localStorage.getItem(KEY);
                applyTheme(storedTheme || (urlTheme === 'dark' ? 'dark' : 'light'));
            } catch (e) {
                applyTheme(urlTheme === 'dark' ? 'dark' : 'light');
            }

            if (urlAccent && /^#[0-9a-f]{6}$/i.test(urlAccent.trim())) {
                var hex = urlAccent.trim();
                var r = parseInt(hex.slice(1, 3), 16);
                var g = parseInt(hex.slice(3, 5), 16);
                var b = parseInt(hex.slice(5, 7), 16);
                var toHex = function (n) { return Math.max(0, Math.min(255, Math.round(n))).toString(16).padStart(2, '0'); };
                var hoverHex = '#' + toHex(r * 0.84) + toHex(g * 0.84) + toHex(b * 0.84);
                var chan = function (v) { var s = v / 255; return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4); };
                var lum = 0.2126 * chan(r) + 0.7152 * chan(g) + 0.0722 * chan(b);
                var rootStyle = document.documentElement.style;
                rootStyle.setProperty('--w-accent', hex);
                rootStyle.setProperty('--w-accent-hover', hoverHex);
                rootStyle.setProperty('--w-accent-fg', lum > 0.45 ? '#0F172A' : '#FFFFFF');
                rootStyle.setProperty('--w-accent-soft', 'rgba(' + r + ',' + g + ',' + b + ',0.16)');
            }

            window.toggleWidgetTheme = function () {
                var curr = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                var next = applyTheme(curr === 'dark' ? 'light' : 'dark');
                try { localStorage.setItem(KEY, next); } catch (e) {}
                return next;
            };
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        :root {
            color-scheme: light;
            --w-canvas: #F8FAFC;
            --w-surface: #FFFFFF;
            --w-surface-alt: #F1F5F9;
            --w-border: #E2E8F0;
            --w-border-strong: #CBD5E1;
            --w-text: #0F172A;
            --w-text-sub: #475569;
            --w-text-muted: #64748B;
            --w-code-bg: #F1F5F9;
            --w-accent: #D8210B;
            --w-accent-hover: #B91C1C;
            --w-accent-fg: #FFFFFF;
            --w-accent-soft: rgba(216, 33, 11, 0.16);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --w-canvas: #0A0D11;
            --w-surface: #14181F;
            --w-surface-alt: #1A1F29;
            --w-border: #232934;
            --w-border-strong: #2E3644;
            --w-text: #F0EDE8;
            --w-text-sub: #A3AAB5;
            --w-text-muted: #717987;
            --w-code-bg: #1F2633;
            --w-accent: #E8312B;
            --w-accent-hover: #C4211C;
            --w-accent-fg: #FFFFFF;
            --w-accent-soft: rgba(232, 49, 43, 0.18);
        }

        ::selection {
            background: var(--w-accent-soft);
            color: var(--w-text);
        }
        input, textarea {
            caret-color: var(--w-accent);
        }
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--w-border-strong);
            border-radius: 999px;
        }

        /* Modern flex-based chat rows (replaces DaisyUI chat-bubble tails) */
        .chat {
            display: flex;
            align-items: flex-end;
            gap: 0.5rem;
            width: 100%;
        }
        .chat-start {
            justify-content: flex-start;
        }
        .chat-end {
            justify-content: flex-end;
        }
        .chat-end .chat-image {
            order: 2;
        }
        .chat-image {
            flex-shrink: 0;
        }
        .chat-bubble {
            padding: 0.6875rem 0.9375rem;
            border-radius: 1.125rem;
            word-break: break-word;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .chat-start .chat-bubble {
            border-bottom-left-radius: 0.375rem;
            background-color: var(--w-surface);
            color: var(--w-text);
            border: 1px solid var(--w-border);
        }
        .chat-end .chat-bubble {
            border-bottom-right-radius: 0.375rem;
            background: var(--w-accent);
            color: var(--w-accent-fg);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 12px var(--w-accent-soft);
        }

        .chat-markdown p + p {
            margin-top: 0.5rem;
        }
        .chat-markdown ul,
        .chat-markdown ol {
            margin-top: 0.375rem;
            padding-left: 1.25rem;
        }
        .chat-markdown ul {
            list-style-type: disc;
        }
        .chat-markdown ol {
            list-style-type: decimal;
        }
        .chat-markdown li + li {
            margin-top: 0.25rem;
        }
        .chat-markdown a {
            color: var(--w-accent);
            text-decoration: underline;
            text-underline-offset: 2px;
        }
        .chat-markdown code {
            font-size: 0.85em;
            background: var(--w-code-bg);
            padding: 0.1rem 0.35rem;
            border-radius: 0.3rem;
        }

        .typing-dot {
            animation: typingBounce 1.4s infinite ease-in-out both;
        }
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }

        @keyframes typingBounce {
            0%, 80%, 100% { transform: scale(0.45); opacity: 0.45; }
            40% { transform: scale(1); opacity: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            .typing-dot {
                animation: none !important;
                transform: scale(1);
                opacity: 1;
            }
        }

        @media screen and (max-width: 768px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }
    </style>
</head>
@php
    $slug = $slug ?? ($businessUnit->slug ?? 'dariv');

    if ($slug === 'dariv') {
        $unitName = 'DARIV Waterproofing';
        $unitType = 'Residential & Roof Sealing';
        $welcome = "Welcome to DARIV Waterproofing. Need assistance with roof, balcony, deck, or gutter waterproofing today?";
        $suggestions = ["Roof waterproofing cost", "How long does it take?", "Do you offer warranty?", "Talk to a human"];
    } elseif ($slug === 'hydroguard') {
        $unitName = 'HydroGuard Solutions';
        $unitType = 'Commercial & Foundations';
        $welcome = "Hello from HydroGuard Solutions. How can we assist with basement sealing, elevator pits, or industrial waterproofing?";
        $suggestions = ["Basement leakage inspection", "Industrial service cost", "Do you offer site visits?", "Talk to a human"];
    } else {
        $slug = 'drymax';
        $unitName = 'DryMax Sealants';
        $unitType = 'Interior & Bathrooms';
        $welcome = "Welcome to DryMax Sealants. How can we help you with bathroom floor sealing, tile regrouting, or minor leaks today?";
        $suggestions = ["Bathroom sealing cost", "Tile regrouting rates", "Do you offer free estimates?", "Talk to a human"];
    }
@endphp
<body class="bg-transparent font-sans text-[var(--w-text)] antialiased h-screen h-[100dvh] flex flex-col justify-end overflow-hidden">

    <!-- Chat Container -->
    <div class="flex h-full w-full flex-col overflow-hidden bg-[var(--w-surface)] border border-[var(--w-border)] rounded-none sm:rounded-t-2xl md:rounded-[18px]">

        <!-- Sleek Obsidian Header -->
        <div class="relative flex items-center justify-between bg-[#0E1117] px-4 py-3.5 text-white border-b border-white/10">
            <div class="flex items-center gap-3 min-w-0">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 p-1.5 ring-1 ring-white/10">
                    <img src="{{ asset('images/logo/logo-icon.png') }}"
                         alt="Project RED"
                         class="h-full w-full object-contain select-none">
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-sm font-semibold tracking-tight text-white">{{ $unitName }}</h2>
                    <div id="header-status" class="flex items-center gap-1.5 text-[11px] text-white/70">
                        <span class="relative flex h-2 w-2 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                        </span>
                        <span>AI Assistant Online</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button type="button" onclick="window.toggleWidgetTheme()" aria-label="Toggle color theme" title="Toggle color theme"
                        class="rounded-lg p-1.5 text-white/65 hover:bg-white/10 hover:text-white transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E8312B]">
                    <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>
                <button type="button" onclick="closeWidget()" aria-label="Close chat" title="Close chat"
                        class="rounded-lg p-1.5 text-white/65 hover:bg-white/10 hover:text-white transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E8312B]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Chat Messages Area -->
        <div id="chat-messages" class="flex-1 overflow-y-auto px-4 py-5 space-y-4 bg-[var(--w-canvas)]">

            <!-- Welcome Message -->
            <div id="welcome-message" class="chat chat-start">
                <div class="chat-image avatar">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full border border-[var(--w-border)] bg-[var(--w-surface)] p-1 shadow-xs">
                        <img src="{{ asset('images/logo/logo-icon.png') }}" alt="" class="h-full w-full object-contain">
                    </div>
                </div>
                <div class="chat-bubble text-sm leading-relaxed max-w-[85%]">
                    <div class="mb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-[var(--w-accent)]">
                        Project RED Assistant
                    </div>
                    {{ $welcome }}
                </div>
            </div>

            <!-- Quick Prompt Chips -->
            <div id="suggestions-container" class="flex flex-wrap gap-2 pt-0.5 pl-9">
                @foreach($suggestions as $suggestion)
                    <button type="button" onclick="handleSuggestion({{ \Illuminate\Support\Js::from($suggestion) }})"
                            class="group inline-flex items-center gap-1.5 rounded-xl border border-[var(--w-border)] bg-[var(--w-surface)] px-3 py-1.5 text-xs font-medium text-[var(--w-text-sub)] hover:border-[var(--w-accent)] hover:text-[var(--w-accent)] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--w-accent)]">
                        <span>{{ $suggestion }}</span>
                        <span class="text-[11px] opacity-0 -translate-x-1 transition-all group-hover:opacity-100 group-hover:translate-x-0" aria-hidden="true">&rarr;</span>
                    </button>
                @endforeach
            </div>

        </div>

        <!-- Floating Inline Typing Pill (Hidden by default) -->
        <div id="typing-indicator" class="hidden px-4 py-2 bg-[var(--w-canvas)]">
            <div class="inline-flex items-center gap-2 rounded-full border border-[var(--w-border)] bg-[var(--w-surface)] px-3 py-1.5 text-xs text-[var(--w-text-muted)] shadow-xs">
                <span class="font-medium text-[var(--w-text-sub)]">AI is thinking</span>
                <div class="flex gap-1 items-center">
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-[var(--w-accent)]"></span>
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-[var(--w-accent)]"></span>
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-[var(--w-accent)]"></span>
                </div>
            </div>
        </div>

        <!-- Unified Composer Footer -->
        <div class="border-t border-[var(--w-border)] bg-[var(--w-surface)] px-4 pt-3 pb-2.5">
            <form id="chat-form" class="flex items-center gap-2 rounded-2xl border border-[var(--w-border)] bg-[var(--w-surface-alt)] p-1.5 focus-within:border-[var(--w-accent)] focus-within:bg-[var(--w-surface)] focus-within:ring-2 focus-within:ring-[var(--w-accent-soft)] transition-all">
                @csrf
                <input id="prompt" name="prompt" type="text" placeholder="Ask a question..." aria-label="Chat message" autocomplete="off"
                       class="h-9 w-full bg-transparent px-2.5 text-sm text-[var(--w-text)] placeholder:text-[var(--w-text-muted)] focus:outline-none" />

                <button type="submit" aria-label="Send message"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--w-accent)] text-[var(--w-accent-fg)] hover:bg-[var(--w-accent-hover)] active:scale-[0.97] transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--w-accent)] focus-visible:ring-offset-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </button>
            </form>
            <div class="mt-2 flex items-center justify-between px-1 text-[10px] text-[var(--w-text-muted)]">
                <span id="chat-status" class="truncate">Ask any question about our services.</span>
                <span class="shrink-0 font-medium tracking-tight opacity-75">Project RED AI</span>
            </div>
        </div>

    </div>

    <!-- Active Live Chat Script -->
    <script>
        const chatForm = document.getElementById('chat-form');
        const promptField = document.getElementById('prompt');
        const messageContainer = document.getElementById('chat-messages');
        const chatStatus = document.getElementById('chat-status');
        const typingIndicator = document.getElementById('typing-indicator');
        const welcomeMessage = document.getElementById('welcome-message');
        const suggestionsContainer = document.getElementById('suggestions-container');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const contactInfoUrl = @json(route('chatbot.contact-info'));
        const cancelHandoffUrl = @json(route('chatbot.cancel-handoff'));
        const renderedIds = new Set();
        let highestRenderedMessageId = 0;
        const sessionStorageKey = 'session_token_unit_{{ (int) ($businessUnit->id ?? 0) }}';
        const businessSlug = '{{ $slug ?? ($businessUnit->slug ?? "dariv") }}';
        const companyContactMap = {
            dariv: {
                email: 'support@darivwaterproofing.com',
                phone: '1-800-555-DARIV',
                hours: 'Mon–Fri: 7:30 AM–5:30 PM, Sat: 8:00 AM–1:00 PM',
            },
            hydroguard: {
                email: 'support@darivwaterproofing.com',
                phone: '1-800-555-DARIV',
                hours: 'Mon–Fri: 7:30 AM–5:30 PM, Sat: 8:00 AM–1:00 PM',
            },
            drymax: {
                email: 'support@darivwaterproofing.com',
                phone: '1-800-555-DARIV',
                hours: 'Mon–Fri: 7:30 AM–5:30 PM, Sat: 8:00 AM–1:00 PM',
            },
        };
        let messagePollingInterval = null;
        let activePollController = null;
        let messageRequestGeneration = 0;
        let activeSessionId = null;
        let handoffTimeoutId = null;
        let handoffTimeoutNoticeShown = false;
        let transferNoticeVisible = false;
        let agentJoinedNoticeShown = false;
        let lastKnownSessionStatus = null;
        let handoffRequestedAt = null;
        let isAwaitingBotResponse = false;

        function isHumanHandoffStatus(status) {
            return ['waiting', 'human_active', 'active', 'claimed', 'pending'].includes(status);
        }

        // Extract user_id from query string or fallback to Blade value
        const urlParams = new URLSearchParams(window.location.search);
        const userId = urlParams.get('user_id') || '{{ $userId ?? "guest" }}';
        const userIdentifier = userId || 'guest';

        function createAvatarBadge(type) {
            const avatarWrapper = document.createElement('div');
            avatarWrapper.className = 'chat-image avatar';

            const badge = document.createElement('div');
            if (type === 'user') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[var(--w-border)] bg-[var(--w-surface-alt)] text-[var(--w-text-sub)]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>';
            } else if (type === 'agent') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[var(--w-border)] bg-[var(--w-surface)] text-[#E8312B]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>';
            } else if (type === 'system') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[var(--w-border)] bg-[var(--w-surface-alt)] text-[var(--w-text-muted)]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>';
            } else if (type === 'clock') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[var(--w-border)] bg-[var(--w-surface)] text-[#E8312B]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>';
            } else {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[var(--w-border)] bg-[var(--w-surface)] p-1';
                badge.innerHTML = '<img src="{{ asset("images/logo/logo-icon.png") }}" alt="" class="h-full w-full object-contain">';
            }

            avatarWrapper.appendChild(badge);
            return avatarWrapper;
        }

        function sanitizeBotHtml(rawContent) {
            const text = String(rawContent ?? '');
            if (!text) {
                return document.createTextNode('');
            }

            const hasHtmlTags = /<\/?[a-z][\s\S]*>/i.test(text);
            if (!hasHtmlTags) {
                const span = document.createElement('span');
                span.className = 'whitespace-pre-wrap break-words';
                span.textContent = text;
                return span;
            }

            const parser = new DOMParser();
            const doc = parser.parseFromString(text, 'text/html');
            const allowedTags = new Set([
                'P', 'BR', 'STRONG', 'B', 'EM', 'I', 'U', 'S',
                'UL', 'OL', 'LI', 'CODE', 'PRE', 'BLOCKQUOTE',
                'H1', 'H2', 'H3', 'H4', 'HR', 'A', 'SPAN',
            ]);

            function cleanNode(node) {
                if (node.nodeType === Node.TEXT_NODE) {
                    return document.createTextNode(node.textContent || '');
                }

                if (node.nodeType !== Node.ELEMENT_NODE) {
                    return null;
                }

                const tag = node.tagName.toUpperCase();
                if (['SCRIPT', 'STYLE', 'IFRAME', 'OBJECT', 'EMBED', 'SVG', 'MATH'].includes(tag)) {
                    return null;
                }

                if (!allowedTags.has(tag)) {
                    const frag = document.createDocumentFragment();
                    node.childNodes.forEach((child) => {
                        const cleaned = cleanNode(child);
                        if (cleaned) frag.appendChild(cleaned);
                    });
                    return frag;
                }

                const el = document.createElement(tag.toLowerCase());
                if (tag === 'A') {
                    const href = (node.getAttribute('href') || '').trim();
                    if (/^(https?:|mailto:|tel:|\/)/i.test(href)) {
                        el.setAttribute('href', href);
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener noreferrer');
                    }
                }

                node.childNodes.forEach((child) => {
                    const cleaned = cleanNode(child);
                    if (cleaned) el.appendChild(cleaned);
                });

                return el;
            }

            const container = document.createElement('div');
            container.className = 'chat-markdown break-words';
            doc.body.childNodes.forEach((child) => {
                const cleaned = cleanNode(child);
                if (cleaned) container.appendChild(cleaned);
            });

            return container;
        }

        function persistSessionId(sessionId) {
            if (!sessionId) return;

            activeSessionId = String(sessionId);
            localStorage.setItem(sessionStorageKey, activeSessionId);
        }

        function suppressWelcomeMessage() {
            if (welcomeMessage) {
                welcomeMessage.style.display = 'none';
            }

            if (suggestionsContainer) {
                suggestionsContainer.style.display = 'none';
            }
        }

        function restoreWelcomeMessage() {
            if (welcomeMessage) {
                welcomeMessage.style.display = 'flex';
            }

            if (suggestionsContainer) {
                suggestionsContainer.style.display = 'flex';
            }
        }

        function sortByCreatedAt(messages) {
            return [...messages].sort((a, b) => {
                const aTime = new Date(a.created_at || 0).getTime();
                const bTime = new Date(b.created_at || 0).getTime();
                return aTime - bTime;
            });
        }

        function renderMessageHistory(messages) {
            const orderedMessages = sortByCreatedAt(messages ?? []);
            messageContainer.innerHTML = '';
            renderedIds.clear();
            highestRenderedMessageId = 0;

            orderedMessages.forEach((message) => {
                appendMessageIfNew(message);
            });

            if (orderedMessages.length > 0) {
                suppressWelcomeMessage();
            }

            scrollToBottom();
        }

        function clearHandoffTimeout() {
            if (handoffTimeoutId) {
                clearTimeout(handoffTimeoutId);
                handoffTimeoutId = null;
            }
        }

        function scheduleHandoffTimeout() {
            clearHandoffTimeout();

            if (!handoffRequestedAt) {
                return;
            }

            handoffTimeoutId = setTimeout(() => {
                if (!isHumanHandoffStatus(lastKnownSessionStatus)) {
                    return;
                }

                if (handoffTimeoutNoticeShown) {
                    return;
                }

                if (Date.now() - handoffRequestedAt < 30000) {
                    return;
                }

                appendTimeoutNotice();
            }, 30000);
        }

        function appendTimeoutNotice() {
            if (handoffTimeoutNoticeShown) return;

            const timeoutBubble = document.createElement('div');
            timeoutBubble.className = 'chat chat-start';
            timeoutBubble.dataset.handoffTimeout = '1';

            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble text-sm leading-relaxed max-w-[85%]';

            const title = document.createElement('div');
            title.className = 'mb-2 font-medium text-[var(--w-text)]';
            title.textContent = 'Taking too long? View direct contact details.';

            const contactButton = document.createElement('button');
            contactButton.type = 'button';
            contactButton.className = 'rounded-lg bg-[#D8210B] px-3 py-1.5 text-xs font-medium text-white hover:bg-[#B91C1C] transition-colors';
            contactButton.setAttribute('data-contact-button', '');
            contactButton.textContent = 'Show Contact Info';
            contactButton.addEventListener('click', showCompanyContactInfo);

            bubble.appendChild(title);
            bubble.appendChild(contactButton);

            timeoutBubble.appendChild(createAvatarBadge('clock'));
            timeoutBubble.appendChild(bubble);
            messageContainer.appendChild(timeoutBubble);
            handoffTimeoutNoticeShown = true;
            scrollToBottom();
        }

        async function showCompanyContactInfo() {
            try {
                const contactParams = new URLSearchParams({
                    business: businessSlug,
                    business_unit_id: String(@json($businessUnit->id ?? 0)),
                });

                if (activeSessionId) {
                    contactParams.set('session_token', activeSessionId);
                }

                const response = await fetch(`${contactInfoUrl}?${contactParams.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                });

                const payload = await response.json();
                if (!payload?.response) {
                    appendBubble(payload?.message || "We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly.", false, 'bot');
                    return;
                }

                appendBubble(payload.response, false, 'bot');

                ensureCancelHandoffButton();
            } catch (error) {
                console.error('Contact info fetch error:', error);
                appendBubble("We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly.", false, 'system');
            }
        }

        async function performCancelHandoff(sessionId) {
            const requestedSessionId = String(sessionId);
            stopMessagePolling();

            try {
                const response = await fetch(cancelHandoffUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ session_token: sessionId }),
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Failed to cancel handoff');
                }

                if (String(activeSessionId) !== requestedSessionId) {
                    return;
                }

                // Rebuild from the server after cancellation instead of mixing old handoff
                // DOM nodes with the post-cancellation session history.
                messageContainer.innerHTML = '';
                renderedIds.clear();
                document.getElementById('cancel-handoff-container')?.remove();
                removeConnectingNotice();

                // Update header status to reflect AI state
                const headerStatus = document.getElementById('header-status');
                if (headerStatus) {
                    headerStatus.innerHTML = '<span class="inline-block h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span><span>AI assistant online</span>';
                }

                // Reset session state
                lastKnownSessionStatus = 'bot_active';
                clearHandoffTimeout();
                handoffTimeoutNoticeShown = false;
                handoffRequestedAt = null;

                chatStatus.textContent = 'Handoff cancelled. Ready to chat with AI.';

                const historyGeneration = messageRequestGeneration;
                const historyPayload = await fetchSessionMessages(requestedSessionId);
                if (
                    !historyPayload
                    || historyGeneration !== messageRequestGeneration
                    || String(activeSessionId) !== requestedSessionId
                ) {
                    throw new Error('Unable to reload chat history after cancellation.');
                }

                renderMessageHistory(historyPayload.messages ?? []);
            } catch (error) {
                console.error('Cancel handoff error:', error);
                chatStatus.textContent = 'Failed to cancel staff request. Please try again.';
            }
        }

        function ensureCancelHandoffButton() {
            if (!activeSessionId || document.getElementById('cancel-handoff-container')) return;

            const cancelButtonContainer = document.createElement('div');
            cancelButtonContainer.className = 'flex justify-center pt-1 px-4';
            cancelButtonContainer.id = 'cancel-handoff-container';

            const cancelButton = document.createElement('button');
            cancelButton.type = 'button';
            cancelButton.className = 'rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-1.5 text-xs font-medium text-[#D8210B] hover:border-[#D8210B] hover:bg-[#FEF2F2] transition-colors';
            cancelButton.textContent = 'Cancel Staff Request';
            cancelButton.onclick = () => performCancelHandoff(activeSessionId);

            cancelButtonContainer.appendChild(cancelButton);
            messageContainer.appendChild(cancelButtonContainer);
            scrollToBottom();
        }

        function removeConnectingNotice() {
            messageContainer.querySelectorAll('[data-handoff-connecting="true"]').forEach((notice) => notice.remove());
            transferNoticeVisible = false;
        }

        function appendSystemBubble(message, senderType = 'system') {
            const wrapper = document.createElement('div');
            wrapper.className = 'chat chat-start';

            if (message === 'Connecting you to a live representative...') {
                wrapper.dataset.handoffConnecting = 'true';
            }

            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble text-xs font-medium text-[var(--w-text-sub)] leading-relaxed max-w-[85%]';

            const textEl = document.createElement('div');
            textEl.className = 'whitespace-pre-wrap break-words';
            textEl.textContent = String(message ?? '');
            bubble.appendChild(textEl);

            wrapper.appendChild(createAvatarBadge('system'));
            wrapper.appendChild(bubble);

            messageContainer.appendChild(wrapper);
            scrollToBottom();
        }

        function appendMessageIfNew(message) {
            const messageId = message?.id;
            if (messageId === null || messageId === undefined || renderedIds.has(String(messageId))) {
                return null;
            }

            renderedIds.add(String(messageId));
            highestRenderedMessageId = Math.max(highestRenderedMessageId, Number(messageId) || 0);
            const senderType = message.sender_type ?? 'customer';
            return appendBubble(
                message.message_text,
                ['customer', 'user'].includes(senderType),
                senderType,
                messageId,
                { feedback: message.feedback },
            );
        }

        function handleSessionStatusChange(status, payload = {}) {
            const assignedUserId = payload.assigned_user_id ?? null;
            const isHandoffActive = isHumanHandoffStatus(status);
            const wasWaitingForAgent = isHumanHandoffStatus(lastKnownSessionStatus);
            const isWaitingForAssignment = ['waiting', 'pending'].includes(status)
                && assignedUserId === null;

            if (status === 'bot_active' && wasWaitingForAgent) {
                document.getElementById('cancel-handoff-container')?.remove();
                removeConnectingNotice();
                appendSystemBubble('Your live chat with staff has ended. You are now speaking with the AI assistant again.');
                clearHandoffTimeout();
                handoffTimeoutNoticeShown = false;
                agentJoinedNoticeShown = false;
                handoffRequestedAt = null;
                chatStatus.textContent = 'AI assistant online.';
            }

            if (isHandoffActive) {
                ensureCancelHandoffButton();
                if (assignedUserId !== null) {
                    removeConnectingNotice();

                    if (!agentJoinedNoticeShown && (
                        ['human_active', 'active', 'claimed'].includes(status)
                        || ['waiting', 'pending'].includes(lastKnownSessionStatus)
                    )) {
                        appendSystemBubble('An agent has joined the chat.');
                        agentJoinedNoticeShown = true;
                    }
                }

                if (isWaitingForAssignment && !handoffRequestedAt) {
                    handoffRequestedAt = Date.now();
                }

                if (isWaitingForAssignment && !transferNoticeVisible) {
                    appendSystemBubble('Connecting you to a live representative...');
                    transferNoticeVisible = true;
                }

                if (isWaitingForAssignment && Date.now() - handoffRequestedAt >= 30000) {
                    appendTimeoutNotice();
                }

                if (isWaitingForAssignment) {
                    scheduleHandoffTimeout();
                } else {
                    clearHandoffTimeout();
                    handoffRequestedAt = null;
                }
                chatStatus.textContent = 'A staff member is assisting you.';
            } else {
                clearHandoffTimeout();
                handoffTimeoutNoticeShown = false;
                removeConnectingNotice();
                agentJoinedNoticeShown = false;
                handoffRequestedAt = null;
            }

            lastKnownSessionStatus = status;
        }

        // Auto-scroll chat window
        function scrollToBottom() {
            messageContainer.scrollTo({
                top: messageContainer.scrollHeight,
                behavior: 'smooth',
            });
        }

        async function fetchSessionMessages(sessionId, signal = undefined) {
            try {
                const response = await fetch(`/get-messages/${encodeURIComponent(sessionId)}`, {
                    headers: { 'Accept': 'application/json' },
                    signal,
                });

                if (!response.ok) {
                    return null;
                }

                return await response.json();
            } catch (error) {
                if (error.name === 'AbortError') {
                    return null;
                }

                console.error('Session history fetch error:', error);
                return null;
            }
        }

        async function hydrateSessionFromStorage() {
            const storedSessionId = localStorage.getItem(sessionStorageKey);

            if (!storedSessionId) {
                return;
            }

            const payload = await fetchSessionMessages(storedSessionId);
            if (!payload || !Array.isArray(payload.messages)) {
                return;
            }

            const filteredMessages = payload.handed_off_at
                ? payload.messages.filter((message) => new Date(message.created_at || 0) >= new Date(payload.handed_off_at))
                : payload.messages;

            activeSessionId = String(storedSessionId);
            persistSessionId(activeSessionId);
            renderMessageHistory(filteredMessages);
            handleSessionStatusChange(payload.status, payload);

            if (isHumanHandoffStatus(payload.status)) {
                startMessagePolling(activeSessionId);
            } else {
                chatStatus.textContent = 'Chat restored.';
            }
        }

        async function pollAgentMessages(sessionId) {
            const requestGeneration = messageRequestGeneration;
            const controller = new AbortController();
            activePollController = controller;

            try {
                const afterId = new URLSearchParams({
                    after_id: String(highestRenderedMessageId),
                });
                const response = await fetch(`/get-messages/${encodeURIComponent(sessionId)}?${afterId}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) return;

                const payload = await response.json();
                if (
                    requestGeneration !== messageRequestGeneration
                    || String(activeSessionId) !== String(sessionId)
                ) {
                    return;
                }

                const filteredMessages = payload.handed_off_at
                    ? (payload.messages ?? []).filter((message) => new Date(message.created_at || 0) >= new Date(payload.handed_off_at))
                    : (payload.messages ?? []);

                if (payload.agent_typing) {
                    typingIndicator.classList.remove('hidden');
                    scrollToBottom();
                } else if (!isAwaitingBotResponse || isHumanHandoffStatus(payload.status)) {
                    typingIndicator.classList.add('hidden');
                }

                if (filteredMessages.length > 0) {
                    filteredMessages.forEach((message) => {
                        appendMessageIfNew(message);
                    });
                }

                handleSessionStatusChange(payload.status, payload);

                if (payload.status === 'bot_active') {
                    stopMessagePolling();
                    return;
                }

                const hasAgentMessages = filteredMessages.some(message => ['agent', 'operator'].includes(message.sender_type));
                if (hasAgentMessages) {
                    chatStatus.textContent = 'Live staff reply received.';
                }
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Live message polling error:', error);
            } finally {
                if (activePollController === controller) {
                    activePollController = null;
                }
            }
        }

        function stopMessagePolling() {
            messageRequestGeneration += 1;

            if (messagePollingInterval) {
                clearInterval(messagePollingInterval);
            }
            messagePollingInterval = null;

            activePollController?.abort();
            activePollController = null;
        }

        function startMessagePolling(sessionId) {
            stopMessagePolling();

            pollAgentMessages(sessionId);
            messagePollingInterval = setInterval(() => pollAgentMessages(sessionId), 3000);
        }

        // Send postMessage to parent iframe loader to toggle chat visibility
        function closeWidget() {
            window.parent.postMessage({ action: 'toggleChat' }, '*');
        }

        function applyFeedbackState(actions, rating, comment = null, openCommentBox = false) {
            if (!actions || !['like', 'dislike'].includes(rating)) return;

            const buttons = [...actions.querySelectorAll('.btn-feedback')];
            const status = actions.querySelector('[data-feedback-status]');
            const commentBox = actions.querySelector('[data-feedback-comment-box]');
            const commentInput = actions.querySelector('[data-feedback-comment-input]');
            const savedNote = actions.querySelector('[data-feedback-saved-note]');

            buttons.forEach((item) => {
                item.disabled = false;
                item.setAttribute('aria-pressed', 'false');
                item.classList.remove('text-emerald-600', 'text-[#D8210B]');
            });

            const selectedButton = actions.querySelector(`[data-rating="${rating}"]`);
            if (selectedButton) {
                selectedButton.setAttribute('aria-pressed', 'true');
                selectedButton.classList.add(rating === 'like' ? 'text-emerald-600' : 'text-[#D8210B]');
            }

            if (status) {
                status.textContent = rating === 'like' ? 'Thanks for your feedback!' : 'Feedback recorded.';
                status.classList.remove('hidden');
            }

            if (commentBox) {
                if (rating === 'dislike' && openCommentBox) {
                    commentBox.classList.remove('hidden');
                    if (commentInput && comment) {
                        commentInput.value = comment;
                    }
                    savedNote?.classList.add('hidden');
                } else {
                    commentBox.classList.add('hidden');
                }
            }

            if (savedNote) {
                if (rating === 'dislike' && comment && !openCommentBox) {
                    savedNote.textContent = `Note: "${comment}"`;
                    savedNote.classList.remove('hidden');
                } else {
                    savedNote.classList.add('hidden');
                }
            }
        }

        // Helper function to append bubbles to the DOM (XSS-safe)
        function appendBubble(message, isUser = false, senderType = 'bot', messageId = null, options = {}) {
            const wrapper = document.createElement('div');
            wrapper.className = isUser ? 'chat chat-end' : 'chat chat-start';
            if (messageId !== null) {
                wrapper.dataset.messageId = String(messageId);
                renderedIds.add(String(messageId));
            }

            const avatarType = senderType === 'system'
                ? 'system'
                : (isUser ? 'user' : (senderType === 'agent' || senderType === 'operator' ? 'agent' : 'bot'));

            const bubble = document.createElement('div');
            bubble.className = senderType === 'system'
                ? 'chat-bubble text-xs font-medium text-[var(--w-text-sub)] leading-relaxed max-w-[85%]'
                : (isUser
                    ? 'chat-bubble text-sm leading-relaxed max-w-[85%]'
                    : (senderType === 'agent' || senderType === 'operator'
                        ? 'chat-bubble text-sm leading-relaxed max-w-[85%]'
                        : 'chat-bubble bot text-sm leading-relaxed max-w-[85%]'));

            if (!isUser && (senderType === 'agent' || senderType === 'operator')) {
                const staffLabel = document.createElement('div');
                staffLabel.className = 'mb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#E8312B]';
                staffLabel.textContent = 'Support Specialist';
                bubble.appendChild(staffLabel);
            }

            if (!isUser && senderType === 'bot') {
                bubble.appendChild(sanitizeBotHtml(message));
            } else {
                const textEl = document.createElement('div');
                textEl.className = 'whitespace-pre-wrap break-words';
                textEl.textContent = String(message ?? '');
                bubble.appendChild(textEl);
            }

            if (options.triggerHandoffPrompt) {
                const handoffContainer = document.createElement('div');
                handoffContainer.className = 'mt-3';

                const handoffBtn = document.createElement('button');
                handoffBtn.type = 'button';
                handoffBtn.className = 'rounded-lg bg-[var(--w-accent)] px-3.5 py-2 text-xs font-medium text-[var(--w-accent-fg)] hover:bg-[var(--w-accent-hover)] transition-colors cursor-pointer';
                handoffBtn.setAttribute('data-handoff-prompt', '');
                handoffBtn.textContent = 'Connect with Human Staff';
                handoffBtn.addEventListener('click', () => {
                    promptField.value = 'I would like to speak with a human staff member.';
                    chatForm.dispatchEvent(new Event('submit', { cancelable: true }));
                });

                handoffContainer.appendChild(handoffBtn);
                bubble.appendChild(handoffContainer);
            }

            const isBotMessage = !isUser && senderType === 'bot' && messageId !== null;
            if (isBotMessage) {
                const safeMessageId = String(messageId);
                const feedbackRoot = document.createElement('div');
                feedbackRoot.className = 'mt-2.5 pt-2 border-t border-[var(--w-border)] space-y-2 text-xs text-[var(--w-text-muted)]';
                feedbackRoot.setAttribute('data-feedback-actions', '');
                feedbackRoot.dataset.messageId = safeMessageId;

                feedbackRoot.innerHTML = `
                    <div class="flex items-center gap-2">
                        <span>Was this helpful?</span>
                        <button type="button" class="btn-feedback text-[var(--w-text-muted)] hover:text-emerald-500 transition-colors cursor-pointer" data-rating="like" aria-label="Helpful" aria-pressed="false">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 10h4.764a2 2 0 012 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" /></svg>
                        </button>
                        <button type="button" class="btn-feedback text-[var(--w-text-muted)] hover:text-[#E8312B] transition-colors cursor-pointer" data-rating="dislike" aria-label="Unhelpful" aria-pressed="false">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.018c.163 0 .326.02.485.06L17 4m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714-.211-1.412-.608-2.006L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5" /></svg>
                        </button>
                        <span class="hidden text-[11px] text-[var(--w-text-sub)]" data-feedback-status aria-live="polite"></span>
                    </div>
                    <p class="hidden text-[11px] text-[#E8312B] italic" data-feedback-saved-note></p>
                    <div class="hidden rounded-xl border border-[var(--w-border)] bg-[var(--w-surface-alt)] p-2 space-y-1.5" data-feedback-comment-box>
                        <input type="text" maxlength="500" placeholder="What was missing or unhelpful? (optional)" aria-label="Optional feedback comment" class="w-full rounded-lg border border-[var(--w-border)] bg-[var(--w-surface)] px-2.5 py-1.5 text-xs text-[var(--w-text)] placeholder:text-[var(--w-text-muted)] focus:border-[#E8312B] focus:outline-none" data-feedback-comment-input />
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" class="rounded-lg px-2 py-1 text-[11px] font-medium text-[var(--w-text-muted)] hover:text-[var(--w-text)] cursor-pointer" data-feedback-comment-skip>Skip</button>
                            <button type="button" class="rounded-lg bg-[#D8210B] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#B91C1C] cursor-pointer" data-feedback-comment-submit>Send note</button>
                        </div>
                    </div>
                `;

                feedbackRoot.querySelectorAll('.btn-feedback').forEach((btn) => {
                    btn.dataset.messageId = safeMessageId;
                });

                bubble.appendChild(feedbackRoot);
            }

            wrapper.appendChild(createAvatarBadge(avatarType));
            wrapper.appendChild(bubble);
            messageContainer.appendChild(wrapper);

            applyFeedbackState(
                bubble.querySelector('[data-feedback-actions]'),
                options.feedback?.rating,
                options.feedback?.comment ?? null,
                false,
            );
            scrollToBottom();
            return wrapper;
        }

        async function submitFeedback(messageId, rating, comment = null) {
            const response = await fetch('{{ route('chat.feedback.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    chat_message_id: messageId,
                    session_token: activeSessionId,
                    rating,
                    comment,
                }),
            });

            if (!response.ok) {
                throw new Error('Feedback request failed');
            }

            return response.json();
        }

        messageContainer.addEventListener('click', async (event) => {
            const skipBtn = event.target.closest('[data-feedback-comment-skip]');
            if (skipBtn && messageContainer.contains(skipBtn)) {
                const actions = skipBtn.closest('[data-feedback-actions]');
                actions?.querySelector('[data-feedback-comment-box]')?.classList.add('hidden');
                return;
            }

            const submitNoteBtn = event.target.closest('[data-feedback-comment-submit]');
            if (submitNoteBtn && messageContainer.contains(submitNoteBtn)) {
                const actions = submitNoteBtn.closest('[data-feedback-actions]');
                const input = actions?.querySelector('[data-feedback-comment-input]');
                const status = actions?.querySelector('[data-feedback-status]');
                const note = input?.value.trim() || '';
                if (!note) {
                    actions?.querySelector('[data-feedback-comment-box]')?.classList.add('hidden');
                    return;
                }

                submitNoteBtn.disabled = true;
                try {
                    await submitFeedback(actions.dataset.messageId, 'dislike', note);
                    applyFeedbackState(actions, 'dislike', note, false);
                    if (status) {
                        status.textContent = 'Feedback note saved. Thank you!';
                        status.classList.remove('hidden');
                    }
                } catch (error) {
                    if (status) {
                        status.textContent = 'Unable to save note.';
                        status.classList.remove('hidden');
                    }
                    console.error('Feedback note error:', error);
                } finally {
                    submitNoteBtn.disabled = false;
                }
                return;
            }

            const button = event.target.closest('.btn-feedback');
            if (!button || !messageContainer.contains(button)) return;

            const actions = button.closest('[data-feedback-actions]');
            const buttons = [...actions.querySelectorAll('.btn-feedback')];
            const status = actions.querySelector('[data-feedback-status]');
            const rating = button.dataset.rating;
            buttons.forEach((item) => { item.disabled = true; });

            try {
                await submitFeedback(button.dataset.messageId, rating);
                applyFeedbackState(actions, rating, null, rating === 'dislike');
                if (rating === 'dislike') {
                    actions.querySelector('[data-feedback-comment-input]')?.focus();
                    scrollToBottom();
                }
            } catch (error) {
                buttons.forEach((item) => { item.disabled = false; });
                status.textContent = 'Unable to record feedback.';
                status.classList.remove('hidden');
                console.error('Feedback error:', error);
            }
        });

        messageContainer.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') return;
            const input = event.target.closest('[data-feedback-comment-input]');
            if (!input || !messageContainer.contains(input)) return;
            event.preventDefault();
            input.closest('[data-feedback-comment-box]')?.querySelector('[data-feedback-comment-submit]')?.click();
        });

        // Handle quick action suggestion buttons
        function handleSuggestion(suggestionText) {
            const suggestionsEl = document.getElementById('suggestions-container');
            if (suggestionsEl) suggestionsEl.style.display = 'none';

            promptField.value = suggestionText;
            chatForm.dispatchEvent(new Event('submit', { cancelable: true }));
        }

        // Notify operator desk when customer is typing
        let lastCustomerTypingPing = 0;
        promptField.addEventListener('input', () => {
            if (!activeSessionId) return;
            const now = Date.now();
            if (now - lastCustomerTypingPing > 2500) {
                lastCustomerTypingPing = now;
                fetch(`/chat/${encodeURIComponent(activeSessionId)}/typing`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                }).catch(() => {});
            }
        });

        // Form Submit Event Handler
        chatForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const prompt = promptField.value.trim();
            if (!prompt) return;

            const suggestionsEl = document.getElementById('suggestions-container');
            if (suggestionsEl) suggestionsEl.style.display = 'none';

            if (!activeSessionId) {
                suppressWelcomeMessage();
            }

            const customerBubble = appendBubble(prompt, true, 'customer');
            promptField.value = '';

            const isHumanChat = isHumanHandoffStatus(lastKnownSessionStatus);
            isAwaitingBotResponse = !isHumanChat;
            if (!isHumanChat) {
                typingIndicator.classList.remove('hidden');
            }
            scrollToBottom();
            chatStatus.textContent = isHumanChat
                ? 'Your message is being sent to staff...'
                : 'Generating a response...';

            try {
                const askEndpoint = '{{ isset($businessUnit) ? route("chat.ask", ["businessUnit" => $businessUnit->id]) : "" }}';

                if (!askEndpoint) {
                    throw new Error('Business Unit endpoint route is missing.');
                }

                const response = await fetch(askEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        prompt: prompt,
                        user_id: userId,
                        user_identifier: userIdentifier,
                        session_token: activeSessionId,
                    }),
                });

                const payload = await response.json();

                const isDegradedResponse = response.status === 503
                    && payload
                    && payload.degraded === true
                    && Boolean(payload.response);

                if (!response.ok && !isDegradedResponse) {
                    throw new Error(payload.message || 'Server error');
                }

                if (payload.session_token) {
                    persistSessionId(payload.session_token);
                    activeSessionId = String(payload.session_token);
                    suppressWelcomeMessage();
                }

                const customerMessageId = payload.customer_message_id || payload.message_id;
                if (customerMessageId) {
                    customerBubble.dataset.messageId = String(customerMessageId);
                    renderedIds.add(String(customerMessageId));
                    highestRenderedMessageId = Math.max(highestRenderedMessageId, Number(customerMessageId) || 0);
                }

                if (payload.status === 'session_unavailable' || payload.status === 'session_closed') {
                    localStorage.removeItem(sessionStorageKey);
                    activeSessionId = null;
                    lastKnownSessionStatus = 'bot_active';
                    appendSystemBubble(payload.message || 'Previous chat session ended. Please send your message again to start a new chat.');
                    chatStatus.textContent = 'Session reset. Ready for a new message.';
                } else if (isHumanHandoffStatus(payload.status)) {
                    lastKnownSessionStatus = payload.status;
                    handoffRequestedAt = Date.now();
                    handleSessionStatusChange(payload.status, payload);
                    startMessagePolling(payload.session_token);
                } else if (payload.status === 'success') {
                    lastKnownSessionStatus = 'human_active';
                    handoffRequestedAt = Date.now();
                    handleSessionStatusChange('human_active', payload);
                    startMessagePolling(payload.session_token);
                    chatStatus.textContent = 'Your message was sent to staff.';
                } else {
                    appendBubble(
                        payload.response ?? payload.message ?? 'No response was returned.',
                        false,
                        'bot',
                        payload.message_id,
                        { triggerHandoffPrompt: payload.trigger_handoff_prompt === true },
                    );
                    highestRenderedMessageId = Math.max(highestRenderedMessageId, Number(payload.message_id) || 0);
                    lastKnownSessionStatus = 'bot_active';
                    handleSessionStatusChange('bot_active');
                    chatStatus.textContent = isDegradedResponse
                        ? 'AI is currently unavailable. You can connect with staff below.'
                        : 'Response generated.';
                }
            } catch (error) {
                console.error('Chat submit error:', error);
                appendBubble('Something went wrong while sending your message.', false, 'bot');
                chatStatus.textContent = 'The request could not be completed.';
            } finally {
                isAwaitingBotResponse = false;
                typingIndicator.classList.add('hidden');
                scrollToBottom();
            }
        });

        hydrateSessionFromStorage();
    </script>
</body>
</html>
