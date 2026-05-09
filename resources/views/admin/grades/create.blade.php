@extends('layouts.app')

@section('title', 'Add Grade | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <h2>Add grade</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('grades.store') }}" class="validate-form">
                @csrf
                <div class="form-group">
                    <label for="user_id" class="form-label">Student</label>
                    <select id="user_id" name="user_id" class="form-control" required>
                        <option value="">— Select —</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}" @selected(old('user_id') == $s->id)>{{ $s->full_name }}</option>
                        @endforeach
                    </select>
                    <span class="error-msg">{{ $errors->first('user_id') }}</span>
                </div>
                <div class="form-group">
                    <label for="course_id" class="form-label">Course</label>
                    <select id="course_id" name="course_id" class="form-control" required>
                        <option value="">— Select —</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" @selected(old('course_id') == $c->id)>{{ $c->code }} — {{ $c->name }}</option>
                        @endforeach
                    </select>
                    <span class="error-msg">{{ $errors->first('course_id') }}</span>
                </div>
                <div class="form-group">
                    <label for="assignment_name" class="form-label">Assignment</label>
                    <input type="text" id="assignment_name" name="assignment_name" class="form-control" value="{{ old('assignment_name') }}" required>
                    <span class="error-msg">{{ $errors->first('assignment_name') }}</span>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex:1">
                        <label for="score" class="form-label">Score</label>
                        <input type="number" id="score" name="score" class="form-control" value="{{ old('score', 0) }}" min="0" required>
                        <span class="error-msg">{{ $errors->first('score') }}</span>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label for="max_score" class="form-label">Max score</label>
                        <input type="number" id="max_score" name="max_score" class="form-control" value="{{ old('max_score', 100) }}" min="1" required>
                        <span class="error-msg">{{ $errors->first('max_score') }}</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save grade</button>
            </form>
        </section>
    </main>
@endsection
