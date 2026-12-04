<?php

use App\Enums\StaffRole;
use App\Models\BusinessUnit;
use App\Models\ChatFeedback;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Company;
use App\Models\User;

beforeEach(function () {
    $this->company = Company::query()->create(['name' => 'DARIV Corp']);
    $this->otherCompany = Company::query()->create(['name' => 'Competitor Corp']);

    $this->unit = BusinessUnit::query()->create([
        'company_id' => $this->company->id,
        'name' => 'DARIV Waterproofing',
    ]);

    $this->admin = User::factory()->create([
        'company_id' => $this->company->id,
        'role' => StaffRole::ADMINISTRATOR->value,
    ]);
});

test('analytics computes company-scoped metrics, csat, intents, and respects timeline range', function () {
    $recentSession = ChatSession::query()->create([
        'company_id' => $this->company->id,
        'business_unit_id' => $this->unit->id,
        'user_identifier' => 'recent-user',
        'status' => 'bot_active',
    ]);

    $q1 = $recentSession->chatMessages()->create([
        'sender_type' => 'customer',
        'message_text' => 'How much is roof waterproofing?',
        'intent' => 'Pricing & Quotes',
        'created_at' => now()->subDays(2),
    ]);
    $b1 = $recentSession->chatMessages()->create([
        'sender_type' => 'bot',
        'message_text' => 'Roof waterproofing starts at PHP 500/sqm.',
        'created_at' => now()->subDays(2)->addSeconds(4),
    ]);
    ChatFeedback::query()->create([
        'chat_message_id' => $b1->id,
        'rating' => 'like',
        'created_at' => now()->subDays(2),
    ]);

    $oldSession = ChatSession::query()->create([
        'company_id' => $this->company->id,
        'business_unit_id' => $this->unit->id,
        'user_identifier' => 'old-user',
        'status' => 'bot_active',
        'handed_off_at' => now()->subDays(45),
    ]);
    $oldSession->chatMessages()->create([
        'sender_type' => 'customer',
        'message_text' => 'Old warranty question',
        'intent' => 'Warranty',
        'created_at' => now()->subDays(45),
    ]);
    $oldBot = $oldSession->chatMessages()->create([
        'sender_type' => 'bot',
        'message_text' => 'Old reply',
        'created_at' => now()->subDays(45)->addSeconds(6),
    ]);
    ChatFeedback::query()->create([
        'chat_message_id' => $oldBot->id,
        'rating' => 'dislike',
        'comment' => 'Needed more detail',
        'created_at' => now()->subDays(45),
    ]);

    $otherSession = ChatSession::query()->create([
        'company_id' => $this->otherCompany->id,
        'user_identifier' => 'other-user',
        'status' => 'bot_active',
    ]);
    $otherSession->chatMessages()->create([
        'sender_type' => 'customer',
        'message_text' => 'Other company question',
        'intent' => 'Scheduling',
    ]);

    // All Time should include both company queries (2) and 50% CSAT
    $this->actingAs($this->admin)
        ->get(route('admin.analytics', ['range' => 'all']))
        ->assertSuccessful()
        ->assertViewHas('feedbackStats', fn (array $stats): bool => $stats['like'] === 1
            && $stats['dislike'] === 1
            && $stats['positivePercent'] === 50.0)
        ->assertViewHas('intentDistribution', fn ($intents): bool => $intents->count() === 2)
        ->assertSee('Needed more detail')
        ->assertDontSee('Scheduling');

    // Last 7 Days should include only the recent query (100% CSAT, 1 answered)
    $this->actingAs($this->admin)
        ->get(route('admin.analytics', ['range' => '7']))
        ->assertSuccessful()
        ->assertViewHas('feedbackStats', fn (array $stats): bool => $stats['like'] === 1
            && $stats['dislike'] === 0
            && $stats['positivePercent'] === 100.0)
        ->assertViewHas('fulfillmentRatio', fn (array $ratio): bool => $ratio['aiResolved'] === 1
            && $ratio['humanEscalated'] === 0);
});
