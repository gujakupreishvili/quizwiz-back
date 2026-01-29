<?php

namespace App\Http\Controllers;

use App\Models\Difficulty;

class DifficultyController extends Controller
{
	public function index(Difficulty $levels)
	{
		return response()->json($levels->all());
	}
}
