@extends('layouts.app')

@section('title', 'Edit Course | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <h2>Edit Course</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('courses.update', $course) }}" class="validate-form">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="code" class="form-label">Course code</label>
                    <input type="text" id="code" name="code" class="form-control" value="{{ old('code', $course->code) }}" required>
                    <span class="error-msg">{{ $errors->first('code') }}</span>
                </div>
                <div class="form-group">
                    <label for="name" class="form-label">Course name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
                    <span class="error-msg">{{ $errors->first('name') }}</span>
                </div>
                <div class="form-group">
                    <label for="schedule" class="form-label">Schedule</label>
                    <input type="text" id="schedule" name="schedule" class="form-control" value="{{ old('schedule', $course->schedule) }}">
                    <span class="error-msg">{{ $errors->first('schedule') }}</span>
                </div>
                <button type="submit" class="btn btn-primary">Save Course</button>
            </form>
        </section>
    </main>
@endsection
