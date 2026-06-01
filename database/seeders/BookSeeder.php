<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for the beautiful Daisy Buchanan.',
            'price' => 15.99,
            'category' => 'Classic'
        ]);

        \App\Models\Book::create([
            'title' => 'The Midnight Library',
            'author' => 'Matt Haig',
            'description' => 'Between life and death there is a library, and within that library, the shelves go on forever.',
            'price' => 12.50,
            'category' => 'Fiction'
        ]);

        \App\Models\Book::create([
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'description' => 'An easy and proven way to build good habits and break bad ones.',
            'price' => 18.00,
            'category' => 'Self-Help'
        ]);

        \App\Models\Book::create([
            'title' => 'Dune',
            'author' => 'Frank Herbert',
            'description' => 'Set on the desert planet Arrakis, Dune is a story of adventure, mysticism, and environmentalism.',
            'price' => 22.95,
            'category' => 'Sci-Fi'
        ]);
    }
}
