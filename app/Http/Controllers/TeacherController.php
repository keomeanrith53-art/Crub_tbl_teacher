<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    // READ: Display all teachers
    public function index()
    {
        $teachers = Teacher::orderBy('id', 'desc')->get();

        return view('teachers.index', compact('teachers'));
    }

    // CREATE: Show create form
    public function create()
    {
        return view('teachers.create');
    }

    // STORE: Save new teacher
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|max:128',
            'gender' => 'required|in:Male,Female,Other',
            'tel' => 'required|max:15'
        ]);

        Teacher::create($request->only([
            'full_name',
            'gender',
            'tel'
        ]));

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher added successfully!');
    }

    // UPDATE: Show edit form
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);

        return view('teachers.edit', compact('teacher'));
    }

    // UPDATE: Save edited information
    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|max:128',
            'gender' => 'required|in:Male,Female,Other',
            'tel' => 'required|max:15'
        ]);

        $teacher = Teacher::findOrFail($id);

        $teacher->update($request->only([
            'full_name',
            'gender',
            'tel'
        ]));

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher updated successfully!');
    }

    // DELETE: Remove teacher
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);

        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully!');
    }
}
