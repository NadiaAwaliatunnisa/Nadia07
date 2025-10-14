<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EkstrakurikulerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ekstrakurikulerList = [
            [
                'gambar' => './assets/img/eskul.jpg',
                'judul' => 'English club'
            ],
            [
                'gambar' => './assets/img/eskul2.jpg',
                'judul' => 'sepakbola'
            ],
            [
                'gambar' => './assets/img/eskul3.jpg',
                'judul' => 'volly'
            ]
        ];

        DB::table('ekstrakurikulers')->insert($ekstrakurikulerList);
    }
}
