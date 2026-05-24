<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Men',
                'description' => 'Bold, sophisticated, and charismatic masculine fragrances. From fresh aquatic notes to deep woody undertones, explore our curated collection of men\'s perfumes designed for the modern gentleman.',
                'is_active' => true,
            ],
            [
                'name' => 'Women',
                'description' => 'Elegant, enchanting, and captivating feminine fragrances. Discover floral bouquets, oriental warmth, and fruity accords that celebrate the essence of womanhood in every drop.',
                'is_active' => true,
            ],
            [
                'name' => 'Unisex',
                'description' => 'Gender-neutral fragrances that transcend traditional boundaries. These versatile scents blend notes harmoniously to create unique olfactory experiences for anyone who appreciates fine perfumery.',
                'is_active' => true,
            ],
            [
                'name' => 'Arabic Perfumes',
                'description' => 'Exotic oriental and oud-based fragrances rooted in ancient Middle Eastern traditions. Rich, warm, and intensely luxurious, these perfumes feature rare ingredients like agarwood, amber, and musk.',
                'is_active' => true,
            ],
            [
                'name' => 'Luxury Collections',
                'description' => 'Premium exclusive fragrances from the world\'s most prestigious houses. These limited-edition masterpieces represent the pinnacle of perfumery artistry and command attention with their extraordinary compositions.',
                'is_active' => true,
            ],
            [
                'name' => 'Niche',
                'description' => 'Rare artisanal perfumes crafted by independent perfumers and niche houses. For the connoisseur seeking extraordinary, unconventional scents that stand apart from mainstream offerings.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
