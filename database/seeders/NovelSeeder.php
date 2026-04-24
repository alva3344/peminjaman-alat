<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\File;

class NovelSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure Novel category exists
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Novel']);

        $novels = [
            ['judul' => 'Senja di Jakarta', 'penulis' => 'Mochtar Lubis', 'penerbit' => 'Yayasan Pustaka Obor Indonesia', 'tahun_terbit' => 1963, 'gambar' => 'novel_cover_1.png'],
            ['judul' => 'Rahasia Labirin', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2024, 'gambar' => 'novel_cover_2.png'],
            ['judul' => 'Negeri Di Awan', 'penulis' => 'Tere Liye', 'penerbit' => 'Gramedia Pustaka Utama', 'tahun_terbit' => 2023, 'gambar' => 'novel_cover_3.png'],
            ['judul' => 'Galaksi Terakhir', 'penulis' => 'Dee Lestari', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2022, 'gambar' => 'novel_cover_4.png'],
            ['judul' => 'Gajah Mada', 'penulis' => 'Langit Kresna Hariadi', 'penerbit' => 'Tiga Serangkai', 'tahun_terbit' => 2005, 'gambar' => 'novel_cover_5.png'],
            ['judul' => 'Kopi di Pagi Hari', 'penulis' => 'Pidi Baiq', 'penerbit' => 'Pastel Books', 'tahun_terbit' => 2021, 'gambar' => 'novel_cover_6.png'],
            ['judul' => 'Pengejaran Maut', 'penulis' => 'S. Mara Gd', 'penerbit' => 'Gramedia Pustaka Utama', 'tahun_terbit' => 2020, 'gambar' => 'novel_cover_7.png'],
            ['judul' => 'Rumah Berhantu', 'penulis' => 'Risa Saraswati', 'penerbit' => 'Bukune', 'tahun_terbit' => 2019, 'gambar' => 'novel_cover_8.png'],
            ['judul' => 'Surat Terakhir', 'penulis' => 'Ahmad Fuadi', 'penerbit' => 'Falcon Publishing', 'tahun_terbit' => 2018, 'gambar' => 'novel_cover_9.png'],
            ['judul' => 'Hutan Terlarang', 'penulis' => 'Donny Dhirgantoro', 'penerbit' => 'Grasindo', 'tahun_terbit' => 2017, 'gambar' => 'novel_cover_10.png'],
        ];

        foreach ($novels as $novel) {
            Buku::create([
                'id_kategori' => $kategori->id,
                'judul' => $novel['judul'],
                'penulis' => $novel['penulis'],
                'penerbit' => $novel['penerbit'],
                'tahun_terbit' => $novel['tahun_terbit'],
                'stok' => rand(5, 20),
                'denda_per_hari' => 2000,
                'gambar' => 'buku/' . $novel['gambar'],
            ]);
        }
    }
}
