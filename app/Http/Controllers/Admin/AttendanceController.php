<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceStoreRequest;
use App\Http\Requests\AttendanceUpdateRequest;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function create(): View
    {
        $students = User::students()->orderBy('last_name')->get();
        $courses = Course::orderBy('code')->get();

        return view('admin.attendances.create', compact('students', 'courses'));
    }

    public function store(AttendanceStoreRequest $request): RedirectResponse
    {
        Attendance::updateOrCreate(
            [
                'date' => $request->validated('date'),
                'user_id' => $request->validated('user_id'),
                'course_id' => $request->validated('course_id'),
            ],
            ['status' => $request->validated('status')]
        );

        return redirect()->route('dashboard')->with('success', 'Attendance saved.');
    }

    public function edit(Attendance $attendance): View
    {
        $attendance->load(['student', 'course']);

        return view('admin.attendances.edit', compact('attendance'));
    }

    public function update(AttendanceUpdateRequest $request, Attendance $attendance): RedirectResponse
    {
        $attendance->update($request->validated());

        return redirect()->route('dashboard')->with('success', 'Attendance updated.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->route('dashboard')->with('success', 'Attendance record removed.');
    }
}
