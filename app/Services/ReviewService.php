<?php

namespace App\Services;

use App\Models\QuestionReview;
use App\Models\User;

class ReviewService
{
    // Ghi nhận một lần trả lời (đã chọn đáp án)
    public function record(User $user, int $questionId, bool $correct): void
    {
        $review = QuestionReview::firstOrNew([
            'user_id'     => $user->id,
            'question_id' => $questionId,
        ]);

        if ($correct) {
            // Chỉ cần cập nhật nếu câu này đang nằm trong sổ và chưa thuộc
            if ($review->exists && !$review->is_mastered) {
                $review->is_mastered = true;
                $review->mastered_at = now();
                $review->save();
            }

            return;
        }

        // Sai: vào sổ (hoặc quay lại sổ nếu trước đó đã thuộc)
        $review->wrong_count   = $review->exists ? $review->wrong_count + 1 : 1;
        $review->is_mastered   = false;
        $review->mastered_at   = null;
        $review->last_wrong_at = now();
        $review->save();
    }
}