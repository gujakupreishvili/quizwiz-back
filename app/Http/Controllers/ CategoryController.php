<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
	public function index(Category $categories)
	{
		return response()->json($categories->all());
	}
}
