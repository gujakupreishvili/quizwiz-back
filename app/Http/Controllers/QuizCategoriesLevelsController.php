<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Difficulty;


class QuizCategoriesLevelsController extends Controller
{
	public function getAllCategories(Category $categories)
	{
		return response()->json($categories->all());
	}

	public function getAllLevels(Difficulty $levels)
	{
		return response()->json($levels->all());
	}

}
