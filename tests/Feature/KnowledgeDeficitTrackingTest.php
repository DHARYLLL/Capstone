<?php

use App\Http\Controllers\ChatbotController;
use App\Jobs\ProcessChatFeedbackJob;
use App\Models\BusinessUnit;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Company;
use App\Models\KnowledgeDeficit;
use App\Services\KnowledgeDeficitService;

beforeEach(function () {
    $this->company = Company::query()->create(['name' => 'Example Company']);
    $this->businessUnit = BusinessUnit::query()->create([
        'company_id' => $this->company->id,
        'name' => 'Example Unit',
    ]);
    $this->session = ChatSession::query()->create([
        'company_id' => $this->company->id,
        'business_unit_id' => $this->businessUnit->id,
        'user_identifier' => 'customer-1',
        'status' => 'bot_active',
    ]);
    $this->customerMessage = $this->session->chatMessages()->create([
        'sender_type' => 'customer',
        'message_text' => 'What is the coverage period?',
    ]);
});

test('records an insufficient-knowledge response as an idempotent open deficit', function () {
    $method = new ReflectionMethod(ChatbotController::class, 'insufficientKnowledgeResponse');
    $response = $method->invoke(
        app(ChatbotController::class),
        $this->session,
        $this->customerMessage,
        $this->customerMessage->message_text,
        0.40,
        0.57,
    );

    $botMessage = ChatMessage::query()->findOrFail($response->getData(true)['message_id']);
    $deficit = KnowledgeDeficit::query()
        ->where('chat_message_id', $botMessage->id)
        ->firstOrFail();

    expect($deficit->chat_feedback_id)->toBeNull()
        ->and($deficit->customer_query)->toBe($this->customerMessage->message_text)
        ->and($deficit->company_id)->toBe($this->company->id)
        ->and($deficit->business_unit_id)->toBe($this->businessUnit->id)
        ->and($deficit->chat_session_id)->toBe($this->session->id)
        ->and($deficit->status)->toBe('open')
        ->and($deficit->missing_context_details)->toContain('distance <= 0.4000')
        ->and($deficit->missing_context_details)->toContain('distance: 0.5700; similarity: 0.4300');

    $firstFlaggedAt = $deficit->flagged_at;
    $this->travelTo(now()->addMinute());

    app(KnowledgeDeficitService::class)->recordLowSimilarity(
        $botMessage,
        $this->customerMessage,
        $this->session,
        0.40,
        0.57,
    );

    expect(KnowledgeDeficit::query()->count())->toBe(1)
        ->and($deficit->refresh()->flagged_at->greaterThan($firstFlaggedAt))->toBeTrue();
});

test('links later negative feedback to the low-similarity deficit and preserves both details', function () {
    $method = new ReflectionMethod(ChatbotController::class, 'insufficientKnowledgeResponse');
    $response = $method->invoke(
        app(ChatbotController::class),
        $this->session,
        $this->customerMessage,
        $this->customerMessage->message_text,
        0.40,
        0.57,
    );
    $botMessageId = $response->getData(true)['message_id'];
    $deficit = KnowledgeDeficit::query()
        ->where('chat_message_id', $botMessageId)
        ->firstOrFail();
    $firstFlaggedAt = $deficit->flagged_at;

    $this->travelTo(now()->addMinute());
    app()->call([
        new ProcessChatFeedbackJob($botMessageId, 'dislike', 'Please add the exact policy details.'),
        'handle',
    ]);

    $deficit->refresh();

    expect(KnowledgeDeficit::query()->count())->toBe(1)
        ->and($deficit->chat_feedback_id)->not->toBeNull()
        ->and($deficit->status)->toBe('open')
        ->and($deficit->flagged_at->greaterThan($firstFlaggedAt))->toBeTrue()
        ->and($deficit->missing_context_details)->toContain('RAG retrieval miss')
        ->and($deficit->missing_context_details)->toContain('Please add the exact policy details.')
        ->and($deficit->missing_context_details)->toContain('Customer marked the bot response as unhelpful');

    app()->call([
        new ProcessChatFeedbackJob($botMessageId, 'dislike', 'Please add the exact policy details.'),
        'handle',
    ]);

    expect(KnowledgeDeficit::query()->count())->toBe(1)
        ->and(substr_count($deficit->fresh()->missing_context_details, 'RAG retrieval miss'))->toBe(1)
        ->and(substr_count($deficit->fresh()->missing_context_details, 'Customer marked the bot response as unhelpful'))->toBe(1);
});

test('keeps ambiguous routing separate from a retrieval knowledge deficit', function () {
    $method = new ReflectionMethod(ChatbotController::class, 'ambiguousChatResponse');
    $method->invoke(
        app(ChatbotController::class),
        $this->session,
        $this->customerMessage,
        $this->customerMessage->message_text,
    );

    expect(KnowledgeDeficit::query()->count())->toBe(0);
});
