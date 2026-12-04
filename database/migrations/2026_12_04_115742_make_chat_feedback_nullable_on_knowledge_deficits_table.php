<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('knowledge_deficits', function (Blueprint $table): void {
            $table->dropForeign(['chat_feedback_id']);
        });

        Schema::table('knowledge_deficits', function (Blueprint $table): void {
            $table->unsignedBigInteger('chat_feedback_id')->nullable()->change();
            $table->foreign('chat_feedback_id')
                ->references('id')
                ->on('bot_feedbacks')
                ->cascadeOnDelete();
            $table->unique('chat_message_id', 'knowledge_deficits_chat_message_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('knowledge_deficits')
            ->whereNull('chat_feedback_id')
            ->exists()) {
            throw new RuntimeException(
                'Cannot make knowledge_deficits.chat_feedback_id required while feedback-free deficits exist.'
            );
        }

        Schema::table('knowledge_deficits', function (Blueprint $table): void {
            $table->dropUnique('knowledge_deficits_chat_message_id_unique');
            $table->dropForeign(['chat_feedback_id']);
        });

        Schema::table('knowledge_deficits', function (Blueprint $table): void {
            $table->unsignedBigInteger('chat_feedback_id')->nullable(false)->change();
            $table->foreign('chat_feedback_id')
                ->references('id')
                ->on('bot_feedbacks')
                ->cascadeOnDelete();
        });
    }
};
