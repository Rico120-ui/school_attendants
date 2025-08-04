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
        $user = auth()->user()->load([
            'class',
            'subjects',
            'address',
            'address.province',
            'address.district',
            'address.commune',
            'address.village'
        ]);

        $dob = $user->dob ? Carbon::parse($user->dob)->format('Y-m-d') : '';

        return view('teacher.teacher_edit_profile', [
            'user' => $user,
            'provinces' => Province::all(),
            'districts' => District::all(),
            'communes' => Commune::all(),
            'villages' => Village::all(),
            'subjects' => Subject::all(),
            'classes' => ClassModel::all(),
            'userTypes' => UserType::all(),
            'formattedDob' => $dob,
            'selectedSubjects' => $user->subjects->pluck('SubjectID')->toArray(),
        ]);
    }

   public function updateProfile(Request $request)
{
    DB::beginTransaction();
    Log::info('Starting profile update for user: ' . auth()->id());

    try {
        $user = auth()->user();

        // 1. Convert form inputs to database IDs
        $class = ClassModel::where('Name', 'like', trim($request->class_input))->first();
        if (!$class) {
            throw new \Exception('Class not found: ' . $request->class_input);
        }

        $subjectNames = array_map('trim', explode(',', $request->subject_input));
        $subjectIds = Subject::whereIn('Name', $subjectNames)
            ->pluck('SubjectID')
            ->toArray();

        if (count($subjectIds) !== count($subjectNames)) {
            $missing = array_diff($subjectNames, 
                Subject::whereIn('Name', $subjectNames)->pluck('Name')->toArray());
            throw new \Exception('Subjects not found: ' . implode(', ', $missing));
        }

        // Address processing - only if ALL required fields are present
        $addressData = null;
        if ($request->filled('province') && $request->filled('district') && 
            $request->filled('commune') && $request->filled('village')) {
            
            $province = Province::where('name', 'like', trim($request->province))->first();
            $district = District::where('name', 'like', trim($request->district))->first();
            $commune = Commune::where('name', 'like', trim($request->commune))->first();
            $village = Village::where('name', 'like', trim($request->village))->first();

            if (!$province || !$district || !$commune || !$village) {
                throw new \Exception('Location not found. Please check: ' .
                    (!$province ? 'Province, ' : '') .
                    (!$district ? 'District, ' : '') .
                    (!$commune ? 'Commune, ' : '') .
                    (!$village ? 'Village' : ''));
            }

            $addressData = [
                'province_id' => $province->ProvinceID,
                'district_id' => $district->DistrictID,
                'commune_id' => $commune->CommuneID,
                'village_id' => $village->VillageID,
                'street' => $request->street ?? null,
            ];
        }

        // 2. Prepare data for validation
        $data = $request->all();
        $data['ClassID'] = $class->ClassID;
        $data['subject_ids'] = $subjectIds;
        
        if ($addressData) {
            $data['province_id'] = $addressData['province_id'];
            $data['district_id'] = $addressData['district_id'];
            $data['commune_id'] = $addressData['commune_id'];
            $data['village_id'] = $addressData['village_id'];
        }

        // 3. Validate data
        $validator = Validator::make($data, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|string|in:male,female,other',
            'phone' => 'required|string|max:20',
            'dob' => 'required|date',
            'ClassID' => 'required|exists:classes,ClassID',
            'subject_ids' => 'required|array|min:1',
            'subject_ids.*' => 'exists:subjects,SubjectID',
            'province_id' => 'nullable|exists:provinces,ProvinceID',
            'district_id' => 'nullable|exists:districts,DistrictID',
            'commune_id' => 'nullable|exists:communes,CommuneID',
            'village_id' => 'nullable|exists:villages,VillageID',
            'street' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            throw new \Exception(implode(' ', $validator->errors()->all()));
        }

        $validated = $validator->validated();

        // 4. Update user
        $userData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'gender' => strtolower($validated['gender']),
            'phone' => $validated['phone'],
            'dob' => $validated['dob'],
            'ClassID' => $validated['ClassID'],
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = bcrypt($validated['password']);
        }

        if (!$user->update($userData)) {
            throw new \Exception('Failed to update user profile');
        }

        // 5. Handle address update or creation
        if ($addressData) {
            if ($user->address) {
                // Get the address model first
                $address = $user->address;
                // Update it directly
                $address->update($addressData);
            } else {
                // Create new address
                $address = Address::create($addressData);
                $user->AddressID = $address->AddressID;
                $user->save();
            }
        }

        // 6. Sync subjects
        $user->subjects()->sync($validated['subject_ids']);

        DB::commit();
        
        return redirect()->back()
            ->with('success', 'Profile updated successfully!');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Profile update failed: ' . $e->getMessage());
        
        return redirect()->back()
            ->with('error', $e->getMessage())
            ->withInput();
    }
}
}