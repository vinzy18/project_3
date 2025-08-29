<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasi = [
            ['name' => 'Klinik BOP'],
            ['name' => 'Klinik WTC'],
            ['name' => 'Klinik Balikpapan'],
            ['name' => 'Klinik Wellness Center'],
            ['name' => 'Site'],
            ['name' => 'Klinik Kolaka'],
        ];

        $createdLokasi = [];
        foreach ($lokasi as $lokasiData) {
            $createdLokasi[] = Lokasi::create($lokasiData);
        }
    }
}