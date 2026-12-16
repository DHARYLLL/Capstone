<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\BusinessKnowledge;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\ActivityLog;
use App\Services\EmbeddingService;
use App\Services\KnowledgeDeficitService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\View\View;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly EmbeddingService $embeddingService,
        private readonly KnowledgeDeficitService $knowledgeDeficitService,
    ) {
    }
    // public function chat(BusinessUnit $businessUnit): View
    // {
    //     // Hardcode business unit ID = 1 for testing
    //     $businessUnit = BusinessUnit::findOrFail(1);
    //     return view('chat', [
    //         'businessUnit' => $businessUnit,
    //     ]);
    // }

    // public function ask(Request $request, BusinessUnit $businessUnit): JsonResponse
    // {
    //     // Hardcode business unit ID = 1 for testing
    //     $businessUnit = BusinessUnit::findOrFail(1);
    //     $validated = $request->validate([
    //         'prompt' => ['required', 'string', 'max:5000'],
    //     ]);

    //     // 1. Fetch knowledge base facts
    //     $knowledgeBase = $businessUnit->businessKnowledge()
    //         ->pluck('content')
    //         ->implode("\n\n");

    //     // 2. Define System Instructions
    //     $systemInstructions = "You are a helpful customer service AI for this business.\n" .
    //         "Answer the user's question accurately using ONLY the business facts provided below.\n\n" .
    //         "RULES:\n" .
    //         "1. You ARE allowed to perform basic calculations (adding costs, quantities, discounts).\n" .
    //         "2. If facts do not contain the answer, politely state that you do not have that information.\n" .
    //         "3. Mirror the user's language/dialect and format responses clearly with bullet points where appropriate.\n\n" .
    //         "BUSINESS FACTS:\n" . $knowledgeBase;

    //     try {
    //         $sessionKey = "chat_history_{$businessUnit->id}";
    //         $rawHistory = session($sessionKey, []);

    //         // 3. Clean and format conversation history
    //         $conversationContext = "";
    //         if (!empty($rawHistory)) {
    //             $conversationContext .= "CONVERSATION HISTORY:\n";
    //             // Take up to last 8 messages (4 turns)
    //             $recentTurns = array_slice($rawHistory, -8);
    //             foreach ($recentTurns as $turn) {
    //                 $speaker = $turn['role'] === 'user' ? 'User' : 'Assistant';
    //                 // Strip raw quotes or escaped characters that break JSON encodings
    //                 $cleanText = str_replace(["\r", "\n"], " ", trim($turn['text']));
    //                 $conversationContext .= "{$speaker}: {$cleanText}\n";
    //             }
    //             $conversationContext .= "\n";
    //         }

    //         // 4. Construct complete prompt payload
    //         $fullPrompt = "{$systemInstructions}\n\n{$conversationContext}USER QUESTION:\n{$validated['prompt']}";

    //         // 5. Query Gemini
    //         $response = Gemini::generativeModel('gemini-2.5-flash')
    //             ->generateContent($fullPrompt);

    //         $rawResponse = $response->text();

    //         if (empty(trim($rawResponse))) {
    //             $rawResponse = "I couldn't process that request. Could you please rephrase?";
    //         }

    //         // 6. Save new turn to session
    //         $rawHistory[] = ['role' => 'user', 'text' => $validated['prompt']];
    //         $rawHistory[] = ['role' => 'model', 'text' => $rawResponse];

    //         // Keep last 8 entries in session
    //         session([$sessionKey => array_slice($rawHistory, -8)]);

    //         return response()->json([
    //             'message'  => $validated['prompt'],
    //             'response' => Str::markdown($rawResponse),
    //         ]);

    //     } catch (\Exception $e) {
    //         // Log the exact exception for easy inspection in storage/logs/laravel.log
    //         logger()->error('Gemini Chat Error: ' . $e->getMessage(), [
    //             'exception' => $e
    //         ]);

    //         return response()->json([
    //             'message'  => $validated['prompt'],
    //             'response' => "Sorry, an error occurred while generating a response.",
    //         ], 500);
    //     }
    // }

    public function widget(Request $request): View
{
    // 1. Get the business parameter passed from JS (?business=dariv or ?business=1)
    $businessParam = $request->query('business');

    // 2. Safely find business unit by ID or Name, or fallback to first BU in DB
    $businessUnit = BusinessUnit::query()
        ->when($businessParam, function ($query) use ($businessParam) {
            $query->where(function ($q) use ($businessParam) {
                if (is_numeric($businessParam)) {
                    $q->where('id', (int) $businessParam);
                } else {
                    $q->where('name', $businessParam);
                }
            });
        })
        ->first() ?? BusinessUnit::first(); // Uses first available record instead of 404ing

    if (! $businessUnit) {
        abort(404, 'No business units configured.');
    }

    $this->ensureAuthenticatedCompanyScope($request, $businessUnit->company_id);

    // 3. Get user_id passed from query string
    $userId = $request->query('user_id', 'guest');

    // 4. Return view
    return view('chat.widget', compact('businessUnit', 'userId'));
}

    public function chat(Request $request, BusinessUnit $businessUnit): View
    {
        $this->ensureAuthenticatedCompanyScope($request, $businessUnit->company_id);

        return view('chat', [
            'businessUnit' => $businessUnit,
        ]);
    }


    public function ask(Request $request, BusinessUnit $businessUnit): JsonResponse
    {
        $this->ensureAuthenticatedCompanyScope($request, $businessUnit->company_id);

        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:5000'],
            'user_identifier' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'string', 'max:255'],
            'session_token' => ['nullable', 'string', 'size:64', 'regex:/^[A-Za-z0-9]+$/'],
        ]);

        $promptText = trim($validated['prompt']);
        $userIdentifier = trim((string) ($validated['user_identifier'] ?? $validated['user_id'] ?? 'guest'));

        if ($validated['session_token'] ?? null) {
            $session = ChatSession::query()
                ->where('token', $validated['session_token'])
                ->where('company_id', $businessUnit->company_id)
                ->where('business_unit_id', $businessUnit->id)
                ->first();

            if (! $session) {
                return response()->json([
                    'status' => 'session_unavailable',
                    'message' => 'This chat session is no longer available.',
                ]);
            }

            if (in_array($session->status, ['resolved', 'closed'], true)) {
                return response()->json([
                    'status' => 'session_closed',
                    'message' => 'This chat session has ended.',
                    'session_token' => $session->token,
                ]);
            }
        } else {
            if ($userIdentifier === '' || $userIdentifier === 'guest') {
                $userIdentifier = 'guest_' . Str::uuid()->toString();
            }

            $session = ChatSession::firstOrCreate(
                [
                    'company_id' => $businessUnit->company_id,
                    'business_unit_id' => $businessUnit->id,
                    'user_identifier' => $userIdentifier,
                ],
                [
                    'status' => 'bot_active',
                ]
            );
        }

        $customerMessage = ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'customer',
            'message_text' => $promptText,
            'intent' => $this->classifyIntent($promptText),
        ]);

        if ($this->isHumanHandledSession($session)) {
            return response()->json([
                'status' => $session->status,
                'message' => 'Message sent to staff.',
                'session_token' => $session->token,
                'message_id' => $customerMessage->id,
            ]);
        }

        if ($session->status === 'waiting') {
            return response()->json([
                'status' => 'waiting',
                'session_token' => $session->token,
                'message_id' => $customerMessage->id,
            ]);
        }

        if ($session->status === 'pending') {
            return response()->json([
                'status' => 'pending',
                'session_token' => $session->token,
                'message_id' => $customerMessage->id,
            ]);
        }

        $normalized = mb_strtolower($promptText);
        if ($this->containsHandoffTrigger($normalized)) {
            $this->markSessionHumanActive($session);

            return response()->json([
                'status' => 'waiting',
                'message' => $promptText,
                'response' => 'Connecting you to a live representative...',
                'session_token' => $session->token,
                'message_id' => $customerMessage->id,
                'low_confidence_flag' => false,
            ]);
        }
        $isGreetingOnly = (bool) preg_match(
            '/^(hi|hello|hey|good morning|good afternoon|good evening|yo|hola)[!,.?\\s]*$/iu',
            $normalized
        );

        if ($isGreetingOnly) {
            $greetingReply = "Hello. Welcome to {$businessUnit->name}. How can I help you today?";

            $botMessage = ChatMessage::create([
                'chat_session_id' => $session->id,
                'sender_type' => 'bot',
                'message_text' => $greetingReply,
            ]);

            return response()->json([
                'status' => 'bot_active',
                'message' => $promptText,
                'response' => Str::markdown($greetingReply),
                'session_token' => $session->token,
                'message_id' => $botMessage->id,
                'customer_message_id' => $customerMessage->id,
                'distance' => null,
                'similarity' => null,
                'routing_tier' => null,
                'routing_module' => $businessUnit->name,
                'low_confidence_flag' => false,
            ]);
        }

        try {
            $routing = $this->resolveRoutingScope($promptText, $businessUnit);
            $queryEmbedding = $routing['embedding'];
            $resolvedBusinessUnit = $routing['business_unit'];
            $lowConfidenceFlag = $routing['low_confidence'];

            if ($lowConfidenceFlag) {
                return $this->ambiguousChatResponse($session, $customerMessage, $promptText);
            }

            $candidateRows = collect();
            $vectorRows = collect();
            $bestDistance = 1.0;
            $distanceThreshold = (float) config('rag.retrieval_distance_threshold', 0.40);
            $nearestDistance = null;

            if (! empty($queryEmbedding)) {
                $vectorRows = $resolvedBusinessUnit->businessKnowledge()
                    ->select(['content', 'embedding'])
                    ->selectRaw('embedding::extensions.vector <=> ?::extensions.vector AS distance', [$queryEmbedding])
                    ->where('company_id', $resolvedBusinessUnit->company_id)
                    ->where('business_unit_id', $resolvedBusinessUnit->id)
                    ->whereNotNull('embedding')
                    ->whereRaw(
                        'embedding::extensions.vector <=> ?::extensions.vector <= ?',
                        [$queryEmbedding, $distanceThreshold],
                    )
                    ->orderByRaw('embedding::extensions.vector <=> ?::extensions.vector ASC', [$queryEmbedding])
                    ->limit(5)
                    ->get();

                if ($vectorRows->isNotEmpty()) {
                    $bestDistance = (float) ($vectorRows->min('distance') ?? 1.0);
                }
            }

            $lowConfidenceFlag = $lowConfidenceFlag || $vectorRows->isEmpty();

            $candidateRows = $vectorRows;

            if ($candidateRows->isEmpty()) {
                if (! empty($queryEmbedding)) {
                    $nearestMatch = $resolvedBusinessUnit->businessKnowledge()
                        ->selectRaw(
                            'embedding::extensions.vector <=> ?::extensions.vector AS distance',
                            [$queryEmbedding],
                        )
                        ->where('company_id', $resolvedBusinessUnit->company_id)
                        ->where('business_unit_id', $resolvedBusinessUnit->id)
                        ->whereNotNull('embedding')
                        ->orderByRaw(
                            'embedding::extensions.vector <=> ?::extensions.vector ASC',
                            [$queryEmbedding],
                        )
                        ->first();

                    $nearestDistance = $nearestMatch?->distance === null
                        ? null
                        : (float) $nearestMatch->distance;
                }

                return $this->insufficientKnowledgeResponse(
                    $session,
                    $customerMessage,
                    $promptText,
                    $distanceThreshold,
                    $nearestDistance,
                );
            }

            $knowledgeBase = $candidateRows->pluck('content')->implode("\n\n");

            $historyMessages = $session->chatMessages()
                ->where('created_at', '>=', now()->subHours(24))
                ->latest()
                ->limit(8)
                ->get()
                ->reverse();
            $conversationContext = '';

            foreach ($historyMessages as $historyMessage) {
                $speaker = in_array($historyMessage->sender_type, ['user', 'customer'], true)
                    ? 'User'
                    : 'Assistant';
                $safeText = str_replace(["\r", "\n"], ' ', trim((string) $historyMessage->message_text));
                $conversationContext .= "{$speaker}: {$safeText}\n";
            }

            $systemInstructions =
                "You are a helpful customer service AI for {$resolvedBusinessUnit->name}.\n" .
                "Use BUSINESS FACTS as your primary source of truth.\n\n" .
                "RULES:\n" .
                "1. If user asks a greeting/small-talk, reply politely.\n" .
                "2. For business-specific questions, answer directly from BUSINESS FACTS in 1–3 sentences.\n" .
                "3. If facts are missing, clearly say you do not have enough information.\n" .
                "4. When answering questions or follow-ups, look strictly at the immediate question asked. Do not dump the entire pricing list, full metadata, or knowledge base unless explicitly asked for a full overview.\n" .
                "5. Mirror the user's language/dialect and keep responses targeted, conversational, and customer-friendly.\n\n" .
                "BUSINESS FACTS:\n{$knowledgeBase}";

            $fullPrompt =
                "{$systemInstructions}\n\n" .
                "CONVERSATION HISTORY:\n{$conversationContext}\n" .
                "USER QUESTION:\n{$promptText}";

            $response = $this->generateGeminiContent($fullPrompt);
            $rawResponse = $this->extractGeminiText($response);

            if ($rawResponse === '') {
                return $this->fallbackChatResponse($session, $customerMessage, $businessUnit, $promptText, true);
            }

            $session->update(['status' => 'bot_active']);

            $botMessage = ChatMessage::create([
                'chat_session_id' => $session->id,
                'sender_type' => 'bot',
                'message_text' => $rawResponse,
            ]);

            return response()->json([
                'status' => 'bot_active',
                'message' => $promptText,
                'response' => Str::markdown($rawResponse),
                'session_token' => $session->token,
                'message_id' => $botMessage->id,
                'customer_message_id' => $customerMessage->id,
                'distance' => $candidateRows->isNotEmpty() ? round($bestDistance, 4) : null,
                'similarity' => $routing['similarity'],
                'routing_tier' => $routing['tier'],
                'routing_module' => $resolvedBusinessUnit->name,
                'low_confidence_flag' => $lowConfidenceFlag,
            ]);
        } catch (\Throwable $e) {
            $correlationId = (string) Str::uuid();
            logger()->error('Gemini Chat Error', [
                'correlation_id' => $correlationId,
                'business_unit_id' => $businessUnit->id,
                'session_token' => $session->token,
                'error' => $e->getMessage(),
            ]);

            return $this->fallbackChatResponse($session, $customerMessage, $businessUnit, $promptText, true);
        }
    }

    public function getMessages(Request $request, string $sessionToken): JsonResponse
    {
        $sessionQuery = ChatSession::query()->where('token', $sessionToken);
        $user = $request->user();

        if ($user) {
            abort_unless($user->company_id, 403);
            $sessionQuery->where('company_id', $user->company_id);
        }

        $session = $sessionQuery->firstOrFail();

        $messagesQuery = $session->chatMessages()
            ->with('chatFeedback');

        if ($session->handed_off_at) {
            $messagesQuery = $messagesQuery->where('created_at', '>=', $session->handed_off_at);
        }

        if ($request->filled('after_id')) {
            $messages = $messagesQuery
                ->where('id', '>', (int) $request->query('after_id'))
                ->orderBy('id')
                ->get();
        } else {
            $messages = $messagesQuery
                ->where('created_at', '>=', now()->subHours(24))
                ->latest('id')
                ->limit(40)
                ->get()
                ->reverse()
                ->values();
        }

        $agentTyping = Cache::has("session_{$session->id}_typing_agent");

        return response()->json([
            'status' => $session->status,
            'assigned_user_id' => $session->assigned_user_id ?? null,
            'handed_off_at' => $session->handed_off_at?->toISOString(),
            'agent_typing' => $agentTyping,
            'messages' => $messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'chat_session_id' => $message->chat_session_id,
                    'sender_type' => $message->sender_type,
                    'message_text' => $message->message_text,
                    'created_at' => $message->created_at?->toISOString(),
                    'feedback' => $message->chatFeedback ? [
                        'rating' => $message->chatFeedback->rating,
                        'comment' => $message->chatFeedback->comment,
                    ] : null,
                ];
            })->values(),
        ]);
    }

    public function notifyTyping(Request $request, string $sessionToken): JsonResponse
    {
        $session = ChatSession::query()
            ->where('token', $sessionToken)
            ->first();

        if (! $session || in_array($session->status, ['resolved', 'closed'], true)) {
            return response()->json(['status' => 'ignored']);
        }

        // Mark customer as typing for 4 seconds
        Cache::put("session_{$session->id}_typing_customer", true, now()->addSeconds(4));

        return response()->json(['status' => 'ok']);
    }

    private function extractGeminiText(mixed $response): string
    {
        try {
            $text = trim((string) $response->text());

            if ($text !== '') {
                return $text;
            }
        } catch (Throwable $exception) {
            logger()->warning('Gemini response text extraction failed; inspecting response parts.', [
                'error' => $exception->getMessage(),
            ]);
        }

        try {
            $parts = [];

            foreach (data_get($response, 'candidates', []) as $candidate) {
                foreach (data_get($candidate, 'content.parts', []) as $part) {
                    $partText = trim((string) data_get($part, 'text', ''));

                    if ($partText !== '') {
                        $parts[] = $partText;
                    }
                }
            }

            return trim(implode("\n", $parts));
        } catch (Throwable $exception) {
            logger()->warning('Gemini response parts extraction failed.', [
                'error' => $exception->getMessage(),
            ]);

            return '';
        }
    }

    private function fallbackChatResponse(
        ChatSession $session,
        ChatMessage $customerMessage,
        BusinessUnit $businessUnit,
        string $promptText,
        bool $degraded = false,
    ): JsonResponse {
        $company = $businessUnit->company()->first(['contact_email', 'contact_phone', 'contact_address']);
        $contactLines = collect([
            $company?->contact_email ? 'Email: ' . $company->contact_email : null,
            $company?->contact_phone ? 'Phone: ' . $company->contact_phone : null,
            $company?->contact_address ? 'Address: ' . $company->contact_address : null,
        ])->filter()->implode("\n");

        $fallbackMessage = "I’m sorry, I couldn’t complete that request right now. "
            . "You can contact our support team directly, or connect with a human staff member for help.";

        if ($contactLines !== '') {
            $fallbackMessage .= "\n\n" . $contactLines;
        }

        $session->update(['status' => 'bot_active']);

        $botMessage = $session->chatMessages()->create([
            'sender_type' => 'bot',
            'message_text' => $fallbackMessage,
        ]);

        $correlationId = (string) Str::uuid();

        return response()->json([
            'success' => ! $degraded,
            'status' => $degraded ? 'degraded' : 'bot_active',
            'message' => $promptText,
            'response' => Str::markdown($fallbackMessage),
            'session_token' => $session->token,
            'message_id' => $botMessage->id,
            'customer_message_id' => $customerMessage->id,
            'trigger_handoff_prompt' => true,
            'contact_email' => $company?->contact_email,
            'contact_phone' => $company?->contact_phone,
            'contact_address' => $company?->contact_address,
            'low_confidence_flag' => true,
            'degraded' => $degraded,
            'correlation_id' => $correlationId,
        ], $degraded ? 503 : 200);
    }

    private function insufficientKnowledgeResponse(
        ChatSession $session,
        ChatMessage $customerMessage,
        string $promptText,
        float $distanceThreshold,
        ?float $nearestDistance,
    ): JsonResponse {
        $message = 'I do not have enough relevant information in the knowledge base to answer that question. '
            .'Please rephrase your question or connect with a human staff member for help.';

        $session->update(['status' => 'bot_active']);
        $botMessage = $session->chatMessages()->create([
            'sender_type' => 'bot',
            'message_text' => $message,
        ]);

        $this->knowledgeDeficitService->recordLowSimilarity(
            $botMessage,
            $customerMessage,
            $session,
            $distanceThreshold,
            $nearestDistance,
        );

        return response()->json([
            'status' => 'bot_active',
            'message' => $promptText,
            'response' => Str::markdown($message),
            'session_token' => $session->token,
            'message_id' => $botMessage->id,
            'customer_message_id' => $customerMessage->id,
            'low_confidence_flag' => true,
            'insufficient_knowledge' => true,
        ]);
    }

    private function ambiguousChatResponse(
        ChatSession $session,
        ChatMessage $customerMessage,
        string $promptText,
    ): JsonResponse {
        $message = "I want to make sure I understand you correctly. "
            . "Could you rephrase your question with a little more detail? "
            . "You can also connect with a human staff member if you prefer.";

        $session->update(['status' => 'bot_active']);

        $botMessage = $session->chatMessages()->create([
            'sender_type' => 'bot',
            'message_text' => $message,
        ]);

        return response()->json([
            'status' => 'bot_active',
            'message' => $promptText,
            'response' => Str::markdown($message),
            'session_token' => $session->token,
            'message_id' => $botMessage->id,
            'customer_message_id' => $customerMessage->id,
            'trigger_handoff_prompt' => true,
            'low_confidence_flag' => true,
        ]);
    }

    public function getContactInfo(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'session_token' => ['nullable', 'string', 'size:64', 'regex:/^[A-Za-z0-9]+$/'],
            ]);

            $businessParam = trim((string) ($request->query('business') ?? ''));
            $sessionToken = $request->query('session_token');
            $session = $sessionToken
                ? ChatSession::query()->where('token', $sessionToken)->first()
                : null;

            abort_if($sessionToken !== null && $session === null, 404);

            if ($session) {
                $this->ensureAuthenticatedCompanyScope($request, $session->company_id);
            }

            $businessUnit = $session?->business_unit_id
                ? BusinessUnit::with('company')->find($session->business_unit_id)
                : null;

            if (! $businessUnit && $request->filled('business_unit_id')) {
                $businessUnit = BusinessUnit::with('company')->find($request->integer('business_unit_id'));
            }

            if (! $businessUnit && $businessParam !== '') {
                $businessUnitQuery = BusinessUnit::where('name', 'LIKE', "%{$businessParam}%");

                if ($request->user()?->company_id) {
                    $businessUnitQuery->where('company_id', $request->user()->company_id);
                }

                $businessUnit = $businessUnitQuery->first();
            }

            if (! $businessUnit) {
                $businessUnitQuery = BusinessUnit::query();

                if ($request->user()?->company_id) {
                    $businessUnitQuery->where('company_id', $request->user()->company_id);
                }

                $businessUnit = $businessUnitQuery->first();
            }

            if (! $businessUnit) {
                return response()->json([
                    'message' => "We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly!",
                ]);
            }

            $this->ensureAuthenticatedCompanyScope($request, $businessUnit->company_id);

            $company = $businessUnit->company;
            $contact = collect([
                'email' => $company?->contact_email,
                'phone' => $company?->contact_phone,
                'address' => $company?->contact_address,
            ])->filter(fn (?string $value): bool => filled($value));

            if ($contact->isEmpty()) {
                return response()->json([
                    'message' => 'Direct contact information is not configured for this company yet.',
                    'contact_configured' => false,
                ], 404);
            }

            $labels = [
                'email' => 'Email',
                'phone' => 'Phone',
                'address' => 'Address',
            ];
            $contactLines = $contact
                ->map(fn (string $value, string $key): string => '<p><strong>' . $labels[$key] . ':</strong> ' . e($value) . '</p>')
                ->implode('');

            return response()->json([
                'response' => '<div class="space-y-1"><p class="font-bold">' . e($company?->name ?? $businessUnit->name) . ' Contact Information</p>' . $contactLines . '</div>',
                'contact' => $contact,
                'contact_configured' => true,
            ]);
        } catch (\Throwable $e) {
            logger()->error('Contact lookup failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => "We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly!",
            ]);
        }
    }

    private function generateAiResponse(string $prompt, BusinessUnit $businessUnit, ?string $systemInstructions = null): string
    {
        $embedding = $this->embedUserPrompt($prompt);
        $knowledgeRows = collect();
        $distanceThreshold = (float) config('rag.retrieval_distance_threshold', 0.40);

        if (! empty($embedding)) {
            $knowledgeRows = $businessUnit->businessKnowledge()
                ->select(['content', 'embedding'])
                ->selectRaw('embedding::extensions.vector <=> ?::extensions.vector AS distance', [$embedding])
                ->where('company_id', $businessUnit->company_id)
                ->where('business_unit_id', $businessUnit->id)
                ->whereNotNull('embedding')
                ->whereRaw(
                    'embedding::extensions.vector <=> ?::extensions.vector <= ?',
                    [$embedding, $distanceThreshold],
                )
                ->orderByRaw('embedding::extensions.vector <=> ?::extensions.vector ASC', [$embedding])
                ->limit(5)
                ->get();
        }

        if ($knowledgeRows->isEmpty()) {
            return 'I do not have enough relevant information in the knowledge base to answer that question.';
        }

        $knowledgeText = $knowledgeRows->pluck('content')->implode("\n\n");

        if (trim($knowledgeText) === '') {
            return "We couldn't retrieve our direct contact details right now, but please hang tight—an agent will be with you shortly!";
        }

        $systemInstructions ??=
            "You are a helpful customer service AI for {$businessUnit->name}.\n" .
            "Answer using only the BUSINESS FACTS below. Give the official phone number, email, and operating hours when present.\n\n" .
            "BUSINESS FACTS:\n";

        // Filter knowledge text to keep only contact-relevant lines if system instructions focus on contact info
        if (stripos($systemInstructions, 'contact information') !== false) {
            $knowledgeText = $this->filterContactRelevantContent($knowledgeText);
        }

        $systemInstructions .= $knowledgeText;

        try {
            $response = $this->generateGeminiContent(
                $systemInstructions . "\n\nUSER QUESTION:\n" . $prompt,
            );

            $rawResponse = $this->extractGeminiText($response);
            
            // Additional fallback: filter response if it contains pricing/warranty keywords
            if (stripos($systemInstructions, 'contact information') !== false) {
                $rawResponse = $this->stripNonContactContent($rawResponse);
            }

            return $rawResponse ?: $knowledgeText;
        } catch (\Throwable $e) {
            $correlationId = (string) Str::uuid();
            logger()->error('AI response generation failed.', [
                'correlation_id' => $correlationId,
                'business_unit_id' => $businessUnit->id,
                'error' => $e->getMessage(),
            ]);

            return "The AI response service is temporarily unavailable. "
                ."Please try again shortly or connect with a human staff member. "
                ."(Reference: {$correlationId})";
        }
    }

    /**
     * Resolve the business-unit module before retrieving answer context.
     * Existing business knowledge vectors act as module anchors because the
     * current schema does not have a separate routing-anchor table.
     *
     * @return array{
     *     embedding: ?string,
     *     business_unit: BusinessUnit,
     *     similarity: ?float,
     *     tier: int,
     *     low_confidence: bool
     * }
     */
    private function resolveRoutingScope(string $prompt, BusinessUnit $fallbackBusinessUnit): array
    {
        $embedding = $this->embedUserPrompt($prompt);
        $threshold = 0.60;

        if (! empty($embedding)) {
            $anchor = BusinessKnowledge::query()
                ->select(['business_unit_id', 'embedding'])
                ->selectRaw('embedding::extensions.vector <=> ?::extensions.vector AS distance', [$embedding])
                ->where('company_id', $fallbackBusinessUnit->company_id)
                ->whereNotNull('embedding')
                ->orderByRaw('embedding::extensions.vector <=> ?::extensions.vector ASC', [$embedding])
                ->first();

            if ($anchor) {
                $distance = (float) $anchor->distance;
                $similarity = max(-1.0, min(1.0, 1.0 - $distance));

                if ($similarity >= $threshold) {
                    $matchedBusinessUnit = BusinessUnit::query()
                        ->where('company_id', $fallbackBusinessUnit->company_id)
                        ->find($anchor->business_unit_id);

                    if ($matchedBusinessUnit) {
                        return [
                            'embedding' => $embedding,
                            'business_unit' => $matchedBusinessUnit,
                            'similarity' => round($similarity, 4),
                            'tier' => 1,
                            'low_confidence' => false,
                        ];
                    }
                }
            }
        }

        $tierTwo = $this->classifyRoutingModule($prompt, $fallbackBusinessUnit);

        if ($tierTwo) {
            $matchedBusinessUnit = BusinessUnit::query()
                ->where('company_id', $fallbackBusinessUnit->company_id)
                ->find($tierTwo['business_unit_id']);

            if ($matchedBusinessUnit && $tierTwo['confidence'] >= $threshold) {
                return [
                    'embedding' => $embedding,
                    'business_unit' => $matchedBusinessUnit,
                    'similarity' => $tierTwo['confidence'],
                    'tier' => 2,
                    'low_confidence' => false,
                ];
            }
        }

        return [
            'embedding' => $embedding,
            'business_unit' => $fallbackBusinessUnit,
            'similarity' => null,
            'tier' => 2,
            'low_confidence' => true,
        ];
    }

    /**
     * @return array{business_unit_id: int, confidence: float}|null
     */
    private function classifyRoutingModule(string $prompt, BusinessUnit $fallbackBusinessUnit): ?array
    {
        $modules = BusinessUnit::query()
            ->where('company_id', $fallbackBusinessUnit->company_id)
            ->orderBy('id')
            ->get(['id', 'name']);

        if ($modules->isEmpty()) {
            return null;
        }

        $moduleList = $modules
            ->map(fn (BusinessUnit $module): string => "{$module->id}: {$module->name}")
            ->implode("\n");

        $classificationPrompt =
            "Classify the customer question into exactly one business module from this company.\n" .
            "Return valid JSON only in this exact shape:\n" .
            '{"business_unit_id": 0, "confidence": 0.0}' .
            "\nUse confidence from 0.0 to 1.0.\n\n" .
            "AVAILABLE MODULES:\n{$moduleList}\n\n" .
            "CUSTOMER QUESTION:\n{$prompt}";

        try {
            $response = $this->generateGeminiContent($classificationPrompt);

            $json = $this->parseJsonObject($this->extractGeminiText($response));
            $businessUnitId = filter_var($json['business_unit_id'] ?? null, FILTER_VALIDATE_INT);
            $confidence = filter_var($json['confidence'] ?? null, FILTER_VALIDATE_FLOAT);

            if ($businessUnitId === false || $confidence === false) {
                return null;
            }

            if (! $modules->contains('id', $businessUnitId)) {
                return null;
            }

            return [
                'business_unit_id' => (int) $businessUnitId,
                'confidence' => max(0.0, min(1.0, (float) $confidence)),
            ];
        } catch (Throwable $exception) {
            logger()->warning('Tier 2 routing classification failed.', [
                'company_id' => $fallbackBusinessUnit->company_id,
                'business_unit_id' => $fallbackBusinessUnit->id,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    private function markSessionHumanActive(ChatSession $session): void
    {
        $session->status = 'waiting';
        $session->handed_off_at = $session->handed_off_at ?? now();
        $session->save();

        ActivityLog::record(null, 'Human handoff requested', 'Pending', null, 'DARIV', 'chat');
    }

    private function isHumanHandledSession(ChatSession $session): bool
    {
        return $session->assigned_user_id !== null
            || in_array($session->status, [
                'handoff_requested',
                'handed_off',
                'human_active',
                'active',
                'in_progress',
                'claimed',
            ], true);
    }

    private function classifyIntent(string $prompt): string
    {
        $normalized = mb_strtolower($prompt);

        if (preg_match('/\b(warranty|guarantee|covered|coverage)\b/u', $normalized)) {
            return 'Warranty';
        }

        if (preg_match('/\b(price|pricing|cost|quote|quotation|estimate|rate|fee|budget|affordable)\b/u', $normalized)) {
            return 'Pricing & Quotes';
        }

        if (preg_match('/\b(schedule|scheduling|book|booking|appointment|inspection|visit|available|availability)\b/u', $normalized)) {
            return 'Scheduling';
        }

        return 'General Inquiry';
    }

    private function containsHandoffTrigger(string $message): bool
    {
        $normalized = trim($message);

        if ($normalized === '') {
            return false;
        }

        $lowerMessage = mb_strtolower($normalized);

        return (bool) preg_match(
            '/\b(?:talk|speak|chat|connect|be connected|transfer me|put me in touch|want|need|would like|request|ask for)\b.{0,40}\b(?:to\s+)?(?:a\s+)?(?:human|live agent|agent|staff member|representative|operator|person|customer service)\b/ui',
            $lowerMessage
        ) || (bool) preg_match(
            '/\b(?:human|live agent|agent|staff member|representative|operator|customer service)\b.{0,40}\b(?:please\s+)?(?:help|connect|talk|speak|chat|contact|requested|request)\b/ui',
            $lowerMessage
        ) || (bool) preg_match(
            '/\b(?:human agent|live agent|live representative)\b/ui',
            $lowerMessage
        );
    }

    private function parseJsonObject(string $rawResponse): ?array
    {
        $trimmed = trim($rawResponse);

        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '```')) {
            $trimmed = preg_replace('/^```(?:json)?\s*/i', '', $trimmed);
            $trimmed = preg_replace('/\s*```\s*$/', '', $trimmed);
        }

        $decoded = json_decode($trimmed, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        preg_match('/\{.*\}/s', $trimmed, $matches);

        if (! isset($matches[0])) {
            return null;
        }

        $decoded = json_decode($matches[0], true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Filter knowledge text to keep only lines relevant to contact information.
     * Removes lines containing pricing, warranty, service details, etc.
     */
    private function filterContactRelevantContent(string $knowledgeText): string
    {
        $lines = explode("\n", $knowledgeText);
        $contactKeywords = ['email', 'phone', 'contact', 'hours', 'support', 'call', 'reach', 'available', 'address', 'location', 'fax', 'whatsapp'];
        $excludeKeywords = ['price', 'cost', 'warranty', 'guarantee', 'package', 'service', 'rate', 'fee', 'discount', 'offer', 'promotion', 'payment', 'financing'];

        $filteredLines = array_filter($lines, function ($line) use ($contactKeywords, $excludeKeywords) {
            $lowerLine = mb_strtolower(trim($line));

            // Skip empty lines
            if ($lowerLine === '') {
                return false;
            }

            // Exclude lines with pricing/warranty keywords
            foreach ($excludeKeywords as $keyword) {
                if (stripos($lowerLine, $keyword) !== false) {
                    return false;
                }
            }

            // Keep lines with contact keywords or lines that look like actual contact info
            $hasContactKeyword = false;
            foreach ($contactKeywords as $keyword) {
                if (stripos($lowerLine, $keyword) !== false) {
                    $hasContactKeyword = true;
                    break;
                }
            }

            // Also keep lines that look like phone numbers, emails, or addresses
            $looksLikeContactInfo = preg_match('/\+?\d{1,3}[-.\s]?\d{3,}[-.\s]?\d{3,}|[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $lowerLine);

            return $hasContactKeyword || $looksLikeContactInfo;
        });

        return implode("\n", $filteredLines);
    }

    /**
     * Strip non-contact content from LLM response as a fallback filter.
     * Ensures the response doesn't accidentally include pricing or warranty info.
     */
    private function stripNonContactContent(string $response): string
    {
        // If response contains pricing/warranty keywords, attempt to extract only contact info
        $excludeKeywords = ['price', 'cost', 'warranty', 'guarantee', 'package', 'service', 'rate', 'fee', 'discount', 'offer'];
        $lowerResponse = mb_strtolower($response);

        foreach ($excludeKeywords as $keyword) {
            if (stripos($lowerResponse, $keyword) !== false) {
                // Try to extract just the contact-relevant section
                $lines = explode("\n", $response);
                $contactLines = [];
                foreach ($lines as $line) {
                    // Skip lines with excluded keywords
                    $skip = false;
                    foreach ($excludeKeywords as $keyword) {
                        if (stripos($line, $keyword) !== false) {
                            $skip = true;
                            break;
                        }
                    }
                    if (! $skip && trim($line) !== '') {
                        $contactLines[] = $line;
                    }
                }
                return implode("\n", $contactLines);
            }
        }

        return $response;
    }

    /**
     * Cancel an active handoff request and return the session to bot_active status.
     */
    public function cancelHandoff(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'session_token' => ['required', 'string', 'size:64', 'regex:/^[A-Za-z0-9]+$/'],
        ]);

        try {
            $session = ChatSession::query()
                ->where('token', $validated['session_token'])
                ->firstOrFail();
            $this->ensureAuthenticatedCompanyScope($request, $session->company_id);

            // Update session to bot_active and clear operator assignments
            $session->update([
                'status' => 'bot_active',
                'assigned_user_id' => null,
                'handed_off_at' => null,
            ]);

            return response()->json([
                'status' => 'cancelled',
                'message' => 'Handoff request cancelled.',
                'session_token' => $session->token,
            ]);
        } catch (\Throwable $e) {
            logger()->error('Cancel handoff failed', [
                'session_token' => $validated['session_token'],
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to cancel handoff request.',
            ], 500);
        }
    }

    /**
     * Returns pgvector-formatted embedding string: "[0.123,0.456,...]"
     */
    private function embedUserPrompt(string $prompt): ?string
    {
        try {
            $values = $this->embeddingService->embedQuery($prompt);

            return '[' . implode(',', array_map(
                static fn (float $value): string => (string) $value,
                $values,
            )) . ']';
        } catch (\Throwable $e) {
            $correlationId = (string) Str::uuid();
            logger()->error('Embedding generation failed', [
                'correlation_id' => $correlationId,
                'error' => $e->getMessage(),
            ]);

            throw new \RuntimeException(
                "Embedding generation failed. Correlation ID: {$correlationId}",
                previous: $e,
            );
        }
    }

    private function generateGeminiContent(string $prompt): mixed
    {
        $primaryModel = trim((string) config('gemini.model', 'gemini-3.6-flash')) ?: 'gemini-3.6-flash';
        $fallbackModel = trim((string) config('gemini.fallback_model', 'gemini-2.5-flash'));

        try {
            return retry(
                [200, 400, 800],
                fn () => Gemini::generativeModel($primaryModel)->generateContent($prompt),
                when: fn (Throwable $exception): bool => $this->shouldRetryGemini($exception),
            );
        } catch (Throwable $primaryException) {
            if ($fallbackModel === '' || $fallbackModel === $primaryModel) {
                throw $primaryException;
            }

            logger()->warning('Primary Gemini model failed; retrying with fallback model.', [
                'primary_model' => $primaryModel,
                'fallback_model' => $fallbackModel,
                'error' => $primaryException->getMessage(),
            ]);

            return retry(
                [200, 400, 800],
                fn () => Gemini::generativeModel($fallbackModel)->generateContent($prompt),
                when: fn (Throwable $exception): bool => $this->shouldRetryGemini($exception),
            );
        }
    }

    private function shouldRetryGemini(Throwable $exception): bool
    {
        if ($exception instanceof ConnectionException
            || $exception instanceof \GuzzleHttp\Exception\ConnectException) {
            return true;
        }

        $response = method_exists($exception, 'getResponse')
            ? $exception->getResponse()
            : null;
        $status = $response?->getStatusCode();

        return in_array($status, [429, 500, 503], true);
    }

    private function ensureAuthenticatedCompanyScope(Request $request, ?int $companyId): void
    {
        $user = $request->user();

        if (! $user) {
            return;
        }

        abort_unless($user->company_id && $companyId && (int) $user->company_id === (int) $companyId, 404);
    }

//     private function embedUserPrompt(string $prompt): ?string
// {
//     $model = Gemini::embeddingModel('text-embedding-004');
//     dd(get_class_methods($model));
// }
}
