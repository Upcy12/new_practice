<?php

namespace App\Http\Controllers;

use App\Models\course_categories;
use App\Models\courses;
use App\Models\roles;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function courses_index(){
        $courses = courses::all();
        return view("api.courses.courses_index", compact("courses"));
    }

    public function create_course(){
        $teacherRole = roles::where("name","Преподаватель")->first();
        $teachers = User::where("role_id",$teacherRole->id)->get();
        $categories = course_categories::all();
        return view("api.courses.course_create",compact('teachers','categories'));
    }

    public function course_store(Request $request){
        $request->validate([
            'name' =>'required',
            'user_id'=> 'required',
            'description'=> 'required',
            'duration'=> 'required',
            'category_id'=> 'required',
        ]);
        $course = courses::create($request->all());
        return redirect()->route('courses_index');
    }

    public function course_update($id){
        $teacherRole = roles::where("name","Преподаватель")->first();
        $teachers = User::where("role_id",$teacherRole->id)->get();
        $categories = course_categories::all();

        $current_course = courses::where('id', $id)->first();

        // return $current_course;

        return view('api.courses.course_update', compact('current_course','teachers','categories'));
    }

    public function see_course($id){
        $course = courses::where('id', $id)->first();
        return view('api.courses.course_show', compact('course'));
    }
}
