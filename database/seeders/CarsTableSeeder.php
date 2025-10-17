<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use DB;

class CarsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rocketleaguecars')->insert([
            [
                'name' => 'Octane',
                'decal' => 'Dissolver',
                'wheels' => 'Zomba',
                'boost' => 'Standard Yellow',
                'trail' => 'Lightning Yellow',
            ],
        ]);
    }
}
