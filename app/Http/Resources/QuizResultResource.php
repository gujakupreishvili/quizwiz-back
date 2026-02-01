<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizResultResource extends JsonResource
{
    protected $score;
    protected $maxScore;
    protected $wrongCount;
    protected $timeTaken;

    public function __construct($quiz, $score, $maxScore, $wrongCount, $timeTaken)
    {
        parent::__construct($quiz);

        $this->score = $score;
        $this->maxScore = $maxScore;
        $this->wrongCount = $wrongCount;
        $this->timeTaken = $timeTaken;
    }

    public function toArray($request): array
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
