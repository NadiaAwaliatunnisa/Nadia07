<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galeriList = [
            [
                'foto' => './assets/img/foto1.JPG'
            ],
            [
                'foto' => './assets/img/foto2.JPG'
            ]
        ];
        DB::table('galeris')->insert($galeriList);
    }
}
