<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (SchoolProfile::exists()) {
            return;
        }

        SchoolProfile::create([
            'name' => 'SDN Contoh 01',
            'npsn' => '12345678',
            'nss' => '10020030',
            'address' => 'Jl. Pendidikan No. 1',
            'city' => 'Kota Contoh',
            'province' => 'Jawa Barat',
            'phone' => '021-123456',
            'email' => 'info@sdcontoh.sch.id',
            'principal_name' => 'Budi Santoso',
        ]);
    }
}
