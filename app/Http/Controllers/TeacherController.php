<?php

namespace App\Http\Controllers;

use App\Models\User;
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
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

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

    public function teacher_edit_profile()
    {
        return $this->editProfile();
    }

  public function editProfile()
{
    $user = auth()->user()->load('address');
    $provinces = Province::all();
    
    // Load related address dropdown options if address exists
    $districts = $user->address && $user->address->province_id 
        ? District::where('province_id', $user->address->province_id)->get() 
        : collect();
    
    $communes = $user->address && $user->address->district_id 
        ? Commune::where('district_id', $user->address->district_id)->get() 
        : collect();
    
    $villages = $user->address && $user->address->commune_id 
        ? Village::where('commune_id', $user->address->commune_id)->get() 
        : collect();

    return view('teacher.teacher_edit_profile', compact('user', 'provinces', 'districts', 'communes', 'villages'));
}

public function updateProfile(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'gender' => 'required|in:male,female,other',
        'phone' => 'required|string|max:20',
        'dob' => 'required|date',
        'password' => 'nullable|string|min:8|confirmed',
        'street' => 'nullable|string|max:255',
        'province' => 'nullable|exists:provinces,ProvinceID',
        'district' => 'nullable|exists:districts,DistrictID',
        'commune' => 'nullable|exists:communes,CommuneID',
        'village' => 'nullable|exists:villages,VillageID',
    ]);

    DB::beginTransaction();
    try {
        $user = auth()->user();

        // Update basic user info
        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'gender' => $validated['gender'],
            'phone' => $validated['phone'],
            'dob' => $validated['dob'],
        ]);

        // Update password if provided
        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password'])
            ]);
        }

        // Handle address
        $addressData = [
            'street' => $validated['street'] ?? null,
            'province_id' => $validated['province'] ?? null,
            'district_id' => $validated['district'] ?? null,
            'commune_id' => $validated['commune'] ?? null,
            'village_id' => $validated['village'] ?? null,
        ];

        // Filter out null values
        $addressData = array_filter($addressData, function($value) {
            return $value !== null;
        });

        // Update or create address
        if (!empty($addressData)) {
            if ($user->address) {
                $user->address()->update($addressData);
            } else {
                $user->address()->create($addressData);
            }
        }

        DB::commit();
        return redirect()->route('teacher.edit_profile')->with('success', 'Profile updated successfully!');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
    }
}
}