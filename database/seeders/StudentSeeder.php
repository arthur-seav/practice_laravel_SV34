<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('students')->insert([
            [
                'studentName' => 'John Doe',
                'gender' => 'male',
                'age' => 20,
                'dob' => '2003-01-15',
                'subject' => 'Mathematics',
                'payment' => 1500.00,
                'phone' => '12222222222',
                'email' => 'johndoe@wp.setec'
            ],[
                'studentName' => 'Geogia Vivian',
                'gender' => 'female',
                'age' => 20,
                'dob' => '2003-01-15',
                'subject' => 'Computer Science',
                'payment' => 2000.00,
                'phone' => '13333333',
                'email' => 'vivian-g@wp.setec'
            ],[
                'studentName' => 'Chan Leakna',
                'gender' => 'female',
                'age' => 20,
                'dob' => '2003-01-15',
                'subject' => 'Language',
                'payment' => 1500.00,
                'phone' => '1234567890',
                'email' => 'leakna_chan@wp.setec'
            ]
        ]);
    }
}
