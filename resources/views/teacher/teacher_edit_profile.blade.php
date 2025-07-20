@extends('layout.teacher_interface')

<link rel="stylesheet" href="{{ asset('css/editteacher.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


@section('toolbar')
    <div class="toolbar-container">
        <h1>Edit Personal Information</h1>
    </div>
@endsection

@section('content')
@if (session('success'))
<div class="alert alert-success mb-4">
    <div class="flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button class="text-xl" onclick="this.parentElement.parentElement.remove()">&times;</button>
    </div>
</div>
@endif

<div class="edit-container">
    <form method="POST" action="{{ route('teacher.update-profile') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
        <div class="form-columns">
            <!-- Left Column -->
            <div class="form-col">
                <div class="form-group">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name"
                           value="{{ old('first_name', $user->first_name) }}" required>
                </div>

                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name"
                           value="{{ old('last_name', $user->last_name) }}" required>
                </div>

                <div class="form-group">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                           value="{{ old('email', $user->email) }}" required>
                </div>

              <div class="form-group">
                    <label for="class_id" class="form-label">Class</label>
                    <select class="form-control" id="class_id" name="class_id" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->ClassID }}"
                                {{ (old('class_id') ?? $user->ClassID ?? '') == $class->ClassID ? 'selected' : '' }}>
                                {{ $class->Name }} ({{ $class->Code }})
                            </option>
                        @endforeach
                    </select>
                    @if($classes->isEmpty())
                        <div class="text-danger mt-1">No classes available. Contact administrator.</div>
                    @endif
                </div>
            </div>

            <!-- Right Column -->
            <div class="form-col">
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text">+855</span>
                        <input type="text" class="form-control" id="phone" name="phone"
                               value="{{ old('phone', $user->phone) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob"
                           value="{{ old('dob', $user->dob ? \Carbon\Carbon::parse($user->dob)->format('Y-m-d') : '') }}">
                </div>

                <!-- New Password Fields -->
                <div class="form-group">
                    <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>

                <div class="form-group">
                    <label for="subject_id" class="form-label">Subject</label>
                    <select class="form-control" id="subject_id" name="subject_id" required>
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->SubjectID }}"
                                {{ (old('subject_id') ?? ($user->SubjectID ?? '')) == $subject->SubjectID ? 'selected' : '' }}>
                                {{ $subject->Name }} ({{ $subject->Code }})
                            </option>
                        @endforeach
                    </select>
                    @if($subjects->isEmpty())
                        <div class="text-danger mt-1">No subjects available. Contact administrator.</div>
                    @endif
                </div>

                
            </div>
        </div>

        <!-- Address Section -->
       <div class="address-section">
            <h3>Address Information</h3>
            <div class="form-columns">
                <div class="form-col">
                    <div class="form-group">
                        <label for="street" class="form-label">Street</label>
                        <input type="text" class="form-control" id="street" name="street"
                            value="{{ old('street', $user->address->street ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="province_id" class="form-label">Province</label>
                        <select class="form-control" id="province_id" name="province_id">
                            <option value="">Select Province</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}" 
                                    @selected(old('province_id', $user->address->province_id ?? '') == $province->id)>
                                    {{ $province->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-col">
                    <div class="form-group">
                        <label for="district_id" class="form-label">District</label>
                        <select class="form-control" id="district_id" name="district_id">
                            <option value="">Select District</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" 
                                    @selected(old('district_id', $user->address->district_id ?? '') == $district->id)>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="commune_id" class="form-label">Commune</label>
                        <select class="form-control" id="commune_id" name="commune_id">
                            <option value="">Select Commune</option>
                            @foreach($communes as $commune)
                                <option value="{{ $commune->id }}" 
                                    @selected(old('commune_id', $user->address->commune_id ?? '') == $commune->id)>
                                    {{ $commune->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="village_id" class="form-label">Village</label>
                        <select class="form-control" id="village_id" name="village_id">
                            <option value="">Select Village</option>
                            @foreach($villages as $village)
                                <option value="{{ $village->id }}" 
                                    @selected(old('village_id', $user->address->village_id ?? '') == $village->id)>
                                    {{ $village->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="form-actions">
            <button type="button" class="btn btn-cancel" onclick="window.history.back()">Cancel</button>
            <button type="submit" class="btn btn-save">Save Changes</button>
        </div>
    </form>
</div>
@endsection