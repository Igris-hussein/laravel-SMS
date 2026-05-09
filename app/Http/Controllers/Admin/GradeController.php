<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GradeStoreRequest;
use App\Http\Requests\GradeUpdateRequest;
use App\Models\Course;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function create(): View
    {
        $students = User::students()->orderBy('last_name')->get();
        $courses = Course::orderBy('code')->get();

        return view('admin.grades.create', compact('students', 'courses'));
    }

    public function store(GradeStoreRequest $request): RedirectResponse
    {
        Grade::create($request->validated());

        return redirect()->route('dashboard')->with('success', 'Grade recorded.');
    }

    public function edit(Grade $grade): View
    {
        $grade->load(['student', 'course']);

        return view('admin.grades.edit', compact('grade'));
    }

    public function update(GradeUpdateRequest $request, Grade $grade): RedirectResponse
    {
        $grade->update($request->validated());

        return redirect()->route('dashboard')->with('success', 'Grade updated.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $grade->delete();

        return redirect()->route('dashboard')->with('success', 'Grade removed.');
    }
}
