@extends('layouts.app')

@section('title', 'Edit Student | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <div>
                <h2>Edit Student</h2>
                <p style="margin-bottom: 0;">{{ $user->full_name }} — {{ $user->email }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>

        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('students.update', $user) }}" class="validate-form">
                @csrf
                @method('PUT')
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" value="{{ old('first_name', $user->first_name) }}" required>
                        <span class="error-msg">{{ $errors->first('first_name') ?: 'Required field' }}</span>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" value="{{ old('last_name', $user->last_name) }}" required>
                        <span class="error-msg">{{ $errors->first('last_name') ?: 'Required field' }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    <span class="error-msg">{{ $errors->first('email') }}</span>
                </div>
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="active" @selected(old('status', $user->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $user->status) === 'inactive')>Inactive</option>
                    </select>
                    <span class="error-msg">{{ $errors->first('status') }}</span>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">New password (optional)</label>
                    <input type="password" id="password" name="password" class="form-control">
                    <span class="error-msg">{{ $errors->first('password') }}</span>
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </section>
    </main>
@endsection
