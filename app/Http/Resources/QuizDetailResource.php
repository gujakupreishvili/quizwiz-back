<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = auth('sanctum')->user();

        $hasValidResult = $user &&
                         isset($this->user_score) &&
                         $this->user_score !== null;

        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'categories'      => $this->categories->pluck('name'),
            'description'     => $this->description,
            'image'           => $this->image ? asset('storage/' . $this->image) : null,
            'question_count'  => $this->questions->count(),
            'total_score'     => $this->questions->sum('points'),
            'total_users'     => $this->results()->count(),
            'duration'        => $this->duration,
            'difficulty'      => $this->difficulty?->name,

            'status'          => $hasValidResult ? 'Completed' : 'Not Completed',
            'score'           => $hasValidResult ? (int)$this->user_score : null,
            'max_score'       => $hasValidResult ? (int)$this->user_max_score : null,
            'time_taken'      => $hasValidResult ? (int)$this->user_time_taken : null,

            'similar_quizzes' => $this->similarQuizzes ?? [],
        ];
    }
}