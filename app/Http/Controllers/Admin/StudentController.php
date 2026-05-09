<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentStoreRequest;
use App\Http\Requests\StudentUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function store(StudentStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $plainPassword = $data['password'] ?? Str::password(12);
        unset($data['password']);

        $user = User::create([
            ...$data,
            'password' => $plainPassword,
            'role' => User::ROLE_STUDENT,
        ]);

        if (! $request->filled('password')) {
            session()->flash('success', 'Student created. Temporary password: '.$plainPassword);
        } else {
            session()->flash('success', 'Student '.$user->full_name.' was created.');
        }

        return redirect()->route('dashboard');
    }

    public function edit(User $user): View
    {
        abort_unless($user->isStudent(), 404);

        return view('admin.students.edit', compact('user'));
    }

    public function update(StudentUpdateRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isStudent(), 404);

        $data = $request->validated();
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        unset($data['password'], $data['password_confirmation']);
        $user->fill($data);
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Student updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->isStudent(), 404);
        $user->delete();

        return redirect()->route('dashboard')->with('success', 'Student removed.');
    }
}
