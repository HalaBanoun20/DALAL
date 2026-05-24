<?php
namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Chanel',
                'description' => 'The epitome of French elegance and timeless luxury. Founded by Gabrielle Chanel, this iconic fashion house has been creating some of the most celebrated fragrances in history, including the legendary Chanel No. 5.',
                'is_active' => true,
            ],
            [
                'name' => 'Dior',
                'description' => 'Christian Dior revolutionized fashion and fragrance with his visionary creations. Each Dior perfume embodies sophistication, innovation, and the art of French luxury perfumery.',
                'is_active' => true,
            ],
            [
                'name' => 'Tom Ford',
                'description' => 'Bold, provocative, and unapologetically luxurious. Tom Ford fragrances are crafted for those who demand the extraordinary, blending rare ingredients with striking modern compositions.',
                'is_active' => true,
            ],
            [
                'name' => 'Creed',
                'description' => 'A family-owned British fragrance house since 1760, Creed is renowned for its hand-crafted masterpieces using the finest natural ingredients. Each scent tells a story of heritage and aristocracy.',
                'is_active' => true,
            ],
            [
                'name' => 'Yves Saint Laurent',
                'description' => 'YSL embodies the spirit of rebellion and sophistication. From the iconic Opium to La Nuit de L\'Homme, Yves Saint Laurent fragrances are bold statements of style and sensuality.',
                'is_active' => true,
            ],
            [
                'name' => 'Jo Malone',
                'description' => 'Celebrated for its elegant simplicity and signature blends, Jo Malone London offers exquisite colognes that can be layered and personalized. Understated British luxury at its finest.',
                'is_active' => true,
            ],
            [
                'name' => 'Maison Francis Kurkdjian',
                'description' => 'Founded by renowned perfumer Francis Kurkdjian, this Parisian maison creates olfactory masterpieces that blend tradition with modernity. Every fragrance is a work of artistic expression.',
                'is_active' => true,
            ],
            [
                'name' => 'Byredo',
                'description' => 'A contemporary Stockholm-based house that merges modern minimalism with evocative storytelling. Byredo fragrances are known for their clean lines, unexpected notes, and artistic vision.',
                'is_active' => true,
            ],
            [
                'name' => 'Le Labo',
                'description' => 'Artisanal perfumery born in Grasse and raised in New York. Le Labo creates handcrafted, slow-perfumery fragrances that celebrate imperfection and raw sensory experiences.',
                'is_active' => true,
            ],
            [
                'name' => 'Diptyque',
                'description' => 'A Parisian maison famous for its poetic and narrative-driven fragrances. Diptyque captures memories, places, and emotions through exquisite olfactory compositions since 1961.',
                'is_active' => true,
            ],
            [
                'name' => 'Acqua di Parma',
                'description' => 'The essence of Italian elegance and dolce vita since 1916. Acqua di Parma creates timeless, sophisticated fragrances that capture the sun-drenched spirit of the Mediterranean.',
                'is_active' => true,
            ],
            [
                'name' => 'Kilian',
                'description' => 'Luxury perfumery in the French tradition, Kilian offers intoxicating fragrances that push boundaries. Each scent is a journey into the dark, sensuous world of olfactory indulgence.',
                'is_active' => true,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
