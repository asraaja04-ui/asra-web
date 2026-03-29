<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kegiatan;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
     Kegiatan::create([
            'judul' => 'Shalat Tarawih',
            'deskripsi' => '',
            'foto' => 'tarawih.jpg',
            'tanggal' => '2026-03-12'
        ]);   
    Kegiatan::create([
            'judul' => 'BukBer',
            'deskripsi' => '',
            'foto' => 'cover.jpg',
            'tanggal' => '2026-03-10'
        ]);
    Kegiatan::create([
            'judul' => 'Pawai Khatam AlQuran ',
            'deskripsi' => '',
            'foto' => 'khatam.jpeg',
            'tanggal' => '2026-03-10'
        ]);
       Kegiatan::create([
            'judul' => 'Shalat Jamaah',
            'deskripsi' => '"MasyaAllah Tabarakallah Mams"',
            'foto' => 'cing.jpg',
            'tanggal' => '2026-03-10'
        ]);
         Kegiatan::create([
            'judul' => 'Bukber',
            'deskripsi' => '',
            'foto' => 'foto2.jpg',
            'tanggal' => '2026-03-10'
        ]);
        Kegiatan::create([
            'judul' => 'Kuliah Di Bulan Ramadhan',
            'deskripsi' => '',
            'foto' => 'kuliah.jpeg',
            'tanggal' => '2026-03-10'
        ]);

    }
}