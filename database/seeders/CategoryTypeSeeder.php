<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CategoryType;

class CategoryTypeSeeder extends Seeder
{
    public function run(): void
    {
        CategoryType::firstOrCreate(['name' => 'food']);
        CategoryType::firstOrCreate(['name' => 'drink']);
        CategoryType::firstOrCreate(['name' => 'dessert']);
        CategoryType::firstOrCreate(['name' => 'snack']);
    }
}
