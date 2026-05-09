<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();
        $user->load([
            'courses' => fn ($q) => $q->orderBy('code'),
            'grades' => fn ($q) => $q->with('course')->orderByDesc('updated_at'),
            'attendances' => fn ($q) => $q->with('course')->orderByDesc('date'),
        ]);

        return view('student.profile', ['user' => $user]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        unset($data['password'], $data['password_confirmation']);

        $user->fill($data);
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated.');
    }
}
