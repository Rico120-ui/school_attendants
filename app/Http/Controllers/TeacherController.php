<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Models\UserType;
use App\Models\Subject;
use App\Models\ClassModel;
use App\Models\Province;
use App\Models\District;
use App\Models\Commune;
use App\Models\Village;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;


class TeacherController extends Controller
{
     public function teacher_dashboard()
    {
        return view('teacher.teacher_dashboard');
    }
    public function teacher_information()
    {
        return view('teacher.teacher_information'); 
    }
    public function teacher_edit_profile(){
        return view('teacher.teacher_edit_profile');
    }
    public function editProfile()
    {
        $user = auth()->user()->load([
            'address',
            'address.province',
            'address.district',
            'address.commune',
            'address.village'
        ]);

        return view('teacher.teacher_edit_profile', [
            'user' => $user,
            'provinces' => Province::all(),
            'districts' => District::all(),
            'communes' => Commune::all(),
            'villages' => Village::all(),
            'subjects' => Subject::all(),
            'classes' => ClassModel::all(),
            'userTypes' => UserType::all(),
        ]);
    }

   public function updateProfile(Request $request)
{
    \Log::info('Update started', ['request' => $request->all()]);
    
    $user = auth()->user();
    \Log::info('Authenticated user', ['user' => $user->toArray()]);

    $validated = $request->validate([
        // your validation rules
    ]);
    \Log::info('Validation passed');

    $profile = UserProfile::with('address')
              ->where('UserprofileID', $user->UserprofileID)
              ->firstOrFail();
    \Log::info('Profile loaded', ['profile' => $profile->toArray()]);

    // Update profile fields
    $profile->first_name = $request->first_name;
    $profile->last_name = $request->last_name;
    // ... other fields

    \Log::info('Before save', ['profile' => $profile->toArray()]);
    
    if ($profile->save()) {
        \Log::info('Profile saved successfully');
    } else {
        \Log::error('Profile save failed');
    }

    // Check database directly
    $freshData = UserProfile::find($user->UserprofileID);
    \Log::info('Fresh from DB', ['fresh' => $freshData->toArray()]);

    return redirect()->back()->with('success', 'Profile updated!');
}

}
