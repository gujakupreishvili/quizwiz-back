<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizDetailResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		$userId = $request->user()?->id;
		$userResult = $this->results->where('pivot.user_id', $userId)->first();
		$status = $userResult?->pivot->completed_at ? 'Completed' : 'Not Completed';

		return [
			'id'              => $this->id,
			'title'           => $this->title,
			'categories'      => $this->categories->pluck('name'),
			'description'     => $this->description,
			'image'           => $this->image ? asset('storage/' . $this->image) : null,
            'question_count'  => $this->questions()->count(),
			'total_score'     => $this->questions->sum('points'),
			'total_users'     => $this->results->count(),
			'duration'        => $this->duration,
			'status'          => $status,
			'similar_quizzes' => isset($this->similarQuizzes) ? $this->similarQuizzes : [],
		];
	}
}