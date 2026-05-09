@extends('layouts.app')

@section('title', 'Register | Student Management System')

@section('content')
    <main class="container">
        <section class="auth-container" style="max-width: 550px;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Create an Account</h2>

            <form id="registerForm" method="POST" action="{{ route('register') }}" class="validate-form">
                @csrf
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" placeholder="John" required>
                        <span class="error-msg" style="{{ $errors->has('first_name') ? 'display:block' : '' }}">{{ $errors->first('first_name') ?: 'First name is required.' }}</span>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" placeholder="Doe" required>
                        <span class="error-msg" style="{{ $errors->has('last_name') ? 'display:block' : '' }}">{{ $errors->first('last_name') ?: 'Last name is required.' }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="john.doe@example.com" required>
                    <span class="error-msg" style="{{ $errors->has('email') ? 'display:block' : '' }}">{{ $errors->first('email') ?: 'Please enter a valid email address.' }}</span>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    <span class="error-msg" style="{{ $errors->has('password') ? 'display:block' : '' }}">{{ $errors->first('password') ?: 'Password is required.' }}</span>
                    <span class="form-text">Must be at least 8 characters long.</span>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    <span class="error-msg">Please confirm your password.</span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; padding: 0.75rem;">Register Account</button>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                </p>
            </form>
        </section>
    </main>
@endsection
