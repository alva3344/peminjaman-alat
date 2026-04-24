<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Kategori;

class SejarahSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure Sejarah category exists
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Sejarah']);

        $historyBooks = [
            ['judul' => 'Kejayaan Romawi', 'penulis' => 'Edward Gibbon', 'penerbit' => 'Pustaka Utama', 'tahun_terbit' => 2015, 'gambar' => 'history_book_1.png'],
            ['judul' => 'Jalur Rempah Nusantara', 'penulis' => 'M. C. Ricklefs', 'penerbit' => 'Serambi', 'tahun_terbit' => 2018, 'gambar' => 'history_book_2.png'],
            ['judul' => 'Zaman Samurai', 'penulis' => 'Stephen Turnbull', 'penerbit' => 'Elex Media', 'tahun_terbit' => 2020, 'gambar' => 'history_book_3.png'],
            ['judul' => 'Revolusi Industri', 'penulis' => 'Eric Hobsbawm', 'penerbit' => 'Bentang', 'tahun_terbit' => 2017, 'gambar' => 'history_book_4.png'],
            ['judul' => 'Misteri Piramida', 'penulis' => 'Zahi Hawass', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2019, 'gambar' => 'history_book_5.png'],
            ['judul' => 'Revolusi Prancis', 'penulis' => 'Simon Schama', 'penerbit' => 'Pustaka Jaya', 'tahun_terbit' => 2016, 'gambar' => 'history_book_1.png'], // Reusing image 1
            ['judul' => 'Peradaban Maya', 'penulis' => 'Michael D. Coe', 'penerbit' => 'Obor', 'tahun_terbit' => 2021, 'gambar' => 'history_book_2.png'], // Reusing image 2
            ['judul' => 'Era Viking', 'penulis' => 'Neil Price', 'penerbit' => 'Grasindo', 'tahun_terbit' => 2022, 'gambar' => 'history_book_3.png'], // Reusing image 3
            ['judul' => 'Jalur Sutra', 'penulis' => 'Peter Frankopan', 'penerbit' => 'Mizan', 'tahun_terbit' => 2023, 'gambar' => 'history_book_4.png'], // Reusing image 4
            ['judul' => 'Perang Dunia II', 'penulis' => 'Antony Beevor', 'penerbit' => 'Kompas', 'tahun_terbit' => 2014, 'gambar' => 'history_book_5.png'], // Reusing image 5
        ];

        foreach ($historyBooks as $book) {
            Buku::create([
                'id_kategori' => $kategori->id,
                'judul' => $book['judul'],
                'penulis' => $book['penulis'],
                'penerbit' => $book['penerbit'],
                'tahun_terbit' => $book['tahun_terbit'],
                'stok' => rand(5, 15),
                'denda_per_hari' => 3000,
                'gambar' => 'buku/' . $book['gambar'],
            ]);
        }
    }
}
