{{-- filepath: resources/views/chat/demo.blade.php --}}
<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Widget Sandbox | Project RED AI</title>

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
                document.documentElement.dispatchEvent(new CustomEvent('projectred:themechange', {
                    bubbles: true,
                    detail: { theme: normalized },
                }));
                return normalized;
            };

            window.toggleProjectRedTheme = function () {
                var current = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
                return window.applyProjectRedTheme(current === 'dark' ? 'light' : 'dark');
            };

            setThemeOnRoot(readStoredTheme());
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        canvas: 'var(--bg-canvas)',
                        shell: 'var(--bg-shell)',
                        panel: {
                            DEFAULT: 'var(--bg-surface)',
                            alt: 'var(--bg-surface-alt)',
                            hover: 'var(--bg-surface-hover)',
                        },
                        edge: {
                            DEFAULT: 'var(--border-line)',
                            strong: 'var(--border-line-strong)',
                        },
                        copy: {
                            DEFAULT: 'var(--text-main)',
                            sub: 'var(--text-sub)',
                            muted: 'var(--text-muted)',
                            faint: 'var(--text-faint)',
                        },
                        'accent-red': {
                            DEFAULT: 'var(--brand-red)',
                            hover: 'var(--brand-red-hover)',
                            soft: 'var(--brand-red-soft)',
                            border: 'var(--brand-red-border)',
                        },
                    },
                },
            },
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
@php
    $company = $company ?? \App\Models\Company::first();
    $companyKey = $company?->api_key ?? 'pk_live_' . str_repeat('x', 24);
    $companyName = $company?->name ?? 'DARIV Waterproofing';
    $businessUnitName = $businessUnit?->name ?? 'Residential & Commercial';
    $scriptUrl = url('/js/chat-widget.js');
@endphp
<body class="min-h-screen flex flex-col bg-canvas font-sans text-copy antialiased selection:bg-accent-red selection:text-white">

    <!-- Top Sandbox Header Bar -->
    <header class="sticky top-0 z-50 border-b border-edge bg-shell/95 backdrop-blur-md">
        <div class="mx-auto flex h-14 max-w-[1800px] items-center justify-between gap-4 px-4 sm:px-6">
            <!-- Left: Brand & Context -->
            <div class="flex min-w-0 items-center gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   aria-label="Back to Admin Dashboard"
                   class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-accent-red-border bg-panel text-xs font-bold text-accent-red transition-colors hover:border-accent-red">
                    R
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="truncate text-sm font-semibold tracking-tight text-copy">Widget Sandbox</h1>
                        <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium"
                              style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                            <span class="h-1.5 w-1.5 rounded-full" style="background-color: var(--status-ok-text);"></span>
                            Active
                        </span>
                    </div>
                    <p class="truncate text-[11px] text-copy-muted">
                        {{ $companyName }} &middot; {{ $businessUnitName }}
                    </p>
                </div>
            </div>

            <!-- Right: Theme Toggle & Actions -->
            <div class="flex shrink-0 items-center gap-2">
                <button type="button"
                        onclick="window.toggleProjectRedTheme?.()"
                        aria-label="Toggle color theme"
                        title="Toggle color theme"
                        class="flex h-11 w-11 sm:h-8 sm:w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy">
                    <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-edge bg-panel px-3 py-1.5 text-xs font-semibold text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy">
                    <svg class="h-3.5 w-3.5 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span class="hidden sm:inline">Admin Dashboard</span>
                    <span class="sm:hidden">Dashboard</span>
                </a>
                <a href="{{ route('admin.chat') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-accent-red px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                    <span>Operator Queue</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Sandbox Workspace -->
    <main class="mx-auto grid w-full max-w-[1800px] flex-1 items-start gap-6 p-4 sm:p-6 lg:grid-cols-[440px_1fr] xl:grid-cols-[480px_1fr]">

        <!-- Left Side: Code Integration & Sandbox Controls -->
        <div class="space-y-5">

            <!-- Embed Script Tag Card -->
            <section class="rounded-xl border border-edge bg-panel p-5">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                            </svg>
                        </div>
                        <h2 class="text-sm font-semibold text-copy">Embed Script Tag</h2>
                    </div>
                    <span class="rounded-full border border-edge bg-panel-alt px-2.5 py-0.5 text-[11px] font-medium text-copy-sub">
                        1-Line Integration
                    </span>
                </div>

                <p class="mb-3 text-xs leading-relaxed text-copy-sub">
                    Paste this snippet before the closing <code class="rounded border border-edge bg-panel-alt px-1.5 py-0.5 font-mono text-[11px] text-copy">&lt;/body&gt;</code> tag on any website:
                </p>

                <!-- Code Container with Copy Button -->
                <div class="relative">
                    <pre class="overflow-x-auto rounded-lg border border-edge bg-canvas p-3.5 pr-24 font-mono text-xs leading-relaxed text-copy"><code id="embed-script-code">&lt;!-- Project RED AI Chat Widget --&gt;
&lt;script
    src="{{ $scriptUrl }}"
    data-company-key="{{ $companyKey }}"
    async&gt;
&lt;/script&gt;</code></pre>
                    <button type="button" id="copy-script-btn" onclick="copySnippet('embed-script-code', this)"
                            class="absolute right-2.5 top-2.5 inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                        </svg>
                        <span>Copy</span>
                    </button>
                </div>

                <!-- API Key Card -->
                <div class="mt-3.5 flex items-center justify-between gap-3 rounded-lg border border-edge bg-canvas px-3.5 py-3">
                    <div class="min-w-0">
                        <div class="text-[11px] font-medium text-copy-muted">Production Tenant Key</div>
                        <div id="masked-api-key" class="mt-0.5 truncate font-mono text-xs font-medium text-copy">
                            {{ substr($companyKey, 0, 10) }}••••••••••••••••
                        </div>
                    </div>
                    <button type="button" onclick="copyToClipboard('{{ $companyKey }}', this)"
                            class="shrink-0 cursor-pointer rounded-lg border border-edge bg-panel px-3 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy">
                        Copy Key
                    </button>
                </div>
            </section>

            <!-- Interactive Test Triggers & Scenarios -->
            <section class="space-y-4 rounded-xl border border-edge bg-panel p-5">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <h2 class="text-sm font-semibold text-copy">Interactive Test Tools</h2>
                </div>

                <div class="space-y-2">
                    <div class="text-xs font-medium text-copy-muted">Test Widget Triggers</div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <button type="button" onclick="triggerRemoteWidgetToggle()"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-accent-red-border bg-accent-red-soft px-3 py-2 text-xs font-semibold text-accent-red transition-colors hover:bg-accent-red hover:text-white">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                            <span>Toggle Widget</span>
                        </button>
                        <button type="button" onclick="reloadSimulatorFrame()"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-edge bg-panel-alt px-3 py-2 text-xs font-semibold text-copy-sub transition-colors hover:border-edge-strong hover:text-copy">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            <span>Reload Frame</span>
                        </button>
                    </div>
                </div>

                <!-- Sample Customer Questions -->
                <div class="border-t border-edge pt-3.5">
                    <div class="mb-2 text-xs font-medium text-copy-muted">Sample Customer Questions</div>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="copyPrompt('Do you provide 10-year waterproofing warranty?')"
                                class="cursor-pointer rounded-lg border border-edge bg-panel-alt px-2.5 py-1.5 text-left text-xs text-copy-sub transition-colors hover:border-accent-red-border hover:text-copy">
                            10-Year Warranty query
                        </button>
                        <button type="button" onclick="copyPrompt('How much is roof deck waterproofing per square meter?')"
                                class="cursor-pointer rounded-lg border border-edge bg-panel-alt px-2.5 py-1.5 text-left text-xs text-copy-sub transition-colors hover:border-accent-red-border hover:text-copy">
                            Pricing &amp; quote query
                        </button>
                        <button type="button" onclick="copyPrompt('I would like to speak with a human operator.')"
                                class="cursor-pointer rounded-lg border border-edge bg-panel-alt px-2.5 py-1.5 text-left text-xs text-copy-sub transition-colors hover:border-accent-red-border hover:text-copy">
                            Escalation to operator
                        </button>
                    </div>
                </div>
            </section>

        </div>

        <!-- Right Side: Responsive Live Device Simulator -->
        <div class="space-y-4">

            <!-- Device Switcher Bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-edge bg-panel p-2">
                <div class="flex items-center gap-1 rounded-lg border border-edge bg-canvas p-1">
                    <button type="button" id="btn-mobile" onclick="switchDevice('mobile')"
                            class="device-btn flex cursor-pointer items-center gap-1.5 rounded-md bg-accent-red px-3 py-1.5 text-xs font-semibold text-white transition-colors">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                        <span>Mobile (380px)</span>
                    </button>
                    <button type="button" id="btn-tablet" onclick="switchDevice('tablet')"
                            class="device-btn flex cursor-pointer items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:bg-panel-alt hover:text-copy">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5h3m-6.75 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.5a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 4.5v15a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span>Tablet (640px)</span>
                    </button>
                    <button type="button" id="btn-desktop" onclick="switchDevice('desktop')"
                            class="device-btn flex cursor-pointer items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:bg-panel-alt hover:text-copy">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0H3" />
                        </svg>
                        <span>Desktop (Full)</span>
                    </button>
                </div>

                <div class="hidden items-center gap-2 rounded-lg border border-edge bg-canvas px-3 py-1.5 font-mono text-xs text-copy-sub sm:flex">
                    <svg class="h-3.5 w-3.5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span id="simulator-url-display" class="max-w-[260px] truncate">https://dariv.com/official-site</span>
                </div>

                <button type="button" onclick="reloadSimulatorFrame()"
                        aria-label="Refresh simulator frame"
                        title="Refresh frame"
                        class="flex h-11 w-11 sm:h-8 sm:w-8 cursor-pointer items-center justify-center rounded-lg text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </button>
            </div>

            <!-- Device Frame Container -->
            <div class="flex items-center justify-center py-1">
                <div id="device-wrapper"
                     class="relative w-full max-w-[380px] overflow-hidden rounded-[2rem] border-[8px] border-edge-strong bg-shell shadow-lg"
                     style="height: min(740px, calc(100vh - 150px)); min-height: 520px;">

                    <!-- Mobile Status Bar -->
                    <div id="mobile-status-bar" class="flex select-none items-center justify-between bg-shell px-6 py-2 text-[10px] font-semibold text-copy">
                        <span id="live-clock" class="tabular-nums">12:30</span>
                        <div class="flex items-center gap-1.5">
                            <div class="mx-2 h-1.5 w-10 rounded-full bg-edge-strong"></div>
                            <span>5G</span>
                            <div class="flex h-2.5 w-4 items-center rounded-xs border border-copy-muted p-0.5">
                                <div class="h-full w-full rounded-2xs bg-copy"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop Browser Bar -->
                    <div id="desktop-browser-bar" class="hidden select-none items-center justify-between border-b border-edge bg-shell px-4 py-2">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-edge-strong"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-edge-strong"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-edge-strong"></span>
                        </div>
                        <div class="flex items-center gap-2 rounded-md border border-edge bg-canvas px-3 py-1 font-mono text-[11px] text-copy-sub">
                            <svg class="h-3 w-3 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span>https://dariv-waterproofing.com</span>
                        </div>
                        <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-copy-muted">Sandbox</span>
                    </div>

                    <!-- Frame Content (Simulating Client Website) -->
                    <div class="relative h-[calc(100%-34px)] w-full overflow-hidden bg-white">
                        <iframe
                            id="preview-frame"
                            src="{{ route('chat.playground', ['api_key' => $companyKey]) }}"
                            class="h-full w-full border-0 bg-white"
                            title="Mock Client Website Preview">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Toast Container -->
    <div id="toast-container" class="pointer-events-none fixed bottom-6 right-6 z-50 flex flex-col gap-2"></div>

    <script>
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const clockEl = document.getElementById('live-clock');
            if (clockEl) clockEl.textContent = timeStr;
        }
        updateClock();
        setInterval(updateClock, 30000);

        function switchDevice(mode) {
            const wrapper = document.getElementById('device-wrapper');
            const mobileBar = document.getElementById('mobile-status-bar');
            const desktopBar = document.getElementById('desktop-browser-bar');
            const buttons = document.querySelectorAll('.device-btn');

            buttons.forEach(btn => {
                btn.className = 'device-btn flex cursor-pointer items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:bg-panel-alt hover:text-copy';
            });

            const activeBtn = document.getElementById(`btn-${mode}`);
            if (activeBtn) {
                activeBtn.className = 'device-btn flex cursor-pointer items-center gap-1.5 rounded-md bg-accent-red px-3 py-1.5 text-xs font-semibold text-white transition-colors';
            }

            if (mode === 'mobile') {
                wrapper.style.maxWidth = '380px';
                wrapper.style.height = 'min(740px, calc(100vh - 150px))';
                wrapper.style.borderRadius = '2rem';
                wrapper.style.borderWidth = '8px';
                mobileBar.classList.remove('hidden');
                desktopBar.classList.add('hidden');
            } else if (mode === 'tablet') {
                wrapper.style.maxWidth = '640px';
                wrapper.style.height = 'min(760px, calc(100vh - 150px))';
                wrapper.style.borderRadius = '1.5rem';
                wrapper.style.borderWidth = '8px';
                mobileBar.classList.remove('hidden');
                desktopBar.classList.add('hidden');
            } else if (mode === 'desktop') {
                wrapper.style.maxWidth = '100%';
                wrapper.style.height = 'min(780px, calc(100vh - 150px))';
                wrapper.style.borderRadius = '0.75rem';
                wrapper.style.borderWidth = '1px';
                mobileBar.classList.add('hidden');
                desktopBar.classList.remove('hidden');
            }
        }

        function reloadSimulatorFrame() {
            const iframe = document.getElementById('preview-frame');
            iframe.src = iframe.src;
            showToast('Simulator frame reloaded', 'info');
        }

        function triggerRemoteWidgetToggle() {
            const iframe = document.getElementById('preview-frame');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({ action: 'toggleChat' }, '*');
                showToast('Toggled chat widget', 'success');
            }
        }

        window.addEventListener('message', function (event) {
            if (event.data && event.data.action === 'triggerChat') {
                triggerRemoteWidgetToggle();
            }
        });

        function copySnippet(elementId, btn) {
            const code = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(code).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = `
                    <svg class="h-3.5 w-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <span>Copied</span>
                `;
                setTimeout(() => { btn.innerHTML = originalHtml; }, 2000);
                showToast('Snippet copied to clipboard', 'success');
            });
        }

        function copyToClipboard(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                if (btn) {
                    const orig = btn.innerText;
                    btn.innerText = 'Copied';
                    setTimeout(() => { btn.innerText = orig; }, 2000);
                }
                showToast('API Key copied to clipboard', 'success');
            });
        }

        function copyPrompt(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast(`Copied question: "${text}"`, 'info');
            });
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto flex items-center gap-2 rounded-xl border border-edge bg-panel px-4 py-2.5 text-xs font-medium text-copy shadow-lg';
            const dot = document.createElement('span');
            dot.className = `h-2 w-2 shrink-0 rounded-full ${type === 'success' ? 'bg-emerald-500' : 'bg-accent-red'}`;
            const label = document.createElement('span');
            label.textContent = message;

            toast.appendChild(dot);
            toast.appendChild(label);
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'transition-opacity');
                setTimeout(() => toast.remove(), 300);
            }, 2800);
        }
    </script>
</body>
</html>
