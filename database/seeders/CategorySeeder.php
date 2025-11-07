<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Fiction',
            'description' => 'Fictional books including novels and stories.',
        ]);

        Category::create([
            'name' => 'Non-Fiction',
            'description' => 'Non-fictional books including biographies and history.',
        ]);

        Category::create([
            'name' => 'Science Fiction',
            'description' => 'Science fiction books including futuristic and space-related themes.',
        ]);
    }
}
