@extends('layouts.app')

@section('title', 'Assign Students | '.$course->code)

@section('content')
    <main class="container" style="max-width: 720px;">
        <div class="dashboard-header">
            <div>
                <h2>Assign students</h2>
                <p style="margin-bottom: 0;">{{ $course->code }} — {{ $course->name }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>

        <form method="POST" action="{{ route('courses.assign.store', $course) }}" class="validate-form" style="margin-top: 1.5rem; background: var(--surface); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm);">
            @csrf
            <p style="color: var(--text-muted); margin-bottom: 1rem;">Select students enrolled in this course.</p>
            @forelse($students as $s)
                <div class="form-group" style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <input type="checkbox" id="stu_{{ $s->id }}" name="student_ids[]" value="{{ $s->id }}" @checked(in_array($s->id, $assignedIds, true))>
                    <label for="stu_{{ $s->id }}" class="form-label" style="margin: 0; font-weight: 500;">{{ $s->full_name }} <span style="color: var(--text-muted); font-weight: 400;">({{ $s->email }})</span></label>
                </div>
            @empty
                <p style="color: var(--text-muted);">No student accounts exist yet.</p>
            @endforelse
            <span class="error-msg" style="display: {{ $errors->has('student_ids') ? 'block' : 'none' }};">{{ $errors->first('student_ids') }}</span>
            <div style="margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">Save assignments</button>
            </div>
        </form>
    </main>
@endsection
