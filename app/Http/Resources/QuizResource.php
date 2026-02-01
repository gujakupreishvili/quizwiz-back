<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class QuizResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		$user = auth('sanctum')->user();

		$myResult = $user
			? $this->results()->where('user_id', $user->id)->first()?->pivot
			: null;

		return [
			'id'               => $this->id,
			'title'            => $this->title,
			'image'            => $this->image ? asset('storage/' . $this->image) : null,
			'categories'       => $this->categories->pluck('name'),
			'status'           => $myResult ? 'Completed' : 'Not Completed',
			'score'            => $myResult?->score,
			'max_score'        => $myResult?->max_score,
			'time_taken'       => $myResult?->time_taken,
			'completed_at'     => $myResult?->completed_at
	? Carbon::parse($myResult->completed_at)->format('j M, Y')
	: null,
			'duration'         => $this->duration,
			'total_users'      => $this->results()->count(),
			'difficulty'       => $this->difficulty?->name,
			'difficulty_color' => $this->difficulty?->color,
		];
	}
}
