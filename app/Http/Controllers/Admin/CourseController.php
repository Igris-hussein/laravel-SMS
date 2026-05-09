<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseAssignRequest;
use App\Http\Requests\CourseStoreRequest;
use App\Http\Requests\CourseUpdateRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function create(): View
    {
        return view('admin.courses.create');
    }

    public function store(CourseStoreRequest $request): RedirectResponse
    {
        Course::create($request->validated());

        return redirect()->route('dashboard')->with('success', 'Course created.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(CourseUpdateRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()->route('dashboard')->with('success', 'Course updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('dashboard')->with('success', 'Course removed.');
    }

    public function assignForm(Course $course): View
    {
        $students = User::students()->orderBy('last_name')->orderBy('first_name')->get();
        $assignedIds = $course->students()->pluck('users.id')->all();

        return view('admin.courses.assign', compact('course', 'students', 'assignedIds'));
    }

    public function assignSync(CourseAssignRequest $request, Course $course): RedirectResponse
    {
        $ids = User::students()
            ->whereIn('id', $request->validated('student_ids', []))
            ->pluck('id')
            ->all();

        $course->students()->sync($ids);

        return redirect()->route('dashboard')->with('success', 'Student assignments updated.');
    }
}
