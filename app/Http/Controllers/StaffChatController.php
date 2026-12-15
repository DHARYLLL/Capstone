<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffChatController extends Controller
{
    public function index(): View
    {
        $this->touchLastSeen();
        return view('staff.chat');
    }

    public function sessions(): JsonResponse
    {
        $this->touchLastSeen();
        $sessions = ChatSession::query()
            ->with(['assignedUser:id,name', 'lastMessage'])
            ->where('company_id', Auth::user()->company_id)
            ->whereIn('status', ['waiting', 'human_active'])
            ->latest('updated_at')
            ->get()
            ->map(static fn (ChatSession $session): array => [
                'id' => $session->id,
                'customer_name' => $session->user_identifier ?: 'Guest Customer',
                'latest_message' => $session->lastMessage?->message_text ?? 'No messages yet.',
                'status' => $session->status === 'waiting' ? 'waiting' : 'active',
                'raw_status' => $session->status,
                'assigned_user_id' => $session->assigned_user_id,
                'assigned_user_name' => $session->assignedUser?->name,
                'updated_at' => $session->updated_at?->toIso8601String(),
            ]);

        $companyId = Auth::user()->company_id;

        return response()->json([
            'data' => $sessions,
            'pending_count' => ChatSession::query()
                ->where('company_id', $companyId)
                ->where('status', 'waiting')
                ->count(),
            'active_count' => ChatSession::query()
                ->where('company_id', $companyId)
                ->where('status', 'human_active')
                ->whereNotNull('assigned_user_id')
                ->count(),
        ]);
    }

    public function pendingCount(): JsonResponse
    {
        $this->touchLastSeen();
        $companyId = Auth::user()?->company_id;

        abort_unless($companyId, 403);

        return response()->json([
            'count' => ChatSession::query()
                ->where('company_id', $companyId)
                ->where('status', 'waiting')
                ->count(),
        ]);
    }

    public function messages(Request $request, int $sessionId): JsonResponse
    {
        $this->touchLastSeen();
        $session = $this->resolveSessionById($sessionId);
        $this->ensureCompanySession($session);

        $messagesQuery = $session->chatMessages();
        if ($request->filled('after_id')) {
            $messages = $messagesQuery
                ->where('id', '>', (int) $request->query('after_id'))
                ->orderBy('id')
                ->get();
        } else {
            $messages = $messagesQuery
                ->where('created_at', '>=', now()->subHours(24))
                ->latest('id')
                ->limit(50)
                ->get()
                ->reverse()
                ->values();

            if ($messages->isEmpty()) {
                $messages = $session->chatMessages()
                    ->latest('id')
                    ->limit(20)
                    ->get()
                    ->reverse()
                    ->values();
            }
        }

        $customerTyping = Cache::has("session_{$session->id}_typing_customer");

        return response()->json([
            'data' => $messages,
            'customer_typing' => $customerTyping,
        ]);
    }

    public function sendTyping(int $sessionId): JsonResponse
    {
        $this->touchLastSeen();
        $session = $this->resolveSessionById($sessionId);
        $this->ensureCompanySession($session);

        Cache::put("session_{$session->id}_typing_agent", true, now()->addSeconds(4));

        return response()->json(['status' => 'ok']);
    }

    public function sessionStatus(int $sessionId): JsonResponse
    {
        $this->touchLastSeen();
        $session = $this->resolveSessionById($sessionId);
        $this->ensureCompanySession($session);

        $customerTyping = Cache::has("session_{$session->id}_typing_customer");

        return response()->json([
            'session_id' => $session->id,
            'status' => $session->status,
            'assigned_user_id' => $session->assigned_user_id,
            'customer_typing' => $customerTyping,
        ]);
    }

    public function sendMessage(Request $request, int $sessionId): JsonResponse
    {
        $this->touchLastSeen();
        $session = $this->resolveSessionById($sessionId);
        $this->ensureCompanySession($session);
        abort_unless($session->status === 'human_active' && $session->assigned_user_id === Auth::id(), 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $message = $session->chatMessages()->create([
            'sender_type' => 'agent',
            'message_text' => trim($validated['message']),
        ]);

        return response()->json(['data' => $message], 201);
    }

    public function claimSession(int $sessionId): JsonResponse
    {
        $this->touchLastSeen();
        $session = $this->resolveSessionById($sessionId);
        $this->ensureCompanySession($session);

        $claimedSession = DB::transaction(function () use ($sessionId): ChatSession {
            $lockedSession = ChatSession::query()
                ->lockForUpdate()
                ->whereKey($sessionId)
                ->firstOrFail();

            abort_unless(
                $lockedSession->company_id === Auth::user()->company_id,
                404,
            );
            abort_unless(
                in_array($lockedSession->status, ['waiting', 'pending', 'human_active'], true),
                422,
                'This chat is no longer available for claiming.',
            );
            abort_unless(
                $lockedSession->assigned_user_id === null
                    || $lockedSession->assigned_user_id === Auth::id(),
                409,
                'This chat has already been claimed by another operator.',
            );

            $lockedSession->update([
                'status' => 'human_active',
                'handed_off_at' => $lockedSession->handed_off_at ?? now(),
                'assigned_user_id' => Auth::id(),
            ]);

            return $lockedSession->fresh(['assignedUser:id,name']);
        });

        return response()->json(['success' => true, 'data' => $claimedSession]);
    }

    public function resolveSession(int $sessionId): JsonResponse
    {
        $this->touchLastSeen();
        $session = $this->resolveSessionById($sessionId);
        $this->ensureCompanySession($session);
        abort_unless($session->assigned_user_id === Auth::id(), 403);

        $session->status = 'bot_active';
        $session->assigned_user_id = null;
        $session->save();

        return response()->json(['status' => 'bot_active']);
    }

    private function ensureCompanySession(ChatSession $session): void
    {
        abort_unless($session->company_id === Auth::user()->company_id, 404);
    }

    private function resolveSessionById(int $sessionId): ChatSession
    {
        return ChatSession::query()
            ->whereKey($sessionId)
            ->firstOrFail();
    }

    private function touchLastSeen(): void
    {
        $user = Auth::user();

        if ($user instanceof User) {
            $user->update(['last_seen_at' => now()]);
        }
    }
}
