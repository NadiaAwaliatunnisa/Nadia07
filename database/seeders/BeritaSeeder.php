<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritaList = [
            [
                'judul' => 'Kapolsek Cibeureum Berikan Penyuluhan',
                'isi' => 'Kapolsek Cibeureum Berikan Penyuluhan Tentang Larangan Knalpot Brong dan Geng Motor di SMKN 4 Tasikmalaya',
                'gambar' => './assets/img/foto6.jpg'
            ],
            [
                'judul' => 'Kapolsek Cibeureum Berikan Penyuluhan',
                'isi' => 'Kapolsek Cibeureum Berikan Penyuluhan Tentang Larangan Knalpot Brong dan Geng Motor di SMKN 4 Tasikmalaya',
                'gambar' => './assets/img/foto6.jpg',
            ],
            [
                'judul' => 'Kapolsek Cibeureum Berikan Penyuluhan',
                'isi' => 'Kapolsek Cibeureum Berikan Penyuluhan Tentang Larangan Knalpot Brong dan Geng Motor di SMKN 4 Tasikmalaya',
                'gambar' => './assets/img/foto6.jpg',
             ] 
            ];

            DB::table('beritas')->insert($beritaList);
    }
}
