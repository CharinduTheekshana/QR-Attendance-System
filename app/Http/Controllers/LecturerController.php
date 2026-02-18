<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class LecturerController extends Controller
{
    public function index(): View
    {
        $lecturers = Lecturer::with('user')
            ->latest()
            ->paginate(10);

        return view('lecturers.index', compact('lecturers'));
    }

    public function create(): View
    {
        return view('lecturers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
                Rule::unique('lecturers', 'email'),
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_LECTURER,
        ]);

        Lecturer::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        return redirect()->route('lecturers.index')->with('status', 'Lecturer account created.');
    }

    public function edit(Lecturer $lecturer): View
    {
        return view('lecturers.edit', compact('lecturer'));
    }

    public function update(Request $request, Lecturer $lecturer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($lecturer->user_id),
                Rule::unique('lecturers', 'email')->ignore($lecturer->id),
            ],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $lecturer->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        $lecturer->user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (! empty($data['password'])) {
            $lecturer->user->update([
                'password' => Hash::make($data['password']),
            ]);
        }

        return redirect()->route('lecturers.index')->with('status', 'Lecturer account updated.');
    }

    public function destroy(Lecturer $lecturer): RedirectResponse
    {
        $lecturer->user()->delete();

        return redirect()->route('lecturers.index')->with('status', 'Lecturer account removed.');
    }
}
