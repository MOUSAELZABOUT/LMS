<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportDataToSeeders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:data-to-seeders {--include-deleted : Include soft deleted records}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export existing data from categories and books tables to seeder files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $includeDeleted = $this->option('include-deleted');

        $this->info('Exporting data to seeders...');

        // Export categories
        $this->exportCategories($includeDeleted);

        // Export books
        $this->exportBooks($includeDeleted);

        $this->info('Data exported successfully!');
        $this->info('Run: php artisan db:seed --class=CategorySeeder');
        $this->info('Run: php artisan db:seed --class=BookSeeder');
    }

    private function exportCategories($includeDeleted = false)
    {
        $query = Category::query();
        if ($includeDeleted) {
            $query->withTrashed();
        }

        $categories = $query->get();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'cat_title' => $category->cat_title,
                'created_at' => $category->created_at->toDateTimeString(),
                'updated_at' => $category->updated_at->toDateTimeString(),
            ];
        }

        $content = "<?php\n\nnamespace Database\Seeders;\n\nuse App\Models\Category;\nuse Illuminate\Database\Console\Seeds\WithoutModelEvents;\nuse Illuminate\Database\Seeder;\n\nclass CategorySeeder extends Seeder\n{\n    /**\n     * Run the database seeds.\n     */\n    public function run(): void\n    {\n        \$categories = " . var_export($data, true) . ";\n\n        foreach (\$categories as \$category) {\n            Category::create(\$category);\n        }\n    }\n}";

        File::put(database_path('seeders/CategorySeeder.php'), $content);
        $this->info('Categories exported to CategorySeeder.php');
    }

    private function exportBooks($includeDeleted = false)
    {
        $query = Book::query();
        if ($includeDeleted) {
            $query->withTrashed();
        }

        $books = $query->get();

        $data = [];
        foreach ($books as $book) {
            $data[] = [
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'description' => $book->description,
                'quantity' => $book->quantity,
                'book_img' => $book->book_img,
                'author_img' => $book->author_img,
                'category_id' => $book->category_id,
                'created_at' => $book->created_at->toDateTimeString(),
                'updated_at' => $book->updated_at->toDateTimeString(),
            ];
        }

        $content = "<?php\n\nnamespace Database\Seeders;\n\nuse App\Models\Book;\nuse Illuminate\Database\Console\Seeds\WithoutModelEvents;\nuse Illuminate\Database\Seeder;\n\nclass BookSeeder extends Seeder\n{\n    /**\n     * Run the database seeds.\n     */\n    public function run(): void\n    {\n        \$books = " . var_export($data, true) . ";\n\n        foreach (\$books as \$book) {\n            Book::create(\$book);\n        }\n    }\n}";

        File::put(database_path('seeders/BookSeeder.php'), $content);
        $this->info('Books exported to BookSeeder.php');
    }
}
