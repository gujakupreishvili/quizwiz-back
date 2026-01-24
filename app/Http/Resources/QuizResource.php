<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
        $user = auth('sanctum')->user();
        $userResult = $user
            ? $this->results->first()
            : null;

		return [
			'id'          => $this->id,
			'title'       => $this->title,
			'image'       => $this->image ? asset('storage/' . $this->image) : null,
			'categories'  => $this->categories->pluck('name'),
			'status'      => $user
            ? ($userResult ? 'Completed' : 'Not Completed')
            : 'Not Completed',

			'score'       => $userResult?->score,
			'max_score'   => $userResult?->max_score,
			'time_taken'  => $userResult?->time_taken,

			'duration'    => $this->duration,
			'total_users' => $this->results->count(),
			'difficulty'  => $this->difficulty?->name,
		];
	}
}
