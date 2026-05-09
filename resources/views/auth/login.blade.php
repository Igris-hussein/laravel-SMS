@extends('layouts.app')

@section('title', 'Login | Student Management System')

@section('content')
    <main class="container">
        <section class="auth-container">
            <h2 style="text-align: center; margin-bottom: 2rem;">Welcome Back</h2>

            <form id="loginForm" method="POST" action="{{ route('login') }}" class="validate-form">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@example.com or student@..." required>
                    <span class="error-msg" style="{{ $errors->has('email') ? 'display:block' : '' }}">{{ $errors->first('email') ?: 'Please enter a valid email address.' }}</span>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    <span class="error-msg" style="{{ $errors->has('password') ? 'display:block' : '' }}">{{ $errors->first('password') ?: 'Password is required.' }}</span>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember" class="form-label" style="margin: 0;">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; padding: 0.75rem;">Sign In</button>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                    Don't have an account? <a href="{{ route('register') }}">Create one here</a>
                </p>
            </form>
        </section>
    </main>
@endsection
