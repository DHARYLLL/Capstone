<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms &amp; Privacy Notice - Project RED AI</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}">
    <meta name="description" content="Terms of Service and Privacy Notice for the Project RED AI (Dariv) centralized support console.">

    <script>
        (function () {
            var STORAGE_KEY = 'project_red_theme';

            function readStoredTheme() {
                try {
                    var value = localStorage.getItem(STORAGE_KEY);
                    return value === 'light' || value === 'dark' ? value : 'dark';
                } catch (e) {
                    return 'dark';
                }
            }

            function syncThemeIcons(theme) {
                var sun = document.getElementById('theme-icon-sun');
                var moon = document.getElementById('theme-icon-moon');
                if (sun) sun.classList.toggle('hidden', theme !== 'dark');
                if (moon) moon.classList.toggle('hidden', theme === 'dark');
            }

            function setThemeOnRoot(theme) {
                var normalized = theme === 'light' ? 'light' : 'dark';
                var root = document.documentElement;
                root.setAttribute('data-theme', normalized);
                root.classList.toggle('dark', normalized === 'dark');
                return normalized;
            }

            window.applyProjectRedTheme = function (theme) {
                var normalized = setThemeOnRoot(theme);
                try {
                    localStorage.setItem(STORAGE_KEY, normalized);
                } catch (e) {}
                syncThemeIcons(normalized);
                return normalized;
            };

            window.toggleProjectRedTheme = function () {
                var current = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
                return window.applyProjectRedTheme(current === 'dark' ? 'light' : 'dark');
            };

            var initialTheme = setThemeOnRoot(readStoredTheme());
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () {
                    syncThemeIcons(document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark');
                });
            } else {
                syncThemeIcons(initialTheme);
            }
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
        };
    </script>

    <style>
        :root {
            color-scheme: light;

            --bg-canvas: #F8FAFC;
            --bg-surface: #FFFFFF;
            --bg-surface-alt: #F1F5F9;

            --border-line: #E2E8F0;
            --border-line-strong: #CBD5E1;

            --text-main: #0F172A;
            --text-sub: #475569;
            --text-muted: #64748B;
            --text-faint: #94A3B8;

            --brand-red: #D8210B;
            --brand-red-hover: #B91C1C;
            --brand-red-soft: rgba(216, 33, 11, 0.10);
            --brand-red-border: rgba(216, 33, 11, 0.28);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;

            --bg-canvas: #0A0D11;
            --bg-surface: #14181F;
            --bg-surface-alt: #1A1F29;

            --border-line: #232934;
            --border-line-strong: #2B313D;

            --text-main: #F0EDE8;
            --text-sub: #9AA0AB;
            --text-muted: #6B7280;
            --text-faint: #4B5260;

            --brand-red: #E8312B;
            --brand-red-hover: #C4211C;
            --brand-red-soft: rgba(232, 49, 43, 0.14);
            --brand-red-border: rgba(232, 49, 43, 0.38);
        }

        html {
            scroll-behavior: smooth;
            caret-color: var(--brand-red);
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto !important;
            }

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 120ms !important;
            }
        }
    </style>
</head>

<body class="bg-[var(--bg-canvas)] font-sans text-[var(--text-main)] antialiased min-h-screen flex flex-col selection:bg-[var(--brand-red)] selection:text-white">

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-30 border-b border-[var(--border-line)] bg-[var(--bg-surface)]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-4 px-5 sm:px-8 py-3.5">
            <a href="{{ route('login') }}" class="flex items-center gap-3 focus:outline-none">
                <img
                    src="{{ asset('images/logo/logo-with-name-light.png') }}"
                    alt="Project RED — Conversational AI Support"
                    class="h-7 sm:h-8 w-auto object-contain dark:hidden select-none"
                >
                <img
                    src="{{ asset('images/logo/logo-with-name-dark.png') }}"
                    alt="Project RED — Conversational AI Support"
                    class="hidden h-7 sm:h-8 w-auto object-contain dark:block select-none"
                >
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-[var(--border-line)] bg-[var(--bg-surface-alt)] px-3 py-2 text-xs font-medium text-[var(--text-sub)] hover:border-[var(--border-line-strong)] hover:text-[var(--text-main)] transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>Back to Sign In</span>
                </a>

                <button type="button"
                        onclick="window.toggleProjectRedTheme()"
                        aria-label="Toggle color theme"
                        title="Toggle color theme"
                        class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-[var(--border-line)] bg-[var(--bg-surface-alt)] text-[var(--text-sub)] hover:border-[var(--border-line-strong)] hover:text-[var(--text-main)] focus:outline-none focus:ring-2 focus:ring-[var(--brand-red-soft)] transition-colors">
                    <svg id="theme-icon-sun" class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg id="theme-icon-moon" class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="mx-auto w-full max-w-4xl flex-1 px-5 sm:px-8 py-8 sm:py-12">

        {{-- Page Header --}}
        <div class="space-y-3 pb-6 sm:pb-8">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[var(--brand-red)]">
                Project RED AI &middot; Dariv Platform
            </p>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-[var(--text-main)] leading-tight">
                Legal &amp; Privacy
            </h1>
            <p class="text-sm sm:text-[15px] text-[var(--text-sub)] leading-relaxed max-w-2xl">
                Policies governing authorized operator access, knowledge base management, AI-assisted customer support, and data handling on the Dariv support console.
            </p>
            <p class="text-xs text-[var(--text-muted)]">
                Last updated: December 2026
            </p>
        </div>

        {{-- Accessible Tab Bar --}}
        <div role="tablist"
             aria-label="Legal documents"
             class="inline-flex w-full sm:w-auto rounded-xl border border-[var(--border-line)] bg-[var(--bg-surface-alt)] p-1 gap-1 mb-6">
            <button type="button"
                    role="tab"
                    id="tab-terms"
                    aria-controls="terms"
                    aria-selected="true"
                    data-legal-tab="terms"
                    class="flex-1 sm:flex-initial cursor-pointer rounded-lg px-4 py-2 text-xs sm:text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[var(--brand-red-soft)]">
                Terms of Service
            </button>
            <button type="button"
                    role="tab"
                    id="tab-privacy"
                    aria-controls="privacy"
                    aria-selected="false"
                    data-legal-tab="privacy"
                    class="flex-1 sm:flex-initial cursor-pointer rounded-lg px-4 py-2 text-xs sm:text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[var(--brand-red-soft)]">
                Privacy Notice
            </button>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════════
             PANEL 1: TERMS OF SERVICE
        ══════════════════════════════════════════════════════════════════════ --}}
        <section id="terms"
                 role="tabpanel"
                 aria-labelledby="tab-terms"
                 tabindex="0"
                 class="rounded-2xl border border-[var(--border-line)] bg-[var(--bg-surface)] p-6 sm:p-10 space-y-8 focus:outline-none">

            <div class="border-b border-[var(--border-line)] pb-5 space-y-1.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[var(--text-main)]">
                    Terms of Service
                </h2>
                <p class="text-sm text-[var(--text-sub)] leading-relaxed">
                    By signing in to Project RED AI, you agree to comply with the following terms governing use of Dariv's centralized AI customer support platform.
                </p>
            </div>

            <div class="space-y-7 text-sm text-[var(--text-sub)] leading-relaxed">

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">1. Scope &amp; Authorized Access</h3>
                    <p>
                        Project RED AI (Dariv Platform) is an internal customer support and knowledge management console operated for Dariv and its designated business units. Access is restricted to authorized personnel provisioned by a Dariv Administrator under assigned roles (such as <span class="font-medium text-[var(--text-main)]">Administrator</span> or <span class="font-medium text-[var(--text-main)]">Lead Operator</span>).
                    </p>
                    <p>
                        You are responsible for safeguarding your login credentials and must not share your account, password, or active session with any other person. Notify your Administrator immediately if you suspect unauthorized access.
                    </p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">2. Role &amp; Business Unit Boundaries</h3>
                    <p>
                        Operators and Administrators may only access tools, business unit queues, analytics, and settings permitted by their assigned role. Attempting to bypass access controls, alter unauthorized records, or interfere with platform operations is prohibited.
                    </p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">3. Knowledge Base Content &amp; Acceptable Use</h3>
                    <p>
                        Administrators who create manual entries or upload PDF and CSV documents to the knowledge base are responsible for ensuring the information is accurate, up to date, and authorized for customer support use. Uploaded documents pass through a staging review workflow and must be verified before approval into the active Retrieval-Augmented Generation (RAG) index.
                    </p>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li>Do not upload malicious files, scripts, or content designed to disrupt document parsing or AI retrieval.</li>
                        <li>Do not upload unauthorized confidential records or sensitive personal information that is not required for customer support.</li>
                        <li>Promptly update or remove outdated knowledge chunks when Dariv policies, pricing, or procedures change.</li>
                    </ul>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">4. AI-Assisted Responses &amp; Live Handoff</h3>
                    <p>
                        Automated customer replies are generated using <span class="font-medium text-[var(--text-main)]">Google Gemini</span> grounded in Dariv's approved knowledge base. While the system is configured to answer strictly from indexed facts, AI-generated outputs may occasionally be incomplete or require human judgment.
                    </p>
                    <p>
                        When a conversation escalates to live chat, assigned operators must respond professionally, verify critical details before advising customers, and resolve sessions appropriately. Administrators should periodically review flagged Knowledge Deficits to close recurring information gaps.
                    </p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">5. Audit Logging &amp; Account Management</h3>
                    <p>
                        For security and operational accountability, platform actions—including sign-ins, password resets, and knowledge base uploads, approvals, edits, and deletions—are recorded in the system's activity log. Dariv Administrators may deactivate or restore staff accounts at any time, and violations of these terms may result in immediate suspension of access.
                    </p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">6. Availability &amp; Updates to These Terms</h3>
                    <p>
                        Project RED AI relies on connected infrastructure and third-party services (including AI generation and email delivery). Temporary maintenance windows or upstream service interruptions may occur without prior notice. Dariv may update these Terms as platform features evolve; continued use after updates constitutes acceptance of the revised Terms.
                    </p>
                </article>

            </div>

            <div class="pt-6 border-t border-[var(--border-line)] flex flex-wrap items-center justify-between gap-3 text-xs text-[var(--text-muted)]">
                <span>Need to review how data is handled?</span>
                <button type="button"
                        data-legal-switch="privacy"
                        class="cursor-pointer font-semibold text-[var(--brand-red)] hover:text-[var(--brand-red-hover)] hover:underline underline-offset-2">
                    Read Privacy Notice &rarr;
                </button>
            </div>
        </section>

        {{-- ══════════════════════════════════════════════════════════════════════
             PANEL 2: PRIVACY NOTICE
        ══════════════════════════════════════════════════════════════════════ --}}
        <section id="privacy"
                 role="tabpanel"
                 aria-labelledby="tab-privacy"
                 tabindex="0"
                 hidden
                 class="rounded-2xl border border-[var(--border-line)] bg-[var(--bg-surface)] p-6 sm:p-10 space-y-8 focus:outline-none">

            <div class="border-b border-[var(--border-line)] pb-5 space-y-1.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[var(--text-main)]">
                    Privacy Notice
                </h2>
                <p class="text-sm text-[var(--text-sub)] leading-relaxed">
                    This Privacy Notice explains what information Project RED AI (Dariv Platform) collects and processes when operators sign in and manage customer support workflows.
                </p>
            </div>

            <div class="space-y-7 text-sm text-[var(--text-sub)] leading-relaxed">

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">1. Information We Collect</h3>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>
                            <span class="font-medium text-[var(--text-main)]">Operator Account Data:</span>
                            Your name, work email address, hashed password, assigned role, business affiliation, and account status (active or deactivated).
                        </li>
                        <li>
                            <span class="font-medium text-[var(--text-main)]">Presence &amp; Audit Records:</span>
                            Last-active timestamps (<code class="text-xs px-1.5 py-0.5 rounded bg-[var(--bg-surface-alt)] text-[var(--text-main)]">last_seen_at</code>) used to display live operator availability, along with activity logs covering sign-ins, password resets, and knowledge base changes.
                        </li>
                        <li>
                            <span class="font-medium text-[var(--text-main)]">Customer Support &amp; Knowledge Data:</span>
                            Customer chat sessions, conversation messages, intent tags, ratings and feedback comments, flagged knowledge deficits, and uploaded knowledge documents (PDF/CSV).
                        </li>
                        <li>
                            <span class="font-medium text-[var(--text-main)]">Essential Browser Storage:</span>
                            HTTP-only secure session cookies for authentication and CSRF protection, an optional remember token when &ldquo;Keep me signed in&rdquo; is checked, and local storage (<code class="text-xs px-1.5 py-0.5 rounded bg-[var(--bg-surface-alt)] text-[var(--text-main)]">project_red_theme</code>) to remember your light or dark theme preference. We do not use advertising or third-party tracking cookies.
                        </li>
                    </ul>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">2. How We Use Information</h3>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li>Authenticate operators and enforce role-based access to the Admin and Staff consoles.</li>
                        <li>Index approved business knowledge, generate AI-assisted replies, and route escalated inquiries to live operators.</li>
                        <li>Monitor system health, response metrics, and knowledge gaps to improve support quality.</li>
                        <li>Maintain security audit trails and send transactional notifications such as password reset links.</li>
                    </ul>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">3. Third-Party Services &amp; Infrastructure</h3>
                    <p>
                        To operate the platform, specific data is processed by the following service providers strictly as needed for their functions:
                    </p>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li>
                            <span class="font-medium text-[var(--text-main)]">Google Gemini API:</span>
                            Processes approved knowledge base chunks and recent chat conversation context to create embeddings and generate customer responses.
                        </li>
                        <li>
                            <span class="font-medium text-[var(--text-main)]">PostgreSQL / Supabase:</span>
                            Hosts the application database storing user accounts, sessions, knowledge chunks, chat histories, and audit logs.
                        </li>
                        <li>
                            <span class="font-medium text-[var(--text-main)]">Resend:</span>
                            Delivers transactional emails such as password reset requests to your registered email address.
                        </li>
                    </ul>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">4. Security &amp; Data Retention</h3>
                    <p>
                        Passwords are stored using strong one-way cryptographic hashing and are never stored in plain text. Sessions are protected with secure, HTTP-only cookies and CSRF tokens. Deactivated staff accounts (soft-deleted), chat histories, and activity logs are retained in accordance with Dariv's operational and auditing requirements until permanently removed by an Administrator.
                    </p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">5. Your Privacy Rights</h3>
                    <p>
                        In accordance with the <span class="font-medium text-[var(--text-main)]">Data Privacy Act of 2012 (Republic Act No. 10173)</span> and internal Dariv policies, you may view and update your profile details or password in your account settings, and you may request access, correction, or deactivation/deletion of your account data through Dariv's Administrator.
                    </p>
                </article>

                <article class="space-y-2">
                    <h3 class="text-base font-semibold text-[var(--text-main)]">6. Contact</h3>
                    <p>
                        For questions regarding this Privacy Notice, account access, or data handling on Project RED AI, please contact your Dariv system Administrator.
                    </p>
                </article>

            </div>

            <div class="pt-6 border-t border-[var(--border-line)] flex flex-wrap items-center justify-between gap-3 text-xs text-[var(--text-muted)]">
                <span>Looking for platform usage rules?</span>
                <button type="button"
                        data-legal-switch="terms"
                        class="cursor-pointer font-semibold text-[var(--brand-red)] hover:text-[var(--brand-red-hover)] hover:underline underline-offset-2">
                    &larr; Read Terms of Service
                </button>
            </div>
        </section>

    </main>

    {{-- Footer --}}
    <footer class="border-t border-[var(--border-line)] bg-[var(--bg-surface)]">
        <div class="mx-auto flex max-w-4xl flex-col sm:flex-row items-center justify-between gap-2 px-5 sm:px-8 py-4 text-xs text-[var(--text-muted)]">
            <span>&copy; {{ date('Y') }} Project RED AI &middot; Dariv Platform</span>
            <a href="{{ route('login') }}" class="font-medium text-[var(--text-sub)] hover:text-[var(--brand-red)] transition-colors">
                Return to Sign In
            </a>
        </div>
    </footer>

    <script>
        (function () {
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-legal-tab]'));
            var panels = {
                terms: document.getElementById('terms'),
                privacy: document.getElementById('privacy'),
            };

            function styleTab(tab, active) {
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
                tab.tabIndex = active ? 0 : -1;

                if (active) {
                    tab.classList.add('bg-[var(--bg-surface)]', 'text-[var(--text-main)]', 'shadow-sm');
                    tab.classList.remove('text-[var(--text-sub)]', 'hover:text-[var(--text-main)]');
                } else {
                    tab.classList.remove('bg-[var(--bg-surface)]', 'text-[var(--text-main)]', 'shadow-sm');
                    tab.classList.add('text-[var(--text-sub)]', 'hover:text-[var(--text-main)]');
                }
            }

            function activateTab(key, options) {
                var opts = options || {};
                var target = key === 'privacy' ? 'privacy' : 'terms';

                tabs.forEach(function (tab) {
                    styleTab(tab, tab.getAttribute('data-legal-tab') === target);
                });

                Object.keys(panels).forEach(function (panelKey) {
                    if (panels[panelKey]) {
                        panels[panelKey].hidden = panelKey !== target;
                    }
                });

                document.title = (target === 'privacy' ? 'Privacy Notice' : 'Terms of Service') + ' - Project RED AI';

                if (opts.updateHash !== false) {
                    var nextHash = '#' + target;
                    if (window.location.hash !== nextHash) {
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', nextHash);
                        } else {
                            window.location.hash = nextHash;
                        }
                    }
                }

                if (opts.scrollToTop) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }

            function resolveFromHash() {
                var hash = (window.location.hash || '').replace(/^#/, '').toLowerCase();
                return hash === 'privacy' ? 'privacy' : 'terms';
            }

            tabs.forEach(function (tab, index) {
                tab.addEventListener('click', function () {
                    activateTab(tab.getAttribute('data-legal-tab'));
                });

                tab.addEventListener('keydown', function (event) {
                    var nextIndex = null;
                    if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                    else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                    else if (event.key === 'Home') nextIndex = 0;
                    else if (event.key === 'End') nextIndex = tabs.length - 1;

                    if (nextIndex !== null) {
                        event.preventDefault();
                        tabs[nextIndex].focus();
                        activateTab(tabs[nextIndex].getAttribute('data-legal-tab'));
                    }
                });
            });

            document.querySelectorAll('[data-legal-switch]').forEach(function (button) {
                button.addEventListener('click', function () {
                    activateTab(button.getAttribute('data-legal-switch'), { scrollToTop: true });
                });
            });

            window.addEventListener('hashchange', function () {
                activateTab(resolveFromHash(), { updateHash: false });
            });

            activateTab(resolveFromHash(), { updateHash: false });
        })();
    </script>

</body>
</html>
