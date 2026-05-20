<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Portfolio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Truncate/delete existing users first to ensure no conflicts
        User::query()->delete();

        // Admin 1 (admin@gmail.com)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // Admin 2 (admin@arcline.com)
        User::create([
            'name' => 'Arcline Admin',
            'email' => 'admin@arcline.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // Test User (test@example.com)
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        // Syifa-wulan (syifa@gmail.com)
        User::create([
            'name' => 'Syifa-wulan',
            'email' => 'syifa@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        // Seed products (layanan)
        \App\Models\Product::query()->delete();
        \App\Models\Product::create([
            'id' => 1,
            'name' => 'UI/UX Design',
            'price' => 300000,
            'description' => 'Desain antarmuka pengguna yang estetis, modern, dan mudah digunakan.',
        ]);
        \App\Models\Product::create([
            'id' => 2,
            'name' => 'Web Development',
            'price' => 500000,
            'description' => 'Pengembangan website fungsional dengan performa tinggi dan responsif.',
        ]);
        \App\Models\Product::create([
            'id' => 3,
            'name' => 'Branding',
            'price' => 400000,
            'description' => 'Pembuatan identitas merek, logo, dan panduan gaya desain visual.',
        ]);

        // Clear existing portfolios
        Portfolio::query()->delete();

        // Seed 5 signature high-fidelity records
        Portfolio::create([
            'title' => 'Villa_Uluwatu_Master_v2.fig',
            'project_name' => 'Villa Uluwatu',
            'category' => 'desain',
            'file_type' => 'Figma Design',
            'file_size' => '12.4 MB',
        ]);

        Portfolio::create([
            'title' => 'Kontrak_Kerja_Sama_Final.pdf',
            'project_name' => 'Senayan Office Hub',
            'category' => 'kontrak',
            'file_type' => 'Dokumen PDF',
            'file_size' => '2.8 MB',
        ]);

        Portfolio::create([
            'title' => 'Render_Assets_Phase1.zip',
            'project_name' => 'Eco Resort Lombok',
            'category' => 'desain',
            'file_type' => 'Arsip ZIP',
            'file_size' => '48.1 MB',
        ]);

        Portfolio::create([
            'title' => 'Lobby_Render_Cam01.png',
            'project_name' => 'Senayan Office Hub',
            'category' => 'desain',
            'file_type' => 'Gambar PNG',
            'file_size' => '4.2 MB',
            'image_url' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=200&auto=format&fit=crop',
        ]);

        Portfolio::create([
            'title' => 'RAB_Tahap_1_Rev3.pdf',
            'project_name' => 'Villa Uluwatu',
            'category' => 'laporan',
            'file_type' => 'Dokumen PDF',
            'file_size' => '1.1 MB',
        ]);
    }
}
