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
    <form method="POST" action="{{ route('teacher.update-profile') }}">
        @csrf
        @method('PUT')

        <div class="form-columns">
            <!-- Left Column -->
            <div class="form-col">
                <div class="form-group">
                    <label for="first_name" class="form-label">First Name *</label>
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                        id="first_name" name="first_name" 
                        value="{{ old('first_name', $user->first_name) }}" required>
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                        id="last_name" name="last_name" 
                        value="{{ old('last_name', $user->last_name) }}" required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="gender" class="form-label">Gender *</label>
                    <select class="form-control @error('gender') is-invalid @enderror" 
                        id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    <small class="text-muted">Contact administrator to change email</small>
                </div>

                <div class="form-group">
                    <label for="class_input" class="form-label">Class *</label>
                    <input type="text" class="form-control @error('class_input') is-invalid @enderror"
                        id="class_input" name="class_input" 
                        value="{{ old('class_input', optional($user->class)->Name) }}"
                        placeholder="Enter class name" required>
                    @error('class_input')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="mt-2 text-sm text-gray-600">
                        Available classes: {{ $classes->pluck('Name')->implode(', ') }}
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="form-col">
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number *</label>
                    <div class="input-group">
                        <span class="input-group-text">+855</span>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                            id="phone" name="phone" 
                            value="{{ old('phone', $user->phone) }}" required>
                    </div>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="dob" class="form-label">Date of Birth *</label>
                    <input type="date" class="form-control @error('dob') is-invalid @enderror"
                        id="dob" name="dob" 
                        value="{{ old('dob', optional($user->dob)->format('Y-m-d')) }}" required>
                    @error('dob')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        id="password" name="password"
                        placeholder="Leave blank to keep current">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" 
                        id="password_confirmation" name="password_confirmation">
                </div>

                <div class="form-group">
                    <label for="subject_input" class="form-label">Subjects *</label>
                    <input type="text" class="form-control @error('subject_input') is-invalid @enderror"
                        id="subject_input" name="subject_input" 
                        value="{{ old('subject_input', $user->subjects->pluck('Name')->implode(', ')) }}"
                        placeholder="Enter subjects separated by commas" required>
                    @error('subject_input')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="mt-2 text-sm text-gray-600">
                        Available subjects: {{ $subjects->pluck('Name')->implode(', ') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Address Section -->
        <div class="address-section mt-4">
            <h3>Address Information</h3>
            <div class="form-columns">
                <div class="form-col">
                    <div class="form-group">
                        <label for="street" class="form-label">Street</label>
                        <input type="text" class="form-control @error('street') is-invalid @enderror"
                            id="street" name="street" 
                            value="{{ old('street', optional($user->address)->street) }}">
                        @error('street')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="province" class="form-label">Province *</label>
                        <input type="text" class="form-control @error('province') is-invalid @enderror"
                            id="province" name="province" 
                            value="{{ old('province', optional($user->address->province)->name) }}"
                            placeholder="Enter province name" required>
                        @error('province')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="mt-2 text-sm text-gray-600">
                            Available provinces: {{ $provinces->pluck('name')->implode(', ') }}
                        </div>
                    </div>
                </div>

                <div class="form-col">
                    <div class="form-group">
                        <label for="district" class="form-label">District *</label>
                        <input type="text" class="form-control @error('district') is-invalid @enderror"
                            id="district" name="district" 
                            value="{{ old('district', optional($user->address->district)->name) }}"
                            placeholder="Enter district name" required>
                        @error('district')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="commune" class="form-label">Commune *</label>
                        <input type="text" class="form-control @error('commune') is-invalid @enderror"
                            id="commune" name="commune" 
                            value="{{ old('commune', optional($user->address->commune)->name) }}"
                            placeholder="Enter commune name" required>
                        @error('commune')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="village" class="form-label">Village *</label>
                        <input type="text" class="form-control @error('village') is-invalid @enderror"
                            id="village" name="village" 
                            value="{{ old('village', optional($user->address->village)->name) }}"
                            placeholder="Enter village name" required>
                        @error('village')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="form-actions">
            <button type="button" class="btn btn-cancel" onclick="window.history.back()">
                <i class="fas fa-times mr-2"></i>Cancel
            </button>
            <button type="submit" class="btn btn-save">
                <i class="fas fa-save mr-2"></i>Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple input suggestions
    const classInput = document.getElementById('class_input');
    const availableClasses = "{{ $classes->pluck('Name')->implode(',') }}".split(',');
    
    classInput.addEventListener('input', function() {
        const val = this.value.toLowerCase();
        const match = availableClasses.find(c => c.toLowerCase().includes(val));
        if (match && val.length > 0) {
            this.setAttribute('data-suggestion', match);
        }
    });
    
    // Similar for other fields if needed
});
</script>
@endsection