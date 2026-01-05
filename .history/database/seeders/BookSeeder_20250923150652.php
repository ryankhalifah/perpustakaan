<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run()
    {
        Book::create([
            'title' => 'Belajar Laravel',
            'author' => 'Riyanto',
            'publisher' => 'Penerbit X',
            'year' => 2024,
            'isbn' => '978-1234567890',
            'description' => 'Buku contoh.'
        ]);
        // tambah beberapa data lain...
    }
}
