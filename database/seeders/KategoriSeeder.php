<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Fiksi',
                'deskripsi' => 'Buku cerita, novel, dan karya imajinatif',
                'warna' => '#FF6B6B',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Non-Fiksi',
                'deskripsi' => 'Buku fakta, biografi, dan karya informatif',
                'warna' => '#4ECDC4',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Sains & Teknologi',
                'deskripsi' => 'Buku tentang sains, teknologi, dan inovasi',
                'warna' => '#45B7D1',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Sejarah',
                'deskripsi' => 'Buku sejarah, peradaban, dan warisan budaya',
                'warna' => '#96CEB4',
                'urutan' => 4,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pendidikan',
                'deskripsi' => 'Buku pelajaran, panduan belajar, dan materi edukatif',
                'warna' => '#FFEAA7',
                'urutan' => 5,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Bisnis & Ekonomi',
                'deskripsi' => 'Buku tentang bisnis, ekonomi, dan manajemen',
                'warna' => '#DDA0DD',
                'urutan' => 6,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Agama & Spiritual',
                'deskripsi' => 'Buku agama, spiritualitas, dan panduan hidup',
                'warna' => '#98D8C8',
                'urutan' => 7,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Seni & Budaya',
                'deskripsi' => 'Buku seni, musik, film, dan kebudayaan',
                'warna' => '#F7DC6F',
                'urutan' => 8,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Anak-anak',
                'deskripsi' => 'Buku cerita dan edukasi untuk anak-anak',
                'warna' => '#F8B739',
                'urutan' => 9,
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Referensi',
                'deskripsi' => 'Buku referensi, kamus, ensiklopedia, dan atlas',
                'warna' => '#85C1E2',
                'urutan' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
