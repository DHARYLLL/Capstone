{{-- filepath: c:\Users\dhary\Desktop\Capstone\capstone1\resources\views\admin\dashboard.blade.php --}}
@extends('layouts.admin')

@section('page_title', 'Tenant Dashboard')
@section('breadcrumbs', 'Admin / Overview')

@section('content')
    @php
        $tenantName = $tenantName ?? 'DARIV';
        $tenantType = $tenantType ?? 'Customer Support & AI Operations';

        $answeredNum = (int) str_replace(',', '', $kpis[0]['value'] ?? '0');
        $unansweredNum = (int) str_replace(',', '', $kpis[1]['value'] ?? '0');
        $humanRoutedNum = (int) str_replace(',', '', $kpis[2]['value'] ?? '0');
        $totalQueries = $answeredNum + $unansweredNum + $humanRoutedNum;
        $aiRate = $totalQueries > 0 ? round(($answeredNum / $totalQueries) * 100, 1) : 0;
        $humanRate = $totalQueries > 0 ? round(($humanRoutedNum / $totalQueries) * 100, 1) : 0;
        $unansweredRate = $totalQueries > 0 ? max(0, 100 - $aiRate - $humanRate) : 0;

        $modules = [
            [
                'title' => 'Knowledge Base',
                'subtitle' => 'Docs, ingestion & sync',
                'badge' => 'Files Ready',
                'icon' => 'kb',
                'href' => route('admin.knowledge-base'),
            ],
            [
                'title' => 'Live Chat & Queue',
                'subtitle' => 'Operator escalations',
                'badge' => 'Active',
                'icon' => 'chat',
                'href' => route('admin.chat'),
            ],
            [
                'title' => 'Analytics & Trends',
                'subtitle' => 'Query volumes & CSAT',
                'badge' => 'Insights',
                'icon' => 'analytics',
                'href' => route('admin.analytics'),
            ],
            [
                'title' => 'Widget Playground',
                'subtitle' => 'Test & embed chat',
                'badge' => 'HTML Ready',
                'icon' => 'widget',
                'href' => route('chat.demo'),
                'external' => true,
            ],
            [
                'title' => 'Operators & Permissions',
                'subtitle' => 'Agents, shifts & roles',
                'badge' => 'Team',
                'icon' => 'staff',
                'href' => route('admin.staff'),
            ],
        ];
    @endphp

    <div class="space-y-6">
        <!-- Compact Single-Row Workspace Bar -->
        <div class="flex flex-col gap-3 rounded-xl border border-edge bg-panel px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <div class="flex items-center gap-2.5">
                    <span class="text-sm font-bold tracking-tight text-copy truncate">{{ $tenantName }}</span>
                    <span class="hidden sm:inline-block text-copy-faint">/</span>
                    <span class="text-xs font-medium text-copy-sub truncate">{{ $tenantType }} · Production Console</span>
                </div>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.knowledge-base') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-accent-red px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-accent-red-hover">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Upload Document
                </a>
                <a href="{{ route('admin.chat') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-edge bg-panel-alt px-3.5 py-2 text-xs font-semibold text-copy transition hover:border-edge-strong hover:bg-panel-hover">
                    <svg class="h-4 w-4 text-copy-sub" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                    </svg>
                    Chat Queue
                </a>
                <a href="{{ route('chat.demo') }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-xl border border-edge bg-panel-alt px-3 py-2 text-xs font-semibold text-copy-sub transition hover:border-edge-strong hover:bg-panel-hover hover:text-copy">
                    <svg class="h-4 w-4 text-copy-muted" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    Playground
                </a>
            </div>
        </div>

        <!-- 4 Neutral-First KPI Metric Cards -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- 1. Answered Queries -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums">{{ $kpis[0]['value'] }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">{{ $kpis[0]['label'] }}</div>
                </div>
            </div>

            <!-- 2. Unanswered Queries -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums">{{ $kpis[1]['value'] }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">{{ $kpis[1]['label'] }}</div>
                </div>
            </div>

            <!-- 3. Human Routed Queries -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums">{{ $kpis[2]['value'] }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">{{ $kpis[2]['label'] }}</div>
                </div>
            </div>

            <!-- 4. Knowledge Base Files -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums">{{ $kpis[3]['value'] }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">{{ $kpis[3]['label'] }}</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid gap-6 xl:grid-cols-[1.6fr_1fr]">

            <!-- Left Column: AI Distribution & Operational Modules -->
            <div class="space-y-6">

                <!-- AI Resolution & Routing Distribution Bar -->
                <div class="rounded-xl border border-edge bg-panel p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-copy">Query Resolution Breakdown</h2>
                            <p class="text-xs text-copy-muted mt-0.5">Automated AI vs human operator routing</p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-xl border border-edge bg-panel-alt px-2.5 py-1 text-xs font-semibold text-copy tabular-nums">
                            {{ $totalQueries > 0 ? $aiRate . '% AI Automated' : '0 Queries Recorded' }}
                        </span>
                    </div>

                    <!-- Progress Distribution Segment -->
                    <div class="mt-5 h-3 w-full overflow-hidden rounded-full bg-panel-alt flex">
                        <div style="width: {{ $aiRate }}%" class="h-full bg-accent-red transition-all duration-500" title="AI Answered: {{ $aiRate }}%"></div>
                        <div style="width: {{ $humanRate }}%" class="h-full bg-slate-500 transition-all duration-500" title="Human Routed: {{ $humanRate }}%"></div>
                        <div style="width: {{ $unansweredRate }}%" class="h-full bg-slate-300 dark:bg-slate-700 transition-all duration-500" title="Unanswered: {{ $unansweredRate }}%"></div>
                    </div>

                    <!-- Legend Stats -->
                    <div class="mt-4 grid grid-cols-3 gap-2 pt-3 border-t border-edge text-center sm:text-left">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-accent-red"></span>
                            <div>
                                <span class="text-xs font-bold text-copy tabular-nums">{{ $answeredNum }}</span>
                                <span class="block text-[10px] font-semibold text-copy-muted uppercase">AI Answered</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-slate-500"></span>
                            <div>
                                <span class="text-xs font-bold text-copy tabular-nums">{{ $humanRoutedNum }}</span>
                                <span class="block text-[10px] font-semibold text-copy-muted uppercase">Human Routed</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-slate-300 dark:bg-slate-700"></span>
                            <div>
                                <span class="text-xs font-bold text-copy tabular-nums">{{ $unansweredNum }}</span>
                                <span class="block text-[10px] font-semibold text-copy-muted uppercase">Unanswered</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fast Action Modules Grid (Neutral-First) -->
                <div>
                    <div class="flex items-center justify-between mb-3 px-1">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-copy-muted">Operational Modules</h2>
                        <span class="text-xs font-medium text-copy-faint tabular-nums">5 Modules Ready</span>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($modules as $module)
                            <a href="{{ $module['href'] }}"
                                @if (!empty($module['external'])) target="_blank" rel="noopener noreferrer" @endif
                                class="group flex items-center justify-between rounded-xl border border-edge bg-panel p-4 transition hover:border-edge-strong hover:bg-panel-alt">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub transition-colors group-hover:border-accent-red-border group-hover:bg-accent-red-soft group-hover:text-accent-red">
                                        @if ($module['icon'] === 'kb')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                            </svg>
                                        @elseif ($module['icon'] === 'chat')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                            </svg>
                                        @elseif ($module['icon'] === 'analytics')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                            </svg>
                                        @elseif ($module['icon'] === 'widget')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                                            </svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-copy truncate">{{ $module['title'] }}</h3>
                                        <p class="text-xs text-copy-muted truncate">{{ $module['subtitle'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="hidden sm:inline-flex rounded-full border border-edge bg-panel-alt px-2 py-0.5 text-[10px] font-semibold text-copy-muted">
                                        {{ $module['badge'] }}
                                    </span>
                                    @if (!empty($module['external']))
                                        <svg class="h-4 w-4 text-copy-muted transition group-hover:text-copy" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                        </svg>
                                    @else
                                        <svg class="h-4 w-4 text-copy-muted transition group-hover:translate-x-0.5 group-hover:text-copy" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Timeline & System Health -->
            <div class="space-y-6">

                <!-- System Health Indicator Widget -->
                <div class="rounded-xl border border-edge bg-panel p-5">
                    @php
                        $engineOk = $systemHealth['ai_engine_ok'] ?? true;
                    @endphp
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-copy-muted">System Status</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                            style="background-color: {{ $engineOk ? 'var(--status-ok-bg)' : 'var(--status-warn-bg)' }}; border-color: {{ $engineOk ? 'var(--status-ok-border)' : 'var(--status-warn-border)' }}; color: {{ $engineOk ? 'var(--status-ok-text)' : 'var(--status-warn-text)' }};">
                            <span class="h-1.5 w-1.5 rounded-full" style="background-color: {{ $engineOk ? 'var(--status-ok-text)' : 'var(--status-warn-text)' }};"></span>
                            {{ $engineOk ? 'All Systems Optimal' : 'Attention Needed' }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between py-1.5 border-b border-edge">
                            <span class="text-copy-sub">AI Assistant Engine</span>
                            <span class="font-semibold text-copy">{{ $systemHealth['ai_engine'] ?? 'Online · RAG Active' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1.5 border-b border-edge">
                            <span class="text-copy-sub">Knowledge Ingestion</span>
                            <span class="font-semibold text-copy">{{ $systemHealth['ingestion'] ?? 'Synchronized' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1.5 border-b border-edge">
                            <span class="text-copy-sub">Avg Response Time</span>
                            <span class="font-semibold text-copy tabular-nums">{{ $systemHealth['avg_response'] ?? '< 1.5s' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1.5">
                            <span class="text-copy-sub">Active Staff Online</span>
                            <span class="font-semibold text-copy tabular-nums">{{ $systemHealth['online_staff'] ?? 0 }} Staff Active</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Timeline -->
                <div class="rounded-xl border border-edge bg-panel p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-copy">Recent Activity</h2>
                        <span class="text-xs font-medium text-copy-faint">Realtime</span>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($recentActivities as $activity)
                            <div class="flex items-start gap-3 rounded-xl border border-edge bg-panel-alt p-3 transition hover:bg-panel-hover">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub text-xs font-semibold">
                                    {{ strtoupper(substr($activity->user?->name ?? 'SYS', 0, 2)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold text-copy truncate">{{ $activity->event }}</div>
                                    <div class="mt-0.5 text-[11px] text-copy-muted truncate">
                                        {{ $activity->file_name ? 'File: '.$activity->file_name : 'By: '.($activity->user?->name ?? 'System') }}
                                    </div>
                                </div>
                                <span class="text-[10px] font-medium text-copy-faint shrink-0 tabular-nums">
                                    {{ $activity->created_at->diffForHumans(null, true, true) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-6 text-copy-muted">
                                <svg class="mx-auto h-8 w-8 text-copy-faint mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <p class="text-xs font-semibold text-copy">No recent activity</p>
                                <p class="text-[11px] text-copy-faint mt-0.5">Logged actions will appear here.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
