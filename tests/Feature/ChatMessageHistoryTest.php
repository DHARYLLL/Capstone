<?php

use App\Enums\StaffRole;
use App\Models\BusinessUnit;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Company;
use App\Models\User;

beforeEach(function () {
    $this->company = Company::query()->create(['name' => 'History Test Company']);
    $this->businessUnit = BusinessUnit::query()->create([
        'company_id' => $this->company->id,
        'name' => 'History Test Unit',
    ]);
    $this->session = ChatSession::query()->create([
        'company_id' => $this->company->id,
        'business_unit_id' => $this->businessUnit->id,
        'user_identifier' => 'history-customer',
        'status' => 'human_active',
    ]);
    $this->admin = User::factory()->create([
        'company_id' => $this->company->id,
        'role' => StaffRole::ADMINISTRATOR->value,
    ]);
    $this->createMessage = function (array $attributes, $createdAt): ChatMessage {
        $message = $this->session->chatMessages()->create($attributes);
        $message->forceFill(['created_at' => $createdAt])->save();

        return $message;
    };
});

test('customer initial history is limited to the latest 40 messages within 24 hours', function () {
    $ids = [];

    for ($index = 1; $index <= 45; $index++) {
        $message = ($this->createMessage)([
            'sender_type' => $index % 2 === 0 ? 'bot' : 'customer',
            'message_text' => "Message {$index}",
        ], $index <= 5
            ? now()->subHours(25)->addSeconds($index)
            : now()->subHour()->addSeconds($index));
        $ids[] = $message->id;
    }

    $response = $this->getJson(route('chat.messages', $this->session->token));

    $response->assertSuccessful()
        ->assertJsonStructure([
            'status',
            'assigned_user_id',
            'handed_off_at',
            'agent_typing',
            'messages' => [
                '*' => ['id', 'chat_session_id', 'sender_type', 'message_text', 'created_at', 'feedback'],
            ],
        ])
        ->assertJsonPath('messages.0.id', $ids[5])
        ->assertJsonPath('messages.39.id', $ids[44]);

    expect(count($response->json('messages')))->toBe(40);
});

test('customer after_id polling returns newer messages and still applies handoff time', function () {
    $this->session->update(['handed_off_at' => now()->subMinutes(30)]);

    $beforeHandoff = ($this->createMessage)([
        'sender_type' => 'customer',
        'message_text' => 'Before handoff',
    ], now()->subMinutes(35));
    $afterHandoff = ($this->createMessage)([
        'sender_type' => 'agent',
        'message_text' => 'After handoff',
    ], now()->subMinutes(20));

    $this->getJson(route('chat.messages', [
        'sessionToken' => $this->session->token,
        'after_id' => $beforeHandoff->id,
    ]))
        ->assertSuccessful()
        ->assertJsonPath('messages.0.id', $afterHandoff->id)
        ->assertJsonPath('messages.0.message_text', 'After handoff')
        ->assertJsonCount(1, 'messages');
});

test('staff and admin initial history cap at 50 and increment by after_id', function () {
    $ids = [];

    for ($index = 1; $index <= 55; $index++) {
        $message = ($this->createMessage)([
            'sender_type' => 'customer',
            'message_text' => "Message {$index}",
        ], $index <= 5
            ? now()->subHours(25)->addSeconds($index)
            : now()->subHour()->addSeconds($index));
        $ids[] = $message->id;
    }

    $this->actingAs($this->admin)
        ->getJson(route('staff.chats.messages', $this->session->id))
        ->assertSuccessful()
        ->assertJsonStructure(['data', 'customer_typing'])
        ->assertJsonPath('data.0.id', $ids[5])
        ->assertJsonPath('data.49.id', $ids[54])
        ->assertJsonCount(50, 'data');

    $this->actingAs($this->admin)
        ->getJson(route('admin.chat.messages', $this->session->id))
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', $ids[5])
        ->assertJsonPath('data.49.id', $ids[54])
        ->assertJsonCount(50, 'data');

    $this->actingAs($this->admin)
        ->getJson(route('staff.chats.messages', [
            'sessionId' => $this->session->id,
            'after_id' => $ids[52],
        ]))
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', $ids[53])
        ->assertJsonCount(2, 'data');

    $this->actingAs($this->admin)
        ->getJson(route('admin.chat.messages', [
            'sessionId' => $this->session->id,
            'after_id' => $ids[52],
        ]))
        ->assertSuccessful()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'sender_type', 'message_text', 'intent', 'created_at'],
            ],
        ])
        ->assertJsonPath('data.0.id', $ids[53])
        ->assertJsonCount(2, 'data');
});

test('staff and admin fall back to the latest 20 messages when all history is older than 24 hours', function () {
    $ids = [];

    for ($index = 1; $index <= 25; $index++) {
        $message = ($this->createMessage)([
            'sender_type' => 'customer',
            'message_text' => "Old message {$index}",
        ], now()->subHours(30)->addSeconds($index));
        $ids[] = $message->id;
    }

    $expectedIds = array_slice($ids, -20);

    $this->actingAs($this->admin)
        ->getJson(route('staff.chats.messages', $this->session->id))
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', $expectedIds[0])
        ->assertJsonPath('data.19.id', $expectedIds[19])
        ->assertJsonCount(20, 'data');

    $this->actingAs($this->admin)
        ->getJson(route('admin.chat.messages', $this->session->id))
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', $expectedIds[0])
        ->assertJsonPath('data.19.id', $expectedIds[19])
        ->assertJsonCount(20, 'data');
});
