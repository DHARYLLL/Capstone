<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Project RED AI</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}">
    <meta name="description" content="Set a new password for your Project RED AI account.">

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

            --status-ok-bg: rgba(16, 185, 129, 0.10);
            --status-ok-text: #047857;
            --status-ok-border: rgba(16, 185, 129, 0.28);

            --status-err-bg: rgba(216, 33, 11, 0.08);
            --status-err-text: #B91C1C;
            --status-err-border: rgba(216, 33, 11, 0.28);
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

            --status-ok-bg: rgba(16, 185, 129, 0.12);
            --status-ok-text: #34D399;
            --status-ok-border: rgba(16, 185, 129, 0.32);

            --status-err-bg: rgba(232, 49, 43, 0.12);
            --status-err-text: #F87171;
            --status-err-border: rgba(232, 49, 43, 0.36);
        }

        html {
            height: 100%;
            caret-color: var(--brand-red);
        }

        body {
            min-height: 100%;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto !important;
            }

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-property: color, background-color, border-color, opacity !important;
                transition-duration: 120ms !important;
            }

            .animate-bounce,
            .animate-pulse,
            .animate-ping {
                animation: none !important;
            }

            .animate-spin {
                animation-duration: 2s !important;
            }
        }
    </style>
</head>

<body class="bg-[var(--bg-surface)] font-sans text-[var(--text-main)] antialiased min-h-screen lg:h-full grid grid-cols-1 lg:grid-cols-2 lg:overflow-hidden relative selection:bg-[var(--brand-red)] selection:text-white">

    {{-- ══════════════════════════════════════════════════════════════════════════
         RIGHT PANEL — Open Reset Password Canvas
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="relative z-10 lg:order-2 flex flex-col justify-between min-h-screen lg:min-h-0 lg:h-full bg-[var(--bg-surface)] px-6 sm:px-12 lg:px-14 xl:px-20 py-6 sm:py-8">

        {{-- Top Utility Bar: Mobile Logo + Theme Toggle --}}
        <div class="flex items-center justify-between gap-4">
            <div class="lg:hidden min-w-0">
                <img
                    src="{{ asset('images/logo/logo-with-name-light.png') }}"
                    alt="Project RED — Conversational AI Support"
                    class="h-8 w-auto object-contain dark:hidden select-none"
                >
                <img
                    src="{{ asset('images/logo/logo-with-name-dark.png') }}"
                    alt="Project RED — Conversational AI Support"
                    class="hidden h-8 w-auto object-contain dark:block select-none"
                >
            </div>
            <div class="hidden lg:block"></div>

            <button type="button"
                    onclick="window.toggleProjectRedTheme()"
                    aria-label="Toggle color theme"
                    title="Toggle color theme"
                    class="flex h-10 w-10 sm:h-9 sm:w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg
                           border border-[var(--border-line)] bg-[var(--bg-surface-alt)] text-[var(--text-sub)]
                           hover:border-[var(--border-line-strong)] hover:text-[var(--text-main)]
                           focus:outline-none focus:ring-2 focus:ring-[var(--brand-red-soft)]
                           transition-colors duration-150">
                <svg id="theme-icon-sun" class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                <svg id="theme-icon-moon" class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>
        </div>

        {{-- Centered Reset Stack --}}
        <div class="w-full max-w-[400px] mx-auto my-auto py-8 space-y-6">

            {{-- Editorial Heading --}}
            <div class="space-y-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[var(--brand-red)]">
                    New Password
                </p>
                <h1 class="text-3xl font-bold tracking-tight text-[var(--text-main)] leading-tight">
                    Set a new password
                </h1>
                <p class="text-sm text-[var(--text-sub)] leading-relaxed">
                    Choose a strong password of at least 8 characters for your workspace account.
                </p>
            </div>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div role="alert"
                     class="flex items-start gap-2.5 rounded-xl border border-[var(--status-err-border)] bg-[var(--status-err-bg)] px-3.5 py-3 text-xs font-medium text-[var(--status-err-text)]">
                    <svg class="h-4 w-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4" novalidate>
                @csrf

                {{-- Hidden fields --}}
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                {{-- New Password --}}
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-medium text-[var(--text-sub)]">
                        New password
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[var(--text-muted)] pointer-events-none"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Min. 8 characters"
                            aria-required="true"
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-[var(--border-line)]
                                   bg-[var(--bg-surface-alt)] text-sm text-[var(--text-main)] placeholder-[var(--text-faint)]
                                   focus:bg-[var(--bg-surface)] focus:border-[var(--brand-red)]
                                   focus:ring-2 focus:ring-[var(--brand-red-soft)] focus:outline-none
                                   transition-colors duration-150 cursor-text">
                        <button type="button" id="toggle-password"
                                onclick="togglePassword('password', 'eye-icon-1')"
                                aria-label="Show or hide password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-muted)] hover:text-[var(--text-main)] transition-colors cursor-pointer">
                            <svg id="eye-icon-1" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs font-medium text-[var(--status-err-text)] mt-1 flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-medium text-[var(--text-sub)]">
                        Confirm new password
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[var(--text-muted)] pointer-events-none"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Re-enter password"
                            aria-required="true"
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-[var(--border-line)]
                                   bg-[var(--bg-surface-alt)] text-sm text-[var(--text-main)] placeholder-[var(--text-faint)]
                                   focus:bg-[var(--bg-surface)] focus:border-[var(--brand-red)]
                                   focus:ring-2 focus:ring-[var(--brand-red-soft)] focus:outline-none
                                   transition-colors duration-150 cursor-text">
                        <button type="button" id="toggle-password-confirm"
                                onclick="togglePassword('password_confirmation', 'eye-icon-2')"
                                aria-label="Show or hide confirm password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-muted)] hover:text-[var(--text-main)] transition-colors cursor-pointer">
                            <svg id="eye-icon-2" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <p id="password-match-indicator" class="hidden text-xs font-medium mt-1.5 flex items-center gap-1.5" aria-live="polite"></p>
                    @error('password_confirmation')
                        <p class="text-xs font-medium text-[var(--status-err-text)] mt-1 flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button
                    id="reset-btn"
                    type="submit"
                    class="relative w-full py-2.5 rounded-xl border-0 cursor-pointer
                           bg-[var(--brand-red)] hover:bg-[var(--brand-red-hover)]
                           text-white font-semibold text-sm tracking-tight
                           transition-colors duration-150
                           flex items-center justify-center gap-2
                           focus:outline-none focus:ring-2 focus:ring-[var(--brand-red-soft)]"
                    aria-label="Reset password">
                    <span id="reset-label">Reset Password</span>
                    <svg id="reset-icon" class="w-4 h-4 fill-none stroke-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            {{-- Hairline Divider & Security Microcopy --}}
            <div class="pt-5 border-t border-[var(--border-line)] space-y-3">
                <div class="flex items-start gap-2.5 text-[11px] text-[var(--text-muted)] leading-relaxed">
                    <svg class="h-4 w-4 shrink-0 mt-0.5 text-[var(--brand-red)]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM13.707 8.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p>
                        Your password is encrypted and all active reset tokens are invalidated once saved.
                    </p>
                </div>

                <p class="text-xs text-[var(--text-muted)]">
                    Remember your password?
                    <a href="{{ route('login') }}"
                       class="font-medium text-[var(--brand-red)] hover:text-[var(--brand-red-hover)] hover:underline underline-offset-2 transition-colors cursor-pointer">
                        Back to sign in
                    </a>
                </p>
            </div>

        </div>{{-- /centered stack --}}

        {{-- Bottom Spacer for balanced vertical centering --}}
        <div class="hidden sm:block h-4" aria-hidden="true"></div>

    </div>{{-- /right panel --}}

    {{-- ══════════════════════════════════════════════════════════════════════════
         LEFT PANEL — Full-Bleed Brand & Visual Hero (hidden on mobile)
    ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="hidden lg:flex lg:order-1 relative z-10 h-full overflow-hidden bg-[#0E1117] group">

        {{-- Full-bleed hero image --}}
        <img
            src="{{ asset('images/login-hero.jpg') }}"
            alt=""
            role="presentation"
            class="absolute inset-0 w-full h-full object-cover object-center block
                   group-hover:scale-[1.02] transition-transform duration-700 ease-out">

        {{-- Subtle dark scrim for crisp text legibility without hiding the crimson glass --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/20"></div>

        {{-- Overlay Content --}}
        <div class="relative z-10 flex flex-col justify-between w-full h-full p-10 xl:p-14">

            {{-- Top-Left: Project RED Transparent Logo --}}
            <div>
                <a href="{{ url('/') }}" class="inline-block focus:outline-none">
                    <img
                        src="{{ asset('images/logo/logo-with-name-dark.png') }}"
                        alt="Project RED — Conversational AI Support"
                        class="h-10 xl:h-11 w-auto object-contain select-none drop-shadow-sm"
                    >
                </a>
            </div>

            {{-- Lower-Left: Editorial Headline Stack --}}
            <div class="max-w-lg space-y-4 pb-2">
                <div class="h-[2px] w-9 bg-[var(--brand-red)]"></div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white/80">
                    Account Security
                </p>
                <h2 class="text-4xl xl:text-[42px] font-bold text-white tracking-tight leading-[1.12]">
                    Set a new workspace password.
                </h2>
                <p class="text-sm xl:text-[15px] text-white/70 leading-relaxed max-w-md">
                    Protect your operator console with a strong, unique password.
                </p>
            </div>

        </div>
    </div>{{-- /left panel --}}

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';

            icon.innerHTML = isHidden
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }

        const passwordInput = document.getElementById('password');
        const confirmInput  = document.getElementById('password_confirmation');
        const matchIndicator = document.getElementById('password-match-indicator');

        function updatePasswordMatchIndicator() {
            const password = passwordInput.value;
            const confirm  = confirmInput.value;

            if (!confirm) {
                matchIndicator.classList.add('hidden');
                matchIndicator.textContent = '';
                confirmInput.style.borderColor = '';
                return;
            }

            const matches = password === confirm;
            matchIndicator.classList.remove('hidden');
            matchIndicator.style.color = matches ? 'var(--status-ok-text)' : 'var(--status-err-text)';
            confirmInput.style.borderColor = matches ? 'var(--status-ok-border)' : 'var(--status-err-border)';

            matchIndicator.innerHTML = matches
                ? '<svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>Passwords match</span>'
                : '<svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg><span>Passwords do not match</span>';
        }

        passwordInput.addEventListener('input', updatePasswordMatchIndicator);
        confirmInput.addEventListener('input', updatePasswordMatchIndicator);

        document.querySelector('form').addEventListener('submit', function () {
            const btn   = document.getElementById('reset-btn');
            const label = document.getElementById('reset-label');
            const icon  = document.getElementById('reset-icon');

            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            icon.style.display = 'none';
            label.innerHTML = '<svg class="h-4 w-4 animate-spin mr-2 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Resetting\u2026';
        });
    </script>

</body>
</html>
