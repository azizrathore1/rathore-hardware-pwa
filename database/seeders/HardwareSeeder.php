<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class HardwareSeeder extends Seeder
{
    public function run(): void
    {
        // Fetch category references
        $pvcPipesCat = Category::where('slug', 'pvc-pipes')->first();
        $pvcFittingsCat = Category::where('slug', 'pvc-fittings')->first();
        $pprcPipesCat = Category::where('slug', 'pprc-pipes')->first();
        $pprcFittingsCat = Category::where('slug', 'pprc-fittings')->first();

        // Seed realistic products with exact brands
        $sampleProducts = [
            // PVC Pipes (Brands: PLASCO, NAWAB, ACCUFIT, BURJ, JAMIL)
            [
                'name' => 'PLASCO PVC Pipe 4" (10ft)',
                'brand' => 'PLASCO',
                'category_id' => $pvcPipesCat?->id,
                'unit' => 'Piece',
                'price' => 1850.00,
                'description' => 'Heavy duty PVC drainage pipe for residential building.',
            ],
            [
                'name' => 'NAWAB PVC Pipe 3" Heavy',
                'brand' => 'NAWAB',
                'category_id' => $pvcPipesCat?->id,
                'unit' => 'Piece',
                'price' => 1400.00,
                'description' => 'High resistance PVC soil and waste pipe.',
            ],
            [
                'name' => 'JAMIL PVC Waste Pipe 2"',
                'brand' => 'JAMIL',
                'category_id' => $pvcPipesCat?->id,
                'unit' => 'Piece',
                'price' => 950.00,
                'description' => 'Standard PVC drain pipe.',
            ],

            // PVC Fittings (Brands: PLASCO, ACCUFIT, BURJ)
            [
                'name' => 'ACCUFIT PVC Elbow 4"',
                'brand' => 'ACCUFIT',
                'category_id' => $pvcFittingsCat?->id,
                'unit' => 'Piece',
                'price' => 160.00,
                'description' => 'Leak-proof PVC 90 degree elbow.',
            ],
            [
                'name' => 'BURJ PVC Tee 3"',
                'brand' => 'BURJ',
                'category_id' => $pvcFittingsCat?->id,
                'unit' => 'Piece',
                'price' => 140.00,
                'description' => 'Durable PVC equalizer tee fitting.',
            ],

            // PPRC Pipes (Brands: PLASCO, ACCUFIT, Master Rolex)
            [
                'name' => 'Master Rolex PPRC Pipe 25mm (3/4")',
                'brand' => 'Master Rolex',
                'category_id' => $pprcPipesCat?->id,
                'unit' => 'Length',
                'price' => 820.00,
                'description' => 'Green PPRC hot & cold water supply pipe.',
            ],

            // PPRC Fittings (Brands: PLASCO, ACCUFIT, Master Rolex)
            [
                'name' => 'PLASCO PPRC Socket 25mm',
                'brand' => 'PLASCO',
                'category_id' => $pprcFittingsCat?->id,
                'unit' => 'Piece',
                'price' => 45.00,
                'description' => 'Heat fusion welding PPRC coupler socket.',
            ],
        ];

        foreach ($sampleProducts as $prod) {
            Product::firstOrCreate(
                ['slug' => Str::slug($prod['name'])],
                array_merge($prod, [
                    'sku' => strtoupper(Str::random(6)),
                    'is_active' => true,
                    'is_featured' => true,
                ])
            );
        }
    }
}
