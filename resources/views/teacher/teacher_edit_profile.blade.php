@extends('layout.teacher_interface')

@section('css')
<link rel="stylesheet" href="{{ asset('css/editteacher.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding: 20px 0;
        margin-top: 30px;
        border-top: 1px solid #eee;
    }
    .btn {
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-cancel {
        background: #f5f5f5;
        color: #333;
        border: 1px solid #ddd;
    }
    .btn-cancel:hover {
        background: #e9e9e9;
    }
    .btn-save {
        background: #4e73df;
        color: white;
        border: 1px solid #4e73df;
    }
    .btn-save:hover {
        background: #3a5bc7;
    }
    .is-invalid {
        border-color: #e74a3b !important;
    }
    .invalid-feedback {
        color: #e74a3b;
        font-size: 0.875rem;
    }
</style>
@endsection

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

@if (session('error'))
    <div class="alert alert-danger mb-4">
        <div class="flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button class="text-xl" onclick="this.parentElement.parentElement.remove()">&times;</button>
        </div>
    </div>
@endif

    <div class="edit-container">
        <form method="POST" action="{{ route('teacher.update-profile') }}" id="teacherProfileForm">
        @csrf
        @method('PUT')

        <!-- Personal Information -->
        <div class="form-section">
            <h3>Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- First Column -->
                <div>
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" 
                            value="{{ old('first_name', $user->first_name) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" 
                            value="{{ old('last_name', $user->last_name) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                </div>
                
                <!-- Second Column -->
                <div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="text" id="phone" name="phone" 
                            value="{{ old('phone', $user->phone) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" 
                            value="{{ old('dob', optional($user->dob)->format('Y-m-d')) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password">
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation">
                    </div>
                </div>
            </div>
        </div>

        <!-- Teaching Information -->
        <div class="form-section">
            <h3>Teaching Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="class_input">Class *</label>
                    <input type="text" id="class_input" name="class_input" 
                        value="{{ old('class_input', optional($user->class)->Name) }}" required>
                    <div class="hint">Available: {{ $classes->pluck('Name')->implode(', ') }}</div>
                </div>
                
                <div class="form-group">
                    <label for="subject_input">Subjects *</label>
                    <input type="text" id="subject_input" name="subject_input" 
                        value="{{ old('subject_input', $user->subjects->pluck('Name')->implode(', ')) }}" required>
                    <div class="hint">Available: {{ $subjects->pluck('Name')->implode(', ') }}</div>
                </div>
            </div>
        </div>

        <!-- Address Information -->
    <div class="form-section">
        <h3>Address Information <span class="text-sm font-normal text-gray-500">(Optional)</span></h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <div class="form-group">
                    <label for="street" class="block mb-1 text-sm font-medium text-gray-700">Street</label>
                    <input type="text" id="street" name="street" 
                        value="{{ old('street', optional($user->address)->street) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Street name and number">
                    @error('street')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="province" class="block mb-1 text-sm font-medium text-gray-700">Province</label>
                    <select id="province" name="province" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        data-next="district">
                        <option value="">Select Province</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->ProvinceID }}" 
                                {{ old('province', optional($user->address)->province_id) == $province->ProvinceID ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('province')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div>
                <div class="form-group">
                    <label for="district" class="block mb-1 text-sm font-medium text-gray-700">District</label>
                    <select id="district" name="district" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        {{ !old('province', optional($user->address)->province_id) ? 'disabled' : '' }}
                        data-next="commune">
                        <option value="">Select District</option>
                        @if(old('province', optional($user->address)->province_id))
                            @foreach(App\Models\District::where('province_id', old('province', optional($user->address)->province_id))->get() as $district)
                                <option value="{{ $district->DistrictID }}" 
                                    {{ old('district', optional($user->address)->district_id) == $district->DistrictID ? 'selected' : '' }}>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('district')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="commune" class="block mb-1 text-sm font-medium text-gray-700">Commune</label>
                    <select id="commune" name="commune" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        {{ !old('district', optional($user->address)->district_id) ? 'disabled' : '' }}
                        data-next="village">
                        <option value="">Select Commune</option>
                        @if(old('district', optional($user->address)->district_id))
                            @foreach(App\Models\Commune::where('district_id', old('district', optional($user->address)->district_id))->get() as $commune)
                                <option value="{{ $commune->CommuneID }}" 
                                    {{ old('commune', optional($user->address)->commune_id) == $commune->CommuneID ? 'selected' : '' }}>
                                    {{ $commune->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('commune')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="village" class="block mb-1 text-sm font-medium text-gray-700">Village</label>
                    <select id="village" name="village" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        {{ !old('commune', optional($user->address)->commune_id) ? 'disabled' : '' }}>
                        <option value="">Select Village</option>
                        @if(old('commune', optional($user->address)->commune_id))
                            @foreach(App\Models\Village::where('commune_id', old('commune', optional($user->address)->commune_id))->get() as $village)
                                <option value="{{ $village->VillageID }}" 
                                    {{ old('village', optional($user->address)->village_id) == $village->VillageID ? 'selected' : '' }}>
                                    {{ $village->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('village')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle cascading dropdowns
        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const communeSelect = document.getElementById('commune');
        const villageSelect = document.getElementById('village');

        // Function to load options via AJAX
        function loadOptions(selectElement, url, nextSelect = null) {
            const value = selectElement.value;
            const nextElement = nextSelect ? document.getElementById(nextSelect) : null;

            if (!value) {
                if (nextElement) {
                    nextElement.innerHTML = '<option value="">Select ' + nextSelect.charAt(0).toUpperCase() + nextSelect.slice(1) + '</option>';
                    nextElement.disabled = true;
                    if (nextElement.dataset.next) {
                        loadOptions(nextElement, '', nextElement.dataset.next);
                    }
                }
                return;
            }

            fetch(url + '?parent_id=' + value)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (nextElement) {
                        let options = '<option value="">Select ' + nextSelect.charAt(0).toUpperCase() + nextSelect.slice(1) + '</option>';
                        data.forEach(item => {
                            options += `<option value="${item.id}">${item.name}</option>`;
                        });
                        nextElement.innerHTML = options;
                        nextElement.disabled = false;
                        
                        // If there's a previously selected value (from old input or model), set it
                        const oldValue = nextElement.getAttribute('data-old-value');
                        if (oldValue) {
                            nextElement.value = oldValue;
                            nextElement.removeAttribute('data-old-value');
                            if (nextElement.dataset.next) {
                                loadOptions(nextElement, getNextUrl(nextElement.name), nextElement.dataset.next);
                            }
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Helper function to get the appropriate URL based on the select name
        function getNextUrl(currentSelectName) {
            switch(currentSelectName) {
                case 'province': return '{{ route('location.districts') }}';
                case 'district': return '{{ route('location.communes') }}';
                case 'commune': return '{{ route('location.villages') }}';
                default: return '';
            }
        }

        // Store old values for initialization
        if (districtSelect && districtSelect.value) {
            districtSelect.setAttribute('data-old-value', districtSelect.value);
        }
        if (communeSelect && communeSelect.value) {
            communeSelect.setAttribute('data-old-value', communeSelect.value);
        }
        if (villageSelect && villageSelect.value) {
            villageSelect.setAttribute('data-old-value', villageSelect.value);
        }

        // Set up event listeners
        if (provinceSelect) {
            provinceSelect.addEventListener('change', function() {
                loadOptions(this, '{{ route('location.districts') }}', 'district');
            });
            
            // Trigger change if province is already selected
            if (provinceSelect.value) {
                provinceSelect.dispatchEvent(new Event('change'));
            }
        }

        if (districtSelect) {
            districtSelect.addEventListener('change', function() {
                loadOptions(this, '{{ route('location.communes') }}', 'commune');
            });
            
            if (districtSelect.value && !districtSelect.disabled) {
                districtSelect.dispatchEvent(new Event('change'));
            }
        }

        if (communeSelect) {
            communeSelect.addEventListener('change', function() {
                loadOptions(this, '{{ route('location.villages') }}', 'village');
            });
            
            if (communeSelect.value && !communeSelect.disabled) {
                communeSelect.dispatchEvent(new Event('change'));
            }
        }
    });
    </script>
    @endpush
@endsection