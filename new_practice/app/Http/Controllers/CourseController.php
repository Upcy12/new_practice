<?php

namespace App\Http\Controllers;

use App\Models\courses;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function courses_index(){
        $courses = courses::all();
        return view("api.courses.courses_index", compact("courses"));
    }
}
