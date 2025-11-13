<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\roles;
use App\Models\specialisations;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function teachers_index(){
        $current_role = roles::where("name","Преподаватель")->first();
        $teachers = User::where('role_id', $current_role->id )->get();
        return view('api.teachers.teachers_index', compact('teachers'));
    }

    public function teacher_create(){
        $specialisations = specialisations::all();
        $roles = roles::all();
        return view('api.teachers.teacher_create', compact('specialisations','roles'));
    }

    public function teacher_store(Request $request){
        $request->validate([
            'name'=> 'required',
            'sername' =>'required',
            'email'=> 'required',
            'password'=> 'required',
            'specialisation_id' => 'required',
            'role_id'=> 'required',
        ]);

        $user = User::create($request->all());
        return redirect()->route('teachers_index');
    }

    public function sign_in(Request $request){
        $data = $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);

        if(!Auth::attempt($data)){
            return back()->with('not_true','Неверный пароль или email');
        }
        return redirect()->route('courses_index');
    }
}
