<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudetController extends Controller
{
    public function index(Request $request){
        $students = \App\Models\Student::all();
        return view('dashboard', compact('students'));
    }

    public function store(Request $request)
    {
        $s = new \App\Models\Student;
        $s->name = $request->name;
        $s->email = $request->email;
        $s->course = $request->course;
        $s->save();
        return back();
    }

    public function edit($id)
    {
        $student = \App\Models\Student::find($id);
        return view('edit', compact('student'));
    }

    public function destroy($id)
    {
        $student = \App\Models\Student::find($id);
        $student->delete();
        return back();
    }
}