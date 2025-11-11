<?php

namespace App\Http\Controllers;

use App\Models\course_categories;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categories_index(){
        $categories = course_categories::all();
        return view("api.categories.category_index" , compact("categories"));
    }
}
