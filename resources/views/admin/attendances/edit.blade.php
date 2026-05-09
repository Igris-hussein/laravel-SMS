@extends('layouts.app')

@section('title', 'Edit Attendance | Student Management System')

@section('content')
    <main class="container" style="max-width: 640px;">
        <div class="dashboard-header">
            <div>
                <h2>Edit attendance</h2>
                <p style="margin-bottom: 0;">{{ $attendance->student->full_name }} — {{ $attendance->course->code }} — {{ $attendance->date->format('Y-m-d') }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
        <section class="auth-container" style="max-width: none; margin-top: 1.5rem;">
            <form method="POST" action="{{ route('attendances.update', $attendance) }}" class="validate-form">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach(['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'excused' => 'Excused'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('status', $attendance->status) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="error-msg">{{ $errors->first('status') }}</span>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </section>
    </main>
@endsection
