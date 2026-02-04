<?php

namespace App\Http\Controllers;

use App\Http\Resources\StartQuizResource;
use App\Models\Quiz;

class StartQuizController extends Controller
{
	public function startQuiz(Quiz $quiz): StartQuizResource
	{
		$quiz->load(
			'questions.answers',
			'categories',
			'difficulty',
		);
		return new StartQuizResource($quiz);
	}
}
