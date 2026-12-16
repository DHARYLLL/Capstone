{{-- filepath: resources/views/partials/admin-header.blade.php --}}
@php
    $userName = session('user_name', 'Guest Operator');
    $userEmail = session('user_email', 'operator@dariv.com');
    $userRole = session('user_role', 'Lead Operator');
    $userInitials = strtoupper(substr($userName, 0, 2));
@endphp

<header class="sticky top-0 z-30 flex h-14 items-center border-b border-edge bg-shell/95 backdrop-blur-md md:hidden">
    <div class="flex w-full items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <!-- Left: Mobile Drawer Trigger, Inline Breadcrumb & Page Title -->
        <div class="flex min-w-0 items-center gap-3">
            <label for="admin-mobile-drawer"
                   aria-label="Open navigation"
                   class="flex h-11 w-11 md:h-8 md:w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy md:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </label>

            <div class="flex min-w-0 items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="hidden text-xs font-medium text-copy-muted transition-colors hover:text-accent-red sm:inline">
                    Admin
                </a>
                <svg class="hidden h-3.5 w-3.5 shrink-0 text-copy-faint sm:block" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
                <h1 class="truncate text-sm font-semibold tracking-tight text-copy sm:text-base">
                    @yield('page_title', 'Console Overview')
                </h1>
            </div>
        </div>

        <!-- Right: Queue Shortcut, Theme Toggle & Profile Dropdown -->
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.chat') }}"
               class="hidden items-center gap-2 rounded-lg border border-edge bg-panel px-2.5 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy sm:inline-flex">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                <span>Live Queue</span>
                <svg class="h-3.5 w-3.5 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>

            <button type="button"
                    onclick="window.toggleProjectRedTheme?.()"
                    aria-label="Toggle color theme"
                    title="Toggle color theme"
                    class="flex h-11 w-11 md:h-8 md:w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-alt hover:text-copy">
                <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>

            <div class="dropdown dropdown-end">
                <div tabindex="0"
                     role="button"
                     class="flex min-h-[44px] md:min-h-0 cursor-pointer select-none items-center gap-2 rounded-lg border border-edge bg-panel px-2 py-1 transition-colors hover:border-edge-strong hover:bg-panel-alt">
                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md border border-edge-strong bg-panel-alt text-[11px] font-semibold text-copy">
                        {{ $userInitials }}
                    </div>
                    <div class="hidden leading-tight md:block">
                        <div class="text-xs font-medium text-copy">{{ $userName }}</div>
                    </div>
                    <svg class="h-3.5 w-3.5 shrink-0 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>

                <div tabindex="0" class="dropdown-content z-40 mt-2 w-60 rounded-xl border border-edge bg-panel p-1.5 shadow-lg">
                    <div class="border-b border-edge px-2.5 py-2">
                        <p class="truncate text-xs font-semibold text-copy">{{ $userName }}</p>
                        <p class="truncate text-[11px] text-copy-muted">{{ $userEmail }}</p>
                        <span class="mt-1.5 inline-block rounded border border-accent-red-border bg-accent-red-soft px-1.5 py-0.5 text-[10px] font-medium text-accent-red">
                            {{ $userRole }}
                        </span>
                    </div>

                    <div class="space-y-0.5 py-1 text-xs">
                        <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 font-medium text-copy-sub transition-colors hover:bg-panel-alt hover:text-copy">
                            <svg class="h-4 w-4 shrink-0 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            Account Settings
                        </a>
                        <a href="{{ route('chat.demo') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 font-medium text-copy-sub transition-colors hover:bg-panel-alt hover:text-copy">
                            <svg class="h-4 w-4 shrink-0 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                            Open Widget Playground
                        </a>
                    </div>

                    <div class="border-t border-edge pt-1">
                        <a href="{{ route('logout') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-accent-red transition-colors hover:bg-accent-red-soft">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                            </svg>
                            Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
