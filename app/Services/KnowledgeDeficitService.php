<?php

namespace App\Services;

use App\Models\ChatFeedback;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\KnowledgeDeficit;

class KnowledgeDeficitService
{
    public function recordLowSimilarity(
        ChatMessage $botMessage,
        ChatMessage $customerMessage,
        ChatSession $session,
        float $distanceThreshold,
        ?float $nearestDistance,
    ): KnowledgeDeficit {
        $details = sprintf(
            'RAG retrieval miss: no knowledge match met cosine distance <= %.4f (equivalent similarity >= %.4f).',
            $distanceThreshold,
            1 - $distanceThreshold,
        );

        if ($nearestDistance !== null) {
            $details .= sprintf(
                ' Nearest match distance: %.4f; similarity: %.4f.',
                $nearestDistance,
                1 - $nearestDistance,
            );
        } else {
            $details .= ' No embedded knowledge matches were available for comparison.';
        }

        return $this->upsert($botMessage, $customerMessage, $session, $details);
    }

    public function recordNegativeFeedback(
        ChatMessage $botMessage,
        ?ChatMessage $customerMessage,
        ?ChatSession $session,
        ChatFeedback $feedback,
        ?string $comment,
    ): KnowledgeDeficit {
        $details = "Customer marked the bot response as unhelpful.\nBot response:\n{$botMessage->message_text}";

        if ($comment !== null && trim($comment) !== '') {
            $details = "Customer comment:\n{$comment}\n\n{$details}";
        }

        return $this->upsert($botMessage, $customerMessage, $session, $details, $feedback);
    }

    private function upsert(
        ChatMessage $botMessage,
        ?ChatMessage $customerMessage,
        ?ChatSession $session,
        string $details,
        ?ChatFeedback $feedback = null,
    ): KnowledgeDeficit {
        $deficit = KnowledgeDeficit::query()->firstOrCreate(
            ['chat_message_id' => $botMessage->id],
            [
                'chat_feedback_id' => $feedback?->id,
                'company_id' => $session?->company_id,
                'business_unit_id' => $session?->business_unit_id,
                'chat_session_id' => $session?->id,
                'customer_query' => $customerMessage?->message_text ?? 'Customer query unavailable.',
                'missing_context_details' => $details,
                'status' => 'open',
                'flagged_at' => now(),
            ],
        );

        $deficit->fill([
            'chat_feedback_id' => $feedback?->id ?? $deficit->chat_feedback_id,
            'company_id' => $session?->company_id,
            'business_unit_id' => $session?->business_unit_id,
            'chat_session_id' => $session?->id ?? $botMessage->chat_session_id,
            'customer_query' => $customerMessage?->message_text
                ?? $deficit->customer_query
                ?? 'Customer query unavailable.',
            'missing_context_details' => $this->mergeDetails(
                $deficit->missing_context_details,
                $details,
            ),
            'status' => 'open',
            'flagged_at' => now(),
        ])->save();

        return $deficit;
    }

    private function mergeDetails(?string $existingDetails, string $newDetails): ?string
    {
        $sections = array_values(array_unique(array_filter(
            array_map(
                static fn (string $section): string => trim($section),
                array_merge(
                    explode("\n\n", (string) $existingDetails),
                    explode("\n\n", $newDetails),
                ),
            ),
            static fn (string $section): bool => $section !== '',
        )));

        return $sections === [] ? null : implode("\n\n", $sections);
    }
}
