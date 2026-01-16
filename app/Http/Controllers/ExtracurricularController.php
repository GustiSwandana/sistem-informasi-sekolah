<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extras = Extracurricular::orderBy('name')->get();

        return view('extracurriculars.index', compact('extras'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:extracurriculars,name',
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Extracurricular::create($validated);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Ekskul berhasil ditambahkan.',
        ]);
    }

    public function edit(Extracurricular $extracurricular)
    {
        return view('extracurriculars.edit', [
            'extracurricular' => $extracurricular,
        ]);
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:extracurriculars,name,' . $extracurricular->id,
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $extracurricular->update($validated);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Ekskul diperbarui.',
        ]);
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Ekskul dihapus.',
        ]);
    }
}
