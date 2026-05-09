@extends('layouts.app')

@section('title', 'Add Attendance | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <h2>Add attendance</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('attendances.store') }}" class="validate-form">
                @csrf
                <div class="form-group">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" id="date" name="date" class="form-control" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                    <span class="error-msg">{{ $errors->first('date') }}</span>
                </div>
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
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach(['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'excused' => 'Excused'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('status') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="error-msg">{{ $errors->first('status') }}</span>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </section>
    </main>
@endsection
