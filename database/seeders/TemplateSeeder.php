<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
    public function run()
    {
        $templates = [
            [
                'name' => 'Modern',
                'slug' => 'modern',
                'view_path' => 'resumes.templates.modern',
                'thumbnail_url' => 'https://placehold.co/400x600/1f2937/FFF?text=Modern',
                'is_active' => true,
            ],
            [
                'name' => 'Classic',
                'slug' => 'classic',
                'view_path' => 'resumes.templates.classic',
                'thumbnail_url' => 'https://placehold.co/400x600/FFF/000?text=Classic',
                'is_active' => true,
            ],
            [
                'name' => 'Creative',
                'slug' => 'creative',
                'view_path' => 'resumes.templates.creative',
                'thumbnail_url' => 'https://placehold.co/400x600/4f46e5/FFF?text=Creative',
                'is_active' => true,
            ],
            [
                'name' => 'Minimal',
                'slug' => 'minimal',
                'view_path' => 'resumes.templates.minimal',
                'thumbnail_url' => 'https://placehold.co/400x600/f3f4f6/000?text=Minimal',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $data) {
            Template::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
