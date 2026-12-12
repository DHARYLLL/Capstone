@extends('layouts.admin')

@section('page_title', 'Reporting & Analytics')
@section('breadcrumbs', 'Admin / Analytics')

@section('content')
<div class="space-y-6">
    {{-- Compact Toolbar Row --}}
    <div class="flex flex-col gap-3 rounded-xl border border-edge bg-panel px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs font-medium text-copy-sub">
            Live telemetry across automated AI resolution, operator escalations, customer satisfaction, and query intent patterns.
        </p>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <form method="GET" action="{{ route('admin.analytics') }}" class="flex items-center gap-2">
                <label for="analytics-range-select" class="text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Timeline</label>
                <select id="analytics-range-select" name="range" onchange="this.form.submit()"
                    class="rounded-xl border border-edge bg-panel-alt px-3.5 py-2 text-xs font-semibold text-copy transition focus:border-accent-red focus:outline-none">
                    @foreach ($rangeOptions as $rangeKey => $rangeLabel)
                        <option value="{{ $rangeKey }}" @selected($range === $rangeKey)>{{ $rangeLabel }}</option>
                    @endforeach
                </select>
            </form>

            <button type="button" onclick="exportAnalyticsData()"
                class="inline-flex items-center gap-2 rounded-xl border border-edge bg-panel-alt px-3.5 py-2 text-xs font-semibold text-copy transition hover:border-edge-strong hover:bg-panel-hover active:scale-95">
                <svg class="h-4 w-4 text-copy-sub" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Report (CSV)
            </button>
        </div>
    </div>

    {{-- Top KPI Metric Cards Grid --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $metricIcons = [
                'Answered' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
                'Unanswered' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />',
                'Human-routed' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />',
                'Avg response' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
            ];
        @endphp

        @foreach ($metrics as $metric)
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition hover:border-edge-strong">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        {!! $metricIcons[$metric['label']] ?? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />' !!}
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy leading-tight tabular-nums">{{ $metric['value'] }}</div>
                    <div class="text-xs font-semibold text-copy-muted uppercase tracking-wider mt-0.5 truncate">{{ $metric['label'] }}</div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- Interactive Charts Row 1: Volume Trends & Resolution Breakdown --}}
    <section class="grid gap-6 lg:grid-cols-3">
        {{-- Volume Trends Chart (2 cols) --}}
        <div class="rounded-xl border border-edge bg-panel p-5 sm:p-6 lg:col-span-2">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-edge pb-4">
                <div>
                    <h2 class="text-base font-bold text-copy">Query Volume &amp; AI Deflection</h2>
                    <p class="text-xs text-copy-muted mt-0.5">Traffic breakdown comparing AI-answered queries vs operator handoffs ({{ $rangeOptions[$range] }})</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold text-copy-sub">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-accent-red"></span> AI Automated
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-500"></span> Human Operator
                    </span>
                </div>
            </div>
            <div class="mt-5 h-72 w-full">
                <canvas id="queryVolumeChart"></canvas>
            </div>
        </div>

        {{-- Resolution Breakdown Doughnut (1 col) --}}
        <div class="rounded-xl border border-edge bg-panel p-5 sm:p-6 flex flex-col justify-between">
            <div class="border-b border-edge pb-4">
                <h2 class="text-base font-bold text-copy">Fulfillment Ratio</h2>
                <p class="text-xs text-copy-muted mt-0.5">Distribution of bot resolution vs escalation</p>
            </div>

            <div class="relative my-4 flex items-center justify-center h-52">
                @if ($fulfillmentRatio['totalInteractions'] > 0)
                    <canvas id="resolutionRatioChart"></canvas>
                @else
                    <div class="text-center text-xs text-copy-muted">
                        <p class="font-bold text-copy">No interactions yet</p>
                        <p class="mt-1">Fulfillment distribution appears once chats start.</p>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-edge text-center">
                <div class="rounded-xl border border-edge bg-panel-alt p-3">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Total Interactions</div>
                    <div class="text-xl font-bold text-copy mt-1 tabular-nums">
                        {{ number_format($fulfillmentRatio['totalInteractions']) }}
                    </div>
                </div>
                <div class="rounded-xl border border-accent-red-border bg-accent-red-soft p-3">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-accent-red">Deflection Rate</div>
                    <div class="text-xl font-bold text-accent-red mt-1 tabular-nums">
                        {{ $fulfillmentRatio['deflectionRate'] }}%
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Charts Row 2: Customer Intent Distribution & Satisfaction --}}
    <section class="grid gap-6 lg:grid-cols-2">
        {{-- Top Query Intent Distribution --}}
        <div class="rounded-xl border border-edge bg-panel p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3 border-b border-edge pb-4">
                <div>
                    <h2 class="text-base font-bold text-copy">Top Query Intent Distribution</h2>
                    <p class="text-xs text-copy-muted mt-0.5">Classified customer queries in {{ strtolower($rangeOptions[$range]) }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if ($unclassifiedIntentCount > 0)
                        <span class="rounded-full bg-panel-alt border border-edge px-2.5 py-0.5 text-[11px] font-semibold text-copy-sub tabular-nums">
                            {{ number_format($unclassifiedIntentCount) }} unclassified
                        </span>
                    @endif
                    <span class="rounded-full bg-panel-alt border border-edge px-3 py-0.5 text-xs font-semibold text-copy-sub">Categorized</span>
                </div>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($intentDistribution as $intent)
                    <div class="rounded-xl border border-edge bg-panel-alt p-3.5 transition hover:border-edge-strong hover:bg-panel-hover">
                        <div class="flex justify-between items-center text-xs font-semibold text-copy mb-2 gap-2">
                            <span class="flex items-center gap-2 min-w-0 truncate">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-accent-red"></span>
                                <span class="truncate">{{ $intent['intent'] }}</span>
                            </span>
                            <span class="font-mono text-copy-sub font-semibold tabular-nums shrink-0">{{ $intent['total'] }} queries ({{ $intent['percentage'] }}%)</span>
                        </div>
                        <div class="w-full bg-panel h-2 rounded-full overflow-hidden border border-edge">
                            <div class="bg-accent-red h-full rounded-full transition-all duration-500" style="width: {{ $intent['percentage'] }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl border border-edge bg-panel-alt text-copy-sub mb-3">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-copy">No intent classifications recorded yet</p>
                        <p class="text-xs text-copy-muted mt-1">Customer messages sent through the AI assistant populate intent clusters here.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Satisfaction & Operational Insights --}}
        <div class="space-y-6">
            {{-- CSAT Sentiment Card --}}
            <div class="rounded-xl border border-edge bg-panel p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3 border-b border-edge pb-4">
                    <div>
                        <h2 class="text-base font-bold text-copy">Customer Satisfaction (CSAT)</h2>
                        <p class="text-xs text-copy-muted mt-0.5">User feedback recorded in {{ strtolower($rangeOptions[$range]) }}</p>
                    </div>
                    @if ($feedbackStats['positivePercent'] !== null)
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-0.5 text-xs font-semibold tabular-nums"
                            style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                            <span class="h-1.5 w-1.5 rounded-full" style="background-color: var(--status-ok-text);"></span>
                            {{ $feedbackStats['positivePercent'] }}% Positive
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-panel-alt border border-edge px-3 py-0.5 text-xs font-semibold text-copy-sub">
                            No Ratings Yet
                        </span>
                    @endif
                </div>

                <div class="mt-5 grid grid-cols-2 gap-4">
                    <div class="rounded-xl border border-edge bg-panel-alt p-4 flex items-center gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel text-copy-sub">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-copy tabular-nums">{{ number_format($feedbackStats['like']) }}</div>
                            <div class="text-xs font-semibold text-copy-sub">Helpful Answers</div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-edge bg-panel-alt p-4 flex items-center gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-edge bg-panel text-copy-sub">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.498 15.25H4.372c-1.026 0-1.945-.694-2.054-1.715a12.137 12.137 0 0 1-.068-1.285c0-2.848.992-5.464 2.649-7.521C5.287 4.247 5.886 4 6.504 4h4.016a4.5 4.5 0 0 1 1.423.23l3.114 1.04a4.5 4.5 0 0 0 1.423.23h1.294M7.498 15.25c.618 0 .991.724.725 1.282A7.471 7.471 0 0 0 7.5 19.75 2.25 2.25 0 0 0 9.75 22a.75.75 0 0 0 .75-.75v-.633c0-.573.11-1.14.322-1.672.304-.76.93-1.33 1.653-1.715a9.04 9.04 0 0 0 2.86-2.4c.498-.634 1.226-1.08 2.032-1.08h.384m-10.253 1.5H9.7m8.075-9.75c.01.05.027.1.05.148.593 1.2.925 2.55.925 3.977 0 1.487-.36 2.89-.999 4.125m.023-8.25c-.076-.365.183-.75.575-.75h.908c.889 0 1.713.518 1.972 1.368.339 1.11.521 2.287.521 3.507 0 1.553-.295 3.036-.831 4.398-.306.774-1.086 1.227-1.918 1.227h-1.053c-.472 0-.745-.556-.5-.96a8.95 8.95 0 0 0 .303-.54" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-copy tabular-nums">{{ number_format($feedbackStats['dislike']) }}</div>
                            <div class="text-xs font-semibold text-copy-sub">Needs Improvement</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Operational Patterns & Insights --}}
            <div class="rounded-xl border border-edge bg-panel p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-copy">Operational Intelligence</h2>
                        <p class="text-xs text-copy-muted mt-0.5">Live heuristics derived from recorded telemetry</p>
                    </div>
                    <a href="{{ route('admin.knowledge-deficits') }}"
                        class="rounded-xl border border-edge bg-panel-alt px-3 py-1.5 text-xs font-semibold text-copy transition hover:border-edge-strong hover:bg-panel-hover tabular-nums shrink-0">
                        {{ number_format($openDeficitsCount) }} Open Gaps →
                    </a>
                </div>

                <div class="mt-4 space-y-3 text-xs">
                    <div class="flex items-start gap-3 rounded-xl border border-edge bg-panel-alt p-3.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-copy text-sm">Peak Traffic Window</div>
                            <p class="text-copy-sub mt-0.5">{{ $operationalInsights['peakWindow'] }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-xl border border-edge bg-panel-alt p-3.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel text-copy-sub">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-copy text-sm">Top Escalated Intent</div>
                            <p class="text-copy-sub mt-0.5">{{ $operationalInsights['escalationInsight'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Recent Negative Feedback Drill-Down --}}
    <section class="rounded-xl border border-edge bg-panel p-5 sm:p-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-edge pb-4">
            <div>
                <h2 class="text-base font-bold text-copy">Recent Unhelpful Feedback</h2>
                <p class="text-xs text-copy-muted mt-0.5">Latest bot responses marked unhelpful, with customer notes and gap status</p>
            </div>
            <a href="{{ route('admin.knowledge-deficits') }}"
                class="inline-flex items-center gap-1.5 rounded-xl border border-edge bg-panel-alt px-3 py-1.5 text-xs font-semibold text-copy transition hover:border-accent-red-border hover:text-accent-red">
                Manage Knowledge Gaps
            </a>
        </div>

        <div class="mt-4 space-y-3">
            @forelse ($recentNegativeFeedbacks as $item)
                <div class="rounded-xl border border-edge bg-panel-alt p-4 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full border border-edge bg-panel px-2.5 py-0.5 text-[10px] font-semibold text-copy-sub">{{ $item['business_unit'] }}</span>
                            @if ($item['deficit_status'])
                                @php
                                    $isResolved = $item['deficit_status'] === 'resolved';
                                @endphp
                                <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase"
                                    style="background-color: {{ $isResolved ? 'var(--status-ok-bg)' : 'var(--status-err-bg)' }}; border-color: {{ $isResolved ? 'var(--status-ok-border)' : 'var(--status-err-border)' }}; color: {{ $isResolved ? 'var(--status-ok-text)' : 'var(--status-err-text)' }};">
                                    Gap: {{ $item['deficit_status'] }}
                                </span>
                            @endif
                            <span class="text-[11px] text-copy-muted">{{ $item['created_at']?->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs font-bold text-copy">Q: {{ $item['customer_query'] }}</p>
                        @if ($item['comment'])
                            <p class="text-xs text-accent-red">Customer note: "{{ $item['comment'] }}"</p>
                        @endif
                        <p class="text-[11px] text-copy-sub line-clamp-2">Bot reply: {{ $item['bot_reply'] }}</p>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-copy-muted">
                    No unhelpful feedback recorded in {{ strtolower($rangeOptions[$range]) }}.
                </div>
            @endforelse
        </div>
    </section>
</div>

{{-- Chart.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const volumeChartData = @json($volumeChart);
        const fulfillmentData = @json($fulfillmentRatio);

        function readThemeTokens() {
            const styles = getComputedStyle(document.documentElement);
            const isDark = document.documentElement.getAttribute('data-theme') !== 'light';
            return {
                bgSurface: styles.getPropertyValue('--bg-surface').trim() || '#14181F',
                borderLine: styles.getPropertyValue('--border-line').trim() || '#232934',
                textMain: styles.getPropertyValue('--text-main').trim() || '#F0EDE8',
                textSub: styles.getPropertyValue('--text-sub').trim() || '#9AA0AB',
                textMuted: styles.getPropertyValue('--text-muted').trim() || '#6B7280',
                brandRed: styles.getPropertyValue('--brand-red').trim() || '#E8312B',
                slateMid: '#64748B',
                slateSoft: isDark ? '#334155' : '#CBD5E1',
            };
        }

        function colorWithAlpha(color, alpha) {
            const c = color.trim();
            if (c.startsWith('#')) {
                const hex = c.slice(1);
                const full = hex.length === 3 ? hex.split('').map(ch => ch + ch).join('') : hex;
                const num = parseInt(full, 16);
                if (!Number.isNaN(num)) {
                    const r = (num >> 16) & 255;
                    const g = (num >> 8) & 255;
                    const b = num & 255;
                    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
                }
            }
            const rgbMatch = c.match(/^rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
            if (rgbMatch) {
                return `rgba(${rgbMatch[1]}, ${rgbMatch[2]}, ${rgbMatch[3]}, ${alpha})`;
            }
            return c;
        }

        let volumeChart = null;
        let ratioChart = null;

        function buildVolumeGradients(ctx, tokens) {
            const gradientRed = ctx.createLinearGradient(0, 0, 0, 300);
            gradientRed.addColorStop(0, colorWithAlpha(tokens.brandRed, 0.28));
            gradientRed.addColorStop(1, colorWithAlpha(tokens.brandRed, 0.0));

            const gradientSlate = ctx.createLinearGradient(0, 0, 0, 300);
            gradientSlate.addColorStop(0, colorWithAlpha(tokens.slateMid, 0.22));
            gradientSlate.addColorStop(1, colorWithAlpha(tokens.slateMid, 0.0));

            return { gradientRed, gradientSlate };
        }

        let tokens = readThemeTokens();

        const ctxVolume = document.getElementById('queryVolumeChart');
        if (ctxVolume) {
            const ctx2d = ctxVolume.getContext('2d');
            const { gradientRed, gradientSlate } = buildVolumeGradients(ctx2d, tokens);

            volumeChart = new Chart(ctxVolume, {
                type: 'line',
                data: {
                    labels: volumeChartData.labels || [],
                    datasets: [
                        {
                            label: 'AI Automated Queries',
                            data: volumeChartData.aiSeries || [],
                            borderColor: tokens.brandRed,
                            borderWidth: 2.5,
                            backgroundColor: gradientRed,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: tokens.brandRed,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Human Operator Handled',
                            data: volumeChartData.humanSeries || [],
                            borderColor: tokens.slateMid,
                            borderWidth: 2,
                            backgroundColor: gradientSlate,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: tokens.slateMid,
                            pointHoverRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: tokens.bgSurface,
                            borderColor: tokens.borderLine,
                            borderWidth: 1,
                            padding: 12,
                            titleColor: tokens.textMain,
                            bodyColor: tokens.textSub,
                            cornerRadius: 12,
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: tokens.textMuted, font: { family: 'Inter', size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: tokens.borderLine },
                            ticks: { color: tokens.textMuted, precision: 0, font: { family: 'Inter', size: 11 } }
                        }
                    }
                }
            });
        }

        const ctxRatio = document.getElementById('resolutionRatioChart');
        if (ctxRatio) {
            ratioChart = new Chart(ctxRatio, {
                type: 'doughnut',
                data: {
                    labels: ['AI Resolved', 'Human Escalated', 'Unresolved'],
                    datasets: [{
                        data: [
                            fulfillmentData.aiResolved || 0,
                            fulfillmentData.humanEscalated || 0,
                            fulfillmentData.unresolved || 0
                        ],
                        backgroundColor: [tokens.brandRed, tokens.slateMid, tokens.slateSoft],
                        borderWidth: 2,
                        borderColor: tokens.bgSurface,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '76%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                font: { family: 'Inter', size: 11, weight: '600' },
                                color: tokens.textSub
                            }
                        },
                        tooltip: {
                            backgroundColor: tokens.bgSurface,
                            borderColor: tokens.borderLine,
                            borderWidth: 1,
                            padding: 10,
                            titleColor: tokens.textMain,
                            bodyColor: tokens.textSub,
                            cornerRadius: 10,
                        }
                    }
                }
            });
        }

        function syncChartsToTheme() {
            const next = readThemeTokens();

            if (volumeChart) {
                const { gradientRed, gradientSlate } = buildVolumeGradients(volumeChart.ctx, next);
                volumeChart.data.datasets[0].borderColor = next.brandRed;
                volumeChart.data.datasets[0].pointBackgroundColor = next.brandRed;
                volumeChart.data.datasets[0].backgroundColor = gradientRed;
                volumeChart.data.datasets[1].borderColor = next.slateMid;
                volumeChart.data.datasets[1].pointBackgroundColor = next.slateMid;
                volumeChart.data.datasets[1].backgroundColor = gradientSlate;

                volumeChart.options.plugins.tooltip.backgroundColor = next.bgSurface;
                volumeChart.options.plugins.tooltip.borderColor = next.borderLine;
                volumeChart.options.plugins.tooltip.titleColor = next.textMain;
                volumeChart.options.plugins.tooltip.bodyColor = next.textSub;

                volumeChart.options.scales.x.ticks.color = next.textMuted;
                volumeChart.options.scales.y.grid.color = next.borderLine;
                volumeChart.options.scales.y.ticks.color = next.textMuted;
                volumeChart.update();
            }

            if (ratioChart) {
                ratioChart.data.datasets[0].backgroundColor = [next.brandRed, next.slateMid, next.slateSoft];
                ratioChart.data.datasets[0].borderColor = next.bgSurface;
                ratioChart.options.plugins.legend.labels.color = next.textSub;
                ratioChart.options.plugins.tooltip.backgroundColor = next.bgSurface;
                ratioChart.options.plugins.tooltip.borderColor = next.borderLine;
                ratioChart.options.plugins.tooltip.titleColor = next.textMain;
                ratioChart.options.plugins.tooltip.bodyColor = next.textSub;
                ratioChart.update();
            }
        }

        document.documentElement.addEventListener('projectred:themechange', syncChartsToTheme);
    });

    function exportAnalyticsData() {
        const rows = [
            ["Timeline", @json($rangeOptions[$range])],
            ["Metric", "Value"],
            @foreach ($metrics as $metric)
                [@json($metric['label']), @json($metric['value'])],
            @endforeach
            ["Total Interactions", @json($fulfillmentRatio['totalInteractions'])],
            ["Deflection Rate (%)", @json($fulfillmentRatio['deflectionRate'].'%')],
            ["Helpful Feedback (Likes)", @json($feedbackStats['like'])],
            ["Unhelpful Feedback (Dislikes)", @json($feedbackStats['dislike'])],
            ["CSAT Positive (%)", @json($feedbackStats['positivePercent'] === null ? 'N/A' : $feedbackStats['positivePercent'].'%')],
            ["Open Knowledge Gaps", @json($openDeficitsCount)],
            ["Unclassified Intents", @json($unclassifiedIntentCount)],
            @foreach ($intentDistribution as $intent)
                [@json('Intent: '.$intent['intent']), @json($intent['total'].' ('.$intent['percentage'].'%)')],
            @endforeach
        ];

        const csvContent = "data:text/csv;charset=utf-8," + rows.map(row => row.map(v => `"${String(v).replace(/"/g, '""')}"`).join(",")).join("\n");
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "analytics_report_" + @json($range) + "_" + new Date().toISOString().slice(0, 10) + ".csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endsection
