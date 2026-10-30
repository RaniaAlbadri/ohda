<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'إلكترونيات', 'slug' => 'electronics'],
            ['name' => 'أدوات منزلية', 'slug' => 'home-tools'],
            ['name' => 'تصوير', 'slug' => 'photography'],
            ['name' => 'رسم وأعمال يدوية', 'slug' => 'arts-and-crafts'],
            ['name' => 'رياضة وتخييم', 'slug' => 'sports-and-camping'],
            ['name' => 'كتب ومستلزمات دراسية', 'slug' => 'books-and-study'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'is_active' => true,
                ]
            );
        }
    }
}
