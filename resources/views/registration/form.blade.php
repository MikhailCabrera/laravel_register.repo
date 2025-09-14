@extends('layouts.app') {{-- Fixed the path --}}

@section('title', 'Register - Laravel App')
@section('header', 'Create Your Account')

@section('content')
<form method="POST" action="{{ route('register.submit') }}">
    @csrf

    <div class="card shadow">
        <div class="card-body">
            <!-- Name Field -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address *</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone Field -->
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number *</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                       id="phone" name="phone" value="{{ old('phone') }}"
                       placeholder="10-15 digits" required>
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Date of Birth Field -->
            <div class="mb-3">
                <label for="dob" class="form-label">Date of Birth *</label>
                <input type="date" class="form-control @error('dob') is-invalid @enderror"
                       id="dob" name="dob" value="{{ old('dob') }}" required>
                @error('dob')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="mb-3">
                <label for="password" class="form-label">Password *</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password Field -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password *</label>
                <input type="password" class="form-control"
                       id="password_confirmation" name="password_confirmation" required>
            </div>

            <!-- Terms Agreement -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input @error('agree_terms') is-invalid @enderror"
                       id="agree_terms" name="agree_terms" value="1" {{ old('agree_terms') ? 'checked' : '' }}>
                <label class="form-check-label" for="agree_terms">
                    I agree to the terms and conditions *
                </label>
                @error('agree_terms')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </div>
    </div>
</form>

<div class="text-center mt-3">
    <a href="{{ url('/') }}">← Back to Home</a>
</div>
@endsection
