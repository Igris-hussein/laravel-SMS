@extends('layouts.app')

@section('title', 'Admin Dashboard | Student Management System')

@section('content')
    <main class="container" style="max-width: 1400px;">
        <div class="dashboard-header">
            <div>
                <h2>Admin Dashboard</h2>
                <p style="margin-bottom: 0;">Manage students, courses, grades, and attendance.</p>
            </div>
            <div style="display:flex; gap: 0.5rem;">
                <button type="button" class="btn btn-primary open-modal" data-modal="studentModal">
                    <span style="margin-right: 0.5rem;">+</span> Add Student
                </button>
            </div>
        </div>

        <div class="tabs-container">
            <div class="tabs-nav">
                <button type="button" class="tab-btn active" data-target="tab-students">Students</button>
                <button type="button" class="tab-btn" data-target="tab-courses">Courses</button>
                <button type="button" class="tab-btn" data-target="tab-grades">Grades</button>
                <button type="button" class="tab-btn" data-target="tab-attendance">Attendance</button>
            </div>
        </div>

        <section id="tab-students" class="tab-pane active">
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>#STU-{{ str_pad((string) $student->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td><div style="font-weight: 500; color: var(--text-main);">{{ $student->full_name }}</div></td>
                                <td>{{ $student->email }}</td>
                                <td>
                                    @if($student->status === 'active')
                                        <span class="badge badge-active">Active</span>
                                    @else
                                        <span class="badge" style="background:#E2E8F0; color:#475569;">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Edit</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-delete" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; color: var(--text-muted);">No students yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-courses" class="tab-pane">
            <div style="display:flex; justify-content: flex-end; margin-bottom: 1rem;">
                <a href="{{ route('courses.create') }}" class="btn btn-outline btn-sm">+ Add Course</a>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Course Name</th>
                            <th>Enrolled</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                <td>{{ $course->code }}</td>
                                <td><div style="font-weight: 500; color: var(--text-main);">{{ $course->name }}</div></td>
                                <td>{{ $course->students_count }} {{ $course->students_count === 1 ? 'Student' : 'Students' }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('courses.assign', $course) }}" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Assign Students</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Edit</a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-delete" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Remove</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color: var(--text-muted);">No courses yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-grades" class="tab-pane">
            <div style="display:flex; justify-content: flex-end; margin-bottom: 1rem;">
                <a href="{{ route('grades.create') }}" class="btn btn-outline btn-sm">+ Add Grade</a>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Grade</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                            @php
                                $pct = $grade->max_score > 0 ? ($grade->score / $grade->max_score) : 0;
                                $badgeBg = $pct >= 0.9 ? '#D1FAE5' : ($pct >= 0.7 ? '#FEF3C7' : '#FEE2E2');
                                $badgeFg = $pct >= 0.9 ? '#065F46' : ($pct >= 0.7 ? '#92400E' : '#B91C1C');
                            @endphp
                            <tr>
                                <td>{{ $grade->student->full_name }}</td>
                                <td>{{ $grade->course->code }}</td>
                                <td><span class="badge" style="background:{{ $badgeBg }}; color:{{ $badgeFg }};">{{ $grade->score }} / {{ $grade->max_score }}</span></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('grades.edit', $grade) }}" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Update Grade</a>
                                        <form action="{{ route('grades.destroy', $grade) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-delete" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color: var(--text-muted);">No grades yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-attendance" class="tab-pane">
            <div style="display:flex; justify-content: flex-end; margin-bottom: 1rem;">
                <a href="{{ route('attendances.create') }}" class="btn btn-outline btn-sm">+ Add Attendance</a>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $row)
                            @php
                                $absent = $row->status === 'absent';
                                $bg = $absent ? '#FEE2E2' : '#D1FAE5';
                                $fg = $absent ? '#B91C1C' : '#065F46';
                            @endphp
                            <tr>
                                <td>{{ $row->date->format('Y-m-d') }}</td>
                                <td>{{ $row->student->full_name }}</td>
                                <td>{{ $row->course->code }}</td>
                                <td><span class="badge" style="background:{{ $bg }}; color:{{ $fg }};">{{ ucfirst($row->status) }}</span></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('attendances.edit', $row) }}" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Edit Status</a>
                                        <form action="{{ route('attendances.destroy', $row) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-delete" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; color: var(--text-muted);">No attendance records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="modal-overlay" id="studentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Student</h3>
                <button type="button" class="close-btn">&times;</button>
            </div>
            <form method="POST" action="{{ route('students.store') }}" class="validate-form">
                @csrf
                <input type="hidden" name="status" value="active">
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label for="modal_first_name" class="form-label">First Name</label>
                        <input type="text" id="modal_first_name" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        <span class="error-msg">{{ $errors->first('first_name') ?: 'Required field' }}</span>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="modal_last_name" class="form-label">Last Name</label>
                        <input type="text" id="modal_last_name" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        <span class="error-msg">{{ $errors->first('last_name') ?: 'Required field' }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="modal_email" class="form-label">Email Address</label>
                    <input type="email" id="modal_email" name="email" class="form-control" value="{{ old('email') }}" required>
                    <span class="error-msg">{{ $errors->first('email') ?: 'Valid email required' }}</span>
                </div>
                <div class="form-group">
                    <label for="modal_password" class="form-label">Password (optional)</label>
                    <input type="password" id="modal_password" name="password" class="form-control" placeholder="Leave blank to auto-generate">
                    <span class="form-text">If empty, a temporary password is shown after save.</span>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                    <button type="button" class="btn btn-outline btn-cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Student</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @if($errors->hasAny(['first_name', 'last_name', 'email', 'password', 'status']))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var m = document.getElementById('studentModal');
                if (m) m.classList.add('active');
            });
        </script>
    @endif
@endpush
