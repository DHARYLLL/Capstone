<?php

use App\Enums\StaffRole;
use App\Models\BusinessKnowledge;
use App\Models\BusinessUnit;
use App\Models\ChatFeedback;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Company;
use App\Models\KnowledgeDeficit;
use App\Models\User;
use App\Services\EmbeddingService;

use function Pest\Laravel\mock;

beforeEach(function () {
    $this->company = Company::query()->create(['name' => 'DARIV Corp']);
    $this->otherCompany = Company::query()->create(['name' => 'Other Corp']);

    $this->businessUnit = BusinessUnit::query()->create([
        'company_id' => $this->company->id,
        'name' => 'DARIV Waterproofing',
    ]);
    $this->otherUnit = BusinessUnit::query()->create([
        'company_id' => $this->otherCompany->id,
        'name' => 'Other Unit',
    ]);

    $this->admin = User::factory()->create([
        'company_id' => $this->company->id,
        'role' => StaffRole::ADMINISTRATOR->value,
    ]);

    $session = ChatSession::query()->create([
        'company_id' => $this->company->id,
        'business_unit_id' => $this->businessUnit->id,
        'user_identifier' => 'cust-1',
        'status' => 'bot_active',
    ]);

    $customerMsg = $session->chatMessages()->create([
        'sender_type' => 'customer',
        'message_text' => 'Do you cover basement leaks?',
        'intent' => 'General Inquiry',
    ]);
    $botMsg = $session->chatMessages()->create([
        'sender_type' => 'bot',
        'message_text' => 'I do not have enough relevant information.',
    ]);
    $feedback = ChatFeedback::query()->create([
        'chat_message_id' => $botMsg->id,
        'rating' => 'dislike',
        'comment' => 'Missing basement warranty info',
    ]);

    $this->deficit = KnowledgeDeficit::query()->create([
        'chat_feedback_id' => $feedback->id,
        'company_id' => $this->company->id,
        'business_unit_id' => $this->businessUnit->id,
        'chat_session_id' => $session->id,
        'chat_message_id' => $botMsg->id,
        'customer_query' => $customerMsg->message_text,
        'missing_context_details' => 'Customer comment: Missing basement warranty info',
        'status' => 'open',
        'flagged_at' => now(),
    ]);

    $otherSession = ChatSession::query()->create([
        'company_id' => $this->otherCompany->id,
        'business_unit_id' => $this->otherUnit->id,
        'user_identifier' => 'other-cust',
        'status' => 'bot_active',
    ]);
    $otherBotMsg = $otherSession->chatMessages()->create([
        'sender_type' => 'bot',
        'message_text' => 'Other bot reply',
    ]);
    $this->otherDeficit = KnowledgeDeficit::query()->create([
        'company_id' => $this->otherCompany->id,
        'business_unit_id' => $this->otherUnit->id,
        'chat_session_id' => $otherSession->id,
        'chat_message_id' => $otherBotMsg->id,
        'customer_query' => 'Secret other company query',
        'status' => 'open',
        'flagged_at' => now(),
    ]);
});

test('admin can view company-scoped knowledge deficits and open count', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.knowledge-deficits'))
        ->assertSuccessful()
        ->assertSee('Do you cover basement leaks?')
        ->assertSee('Missing basement warranty info')
        ->assertDontSee('Secret other company query');

    $this->actingAs($this->admin)
        ->getJson(route('admin.knowledge-deficits.open-count'))
        ->assertSuccessful()
        ->assertJson(['count' => 1]);
});

test('admin can transition deficit status and cannot mutate another company deficit', function () {
    $this->actingAs($this->admin)
        ->patchJson(route('admin.knowledge-deficits.status', $this->deficit), [
            'status' => 'dismissed',
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.status', 'dismissed');

    expect($this->deficit->fresh()->status)->toBe('dismissed');

    $this->actingAs($this->admin)
        ->patchJson(route('admin.knowledge-deficits.status', $this->otherDeficit), [
            'status' => 'resolved',
        ])
        ->assertNotFound();
});

test('admin can resolve a knowledge deficit by indexing new knowledge', function () {
    mock(EmbeddingService::class)
        ->shouldReceive('embedDocument')
        ->once()
        ->andReturn([0.1, 0.2, 0.3]);

    $this->actingAs($this->admin)
        ->postJson(route('admin.knowledge-deficits.resolve-with-knowledge', $this->deficit), [
            'business_unit_id' => $this->businessUnit->id,
            'content' => 'Yes, DARIV covers residential and commercial basement waterproofing with a 5-year warranty.',
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'resolved');

    expect($this->deficit->fresh()->status)->toBe('resolved')
        ->and(BusinessKnowledge::query()->where('company_id', $this->company->id)->count())->toBe(1);
});
