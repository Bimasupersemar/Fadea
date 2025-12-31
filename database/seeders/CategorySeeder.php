<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'AI Tools', 'slug' => 'ai-tools'],
            ['name' => 'Design Tools', 'slug' => 'design-tools'],
            ['name' => 'Streaming', 'slug' => 'streaming'],
            ['name' => 'Productivity', 'slug' => 'productivity'],
            ['name' => 'Entertainment', 'slug' => 'entertainment'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}