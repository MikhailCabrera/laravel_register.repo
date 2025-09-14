@extends('layouts.app') {{-- Fixed the path --}}

@section('title', 'Registration Successful - Laravel App')
@section('header', 'Registration Successful!')

@section('content')
<div class="card shadow">
    <div class="card-body text-center">
        <div class="mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                 class="bi bi-check-circle-fill text-success" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
            </svg>
        </div>

        <h3 class="text-success mb-4">Thank you for registering!</h3>

        <div class="text-start">
            <h5>Your Registration Details:</h5>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $userData['name'] }}</p>
                    <p><strong>Email:</strong> {{ $userData['email'] }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Phone:</strong> {{ $userData['phone'] }}</p>
                    <p><strong>Date of Birth:</strong> {{ date('F j, Y', strtotime($userData['dob'])) }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('register.form') }}" class="btn btn-primary">Register Another User</a>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary">Go to Homepage</a>
        </div>
    </div>
</div>
@endsection
