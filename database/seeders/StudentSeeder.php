<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'student_no' => '2310047-2',
            'first_name' => 'Cristina',
            'last_name' => 'Tago-on',
        ]);

        Student::create([
            'student_no' => '2310060-1',
            'first_name' => 'Jonh Rogiel',
            'last_name' => 'Tumanda',
        ]);

        Student::create([
            'student_no' => '2310050-2',
            'first_name' => 'Eva Mae',
            'last_name' => 'Cabilic',
        ]);
    }
}