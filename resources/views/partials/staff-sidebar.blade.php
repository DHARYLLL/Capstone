{{-- filepath: resources/views/partials/staff-sidebar.blade.php --}}
@php
    $tenantName = 'DARIV Waterproofing';
    $tenantType = 'Residential & Commercial';

    $userName = session('user_name', 'Guest Operator');
    $userEmail = session('user_email', 'operator@dariv.com');
    $userRole = session('user_role', 'Lead Operator');
    $userInitials = strtoupper(substr($userName, 0, 2));
@endphp

<aside class="flex h-screen w-60 shrink-0 flex-col overflow-hidden border-r border-edge bg-shell text-copy">
    <!-- Top Brand & Workspace Section -->
    <div class="border-b border-edge p-4">
        <a href="{{ route('staff.chat') }}" class="block space-y-1.5">
            <img src="{{ asset('images/logo/logo-with-name-light.png') }}"
                 alt="Project RED — Conversational AI Support"
                 class="h-8 w-auto max-w-full object-contain dark:hidden select-none">
            <img src="{{ asset('images/logo/logo-with-name-dark.png') }}"
                 alt="Project RED — Conversational AI Support"
                 class="hidden h-8 w-auto max-w-full object-contain dark:block select-none">
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-copy-muted">
                Operator Portal
            </div>
        </a>

        <div class="mt-3 rounded-lg border border-edge bg-panel p-2.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-medium text-copy-muted">Workspace</span>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-500">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Live
                </span>
            </div>
            <div class="mt-1 truncate text-xs font-semibold text-copy">{{ $tenantName }}</div>
            <div class="truncate text-[11px] text-copy-sub">{{ $tenantType }}</div>
        </div>
    </div>

    <!-- Navigation Items -->
    <nav class="min-h-0 flex-1 space-y-5 overflow-y-auto px-3 py-4">
        @php
            $navItems = [
                [
                    'route'  => 'staff.chat',
                    'href'   => route('staff.chat'),
                    'label'  => 'Live Chat & Handoff',
                    'active' => request()->routeIs('staff.chat'),
                ],
            ];
        @endphp

        <div>
            <div class="mb-1.5 px-2.5 text-[11px] font-medium text-copy-faint">
                Core Operations
            </div>
            <ul class="space-y-0.5">
                @foreach ($navItems as $item)
                    <li>
                        <a href="{{ $item['href'] }}"
                           class="flex items-center justify-between gap-2 rounded-lg border px-2.5 py-2 text-xs transition-colors
                                  {{ $item['active']
                                      ? 'border-accent-red-border bg-panel font-semibold text-copy'
                                      : 'border-transparent font-medium text-copy-sub hover:border-edge hover:bg-panel-alt hover:text-copy' }}">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-accent-red' : 'text-copy-muted' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </div>

                            <span id="pending-handoff-badge" class="hidden shrink-0 rounded border border-accent-red-border bg-accent-red-soft px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-accent-red">0</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    <!-- Bottom Operator Status Card -->
    <div class="border-t border-edge p-3">
        <div class="flex items-center gap-2.5 rounded-lg border border-edge bg-panel p-2">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-edge-strong bg-panel-alt text-xs font-semibold text-copy">
                {{ $userInitials }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="truncate text-xs font-medium text-copy">{{ $userName }}</div>
                <div class="truncate text-[11px] text-copy-muted">{{ $userRole }}</div>
            </div>
            <div class="flex shrink-0 items-center gap-0.5">
                <button type="button"
                        onclick="window.toggleProjectRedTheme?.()"
                        aria-label="Toggle color theme"
                        title="Toggle color theme"
                        class="rounded-md p-1.5 text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy cursor-pointer">
                    <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>
                <div class="relative group/settings">
                    <a href="{{ route('staff.settings') }}"
                       class="block rounded-md p-1.5 text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy"
                       title="Account Settings &amp; Sign Out"
                       aria-label="Account Settings">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.27 1.06-.12 1.45l-.773.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.27-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.11v-1.093c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </a>

                    <div class="pointer-events-none absolute bottom-full right-0 z-40 pb-2 opacity-0 translate-y-1 transition-all duration-150 group-hover/settings:pointer-events-auto group-hover/settings:opacity-100 group-hover/settings:translate-y-0 group-focus-within/settings:pointer-events-auto group-focus-within/settings:opacity-100 group-focus-within/settings:translate-y-0">
                        <div class="w-40 rounded-lg border border-edge bg-panel p-1.5 shadow-lg">
                            <a href="{{ route('staff.settings') }}"
                               class="flex items-center gap-2 rounded-md px-2.5 py-1.5 text-xs font-medium text-copy-sub transition-colors hover:bg-panel-alt hover:text-copy">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.27 1.06-.12 1.45l-.773.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.27-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.11v-1.093c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                Settings
                            </a>
                            <a href="{{ route('logout') }}"
                               class="mt-0.5 flex items-center gap-2 rounded-md px-2.5 py-1.5 text-xs font-medium text-accent-red transition-colors hover:bg-accent-red-soft">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                </svg>
                                Sign Out
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>

<script>
    (() => {
        const badge = document.getElementById('pending-handoff-badge');
        if (!badge) return;

        const pendingCountUrl = @json(route('staff.chats.pending-count'));

        async function refreshPendingHandoffBadge() {
            try {
                const response = await fetch(pendingCountUrl, {
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) return;

                const payload = await response.json();
                const count = Number(payload.count) || 0;
                badge.textContent = String(count);
                badge.classList.toggle('hidden', count === 0);
            } catch (error) {
                console.error('Pending handoff count refresh failed:', error);
            }
        }

        refreshPendingHandoffBadge();
        window.setInterval(refreshPendingHandoffBadge, 5000);
    })();
</script>
