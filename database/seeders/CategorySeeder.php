<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = [
            ['name' => 'Perbaikan Alat'],
            ['name' => 'Pengecekan Alat'],
            ['name' => 'Request Kalibrasi'],
            ['name' => 'Pengadaan'],
            ['name' => 'Request Permintaan Backup'],
        ];

        $createdCategory = [];
        foreach ($category as $categoryData) {
            $createdCategory[] = Category::create($categoryData);
        }
    }
    
}