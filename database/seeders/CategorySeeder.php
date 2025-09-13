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
        $categories=[
            'Akıllı Telefon',
            'Bilgisayar',
            'Televizyonlar',
            'Beyaz Eşya',
            'Giyilebilir Teknolojiler',
            'Aksesuarlar',
            'Oyun Konsolu',
            'Ses Sistemi',

       ];
       foreach($categories as $categoryTitle){
        Category::firstOrCreate(['title'=>$categoryTitle]);
       }
    }
}
