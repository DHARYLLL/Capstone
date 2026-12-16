<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Chat Widget</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* Swiss Light browser surface styling */
        ::selection {
            background: rgba(216, 33, 11, 0.14);
            color: #0F172A;
        }
        input, textarea {
            caret-color: #D8210B;
        }
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        .chat-bubble {
            border-radius: 1rem;
            box-shadow: none;
        }
        .chat-start .chat-bubble {
            border-bottom-left-radius: 0.125rem;
            background-color: #FFFFFF;
            color: #0F172A;
            border: 1px solid #E2E8F0;
        }
        .chat-end .chat-bubble {
            border-bottom-right-radius: 0.125rem;
            background-color: #D8210B;
            color: #FFFFFF;
            border: 1px solid #D8210B;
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
            color: #D8210B;
            text-decoration: underline;
            text-underline-offset: 2px;
        }
        .chat-markdown code {
            font-size: 0.85em;
            background: #F1F5F9;
            padding: 0.1rem 0.3rem;
            border-radius: 0.25rem;
        }

        .typing-dot {
            animation: typingBounce 1.4s infinite ease-in-out both;
        }
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }

        @keyframes typingBounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        @media (prefers-reduced-motion: reduce) {
            .typing-dot {
                animation: none !important;
                transform: scale(1);
            }
        }

        /* Prevent auto-zoom on iOS inputs */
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
<body class="bg-transparent font-sans text-[#0F172A] antialiased h-screen h-[100dvh] flex flex-col justify-end overflow-hidden">

    <!-- Chat Container -->
    <div class="flex h-full w-full flex-col overflow-hidden bg-white border border-[#E2E8F0] rounded-none sm:rounded-t-2xl md:rounded-2xl">

        <!-- Header -->
        <div class="flex items-center justify-between border-b border-[#E2E8F0] bg-white px-5 py-3.5 text-[#0F172A]">
            <div class="flex items-center gap-3 min-w-0">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#D8210B] text-white">
                    @if ($slug === 'dariv')
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path d="M 23 18 V 40 H 38 L 23 58 V 82 H 60 C 78 82, 90 70, 90 50 C 90 30, 78 18, 60 18 Z M 42 32 H 60 C 68 32, 73 40, 73 50 C 73 60, 68 68, 60 68 H 42 Z" fill-rule="evenodd" />
                        </svg>
                    @elseif ($slug === 'hydroguard')
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-2.9 3.63-5.25 6.82-5.25 9.75a5.25 5.25 0 1 0 10.5 0c0-2.93-2.35-6.12-5.25-9.75Z" />
                        </svg>
                    @endif
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-sm font-semibold tracking-tight text-[#0F172A]">{{ $unitName }}</h2>
                    <div id="header-status" class="flex items-center gap-1.5 text-xs text-[#64748B]">
                        <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>
                        <span>AI assistant online</span>
                    </div>
                </div>
            </div>

            <button type="button" onclick="closeWidget()" aria-label="Close chat" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D8210B]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Chat Messages Area -->
        <div id="chat-messages" class="flex-1 overflow-y-auto px-4 py-5 space-y-4 bg-[#F8FAFC]">

            <!-- Welcome Message -->
            <div id="welcome-message" class="chat chat-start">
                <div class="chat-image avatar">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#D8210B]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                    </div>
                </div>
                <div class="chat-bubble rounded-2xl rounded-bl-sm bg-white text-[#0F172A] border border-[#E2E8F0] text-sm leading-relaxed max-w-[85%]">
                    {{ $welcome }}
                </div>
            </div>

            <!-- Suggestions list -->
            <div id="suggestions-container" class="flex flex-wrap gap-2 pt-0.5 pl-9">
                @foreach($suggestions as $suggestion)
                    <button type="button" onclick="handleSuggestion({{ \Illuminate\Support\Js::from($suggestion) }})" class="rounded-full border border-[#E2E8F0] bg-white px-3 py-1.5 text-xs font-medium text-[#475569] hover:border-[#D8210B] hover:text-[#D8210B] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D8210B]">
                        {{ $suggestion }}
                    </button>
                @endforeach
            </div>

        </div>

        <!-- Typing Indicator (Hidden by default) -->
        <div id="typing-indicator" class="hidden px-5 py-2.5 bg-[#F8FAFC] border-t border-[#E2E8F0]">
            <div class="flex items-center gap-2 text-xs text-[#64748B]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-4 w-4 text-[#64748B]" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                </svg>
                <span class="font-medium text-[#475569]">AI is thinking</span>
                <div class="flex gap-1 items-center ml-0.5">
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-[#94A3B8]"></span>
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-[#94A3B8]"></span>
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-[#94A3B8]"></span>
                </div>
            </div>
        </div>

        <!-- Footer Input Area -->
        <div class="border-t border-[#E2E8F0] bg-white px-4 py-3.5">
            <form id="chat-form" class="flex items-center gap-2">
                @csrf
                <input id="prompt" name="prompt" type="text" placeholder="Type a message..." aria-label="Chat message" autocomplete="off" class="h-11 sm:h-10 w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 text-sm text-[#0F172A] placeholder:text-[#64748B] focus:border-[#D8210B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D8210B]/15 transition-colors" />

                <button type="submit" aria-label="Send message" class="flex h-11 w-11 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-[#D8210B] text-white hover:bg-[#B91C1C] active:scale-[0.98] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D8210B] focus-visible:ring-offset-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </button>
            </form>
            <p id="chat-status" class="mt-2 text-[11px] text-[#64748B] text-center">Ask any question about our services.</p>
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
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#475569]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>';
            } else if (type === 'agent') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#0F172A]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>';
            } else if (type === 'system') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] text-[#64748B]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>';
            } else if (type === 'clock') {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#D8210B]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>';
            } else {
                badge.className = 'flex h-7 w-7 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#D8210B]';
                badge.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="h-4 w-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" /></svg>';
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
            bubble.className = 'chat-bubble rounded-2xl rounded-bl-sm bg-white text-[#0F172A] border border-[#E2E8F0] text-sm leading-relaxed max-w-[85%]';

            const title = document.createElement('div');
            title.className = 'mb-2 font-medium text-[#0F172A]';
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
            bubble.className = 'chat-bubble rounded-2xl rounded-bl-sm bg-white text-[#475569] border border-[#E2E8F0] text-xs font-medium leading-relaxed max-w-[85%]';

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
                ? 'chat-bubble rounded-2xl rounded-bl-sm bg-white text-[#475569] border border-[#E2E8F0] text-xs font-medium leading-relaxed max-w-[85%]'
                : (isUser
                    ? 'chat-bubble rounded-2xl rounded-br-sm bg-[#D8210B] text-white text-sm leading-relaxed max-w-[85%]'
                    : (senderType === 'agent' || senderType === 'operator'
                        ? 'chat-bubble rounded-2xl rounded-bl-sm bg-white text-[#0F172A] border border-[#E2E8F0] text-sm leading-relaxed max-w-[85%]'
                        : 'chat-bubble bot rounded-2xl rounded-bl-sm bg-white text-[#0F172A] border border-[#E2E8F0] text-sm leading-relaxed max-w-[85%]'));

            if (!isUser && (senderType === 'agent' || senderType === 'operator')) {
                const staffLabel = document.createElement('div');
                staffLabel.className = 'mb-1 text-[11px] font-semibold uppercase tracking-wide text-[#64748B]';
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
                handoffBtn.className = 'rounded-lg bg-[#D8210B] px-3.5 py-2 text-xs font-medium text-white hover:bg-[#B91C1C] transition-colors';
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
                feedbackRoot.className = 'mt-2.5 pt-2 border-t border-[#E2E8F0] space-y-2 text-xs text-[#64748B]';
                feedbackRoot.setAttribute('data-feedback-actions', '');
                feedbackRoot.dataset.messageId = safeMessageId;

                feedbackRoot.innerHTML = `
                    <div class="flex items-center gap-2">
                        <span>Was this helpful?</span>
                        <button type="button" class="btn-feedback text-[#64748B] hover:text-emerald-600 transition-colors" data-rating="like" aria-label="Helpful" aria-pressed="false">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 10h4.764a2 2 0 012 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" /></svg>
                        </button>
                        <button type="button" class="btn-feedback text-[#64748B] hover:text-[#D8210B] transition-colors" data-rating="dislike" aria-label="Unhelpful" aria-pressed="false">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.018c.163 0 .326.02.485.06L17 4m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714-.211-1.412-.608-2.006L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5" /></svg>
                        </button>
                        <span class="hidden text-[11px] text-[#475569]" data-feedback-status aria-live="polite"></span>
                    </div>
                    <p class="hidden text-[11px] text-[#D8210B] italic" data-feedback-saved-note></p>
                    <div class="hidden rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-2 space-y-1.5" data-feedback-comment-box>
                        <input type="text" maxlength="500" placeholder="What was missing or unhelpful? (optional)" aria-label="Optional feedback comment" class="w-full rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-xs text-[#0F172A] placeholder:text-[#64748B] focus:border-[#D8210B] focus:outline-none" data-feedback-comment-input />
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" class="rounded-lg px-2 py-1 text-[11px] font-medium text-[#64748B] hover:text-[#0F172A]" data-feedback-comment-skip>Skip</button>
                            <button type="button" class="rounded-lg bg-[#D8210B] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#B91C1C]" data-feedback-comment-submit>Send note</button>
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

                if (isHumanHandoffStatus(payload.status)) {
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
                        payload.response ?? 'No response was returned.',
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
