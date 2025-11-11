<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\roles;

class UserController extends Controller
{
    public function teachers_index(){
        $current_role = roles::where("name","Преподаватель")->first();
        $teachers = User::where('role_id', $current_role->id )->get();
        return view('api.teachers.teachers_index', compact('teachers'));
    }

    public function teacher_create(){
        return view('api.teachers.teacher_create');
    }
}
