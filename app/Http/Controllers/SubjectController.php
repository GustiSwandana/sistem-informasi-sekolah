<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('grade_level')->orderBy('name')->get();

        return view('subjects.index', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code',
            'name' => 'required|string|max:120',
            'grade_level' => 'required|string|max:10',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Subject::create($validated);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Mata pelajaran berhasil ditambahkan.',
        ]);
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code,' . $subject->id,
            'name' => 'required|string|max:120',
            'grade_level' => 'required|string|max:10',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $subject->update($validated);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Mata pelajaran diperbarui.',
        ]);
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Mata pelajaran dihapus.',
        ]);
    }
}
