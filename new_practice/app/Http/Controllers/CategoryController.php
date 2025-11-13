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

    public function create_category(){
        return view("api.categories.category_create");
    }

    public function category_store(Request $request){
        $request->validate([
            "name"=> "required",
        ]);

        course_categories::create($request->all());

        return redirect()->route("categories_index");
    }
}
