<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Project RED AI</title>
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

<body class="bg-[var(--bg-canvas)] font-sans text-[var(--text-main)] antialiased min-h-screen flex relative selection:bg-[var(--brand-red)] selection:text-white">

    {{-- Centered Card --}}
    <div class="relative z-10 w-full flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-[420px]
                    rounded-xl bg-[var(--bg-surface)]
                    border border-[var(--border-line)]
                    px-7 py-8 sm:px-9 space-y-6">

            {{-- Brand Mark + Theme Toggle --}}
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                                border border-[var(--brand-red-border)] bg-[var(--bg-surface-alt)]
                                text-xs font-bold text-[var(--brand-red)] select-none">
                        R
                    </div>
                    <div class="flex flex-col min-w-0 leading-none">
                        <span class="truncate text-sm font-semibold text-[var(--text-main)] tracking-tight">Project RED</span>
                        <span class="truncate text-[11px] font-medium text-[var(--text-muted)] mt-1">DARiV Support Console</span>
                    </div>
                </div>

                <button type="button"
                        onclick="window.toggleProjectRedTheme()"
                        aria-label="Toggle color theme"
                        title="Toggle color theme"
                        class="flex h-11 w-11 sm:h-8 sm:w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg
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

            {{-- Heading --}}
            <div class="space-y-1">
                <h1 class="text-2xl font-semibold tracking-tight text-[var(--text-main)] leading-tight">
                    Set a new password
                </h1>
                <p class="text-sm text-[var(--text-sub)] leading-relaxed">
                    Your new password must be at least 8 characters.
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

            {{-- Back to login --}}
            <p class="text-center text-xs text-[var(--text-muted)] pt-2 border-t border-[var(--border-line)]">
                <a href="{{ route('login') }}"
                   class="font-medium text-[var(--brand-red)] hover:text-[var(--brand-red-hover)] hover:underline underline-offset-2 transition-colors cursor-pointer">
                    &larr; Back to sign in
                </a>
            </p>

        </div>
    </div>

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
