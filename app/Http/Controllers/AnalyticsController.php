<?php

namespace App\Http\Controllers;

use App\Models\ChatFeedback;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\KnowledgeDeficit;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    private const RANGE_OPTIONS = [
        'all' => 'All Time',
        '7' => 'Last 7 Days',
        '30' => 'Last 30 Days',
        '90' => 'Last 90 Days (Quarter)',
        '365' => 'Last 12 Months',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user() ?? Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $companyId = $user->company_id;
        abort_unless($companyId, 403);

        $requestedRange = $request->string('range')->value() ?: $request->string('days')->value() ?: 'all';
        $range = array_key_exists($requestedRange, self::RANGE_OPTIONS) ? $requestedRange : 'all';
        $since = $this->resolveSinceDate($range);

        $customerMessages = $this->scopedCustomerMessages($companyId, $since);

        $answered = (clone $customerMessages)
            ->whereExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('chat_messages as bot')
                    ->whereColumn('bot.chat_session_id', 'chat_messages.chat_session_id')
                    ->where('bot.sender_type', 'bot')
                    ->whereColumn('bot.id', '>', 'chat_messages.id')
                    ->whereNotExists(function ($nestedQuery): void {
                        $nestedQuery->selectRaw('1')
                            ->from('chat_messages as intermediate')
                            ->whereColumn(
                                'intermediate.chat_session_id',
                                'chat_messages.chat_session_id'
                            )
                            ->whereColumn('intermediate.id', '>', 'chat_messages.id')
                            ->whereColumn('intermediate.id', '<', 'bot.id');
                    });
            })
            ->count();

        $totalCustomerQueries = (clone $customerMessages)->count();
        $unanswered = max(0, $totalCustomerQueries - $answered);

        $humanRouted = ChatSession::query()
            ->where('company_id', $companyId)
            ->whereNotNull('handed_off_at')
            ->when($since, fn (Builder $query) => $query->where('handed_off_at', '>=', $since))
            ->count();

        $averageResponseSeconds = $this->averageResponseSeconds($companyId, $since);

        $feedbackCounts = ChatFeedback::query()
            ->whereHas('chatMessage.chatSession', fn (Builder $query) => $query->where('company_id', $companyId))
            ->when($since, fn (Builder $query) => $query->where('created_at', '>=', $since))
            ->select('rating', DB::raw('COUNT(*) as total'))
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $likes = (int) ($feedbackCounts['like'] ?? 0);
        $dislikes = (int) ($feedbackCounts['dislike'] ?? 0);
        $totalFeedback = $likes + $dislikes;
        $positivePercent = $totalFeedback > 0 ? round(($likes / $totalFeedback) * 100, 1) : null;

        [$intentDistribution, $unclassifiedIntentCount] = $this->intentDistribution($companyId, $since);

        $totalFulfillment = $answered + $humanRouted + $unanswered;
        $deflectionDenominator = $answered + $humanRouted;
        $deflectionRate = $deflectionDenominator > 0
            ? round(($answered / $deflectionDenominator) * 100, 1)
            : 0.0;

        $openDeficitsCount = KnowledgeDeficit::query()
            ->where('company_id', $companyId)
            ->where('status', 'open')
            ->when($since, fn (Builder $query) => $query->where('flagged_at', '>=', $since))
            ->count();

        return view('admin.analytics', [
            'range' => $range,
            'rangeOptions' => self::RANGE_OPTIONS,
            'metrics' => [
                ['label' => 'Answered', 'value' => number_format($answered), 'trend' => null],
                ['label' => 'Unanswered', 'value' => number_format($unanswered), 'trend' => null],
                ['label' => 'Human-routed', 'value' => number_format($humanRouted), 'trend' => null],
                [
                    'label' => 'Avg response',
                    'value' => $averageResponseSeconds === null
                        ? 'N/A'
                        : round($averageResponseSeconds, 1).'s',
                    'trend' => null,
                ],
            ],
            'fulfillmentRatio' => [
                'aiResolved' => $answered,
                'humanEscalated' => $humanRouted,
                'unresolved' => $unanswered,
                'totalInteractions' => $totalFulfillment,
                'deflectionRate' => $deflectionRate,
            ],
            'volumeChart' => $this->buildVolumeChart($companyId, $range, $since),
            'feedbackStats' => [
                'like' => $likes,
                'dislike' => $dislikes,
                'total' => $totalFeedback,
                'positivePercent' => $positivePercent,
            ],
            'intentDistribution' => $intentDistribution,
            'unclassifiedIntentCount' => $unclassifiedIntentCount,
            'operationalInsights' => $this->buildOperationalInsights($companyId, $since, $openDeficitsCount),
            'recentNegativeFeedbacks' => $this->recentNegativeFeedbacks($companyId, $since),
            'openDeficitsCount' => $openDeficitsCount,
        ]);
    }

    private function resolveSinceDate(string $range): ?CarbonInterface
    {
        return match ($range) {
            '7' => now()->subDays(6)->startOfDay(),
            '30' => now()->subDays(29)->startOfDay(),
            '90' => now()->subDays(89)->startOfDay(),
            '365' => now()->subDays(364)->startOfDay(),
            default => null,
        };
    }

    private function scopedCustomerMessages(int $companyId, ?CarbonInterface $since): Builder
    {
        return ChatMessage::query()
            ->whereHas('chatSession', fn (Builder $query) => $query->where('company_id', $companyId))
            ->where('sender_type', 'customer')
            ->when($since, fn (Builder $query) => $query->where('created_at', '>=', $since));
    }

    private function averageResponseSeconds(int $companyId, ?CarbonInterface $since): ?float
    {
        $driver = DB::connection()->getDriverName();
        $diffExpression = match ($driver) {
            'pgsql' => 'AVG(EXTRACT(EPOCH FROM (next_created_at - created_at))) AS average_seconds',
            'sqlite' => 'AVG((julianday(next_created_at) - julianday(created_at)) * 86400.0) AS average_seconds',
            default => 'AVG(TIMESTAMPDIFF(SECOND, created_at, next_created_at)) AS average_seconds',
        };

        $subQuery = DB::table('chat_messages')
            ->join('chat_sessions', 'chat_sessions.id', '=', 'chat_messages.chat_session_id')
            ->select([
                'chat_messages.chat_session_id',
                'chat_messages.id',
                'chat_messages.sender_type',
                'chat_messages.created_at',
                DB::raw('LEAD(chat_messages.sender_type) OVER (PARTITION BY chat_messages.chat_session_id ORDER BY chat_messages.id) AS next_sender_type'),
                DB::raw('LEAD(chat_messages.created_at) OVER (PARTITION BY chat_messages.chat_session_id ORDER BY chat_messages.id) AS next_created_at'),
            ])
            ->where('chat_sessions.company_id', $companyId);

        if ($since) {
            $subQuery->where('chat_messages.created_at', '>=', $since);
        }

        $average = DB::query()
            ->fromSub($subQuery, 'message_pairs')
            ->where('sender_type', 'customer')
            ->where('next_sender_type', 'bot')
            ->whereNotNull('next_created_at')
            ->whereColumn('next_created_at', '>=', 'created_at')
            ->selectRaw($diffExpression)
            ->value('average_seconds');

        return $average === null ? null : max(0.0, (float) $average);
    }

    /**
     * @return array{0: Collection<int, array<string, mixed>>, 1: int}
     */
    private function intentDistribution(int $companyId, ?CarbonInterface $since): array
    {
        if (! Schema::hasColumn('chat_messages', 'intent')) {
            return [collect(), 0];
        }

        $baseQuery = $this->scopedCustomerMessages($companyId, $since);

        $unclassifiedCount = (clone $baseQuery)
            ->whereNull('intent')
            ->count();

        $classifiedTotal = (clone $baseQuery)
            ->whereNotNull('intent')
            ->count();

        if ($classifiedTotal === 0) {
            return [collect(), $unclassifiedCount];
        }

        $distribution = (clone $baseQuery)
            ->select('intent', DB::raw('COUNT(*) as total'))
            ->whereNotNull('intent')
            ->groupBy('intent')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row): array => [
                'intent' => $row->intent,
                'total' => (int) $row->total,
                'percentage' => round(((int) $row->total / $classifiedTotal) * 100, 1),
            ]);

        return [$distribution, $unclassifiedCount];
    }

    /**
     * @return array{labels: list<string>, aiSeries: list<int>, humanSeries: list<int>}
     */
    private function buildVolumeChart(int $companyId, string $range, ?CarbonInterface $since): array
    {
        $customerTimestamps = $this->scopedCustomerMessages($companyId, $since)
            ->whereExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('chat_messages as bot')
                    ->whereColumn('bot.chat_session_id', 'chat_messages.chat_session_id')
                    ->where('bot.sender_type', 'bot')
                    ->whereColumn('bot.id', '>', 'chat_messages.id');
            })
            ->pluck('created_at');

        $handoffTimestamps = ChatSession::query()
            ->where('company_id', $companyId)
            ->whereNotNull('handed_off_at')
            ->when($since, fn (Builder $query) => $query->where('handed_off_at', '>=', $since))
            ->pluck('handed_off_at');

        $useMonthlyBuckets = $range === '365';
        if ($range === 'all') {
            $earliest = collect([$customerTimestamps->min(), $handoffTimestamps->min()])
                ->filter()
                ->map(fn ($ts) => Carbon::parse($ts))
                ->sort()
                ->first();

            $useMonthlyBuckets = $earliest !== null && $earliest->diffInDays(now()) > 90;
        }

        if ($useMonthlyBuckets) {
            $startMonth = $since
                ? Carbon::parse($since)->startOfMonth()
                : (collect([$customerTimestamps->min(), $handoffTimestamps->min()])
                    ->filter()
                    ->map(fn ($ts) => Carbon::parse($ts)->startOfMonth())
                    ->sort()
                    ->first() ?? now()->subMonths(5)->startOfMonth());

            $endMonth = now()->startOfMonth();
            $buckets = [];
            $cursor = $startMonth->copy();
            while ($cursor->lte($endMonth)) {
                $key = $cursor->format('Y-m');
                $buckets[$key] = ['label' => $cursor->format('M Y'), 'ai' => 0, 'human' => 0];
                $cursor->addMonth();
            }

            foreach ($customerTimestamps as $ts) {
                $key = Carbon::parse($ts)->format('Y-m');
                if (isset($buckets[$key])) {
                    $buckets[$key]['ai']++;
                }
            }
            foreach ($handoffTimestamps as $ts) {
                $key = Carbon::parse($ts)->format('Y-m');
                if (isset($buckets[$key])) {
                    $buckets[$key]['human']++;
                }
            }

            return [
                'labels' => array_column($buckets, 'label'),
                'aiSeries' => array_column($buckets, 'ai'),
                'humanSeries' => array_column($buckets, 'human'),
            ];
        }

        $startDay = $since
            ? Carbon::parse($since)->startOfDay()
            : (collect([$customerTimestamps->min(), $handoffTimestamps->min()])
                ->filter()
                ->map(fn ($ts) => Carbon::parse($ts)->startOfDay())
                ->sort()
                ->first() ?? now()->subDays(6)->startOfDay());

        if ($startDay->gt(now()->subDays(6)->startOfDay()) && $range === 'all') {
            $startDay = now()->subDays(6)->startOfDay();
        }

        $endDay = now()->startOfDay();
        $buckets = [];
        $cursor = $startDay->copy();
        while ($cursor->lte($endDay)) {
            $key = $cursor->format('Y-m-d');
            $buckets[$key] = ['label' => $cursor->format('M j'), 'ai' => 0, 'human' => 0];
            $cursor->addDay();
        }

        foreach ($customerTimestamps as $ts) {
            $key = Carbon::parse($ts)->format('Y-m-d');
            if (isset($buckets[$key])) {
                $buckets[$key]['ai']++;
            }
        }
        foreach ($handoffTimestamps as $ts) {
            $key = Carbon::parse($ts)->format('Y-m-d');
            if (isset($buckets[$key])) {
                $buckets[$key]['human']++;
            }
        }

        return [
            'labels' => array_column($buckets, 'label'),
            'aiSeries' => array_column($buckets, 'ai'),
            'humanSeries' => array_column($buckets, 'human'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildOperationalInsights(int $companyId, ?CarbonInterface $since, int $openDeficitsCount): array
    {
        $timestamps = $this->scopedCustomerMessages($companyId, $since)->pluck('created_at');

        $peakWindow = 'No customer traffic recorded in this timeframe.';
        if ($timestamps->isNotEmpty()) {
            $hourCounts = [];
            foreach ($timestamps as $ts) {
                $hour = Carbon::parse($ts)->timezone(config('app.timezone'))->format('H');
                $hourCounts[$hour] = ($hourCounts[$hour] ?? 0) + 1;
            }
            arsort($hourCounts);
            $peakHour = (int) array_key_first($hourCounts);
            $peakTotal = $hourCounts[str_pad((string) $peakHour, 2, '0', STR_PAD_LEFT)];
            $startLabel = Carbon::today()->setHour($peakHour)->format('h:00 A');
            $endLabel = Carbon::today()->setHour(($peakHour + 1) % 24)->format('h:00 A');
            $peakWindow = "{$startLabel} – {$endLabel} ({$peakTotal} queries)";
        }

        $topEscalatedIntentRow = null;
        if (Schema::hasColumn('chat_messages', 'intent')) {
            $topEscalatedIntentRow = ChatMessage::query()
                ->whereHas('chatSession', function (Builder $query) use ($companyId, $since): void {
                    $query->where('company_id', $companyId)
                        ->whereNotNull('handed_off_at')
                        ->when($since, fn (Builder $sq) => $sq->where('handed_off_at', '>=', $since));
                })
                ->where('sender_type', 'customer')
                ->whereNotNull('intent')
                ->select('intent', DB::raw('COUNT(*) as total'))
                ->groupBy('intent')
                ->orderByDesc('total')
                ->first();
        }

        $escalationInsight = $topEscalatedIntentRow
            ? "{$topEscalatedIntentRow->intent} ({$topEscalatedIntentRow->total} escalated queries)"
            : 'No escalated intent pattern recorded in this timeframe.';

        return [
            'peakWindow' => $peakWindow,
            'escalationInsight' => $escalationInsight,
            'openDeficitsCount' => $openDeficitsCount,
        ];
    }

    private function recentNegativeFeedbacks(int $companyId, ?CarbonInterface $since): Collection
    {
        $feedbacks = ChatFeedback::query()
            ->where('rating', 'dislike')
            ->whereHas('chatMessage.chatSession', fn (Builder $query) => $query->where('company_id', $companyId))
            ->when($since, fn (Builder $query) => $query->where('created_at', '>=', $since))
            ->with(['chatMessage.chatSession.businessUnit:id,name'])
            ->latest()
            ->take(5)
            ->get();

        if ($feedbacks->isEmpty()) {
            return collect();
        }

        $botMessageIds = $feedbacks->pluck('chat_message_id')->all();
        $deficitsByMessage = KnowledgeDeficit::query()
            ->whereIn('chat_message_id', $botMessageIds)
            ->get(['id', 'chat_message_id', 'status'])
            ->keyBy('chat_message_id');

        return $feedbacks->map(function (ChatFeedback $feedback) use ($deficitsByMessage): array {
            $botMessage = $feedback->chatMessage;
            $customerQuery = $botMessage
                ? ChatMessage::query()
                    ->where('chat_session_id', $botMessage->chat_session_id)
                    ->where('sender_type', 'customer')
                    ->where('id', '<', $botMessage->id)
                    ->latest('id')
                    ->value('message_text')
                : null;

            $deficit = $deficitsByMessage->get($feedback->chat_message_id);

            return [
                'id' => $feedback->id,
                'customer_query' => $customerQuery ?? 'Customer query unavailable',
                'bot_reply' => $botMessage?->message_text ?? '—',
                'comment' => $feedback->comment,
                'business_unit' => $botMessage?->chatSession?->businessUnit?->name ?? 'General',
                'created_at' => $feedback->created_at,
                'deficit_status' => $deficit?->status,
            ];
        });
    }
}
