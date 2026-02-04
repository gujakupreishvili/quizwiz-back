<?php

namespace App\Http\Resources;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResultResource extends JsonResource
{
    protected int $score;
    protected int $maxScore;
    protected int $wrongCount;
    protected int $timeTaken;

    public function __construct(Quiz $quiz, int $score, int $maxScore, int $wrongCount, int $timeTaken)
    {
        parent::__construct($quiz);

        $this->score = $score;
        $this->maxScore = $maxScore;
        $this->wrongCount = $wrongCount;
        $this->timeTaken = $timeTaken;
    }

    public function toArray(Request $request): array
    {
        return [
            'status' => 'completed',
            'quiz' => [
                'id' => $this->id,
                'title' => $this->title,
                'difficulty' => $this->difficulty?->name,
                'difficulty_color' => $this->difficulty?->color,
                'question_count' => $this->questions()->count(),
            ],
            'score' => $this->score,
            'max_score' => $this->maxScore,
            'time_taken' => $this->timeTaken,
            'wrong_count' => $this->wrongCount,
        ];
    }
}
