<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use function redirect;
use function view;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::with('user')->latest()->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'string', 'max:20', 'unique:students,student_id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email', 'unique:users,email'],
            'nic' => ['required', 'string', 'max:20', 'unique:students,nic'],
            'course' => ['required', 'string', 'max:80'],
        ]);

        // Create the linked user first so the student account can sign in immediately.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['nic']),
            'role' => User::ROLE_STUDENT,
        ]);

        $user->student()->create($data);

        return redirect()->route('students.index')->with('status', 'Student profile created.');
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'string', 'max:20', 'unique:students,student_id,' . $student->id],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $student->id, 'unique:users,email,' . $student->user_id],
            'nic' => ['required', 'string', 'max:20', 'unique:students,nic,' . $student->id],
            'course' => ['required', 'string', 'max:80'],
        ]);

        $student->update($data);
        $student->user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        return redirect()->route('students.index')->with('status', 'Student profile updated.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        // Removing the user automatically removes the student through the FK cascade.
        $student->user()->delete();

        return redirect()->route('students.index')->with('status', 'Student removed.');
    }
}
