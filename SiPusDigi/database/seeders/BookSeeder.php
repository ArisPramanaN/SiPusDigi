<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'judul'       => 'Atomic Habits',
                'pengarang'   => 'James Clear',
                'penerbit'    => 'Avery',
                'isbn'        => '9780735211292',
                'tahun_terbit'=> 2018,
                'kategori'    => 'Pengembangan Diri',
                'stok'        => 5,
                'deskripsi'   => 'Panduan praktis tentang bagaimana membangun kebiasaan baik dan menghilangkan kebiasaan buruk dengan perubahan kecil yang konsisten.',
            ],
            [
                'judul'       => 'Sapiens: Riwayat Singkat Umat Manusia',
                'pengarang'   => 'Yuval Noah Harari',
                'penerbit'    => 'KPG',
                'isbn'        => '9786024240202',
                'tahun_terbit'=> 2017,
                'kategori'    => 'Sejarah',
                'stok'        => 4,
                'deskripsi'   => 'Kisah perjalanan spesies Homo sapiens dari zaman batu hingga revolusi ilmiah modern.',
            ],
            [
                'judul'       => 'The Psychology of Money',
                'pengarang'   => 'Morgan Housel',
                'penerbit'    => 'Harriman House',
                'isbn'        => '9780857197689',
                'tahun_terbit'=> 2020,
                'kategori'    => 'Keuangan',
                'stok'        => 6,
                'deskripsi'   => 'Kumpulan cerita tentang cara orang berpikir tentang uang dan pelajaran abadi untuk membuat keputusan finansial yang lebih baik.',
            ],
            [
                'judul'       => 'Laskar Pelangi',
                'pengarang'   => 'Andrea Hirata',
                'penerbit'    => 'Bentang Pustaka',
                'isbn'        => '9789793062792',
                'tahun_terbit'=> 2005,
                'kategori'    => 'Novel',
                'stok'        => 8,
                'deskripsi'   => 'Kisah inspiratif tentang perjuangan 10 anak dari Belitung untuk mendapatkan pendidikan yang layak.',
            ],
            [
                'judul'       => 'Thinking, Fast and Slow',
                'pengarang'   => 'Daniel Kahneman',
                'penerbit'    => 'Farrar, Straus and Giroux',
                'isbn'        => '9780374275631',
                'tahun_terbit'=> 2011,
                'kategori'    => 'Psikologi',
                'stok'        => 3,
                'deskripsi'   => 'Eksplorasi mendalam tentang dua sistem berpikir manusia: sistem cepat yang intuitif dan sistem lambat yang rasional.',
            ],
            [
                'judul'       => 'Clean Code',
                'pengarang'   => 'Robert C. Martin',
                'penerbit'    => 'Prentice Hall',
                'isbn'        => '9780132350884',
                'tahun_terbit'=> 2008,
                'kategori'    => 'Teknologi',
                'stok'        => 4,
                'deskripsi'   => 'Panduan praktis untuk menulis kode yang bersih, mudah dibaca, dan mudah dipelihara.',
            ],
            [
                'judul'       => 'Bumi',
                'pengarang'   => 'Tere Liye',
                'penerbit'    => 'Gramedia Pustaka Utama',
                'isbn'        => '9786020315713',
                'tahun_terbit'=> 2014,
                'kategori'    => 'Fiksi',
                'stok'        => 7,
                'deskripsi'   => 'Petualangan seorang remaja bernama Raib yang memiliki kemampuan luar biasa untuk menghilang.',
            ],
            [
                'judul'       => 'Filosofi Teras',
                'pengarang'   => 'Henry Manampiring',
                'penerbit'    => 'Kompas',
                'isbn'        => '9789604127016',
                'tahun_terbit'=> 2018,
                'kategori'    => 'Filsafat',
                'stok'        => 5,
                'deskripsi'   => 'Pengantar filosofi Stoa yang relevan dengan kehidupan modern untuk mengatasi kekhawatiran dan emosi negatif.',
            ],
            [
                'judul'       => 'The Alchemist',
                'pengarang'   => 'Paulo Coelho',
                'penerbit'    => 'HarperCollins',
                'isbn'        => '9780062315007',
                'tahun_terbit'=> 1988,
                'kategori'    => 'Novel',
                'stok'        => 6,
                'deskripsi'   => 'Kisah perjalanan seorang gembala muda Spanyol bernama Santiago yang bermimpi menemukan harta karun.',
            ],
            [
                'judul'       => 'Pemrograman Web dengan Laravel',
                'pengarang'   => 'Didik Setiawan',
                'penerbit'    => 'Penerbit Andi',
                'isbn'        => '9786230015298',
                'tahun_terbit'=> 2022,
                'kategori'    => 'Teknologi',
                'stok'        => 3,
                'deskripsi'   => 'Panduan lengkap membangun aplikasi web modern menggunakan framework Laravel dari dasar hingga mahir.',
            ],
            [
                'judul'       => 'Dilan 1990',
                'pengarang'   => 'Pidi Baiq',
                'penerbit'    => 'Pastel Books',
                'isbn'        => '9786023860388',
                'tahun_terbit'=> 2015,
                'kategori'    => 'Novel',
                'stok'        => 9,
                'deskripsi'   => 'Kisah cinta remaja di Bandung tahun 1990 yang penuh kenangan dan romantisme.',
            ],
            [
                'judul'       => 'Rich Dad Poor Dad',
                'pengarang'   => 'Robert T. Kiyosaki',
                'penerbit'    => 'Plata Publishing',
                'isbn'        => '9781612680194',
                'tahun_terbit'=> 1997,
                'kategori'    => 'Keuangan',
                'stok'        => 5,
                'deskripsi'   => 'Pelajaran tentang uang dan investasi dari dua sudut pandang berbeda: ayah kaya dan ayah miskin.',
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(['isbn' => $book['isbn']], $book);
        }
    }
}
