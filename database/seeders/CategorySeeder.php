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
        $categories = array(
            0 =>
                array(
                    'cat_title' => 'Adventure',
                    'created_at' => '2026-04-10 15:17:48',
                    'updated_at' => '2026-04-10 15:17:48',
                ),
            1 =>
                array(
                    'cat_title' => 'Action',
                    'created_at' => '2026-04-10 15:17:52',
                    'updated_at' => '2026-04-10 15:17:52',
                ),
            2 =>
                array(
                    'cat_title' => 'Comedy',
                    'created_at' => '2026-04-10 15:19:36',
                    'updated_at' => '2026-04-10 15:19:36',
                ),
            3 =>
                array(
                    'cat_title' => 'Drama',
                    'created_at' => '2026-04-10 15:19:42',
                    'updated_at' => '2026-04-10 15:19:42',
                ),
            4 =>
                array(
                    'cat_title' => 'Horror',
                    'created_at' => '2026-04-10 15:21:19',
                    'updated_at' => '2026-04-10 15:21:19',
                ),
        );

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Add additional random categories using the factory
        Category::factory()->count(3)->create();
    }
}