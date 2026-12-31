<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'ProductName'=>'Coca Cola',
                'quantity'=> 100,
                'price' => 1.5,
                'catid'=>2
            ],
            [
                'ProductName'=>'Pepsi',
                'quantity'=> 80,
                'price' => 1.25,
                'catid'=>2
            ],
            [
                'ProductName'=>'Water',
                'quantity'=> 200,
                'price' => 0.75,
                'catid'=>3
            ]
        ]);
    }
}
