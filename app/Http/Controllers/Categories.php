<?php

namespace App\Http\Controllers;

use App\Models\Category;

class Categories extends Controller
{
    public function getAllCategories(Category $categories)
	{
		return response()->json($categories->all());
	}
}
