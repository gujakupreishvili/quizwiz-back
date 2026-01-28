<?php

namespace App\Http\Controllers;

use App\Models\Difficulty;
use Illuminate\Http\Request;

class LevelsController extends Controller
{
    public function getAllLevels(Difficulty $levels)
	{
		return response()->json($levels->all());
	}
}
