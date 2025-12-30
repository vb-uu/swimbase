<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'judul' => 'Kejuaraan Renang Tingkat Nasional 2025',
                'deskripsi' => 'Dokumentasi lengkap dari Kejuaraan Renang Tingkat Nasional yang diselenggarakan di Jakarta Convention Center',
                'keterangan' => 'Foto dari qualifying round - Gaya Bebas 100m',
                'gambar' => 'images/galeri/sample1.jpg',
            ],
            [
                'judul' => 'Pelatih Teknik Gaya Punggung',
                'deskripsi' => 'Sesi pelatihan khusus teknik gaya punggung dengan pelatih internasional',
                'keterangan' => 'Training session - August 2025',
                'gambar' => 'images/galeri/sample1.jpg',
            ],
            [
                'judul' => 'Turnamen Club Level Regional',
                'deskripsi' => 'Kompetisi antar klub renang se-region dengan peserta dari 15 klub berbeda',
                'keterangan' => 'Prelim Round - Team Relay',
                'gambar' => 'images/galeri/sample1.jpg',
            ],
            [
                'judul' => 'Pembukaan Fasilitas Training Baru',
                'deskripsi' => 'Inauguration ceremony pembukaan fasilitas training dan aquatic center terbaru',
                'keterangan' => 'Ribbon cutting ceremony',
                'gambar' => 'images/galeri/sample1.jpg',
            ],
            [
                'judul' => 'Atlet Muda Indonesia Podium Internasional',
                'deskripsi' => 'Prestasi luar biasa dari atlet-atlet muda Indonesia di ajang swimming internasional',
                'keterangan' => 'Gold medalist celebration',
                'gambar' => 'images/galeri/sample1.jpg',
            ],
            [
                'judul' => 'Kamp Renang Musim Panas 2025',
                'deskripsi' => 'Program training intensif untuk pengembangan atlet junior dan senior',
                'keterangan' => 'Summer camp - Day 5',
                'gambar' => 'images/galeri/sample1.jpg',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
