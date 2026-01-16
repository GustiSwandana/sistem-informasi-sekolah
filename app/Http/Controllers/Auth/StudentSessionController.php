<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.student-login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nis' => ['required', 'string', 'max:32'],
            'date_of_birth' => ['required', 'date'],
        ]);

        $this->ensureIsNotRateLimited($request);

        $student = Student::where('nis', $credentials['nis'])
            ->whereDate('date_of_birth', $credentials['date_of_birth'])
            ->where('is_active', true)
            ->first();

        if (! $student) {
            RateLimiter::hit($this->throttleKey($request));
            throw ValidationException::withMessages([
                'nis' => 'NIS atau tanggal lahir tidak sesuai.',
            ]);
        }

        $user = User::where('student_id', $student->id)->where('role', 'student')->first();
        if (! $user) {
            $user = User::create([
                'name' => $student->name,
                'email' => strtolower($student->nis) . '@student.local',
                'password' => Hash::make($student->date_of_birth->format('Y-m-d')),
                'role' => 'student',
                'student_id' => $student->id,
            ]);
        }

        Auth::login($user);
        RateLimiter::clear($this->throttleKey($request));
        $request->session()->regenerate();

        return redirect()->route('student.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }

    private function ensureIsNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);
        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'nis' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
        ]);
    }

    private function throttleKey(Request $request): string
    {
        return strtolower($request->input('nis')) . '|' . $request->ip();
    }
}
