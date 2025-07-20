@extends('layout.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow" style="background-color: #2d203b; color: white; width: 400px; border-radius: 25px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Welcome!</h3>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <!-- UserprofileID -->
                <div class="mb-3">
                    <label for="UserprofileID" class="form-label">User ID</label>
                    <input id="UserprofileID" type="text"
                           class="form-control @error('UserprofileID') is-invalid @enderror"
                           name="UserprofileID"
                           value="{{ old('UserprofileID') }}"
                           required
                           placeholder="Enter your User ID">
                    @error('UserprofileID')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Username -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" type="text"
                           class="form-control @error('username') is-invalid @enderror"
                           name="username"
                           value="{{ old('username') }}"
                           required
                           placeholder="Enter your username">
                    @error('username')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="Enter your email">
                    @error('email')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password"
                           required
                           placeholder="Enter your password">
                    @error('password')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- User Type -->
                <div class="mb-4">
                    <label for="user_type" class="form-label">User Type</label>
                    <select id="user_type" name="user_type"
                            class="form-select @error('user_type') is-invalid @enderror"
                            required>
                        <option value="">Select User Type</option>
                        <option value="student" {{ old('user_type') == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="teacher" {{ old('user_type') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                    </select>
                    @error('user_type')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Forgot Password -->
                <div class="mb-3 text-center">
                    <a href="#" class="text-white text-decoration-underline" style="font-size: 0.9em;">
                        Forgot your password?
                    </a>
                </div>

                <!-- Submit -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-danger rounded-pill">Log In</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
