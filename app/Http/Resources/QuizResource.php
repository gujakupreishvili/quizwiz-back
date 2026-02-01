<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		$user = auth('sanctum')->user();
		$hasValidResult = $user &&
						 isset($this->user_score) &&
						 $this->user_score !== null;
		return [
			'id'          => $this->id,
			'title'       => $this->title,
			'image'       => $this->image ? asset('storage/' . $this->image) : null,
			'categories'  => $this->categories->pluck('name'),
			'status'      => $hasValidResult ? 'Completed' : 'Not Completed',

			'score'       => $hasValidResult ? (int)$this->user_score : null,
			'max_score'   => $hasValidResult ? (int)$this->user_max_score : null,
			'time_taken'  => $hasValidResult ? (int)$this->user_time_taken : null,

			'duration'    => $this->duration,
			'total_users' => $this->results()->count(),
			'difficulty'  => $this->difficulty?->name,
		];
	}
}
