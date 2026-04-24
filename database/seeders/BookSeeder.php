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
        $books = array(
            0 =>
                array(
                    'title' => 'Sarah Maas',
                    'author' => 'Mousa',
                    'price' => '20',
                    'description' => 'My first book',
                    'quantity' => '15',
                    'book_img' => 'books/1775834587_book1.webp',
                    'author_img' => 'authors/1775834587_author.jpg',
                    'category_id' => 4,
                    'created_at' => '2026-04-10 15:23:07',
                    'updated_at' => '2026-04-10 15:23:07',
                ),
            1 =>
                array(
                    'title' => 'Broken Blade',
                    'author' => 'Yousef',
                    'price' => '35',
                    'description' => 'My Second Book',
                    'quantity' => '10',
                    'book_img' => 'books/1775834651_book2.webp',
                    'author_img' => 'authors/1775834651_author-02.jpg',
                    'category_id' => 2,
                    'created_at' => '2026-04-10 15:24:11',
                    'updated_at' => '2026-04-10 15:24:11',
                ),
            2 =>
                array(
                    'title' => 'Steven Erikson',
                    'author' => 'Tamer',
                    'price' => '50',
                    'description' => 'Harry Potter',
                    'quantity' => '5',
                    'book_img' => 'books/1775834713_book3.webp',
                    'author_img' => 'authors/1775834713_author-03.jpg',
                    'category_id' => 5,
                    'created_at' => '2026-04-10 15:25:13',
                    'updated_at' => '2026-04-10 15:25:13',
                ),
            3 =>
                array(
                    'title' => 'The Dwarves',
                    'author' => 'Feras',
                    'price' => '30',
                    'description' => 'Viking',
                    'quantity' => '2',
                    'book_img' => 'books/1775834802_book4.webp',
                    'author_img' => 'authors/1775834802_single-author.jpg',
                    'category_id' => 1,
                    'created_at' => '2026-04-10 15:26:42',
                    'updated_at' => '2026-04-10 15:26:42',
                ),
        );

        foreach ($books as $book) {
            Book::create($book);
        }

        // Add additional random books using the factory
        Book::factory()->count(10)->create();
    }
}