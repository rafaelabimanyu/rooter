<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Service;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Nonaktifkan foreign key check (Aman untuk SQLite & MySQL)
        Schema::disableForeignKeyConstraints();

        // Bersihkan data lama
        User::truncate();
        Setting::truncate();
        Post::truncate();
        Service::truncate();
        Project::truncate();
        Testimonial::truncate();

        Schema::enableForeignKeyConstraints();

        // 1. Admin User
        User::factory()->create([
            'name' => 'Admin RooterIn',
            'email' => 'rooterinofficial@gmail.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'RooterIn', 'group' => 'general'],
            ['key' => 'whatsapp_number', 'value' => '6281292059125', 'group' => 'contact'],
            ['key' => 'address', 'value' => 'Jawa & Sumatera', 'group' => 'contact'],
        ];
        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        // 3. Services
        $services = [
            [
                'name' => 'Saluran Pembuangan Mampet',
                'slug' => 'saluran-pembuangan-mampet',
                'icon' => 'ri-water-flash-fill',
                'description_short' => 'Solusi tuntas pipa mampet dengan mesin Spiral Baja.',
                'description_full' => 'Teknologi modern tanpa bongkar.',
                'price' => 600000,
                'items' => ['Kamar Mandi', 'Dapur', 'Wastafel'],
                'pricing' => [['type' => 'Rumah', 'price' => '600rb', 'note' => 'Garansi 30 Hari']],
                'is_active' => true,
            ],
        ];
        foreach ($services as $service) {
            Service::create($service);
        }

        // 4. Projects (Hanya simpan NAMA FILE gambar)
        $projects = [
            ['img' => 'wastafel-mampet.webp', 'title' => 'Wastafel Dapur Mampet', 'category' => 'Residential', 'location' => 'Jakarta Selatan'],
            ['img' => 'saluran-kamar-mandi.webp', 'title' => 'Saluran Air Kamar Mandi', 'category' => 'Residential', 'location' => 'Bandung'],
            ['img' => 'pipa-gedung-kantor.webp', 'title' => 'Pipa Mampet Gedung Kantor', 'category' => 'Commercial', 'location' => 'Bekasi'],
            ['img' => 'rooter-spiral-action.webp', 'title' => 'Pengerjaan Rooter Spiral', 'category' => 'Commercial', 'location' => 'Tangerang'],
            ['img' => 'inspeksi-kamera-proyek.webp', 'title' => 'Deteksi Kamera Saluran', 'category' => 'Commercial', 'location' => 'Lampung'],
            ['img' => 'wastafel-restoran.webp', 'title' => 'Wastafel Restoran Utama', 'category' => 'Commercial', 'location' => 'Metro'],
        ];

        foreach ($projects as $project) {
            Project::create([
                'title' => $project['title'],
                'category' => $project['category'],
                'location' => $project['location'],
                'images' => [$project['img']], // Disimpan sebagai array (otomatis JSON oleh Laravel)
            ]);
        }

        // 5. Testimonials
        Testimonial::create([
            'name' => 'Bpk. Ahmad',
            'photo' => 'https://i.pravatar.cc/150?u=ahmad',
            'rating' => 5,
            'content' => 'Layanan sangat cepat dan pipa kembali lancar!'
        ]);
    }
}