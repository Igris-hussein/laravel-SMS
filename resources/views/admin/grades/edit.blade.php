@extends('layouts.app')

@section('title', 'Update Grade | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <div>
                <h2>Update grade</h2>
                <p style="margin-bottom: 0;">{{ $grade->student->full_name }} — {{ $grade->course->code }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('grades.update', $grade) }}" class="validate-form">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="assignment_name" class="form-label">Assignment</label>
                    <input type="text" id="assignment_name" name="assignment_name" class="form-control" value="{{ old('assignment_name', $grade->assignment_name) }}" required>
                    <span class="error-msg">{{ $errors->first('assignment_name') }}</span>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex:1">
                        <label for="score" class="form-label">Score</label>
                        <input type="number" id="score" name="score" class="form-control" value="{{ old('score', $grade->score) }}" min="0" required>
                        <span class="error-msg">{{ $errors->first('score') }}</span>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label for="max_score" class="form-label">Max score</label>
                        <input type="number" id="max_score" name="max_score" class="form-control" value="{{ old('max_score', $grade->max_score) }}" min="1" required>
                        <span class="error-msg">{{ $errors->first('max_score') }}</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </section>
    </main>
@endsection
