<?php

namespace Database\Seeders;
use App\Models\BlogCategory;

use Illuminate\Support\Str;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $categories = [
            'Actualités jeunesse',
            'Opportunités',
            'Orientation et formation',
            'Citoyenneté et civisme',
            'Patriotisme et engagement citoyen',
            'Comprendre et apprendre',
            'Réflexion et débats de société',
            'Leadership et développement personnel',
            'Environnement et développement durable',
            'Culture, histoire et patrimoine',
        ];

        foreach ($categories as $name) {
            BlogCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }
    }
}
