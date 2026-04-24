<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'price' => (string) fake()->numberBetween(10, 100),
            'description' => fake()->paragraph(),
            'quantity' => (string) fake()->numberBetween(1, 20),
            'book_img' => 'books/' . fake()->unique()->numberBetween(1000, 9999) . '_book.webp',
            'author_img' => 'authors/' . fake()->unique()->numberBetween(1000, 9999) . '_author.jpg',
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
        ];
    }
}
