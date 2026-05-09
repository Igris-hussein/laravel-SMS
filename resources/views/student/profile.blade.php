@extends('layouts.app')

@section('title', 'Student Profile | Student Management System')

@section('content')
    <main class="container" style="max-width: 1000px;">
        <div class="dashboard-header" style="margin-bottom: 1rem;">
            <h2>My Profile</h2>
        </div>

        <div style="background: var(--surface); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem; display: flex; align-items: center; gap: 2rem;">
            <div style="width: 80px; height: 80px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: bold;">
                {{ $user->initials() }}
            </div>
            <div>
                <h3>{{ $user->full_name }}</h3>
                <p style="margin:0;">{{ $user->email }}</p>
                <button type="button" class="btn btn-outline open-profile-modal" style="padding: 0.3rem 0.8rem; font-size: 0.8rem; margin-top: 0.5rem;">Edit Profile</button>
            </div>
        </div>

        <div class="tabs-container">
            <div class="tabs-nav">
                <button type="button" class="tab-btn active" data-target="tab-my-courses">My Courses</button>
                <button type="button" class="tab-btn" data-target="tab-my-grades">Grades</button>
                <button type="button" class="tab-btn" data-target="tab-my-attendance">Attendance</button>
            </div>
        </div>

        <section id="tab-my-courses" class="tab-pane active">
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Course Name</th>
                            <th>Schedule</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->courses as $course)
                            <tr>
                                <td>{{ $course->code }}</td>
                                <td><div style="font-weight: 500; color: var(--text-main);">{{ $course->name }}</div></td>
                                <td>{{ $course->schedule ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center; color: var(--text-muted);">You are not enrolled in any courses yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-my-grades" class="tab-pane">
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Assignment</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->grades as $g)
                            <tr>
                                <td>{{ $g->course->code }}</td>
                                <td>{{ $g->assignment_name }}</td>
                                <td><span class="badge" style="background:#D1FAE5; color:#065F46;">{{ $g->score }} / {{ $g->max_score }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center; color: var(--text-muted);">No grades recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="tab-my-attendance" class="tab-pane">
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Course</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->attendances as $a)
                            @php
                                $absent = $a->status === 'absent';
                                $bg = $absent ? '#FEE2E2' : '#D1FAE5';
                                $fg = $absent ? '#B91C1C' : '#065F46';
                            @endphp
                            <tr>
                                <td>{{ $a->date->format('Y-m-d') }}</td>
                                <td>{{ $a->course->code }}</td>
                                <td><span class="badge" style="background:{{ $bg }}; color:{{ $fg }};">{{ ucfirst($a->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center; color: var(--text-muted);">No attendance records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="modal-overlay" id="profileEditModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Profile</h3>
                <button type="button" class="close-btn close-btn-profile">&times;</button>
            </div>
            <form method="POST" action="{{ route('profile.update') }}" class="validate-form">
                @csrf
                @method('PUT')
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label for="pf_first_name" class="form-label">First Name</label>
                        <input type="text" id="pf_first_name" name="first_name" class="form-control" value="{{ old('first_name', $user->first_name) }}" required>
                        <span class="error-msg">{{ $errors->first('first_name') ?: 'Required field' }}</span>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="pf_last_name" class="form-label">Last Name</label>
                        <input type="text" id="pf_last_name" name="last_name" class="form-control" value="{{ old('last_name', $user->last_name) }}" required>
                        <span class="error-msg">{{ $errors->first('last_name') ?: 'Required field' }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="pf_email" class="form-label">Email</label>
                    <input type="email" id="pf_email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    <span class="error-msg">{{ $errors->first('email') }}</span>
                </div>
                <div class="form-group">
                    <label for="pf_password" class="form-label">New password (optional)</label>
                    <input type="password" id="pf_password" name="password" class="form-control">
                    <span class="error-msg">{{ $errors->first('password') }}</span>
                </div>
                <div class="form-group">
                    <label for="pf_password_confirmation" class="form-label">Confirm new password</label>
                    <input type="password" id="pf_password_confirmation" name="password_confirmation" class="form-control">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                    <button type="button" class="btn btn-outline btn-cancel-profile">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @if($errors->hasAny(['first_name', 'last_name', 'email', 'password']))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var m = document.getElementById('profileEditModal');
                if (m) m.classList.add('active');
            });
        </script>
    @endif
@endpush
