<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction'],
            ['name' => 'Science Fiction', 'slug' => 'sci-fi'],
            ['name' => 'Business', 'slug' => 'business'],
            ['name' => 'History', 'slug' => 'history'],
            ['name' => 'Comics', 'slug' => 'comics'],
            ['name' => 'Horror', 'slug' => 'horror'],
            ['name' => 'Romance', 'slug' => 'romance'],
            ['name' => 'Thriller', 'slug' => 'thriller'],
            ['name' => 'Fantasy', 'slug' => 'fantasy'],
            ['name' => 'Self-Help', 'slug' => 'self-help'],
            ['name' => 'Finance', 'slug' => 'finance'],
            ['name' => 'Science', 'slug' => 'science'],
            ['name' => 'Computers', 'slug' => 'computers'],
            ['name' => 'Health', 'slug' => 'health'],
            ['name' => 'Travel', 'slug' => 'travel'],
            ['name' => 'Cooking', 'slug' => 'cooking'],
            ['name' => 'Education', 'slug' => 'education'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'Religion', 'slug' => 'religion'],
            ['name' => 'Poetry', 'slug' => 'poetry'],
            
        ];

        foreach ($categories as $cat) {
            $category = Category::create($cat);

            if ($cat['name'] === 'Fiction') {
                Book::create([
                    'category_id' => $category->id,
                    'title' => 'The Great Gatsby',
                    'author' => 'F. Scott Fitzgerald',
                    'isbn' => '9780743273565',
                    'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for the beautiful Daisy Buchanan.',
                    'price' => 15.99,
                    'stock' => 10,
                    'image_url' => 'https://covers.openlibrary.org/b/id/12648682-L.jpg',
                ]);
            }

            if ($cat['name'] === 'Business') {
                Book::create([
                    'category_id' => $category->id,
                    'title' => 'Atomic Habits',
                    'author' => 'James Clear',
                    'isbn' => '9780735211292',
                    'description' => 'An easy and proven way to build good habits and break bad ones.',
                    'price' => 24.50,
                    'stock' => 25,
                    'image_url' => 'https://covers.openlibrary.org/b/id/12884439-L.jpg',
                ]);
            }
        }
    }
}
