<?php

use Illuminate\Support\Facades\Route;

//gi add ni gar -- start --
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OperatorChatController;
use App\Http\Controllers\StaffChatController;
use App\Http\Controllers\ChatFeedbackController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\KnowledgeDeficitController;
use App\Models\ChatSession;

Route::bind('session', function (string $value): ChatSession {
    abort_unless(ctype_digit($value), 404);

    return ChatSession::query()->whereKey((int) $value)->firstOrFail();
});
//gi add ni gar -- end--

// ── Public: redirects to login page ──
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/chat/demo', function () {
    return view('chat.demo');
})->name('chat.demo');

Route::get('/chat/playground', function () {
    return view('chat.playground');
})->name('chat.playground');


// ── Authentication Login / Logout Routes ──
// Route::get('/login', function () {
//     if (session()->has('user_role')) {
//         if (session('user_role') === 'Administrator') {
//             return redirect()->route('admin.dashboard');
//         } else {
//             return redirect()->route('staff.chat');
//         }
//     }
//     return view('auth.login');
// })->name('login');

// Route::post('/login', function () {
//     $email = request('email');
//     $password = request('password');

//     // Simple mock authentication for demo / evaluation
//     if ($email === 'admin@dariv.com' && $password === 'password') {
//         session([
//             'user_name' => 'Admin User',
//             'user_email' => 'admin@dariv.com',
//             'user_role' => 'Administrator',
//             'user_avatar' => '🛡️'
//         ]);
//         return redirect()->route('admin.dashboard');
//     } elseif ($email === 'mae.s@dariv.com' && $password === 'password') {
//         session([
//             'user_name' => 'Mae S.',
//             'user_email' => 'mae.s@dariv.com',
//             'user_role' => 'Lead Operator',
//             'user_avatar' => '☔'
//         ]);
//         return redirect()->route('staff.chat');
//     }

//     return back()->withErrors(['auth' => 'Invalid email or password. Use "password" for both accounts.']);
// })->name('login.post');

//login in gar
Route::controller(AuthController::class)->group(function (): void {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.attempt');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');

    // Forgot / Reset Password
    Route::get('/forgot-password', 'showForgotPassword')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetPassword')->name('password.reset');
    Route::post('/reset-password', 'resetPassword')->name('password.update');
});



Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Public Legal & Privacy Page ──
Route::view('/legal', 'legal.index')->name('legal');


// ── Admin panel (Protected Single-Company Console) ──────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Administrator'])
    ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/knowledge-base', [AdminController::class, 'knowledgeBase'])->name('knowledge-base');
    Route::post('/knowledge-base/chunks', [AdminController::class, 'storeChunk'])->name('knowledge.chunks.store');
    Route::delete('/knowledge-base/chunks/{knowledge}', [AdminController::class, 'destroyChunk'])->name('knowledge.chunks.destroy');
    Route::patch('/knowledge-base/chunks/{knowledge}', [AdminController::class, 'updateChunk'])->name('knowledge.chunks.update');
    Route::post('/knowledge-base/upload', [AdminController::class, 'uploadKnowledge'])
        ->name('knowledge.upload');
    Route::get('/knowledge-base/staged', [AdminController::class, 'stagedKnowledge'])
        ->name('knowledge.staged');
    Route::post('/knowledge-base/staged/{stagedDocument}/approve', [AdminController::class, 'approveStagedKnowledge'])
        ->name('knowledge.approve');
    Route::delete('/knowledge-base/staged/{stagedDocument}', [AdminController::class, 'discardStagedKnowledge'])
        ->name('knowledge.discard');
    Route::post('/business-units/{businessUnit}/knowledge/upload-pdf', [AdminController::class, 'uploadPdf'])
        ->name('knowledge.upload-pdf');

    Route::controller(KnowledgeDeficitController::class)->group(function (): void {
        Route::get('/knowledge-deficits', 'index')->name('knowledge-deficits');
        Route::get('/knowledge-deficits/open-count', 'openCount')->name('knowledge-deficits.open-count');
        Route::patch('/knowledge-deficits/{deficit}/status', 'updateStatus')
            ->whereNumber('deficit')
            ->name('knowledge-deficits.status');
        Route::post('/knowledge-deficits/{deficit}/resolve-with-knowledge', 'resolveWithKnowledge')
            ->whereNumber('deficit')
            ->name('knowledge-deficits.resolve-with-knowledge');
    });

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    Route::controller(AdminChatController::class)->group(function (): void {
        Route::get('/chat', 'index')->name('chat');
        Route::get('/chat/sessions', 'sessions')->name('chat.sessions');
        Route::get('/chat/pending-count', 'pendingCount')->name('chat.pending-count');
        Route::get('/chat/{sessionId}/messages', 'messages')
            ->whereNumber('sessionId')
            ->name('chat.messages');
        Route::post('/chat/{sessionId}/claim', 'claim')
            ->whereNumber('sessionId')
            ->middleware('throttle:10,1')
            ->name('chat.claim');
        Route::post('/chat/{sessionId}/reply', 'reply')
            ->whereNumber('sessionId')
            ->name('chat.reply');
        Route::post('/chat/{sessionId}/resolve', 'resolve')
            ->whereNumber('sessionId')
            ->name('chat.resolve');
    });

    Route::get('/staff', [StaffController::class, 'index'])->name('staff');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::patch('/staff/{id}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::post('/staff/{id}/restore', [StaffController::class, 'restore'])->name('staff.restore');

    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs');

    Route::view('/settings', 'admin.settings')->name('settings');
    Route::post('/settings/profile', [AuthController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/settings/password', [AuthController::class, 'updatePassword'])->name('settings.password.update');
    Route::post('/settings', [AuthController::class, 'updateProfile'])->name('settings.post');

});

// ── Staff panel (Protected Chat & Handoff Console) ──────────────────────────────────────────────
Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:Administrator,Lead Operator'])
    ->group(function () {

    Route::get('/chat', [StaffChatController::class, 'index'])->name('chat');
    Route::get('/chats', [StaffChatController::class, 'sessions'])->name('chats.index');
    Route::get('/chats/pending-count', [StaffChatController::class, 'pendingCount'])->name('chats.pending-count');
    Route::get('/chats/{sessionId}/messages', [StaffChatController::class, 'messages'])
        ->whereNumber('sessionId')
        ->name('chats.messages');
    Route::post('/chats/{sessionId}/messages', [StaffChatController::class, 'sendMessage'])
        ->whereNumber('sessionId')
        ->name('chats.messages.store');
    Route::post('/chats/{sessionId}/claim', [StaffChatController::class, 'claimSession'])
        ->whereNumber('sessionId')
        ->middleware('throttle:10,1')
        ->name('chats.claim');
    Route::post('/chats/{sessionId}/resolve', [StaffChatController::class, 'resolveSession'])
        ->whereNumber('sessionId')
        ->name('chats.resolve');
    Route::post('/chats/{sessionId}/typing', [StaffChatController::class, 'sendTyping'])
        ->whereNumber('sessionId')
        ->name('chats.typing');
    Route::get('/chats/{sessionId}/status', [StaffChatController::class, 'sessionStatus'])
        ->whereNumber('sessionId')
        ->name('chats.status');

    Route::view('/settings', 'staff.settings')
        ->middleware('role:Lead Operator,Administrator')
        ->name('settings');
    Route::post('/settings/profile', [AuthController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/settings/password', [AuthController::class, 'updatePassword'])->name('settings.password.update');
    Route::post('/settings', [AuthController::class, 'updateProfile'])->name('settings.post');

});


// ── Public fallback: redirect any slug to admin dashboard ──
Route::get('/{slug}', function () {
    return redirect()->route('admin.dashboard');
})->name('business.landing');

// para sa chatbot
Route::controller(ChatbotController::class)->group(function (): void {
    // 1. The endpoint that serves the UI inside the iframe
    Route::get('/chat/widget', 'widget')->name('chat.widget');

    // 2. Direct page view (e.g. for standalone testing or full-page view)
    Route::get('/chat/{businessUnit}', 'chat')
        ->whereNumber('businessUnit')
        ->name('chat.show');

    // 3. The API endpoint that receives messages and returns Gemini replies
    Route::post('/chat/{businessUnit}/ask', 'ask')
        ->whereNumber('businessUnit')
        ->middleware('throttle:30,1')
        ->name('chat.ask');

    // 4. Public endpoint used by the embedded widget to poll live replies
    Route::get('/get-messages/{sessionToken}', 'getMessages')
        ->where('sessionToken', '[A-Za-z0-9]{64}')
        ->middleware('throttle:120,1')
        ->name('chat.messages');
    Route::post('/chat/{sessionToken}/typing', 'notifyTyping')
        ->where('sessionToken', '[A-Za-z0-9]{64}')
        ->name('chat.typing');
    Route::get('/api/chatbot/contact-info', [ChatbotController::class, 'getContactInfo'])->name('chatbot.contact-info');
    
    // 5. Cancel handoff endpoint
    Route::post('/api/chatbot/cancel-handoff', [ChatbotController::class, 'cancelHandoff'])
        ->middleware('throttle:10,1')
        ->name('chatbot.cancel-handoff');
});

Route::post('/chat/feedback', [ChatFeedbackController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('chat.feedback.store');