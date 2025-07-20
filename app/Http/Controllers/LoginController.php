<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Show login form (if you want to handle showing the view here)
    public function showLoginForm()
    {
        return view('login.login'); // Your blade view path
    }

    // Handle login POST
    public function login(Request $request)
{
    $request->validate([
        'UserprofileID' => 'required|integer|exists:user_profiles,UserprofileID',
        'username' => 'required|string',
        'password' => 'required|string',
        'user_type' => 'required|in:student,teacher',
    ]);

    $userTypeMap = [
        'student' => 1,
        'teacher' => 2,
    ];
    $userTypeID = $userTypeMap[$request->user_type];

    $credentials = [
        'UserprofileID' => $request->UserprofileID,
        'username' => $request->username,
        'password' => $request->password,
        'UsertypeID' => $userTypeID,
    ];
    $user = User::where('UserprofileID', $request->UserprofileID)
            ->where('username', $request->username)
            ->where('UsertypeID', $userTypeID)
            ->first();

      if (!$user) {
    $userIdExists = User::where('UserprofileID', $request->UserprofileID)->exists();
    $usernamExist = User::where('username', $request->username)->exists();
    $emailExists = User::where('email', $request->email)->exists();

    if (!$userIdExists) {
        return back()->withErrors(['UserprofileID' => 'User ID not found.'])->withInput();
    } elseif (!$emailExists) {
        return back()->withErrors(['email' => 'Email not found.'])->withInput();
    } else {
        return back()->withErrors(['username' => 'Username, email, or user type mismatch.'])->withInput();
    }
}

    // Check password manually
    if (!Hash::check($request->password, $user->password)) {
        return back()->withErrors(['password' => 'Incorrect password.'])->withInput();
    }

    // ✅ Log in the user
    Auth::login($user);

    // ✅ Now Auth::user() will work
    if ($user->UsertypeID == 1) {
        return redirect()->route('student.student_dashboard')->with('success', 'Welcome Student!');
    } elseif ($user->UsertypeID == 2) {
        return redirect()->route('teacher.teacher_dashboard')->with('success', 'Welcome Teacher!');
    }

    Auth::logout();

    return redirect()->route('login')->withErrors(['user_type' => 'Unrecognized user type.']);
}

    // Logout (optional)
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('teacher.teacher_dashboard');
    }
}
