<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Chat Widget</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        /* Custom scrollbar styling */
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        .chat-bubble {
            border-radius: 1.25rem;
        }
        .chat-start .chat-bubble {
            border-bottom-left-radius: 0.25rem;
        }
        .chat-end .chat-bubble {
            border-bottom-right-radius: 0.25rem;
            background-color: #D8210B;
            color: #ffffff;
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
        $unitIcon = '☔';
        $color = '#0ea5e9';
        $welcome = "Welcome to DARIV Waterproofing! ☔ Need assistance with roof, balcony, deck, or gutter waterproofing today?";
        $suggestions = ["Roof waterproofing cost", "How long does it take?", "Do you offer warranty?", "Talk to a human"];
    } elseif ($slug === 'hydroguard') {
        $unitName = 'HydroGuard Solutions';
        $unitType = 'Commercial & Foundations';
        $unitIcon = '🛡️';
        $color = '#0d9488';
        $welcome = "Hello from HydroGuard Solutions! 🛡️ How can we assist with basement sealing, elevator pits, or industrial waterproofing?";
        $suggestions = ["Basement leakage inspection", "Industrial service cost", "Do you offer site visits?", "Talk to a human"];
    } else {
        $slug = 'drymax';
        $unitName = 'DryMax Sealants';
        $unitType = 'Interior & Bathrooms';
        $unitIcon = '🚿';
        $color = '#D8210B';
        $welcome = "Hi! Welcome to DryMax Sealants. 🚿 How can we help you with bathroom floor sealing, tile regrouting, or minor leaks today?";
        $suggestions = ["Bathroom sealing cost", "Tile regrouting rates", "Do you offer free estimates?", "Talk to a human"];
    }
@endphp
<body class="bg-transparent font-sans text-gray-800 antialiased h-screen h-[100dvh] flex flex-col justify-end overflow-hidden">

    <!-- Chat Container -->
    <div class="flex h-full w-full flex-col overflow-hidden bg-white shadow-2xl border border-gray-100 rounded-none sm:rounded-t-3xl md:rounded-3xl">
        
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 text-white shadow-sm" style="background: linear-gradient(135deg, {{ $color }}, #1e293b);">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20 p-2 backdrop-blur-md shadow-sm">
                    @if ($slug === 'dariv')
                        <img src="{{ asset('images/logo.svg') }}" alt="DARIV Logo" class="h-full w-full object-contain filter invert">
                    @else
                        <span class="text-xl">{{ $unitIcon }}</span>
                    @endif
                </div>
                <div>
                    <h2 class="text-sm font-extrabold tracking-tight">{{ $unitName }}</h2>
                    <div id="header-status" class="flex items-center gap-1.5 text-xs text-white/80">
                        <span class="inline-block h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        AI assistant online
                    </div>
                </div>
            </div>
            
            <button onclick="closeWidget()" class="rounded-xl p-1.5 text-white/80 hover:bg-white/10 hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Chat Messages Area -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-5 space-y-4 bg-gray-50/50">
            
            <!-- Welcome Message -->
            <div id="welcome-message" class="chat chat-start">
                <div class="chat-image avatar">
                    <div class="w-8 rounded-full bg-gray-100 flex items-center justify-center border text-base">
                        🤖
                    </div>
                </div>
                <div class="chat-bubble bg-white text-gray-800 border border-gray-200/80 shadow-sm text-sm leading-relaxed max-w-[85%]">
                    {{ $welcome }}
                </div>
            </div>

            <!-- Suggestions list -->
            <div id="suggestions-container" class="flex flex-wrap gap-2 pt-1 pl-10">
                @foreach($suggestions as $suggestion)
                    <button type="button" onclick="handleSuggestion('{{ $suggestion }}')" class="btn btn-xs rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-600 shadow-sm hover:border-[#D8210B] hover:bg-red-50 hover:text-[#D8210B] normal-case transition-all">
                        {{ $suggestion }}
                    </button>
                @endforeach
            </div>

        </div>

        <!-- Typing Indicator (Hidden by default) -->
        <div id="typing-indicator" class="hidden px-5 py-3 bg-gray-50/50 border-t border-gray-100">
            <div class="flex items-center gap-2 text-xs text-gray-400">
                <span class="inline-block text-base">🤖</span>
                <span class="font-medium text-gray-500">AI is thinking</span>
                <div class="flex gap-1 items-center ml-1">
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    <span class="typing-dot h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                </div>
            </div>
        </div>

        <!-- Footer Input Area -->
        <div class="border-t border-gray-100 bg-white p-4">
            <form id="chat-form" class="flex items-center gap-2">
                @csrf
                <input id="prompt" name="prompt" type="text" placeholder="Type a message..." autocomplete="off" class="input input-bordered h-11 w-full rounded-2xl border-gray-200 bg-gray-50/50 text-sm focus:border-[#D8210B] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#D8210B] transition-all placeholder:text-gray-400" />
                
                <button type="submit" class="btn btn-square h-11 w-11 rounded-2xl bg-[#D8210B] text-white border-0 hover:bg-[#EE4E56] active:scale-95 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                </button>
            </form>
            <p id="chat-status" class="mt-2 text-xs text-gray-400 text-center">Ask any question about our services.</p>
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

            orderedMessages.forEach((message) => {
                const senderType = message.sender_type ?? 'customer';
                const isUser = ['customer', 'user'].includes(senderType);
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
            timeoutBubble.innerHTML = `
                <div class="chat-image avatar">
                    <div class="w-8 rounded-full bg-amber-100 flex items-center justify-center border border-amber-200 text-base">⏱️</div>
                </div>
                <div class="chat-bubble bg-amber-50 text-amber-900 border border-amber-200 shadow-sm text-sm leading-relaxed max-w-[85%]">
                    <div class="mb-2 font-medium">Taking too long? Show Contact Info</div>
                    <button type="button" class="btn btn-xs rounded-full bg-amber-600 text-white border-0 hover:bg-amber-700 normal-case" data-contact-button>Show Contact Info</button>
                </div>
            `;
            messageContainer.appendChild(timeoutBubble);
            timeoutBubble.querySelector('[data-contact-button]')?.addEventListener('click', showCompanyContactInfo);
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
                    appendBubble(payload?.message || "We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly!", false, 'bot');
                    return;
                }

                appendBubble(payload.response, false, 'bot');
                
                ensureCancelHandoffButton();
            } catch (error) {
                console.error('Contact info fetch error:', error);
                appendBubble("We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly!", false, 'system');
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
                    headerStatus.innerHTML = '<span class="inline-block h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span> AI assistant online';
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
            cancelButtonContainer.className = 'flex justify-center pt-2 px-5';
            cancelButtonContainer.id = 'cancel-handoff-container';

            const cancelButton = document.createElement('button');
            cancelButton.type = 'button';
            cancelButton.className = 'btn btn-sm bg-red-500 text-white border-0 hover:bg-red-600 rounded-lg px-4 py-2 text-xs font-semibold normal-case transition-all';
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

            const avatarWrapper = document.createElement('div');
            avatarWrapper.className = 'chat-image avatar';
            avatarWrapper.innerHTML = '<div class="w-8 rounded-full bg-slate-100 flex items-center justify-center border text-base">ℹ️</div>';

            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble bg-slate-900 text-white border border-slate-700 shadow-sm text-sm leading-relaxed max-w-[85%]';
            bubble.innerHTML = message;

            wrapper.appendChild(avatarWrapper);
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
                const response = await fetch(`/get-messages/${encodeURIComponent(sessionId)}`, {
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

        // Helper function to append bubbles to the DOM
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
                item.classList.remove('text-emerald-600', 'text-rose-600');
            });

            const selectedButton = actions.querySelector(`[data-rating="${rating}"]`);
            if (selectedButton) {
                selectedButton.setAttribute('aria-pressed', 'true');
                selectedButton.classList.add(rating === 'like' ? 'text-emerald-600' : 'text-rose-600');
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

        function appendBubble(message, isUser = false, senderType = 'bot', messageId = null, options = {}) {
            const wrapper = document.createElement('div');
            wrapper.className = isUser ? 'chat chat-end' : 'chat chat-start';
            if (messageId !== null) {
                wrapper.dataset.messageId = String(messageId);
                renderedIds.add(String(messageId));
            }

            const avatarWrapper = document.createElement('div');
            avatarWrapper.className = 'chat-image avatar';
            const avatarLabel = senderType === 'system'
                ? 'ℹ️'
                : (isUser ? '👤' : (senderType === 'agent' || senderType === 'operator' ? '💬' : '🤖'));
            avatarWrapper.innerHTML = `<div class="w-8 rounded-full bg-gray-100 flex items-center justify-center border text-base">${avatarLabel}</div>`;

            const bubble = document.createElement('div');
            bubble.className = senderType === 'system'
                ? 'chat-bubble bg-slate-900 text-white border border-slate-700 shadow-sm text-sm leading-relaxed max-w-[85%]'
                : (isUser
                    ? 'chat-bubble shadow-sm text-sm leading-relaxed max-w-[85%]'
                    : (senderType === 'agent' || senderType === 'operator'
                        ? 'chat-bubble bg-emerald-50 text-emerald-900 border border-emerald-200 shadow-sm text-sm leading-relaxed max-w-[85%]'
                        : 'chat-bubble bot bg-white text-gray-800 border border-gray-200/80 shadow-sm text-sm leading-relaxed max-w-[85%]'));

            const isBotMessage = !isUser && senderType === 'bot' && messageId !== null;
            const handoffPrompt = options.triggerHandoffPrompt ? `
                <div class="mt-3">
                    <button type="button" class="btn btn-sm bg-[#D8210B] text-white border-0 hover:bg-[#EE4E56] rounded-lg px-4 py-2 text-xs font-semibold normal-case transition-all" data-handoff-prompt>
                        Connect with Human Staff
                    </button>
                </div>
            ` : '';

            bubble.innerHTML = `${message}${handoffPrompt}${isBotMessage ? `
                <div class="mt-2 space-y-2 text-xs text-gray-400" data-feedback-actions data-message-id="${messageId}">
                    <div class="flex items-center gap-2">
                        <span>Was this helpful?</span>
                        <button type="button" class="btn-feedback hover:text-emerald-600 transition" data-message-id="${messageId}" data-rating="like" aria-label="Helpful" aria-pressed="false">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 012 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" /></svg>
                        </button>
                        <button type="button" class="btn-feedback hover:text-rose-600 transition" data-message-id="${messageId}" data-rating="dislike" aria-label="Unhelpful" aria-pressed="false">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.018c.163 0 .326.02.485.06L17 4m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714-.211-1.412-.608-2.006L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5" /></svg>
                        </button>
                        <span class="hidden text-[11px] text-gray-500" data-feedback-status aria-live="polite"></span>
                    </div>
                    <p class="hidden text-[11px] text-rose-600 italic" data-feedback-saved-note></p>
                    <div class="hidden rounded-xl border border-gray-200 bg-gray-50 p-2 space-y-1.5" data-feedback-comment-box>
                        <input type="text" maxlength="500" placeholder="What was missing or unhelpful? (optional)" class="w-full rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-700 focus:border-[#D8210B] focus:outline-none" data-feedback-comment-input />
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" class="rounded-lg px-2 py-1 text-[11px] font-medium text-gray-500 hover:text-gray-700" data-feedback-comment-skip>Skip</button>
                            <button type="button" class="rounded-lg bg-[#D8210B] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#EE4E56]" data-feedback-comment-submit>Send note</button>
                        </div>
                    </div>
                </div>
            ` : ''}`;

            wrapper.appendChild(avatarWrapper);
            wrapper.appendChild(bubble);
            messageContainer.appendChild(wrapper);

            const handoffButton = bubble.querySelector('[data-handoff-prompt]');
            handoffButton?.addEventListener('click', () => {
                promptField.value = 'I would like to speak with a human staff member.';
                chatForm.dispatchEvent(new Event('submit', { cancelable: true }));
            });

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

                if (!response.ok) {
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
                    lastKnownSessionStatus = 'bot_active';
                    handleSessionStatusChange('bot_active');
                    chatStatus.textContent = 'Response generated.';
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