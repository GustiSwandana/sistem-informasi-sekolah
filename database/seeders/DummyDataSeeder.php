<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            ['grade_level' => 'X', 'name' => 'IPA 1'],
            ['grade_level' => 'X', 'name' => 'IPS 1'],
            ['grade_level' => 'XI', 'name' => 'IPA 1'],
            ['grade_level' => 'XI', 'name' => 'IPS 1'],
            ['grade_level' => 'XII', 'name' => 'IPA 1'],
            ['grade_level' => 'XII', 'name' => 'IPS 1'],
        ];

        $classModels = [];

        foreach ($classes as $class) {
            $classModels[] = ClassRoom::firstOrCreate($class);
        }

        $startNis = 230001;
        $year = now()->subYears(16);

        foreach ($classModels as $index => $classRoom) {
            for ($i = 1; $i <= 10; $i++) {
                $nis = (string) ($startNis + ($index * 10) + $i);
                $name = 'Siswa ' . $classRoom->grade_level . ' ' . $classRoom->name . ' #' . $i;
                $dob = $year->copy()->subMonths($i)->subDays($index)->toDateString();
                $nisn = '008' . str_pad((string) ($index * 100 + $i), 7, '0', STR_PAD_LEFT);

                Student::updateOrCreate(
                    ['nis' => $nis],
                    [
                        'name' => $name,
                        'nisn' => $nisn,
                        'date_of_birth' => $dob,
                        'address' => 'Jl. Sekolah No. ' . $i,
                        'parent_name' => 'Orang Tua ' . $i,
                        'parent_relation' => 'Orang Tua',
                        'parent_phone' => '0812' . str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                        'parent_address' => 'Jl. Rumah No. ' . $i,
                        'class_id' => $classRoom->id,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
