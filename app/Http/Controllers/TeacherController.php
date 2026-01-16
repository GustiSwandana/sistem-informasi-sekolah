<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        return view('teachers.index', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'nip' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'position' => 'nullable|string|max:100',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'guru',
            'nip' => $validated['nip'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'position' => $validated['position'] ?? null,
        ]);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Guru berhasil ditambahkan.',
        ]);
    }

    public function edit(User $teacher)
    {
        if ($teacher->role !== 'guru') {
            abort(404);
        }

        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        if ($teacher->role !== 'guru') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255|unique:users,email,' . $teacher->id,
            'password' => 'nullable|string|min:8',
            'nip' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'position' => 'nullable|string|max:100',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $validated['nip'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'position' => $validated['position'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $teacher->update($payload);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data guru diperbarui.',
        ]);
    }

    public function destroy(User $teacher)
    {
        if ($teacher->role !== 'guru') {
            return back()->with('status', [
                'type' => 'error',
                'message' => 'Hanya akun guru yang dapat dihapus.',
            ]);
        }

        $teacher->delete();

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data guru dihapus.',
        ]);
    }
}
