{{-- filepath: resources/views/layouts/staff.blade.php --}}
<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staff Portal | DARIV Waterproofing')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}">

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
                    colors: {
                        // Semantic theme-aware tokens (Swiss Light / Obsidian Dark)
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
                        // Legacy staff brand tokens preserved until partial/view migration
                        brand: {
                            primary: '#D8210B',
                            'primary-dark': '#b51a08',
                            'primary-light': '#fef2f2',
                            coral: '#EE4E56',
                            gold: '#F2D742',
                            charcoal: '#263049',
                            navy: '#263049',
                            'bg-base': '#f8fafc',
                            'bg-card': '#ffffff',
                            border: '#e2e8f0',
                        },
                    },
                },
            },
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/axios@1.11.0/dist/axios.min.js"></script>
</head>
<body class="bg-canvas font-sans text-copy antialiased selection:bg-accent-red selection:text-white">
    <div class="drawer md:drawer-open">
        <input id="staff-mobile-drawer" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content flex h-screen flex-col overflow-hidden bg-canvas">
            @include('partials.staff-header')

            @hasSection('full_bleed')
                <main class="flex-1 min-h-0 overflow-hidden">@yield('content')</main>
            @else
                <main class="flex-1 overflow-y-auto">
                    <div class="mx-auto w-full max-w-[1600px] p-4 sm:p-6 lg:p-8">
                        @yield('content')
                    </div>
                </main>
            @endif
        </div>

        <div class="drawer-side z-40">
            <label for="staff-mobile-drawer" aria-label="close sidebar" class="drawer-overlay"></label>
            @hasSection('sidebar')
                @yield('sidebar')
            @else
                @include('partials.staff-sidebar')
            @endif
        </div>
    </div>
    @yield('scripts')
</body>
</html>
