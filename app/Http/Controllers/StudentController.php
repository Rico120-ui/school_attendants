<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    // Show student dashboard
    public function dashboard()
    {
       return view('student.student_dashboard', ['user' => Auth::user()]);
    }

    // Optional: add more student-related methods here
}
