<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BusinessKnowledge;
use App\Models\BusinessUnit;
use App\Models\KnowledgeDeficit;
use App\Services\EmbeddingService;
use App\Services\OrganizationQuotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KnowledgeDeficitController extends Controller
{
    public function __construct(
        private OrganizationQuotaService $quotaService,
        private EmbeddingService $embeddingService,
    ) {
    }

    public function index(Request $request): View
    {
        $companyId = $this->currentCompanyId($request);
        $statusFilter = $request->string('status')->lower()->value();
        if (! in_array($statusFilter, ['all', 'open', 'resolved', 'dismissed'], true)) {
            $statusFilter = 'all';
        }

        $businessUnitId = $request->integer('business_unit_id') ?: null;
        $search = trim($request->string('q')->value());

        $baseQuery = KnowledgeDeficit::query()
            ->where('company_id', $companyId);

        $stats = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total_count,
                SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_count,
                SUM(CASE WHEN status = 'dismissed' THEN 1 ELSE 0 END) as dismissed_count,
                SUM(CASE WHEN chat_feedback_id IS NOT NULL THEN 1 ELSE 0 END) as feedback_count,
                SUM(CASE WHEN chat_feedback_id IS NULL THEN 1 ELSE 0 END) as retrieval_miss_count
            ")
            ->first();

        $deficits = (clone $baseQuery)
            ->with([
                'businessUnit:id,name',
                'chatMessage:id,message_text,created_at',
                'feedback:id,rating,comment,created_at',
                'chatSession:id,user_identifier',
            ])
            ->when($statusFilter !== 'all', fn ($query) => $query->where('status', $statusFilter))
            ->when($businessUnitId, fn ($query) => $query->where('business_unit_id', $businessUnitId))
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($subQuery) use ($needle): void {
                    $subQuery->whereRaw('LOWER(customer_query) LIKE ?', [$needle])
                        ->orWhereRaw("LOWER(COALESCE(missing_context_details, '')) LIKE ?", [$needle]);
                });
            })
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->latest('flagged_at')
            ->paginate(12)
            ->withQueryString();

        $businessUnits = BusinessUnit::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.knowledge-deficits', [
            'deficits' => $deficits,
            'businessUnits' => $businessUnits,
            'statusFilter' => $statusFilter,
            'selectedBusinessUnitId' => $businessUnitId,
            'search' => $search,
            'kpis' => [
                'open' => (int) ($stats?->open_count ?? 0),
                'resolved' => (int) ($stats?->resolved_count ?? 0),
                'dismissed' => (int) ($stats?->dismissed_count ?? 0),
                'retrievalMiss' => (int) ($stats?->retrieval_miss_count ?? 0),
                'negativeFeedback' => (int) ($stats?->feedback_count ?? 0),
                'total' => (int) ($stats?->total_count ?? 0),
            ],
        ]);
    }

    public function openCount(Request $request): JsonResponse
    {
        $companyId = $this->currentCompanyId($request);

        return response()->json([
            'count' => KnowledgeDeficit::query()
                ->where('company_id', $companyId)
                ->where('status', 'open')
                ->count(),
        ]);
    }

    public function updateStatus(Request $request, KnowledgeDeficit $deficit): JsonResponse|RedirectResponse
    {
        $this->ensureCompanyScope($request, $deficit);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:open,resolved,dismissed'],
        ]);

        $deficit->update([
            'status' => $validated['status'],
        ]);

        ActivityLog::record(
            Auth::id(),
            'Knowledge Gap '.ucfirst($validated['status']),
            'Done',
            Str::limit($deficit->customer_query, 80),
            $deficit->businessUnit?->name ?? 'General',
            'kb',
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $deficit->id,
                    'status' => $deficit->status,
                ],
            ]);
        }

        return back()->with('status', 'Knowledge gap marked as '.$validated['status'].'.');
    }

    public function resolveWithKnowledge(Request $request, KnowledgeDeficit $deficit): JsonResponse
    {
        $companyId = $this->currentCompanyId($request);
        $this->ensureCompanyScope($request, $deficit);

        $validated = $request->validate([
            'business_unit_id' => ['required', 'integer', 'exists:business_units,id'],
            'content' => ['required', 'string', 'max:20000'],
        ]);

        $businessUnit = BusinessUnit::query()
            ->where('company_id', $companyId)
            ->findOrFail($validated['business_unit_id']);

        $embedding = $this->embedKnowledgeContent($validated['content']);

        $chunk = DB::transaction(function () use ($companyId, $businessUnit, $validated, $embedding, $deficit): BusinessKnowledge {
            $createdChunk = $this->quotaService->withinVectorQuota(
                $companyId,
                1,
                $businessUnit->id,
                false,
                fn (): BusinessKnowledge => BusinessKnowledge::query()->create([
                    'company_id' => $companyId,
                    'business_unit_id' => $businessUnit->id,
                    'content' => trim($validated['content']),
                    'embedding' => $embedding,
                ]),
            );

            $deficit->update([
                'status' => 'resolved',
                'business_unit_id' => $deficit->business_unit_id ?? $businessUnit->id,
            ]);

            return $createdChunk;
        });

        ActivityLog::record(
            Auth::id(),
            'Indexed',
            'Done',
            'Gap Resolved: '.Str::limit($deficit->customer_query, 60),
            $businessUnit->name,
            'kb',
        );

        return response()->json([
            'success' => true,
            'data' => [
                'deficit_id' => $deficit->id,
                'status' => 'resolved',
                'chunk_id' => $chunk->id,
            ],
        ], 201);
    }

    private function currentCompanyId(Request $request): int
    {
        $companyId = $request->user()?->company_id ?? Auth::user()?->company_id ?? $request->integer('company_id');

        abort_unless($companyId, 403);

        return (int) $companyId;
    }

    private function ensureCompanyScope(Request $request, KnowledgeDeficit $deficit): void
    {
        abort_unless((int) $deficit->company_id === $this->currentCompanyId($request), 404);
    }

    private function embedKnowledgeContent(string $content): string
    {
        try {
            $values = $this->embeddingService->embedDocument($content);

            return '['.implode(',', array_map(static fn (float $value): string => (string) $value, $values)).']';
        } catch (\Throwable $exception) {
            report($exception);
            abort(502, 'Could not generate an embedding for this knowledge entry.');
        }
    }
}
