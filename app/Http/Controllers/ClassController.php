<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();

        return view('classes.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'grade_level' => 'required|string|max:10',
        ]);

        ClassRoom::create($validated);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Kelas berhasil ditambahkan.',
        ]);
    }

    public function edit(ClassRoom $classRoom)
    {
        return view('classes.edit', compact('classRoom'));
    }

    public function update(Request $request, ClassRoom $classRoom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'grade_level' => 'required|string|max:10',
        ]);

        $classRoom->update($validated);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data kelas diperbarui.',
        ]);
    }

    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data kelas dihapus.',
        ]);
    }
}
