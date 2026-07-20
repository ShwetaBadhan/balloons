<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Activities', 'slug' => 'activities', 'data_cats' => 'birthday kids', 'status' => 'active'],
            ['name' => 'Anniversary', 'slug' => 'anniversary', 'data_cats' => 'anniversary', 'status' => 'active'],
            ['name' => 'Baby Shower', 'slug' => 'baby-shower', 'data_cats' => 'baby-shower', 'status' => 'active'],
            ['name' => 'Birthday Decor', 'slug' => 'birthday-decor', 'data_cats' => 'birthday-decor', 'status' => 'active'],
            ['name' => 'Haldi & Mehndi', 'slug' => 'haldi-mehndi', 'data_cats' => 'haldi-mehndi', 'status' => 'active'],
            ['name' => 'Home Decor', 'slug' => 'home-decor', 'data_cats' => 'home-decor', 'status' => 'active'],
            ['name' => 'Character', 'slug' => 'character', 'data_cats' => 'character', 'status' => 'active'],
            ['name' => 'Tattoo Artist', 'slug' => 'tattoo-artist', 'data_cats' => 'tattoo', 'status' => 'active'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}