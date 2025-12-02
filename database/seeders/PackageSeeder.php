<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Bali Explore 4D3N',
                'destination' => 'Bali',
                'price' => 4500000,
                'duration_days' => 4,
                'rating' => 4.7,
                'tags' => ['pantai', 'kuliner', 'relaksasi'],
                'description' => 'Eksplor pantai dan budaya Bali selama 4 hari 3 malam.',
            ],
            [
                'name' => 'Yogyakarta Heritage 3D2N',
                'destination' => 'Yogyakarta',
                'price' => 3200000,
                'duration_days' => 3,
                'rating' => 4.6,
                'tags' => ['budaya', 'sejarah', 'kuliner'],
                'description' => 'Kunjungi Candi Borobudur, Prambanan, dan wisata kuliner khas Jogja.',
            ],
            [
                'name' => 'Labuan Bajo Adventure 5D4N',
                'destination' => 'Labuan Bajo',
                'price' => 8500000,
                'duration_days' => 5,
                'rating' => 4.8,
                'tags' => ['petualangan', 'snorkeling', 'pulau'],
                'description' => 'Sailing Komodo, snorkeling, dan explore pulau eksotis.',
            ],
            [
                'name' => 'Bandung Family Trip 2D1N',
                'destination' => 'Bandung',
                'price' => 1500000,
                'duration_days' => 2,
                'rating' => 4.3,
                'tags' => ['keluarga', 'belanja', 'kuliner'],
                'description' => 'Wisata keluarga ke Lembang, Farm House, dan shopping di FO.',
            ],
        ];

        foreach ($data as $d) {
            Package::query()->updateOrCreate(
                ['name' => $d['name']],
                $d
            );
        }
    }
}

