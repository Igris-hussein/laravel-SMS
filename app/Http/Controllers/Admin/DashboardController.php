<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Grade;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $students = User::students()->orderBy('last_name')->orderBy('first_name')->get();
        $courses = Course::withCount('students')->orderBy('code')->get();
        $grades = Grade::with(['student', 'course'])->orderByDesc('updated_at')->get();
        $attendances = Attendance::with(['student', 'course'])->orderByDesc('date')->orderByDesc('id')->get();

        return view('admin.dashboard', compact('students', 'courses', 'grades', 'attendances'));
    }
}
