<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminGuruSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('DEFAULT_ADMIN_EMAIL', 'admin@school.local');
        $adminPassword = env('DEFAULT_ADMIN_PASSWORD', 'admin12345');
        $guruEmail = env('DEFAULT_GURU_EMAIL', 'guru@school.local');
        $guruPassword = env('DEFAULT_GURU_PASSWORD', 'guru12345');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => $guruEmail],
            [
                'name' => 'Guru',
                'password' => Hash::make($guruPassword),
                'role' => 'guru',
            ]
        );

        $students = Student::whereNotNull('date_of_birth')->get();

        foreach ($students as $student) {
            User::updateOrCreate(
                ['student_id' => $student->id],
                [
                    'name' => $student->name,
                    'email' => strtolower($student->nis) . '@student.local',
                    'password' => Hash::make($student->date_of_birth->format('Y-m-d')),
                    'role' => 'student',
                ]
            );
        }
    }
}
