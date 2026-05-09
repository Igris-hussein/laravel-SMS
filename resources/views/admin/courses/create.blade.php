@extends('layouts.app')

@section('title', 'Add Course | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <h2>Add Course</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('courses.store') }}" class="validate-form">
                @csrf
                <div class="form-group">
                    <label for="code" class="form-label">Course code</label>
                    <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" placeholder="CS101" required>
                    <span class="error-msg">{{ $errors->first('code') ?: 'Required' }}</span>
                </div>
                <div class="form-group">
                    <label for="name" class="form-label">Course name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                    <span class="error-msg">{{ $errors->first('name') ?: 'Required' }}</span>
                </div>
                <div class="form-group">
                    <label for="schedule" class="form-label">Schedule (optional)</label>
                    <input type="text" id="schedule" name="schedule" class="form-control" value="{{ old('schedule') }}" placeholder="Mon/Wed 10:00 AM">
                    <span class="error-msg">{{ $errors->first('schedule') }}</span>
                </div>
                <button type="submit" class="btn btn-primary">Create Course</button>
            </form>
        </section>
    </main>
@endsection
