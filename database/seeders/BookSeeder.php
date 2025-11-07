<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'Bumi',
            'description' => 'Novel tentang petualangan di dunia paralel.',
            'author' => 'Tere Liye',
            'price' => 75000,
            'stock' => 50,
            'cover_image' => 'bumi.jpg',
            'category_id' => 1,
        ]);
    }
}
