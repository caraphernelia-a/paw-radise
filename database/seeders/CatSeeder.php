<?php

namespace Database\Seeders;

use App\Models\Cat;
use Illuminate\Database\Seeder;

class CatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cats = [
            [
                'name' => 'Mochi',
                'age' => '1 Year',
                'gender' => 'Female',
                'status' => 'Ready',
                'image' => 'mochi.png'
            ],
            [
                'name' => 'Leo',
                'age' => '2 Years',
                'gender' => 'Male',
                'status' => 'Adopted',
                'image' => 'leo.png'
            ],
            [
                'name' => 'Luna',
                'age' => '1.5 Years',
                'gender' => 'Female',
                'status' => 'Ready',
                'image' => 'luna.png'
            ],
            [
                'name' => 'Simba',
                'age' => '3 Years',
                'gender' => 'Male',
                'status' => 'Ready',
                'image' => 'simba.png'
            ],
            [
                'name' => 'Tempe',
                'age' => '1 Year',
                'gender' => 'Male',
                'status' => 'Ready',
                'image' => 'tempe.png'
            ],
            [
                'name' => 'Pistachio',
                'age' => '1 Year',
                'gender' => 'Male',
                'status' => 'Ready',
                'image' => 'pistachio.png'
            ],
            [
                'name' => 'Chris',
                'age' => '2 Years',
                'gender' => 'Male',
                'status' => 'Ready',
                'image' => 'chris.png'
            ],
            [
                'name' => 'Roti',
                'age' => '1.5 Years',
                'gender' => 'Female',
                'status' => 'Ready',
                'image' => 'roti.png'
            ]
        ];

        foreach ($cats as $cat) {
            Cat::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
