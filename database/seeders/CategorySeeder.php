<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Main Categories
        $categories = [
            ['name' => 'Sanitary', 'slug' => 'sanitary', 'description' => 'Sanitary ware and bathroom products.', 'sort_order' => 1],
            ['name' => 'PVC Pipes', 'slug' => 'pvc-pipes', 'description' => 'PVC water and drainage pipes.', 'sort_order' => 2],
            ['name' => 'PVC Fittings', 'slug' => 'pvc-fittings', 'description' => 'PVC elbows, tees, sockets, and bends.', 'sort_order' => 3],
            ['name' => 'PPRC Pipes', 'slug' => 'pprc-pipes', 'description' => 'PPRC hot and cold water pressure pipes.', 'sort_order' => 4],
            ['name' => 'PPRC Fittings', 'slug' => 'pprc-fittings', 'description' => 'PPRC welding elbows, sockets, and valves.', 'sort_order' => 5],
            ['name' => 'Plumbing Fittings', 'slug' => 'plumbing-fittings', 'description' => 'General plumbing connectors, valves and accessories.', 'sort_order' => 6],
            ['name' => 'Water Tanks', 'slug' => 'water-tanks', 'description' => 'Overhead and underground water storage tanks and fittings.', 'sort_order' => 7],
            ['name' => 'Water Geyser', 'slug' => 'water-geyser', 'description' => 'Instant gas water heaters and electric storage geysers.', 'sort_order' => 8],
            ['name' => 'Electrical', 'slug' => 'electrical', 'description' => 'Electrical accessories, wiring and supplies.', 'sort_order' => 9],
            ['name' => 'Tools', 'slug' => 'tools', 'description' => 'Hand tools and related equipment.', 'sort_order' => 10],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                array_merge($category, [
                    'parent_id'  => null,
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
        // Set PVC Fittings as a child of PVC Pipes
        $pvcPipes = DB::table('categories')
            ->where('slug', 'pvc-pipes')
            ->first();

        if ($pvcPipes) {
            DB::table('categories')
                ->where('slug', 'pvc-fittings')
                ->update([
                    'parent_id' => $pvcPipes->id,
                    'updated_at' => now(),
                ]);
        }
        $sortOrderCounter = 11;

        // 2. Seed Sanitary Subcategories
        $sanitary = DB::table('categories')->where('slug', 'sanitary')->first();
        if ($sanitary) {
            $sanitarySubcategories = [
                'One Piece Basin',
                'Basin Pedestal',
                'One Piece Commode',
                'Wall Hang Range',
                'Vanity Platinum Range',
                'Orissa Range',
                'Shower Set',
                'Bathroom Accessories',
                'Bib Cock Range',
                'Vanity Mixer Range',
                'Sink Mixer Range',
                'Single Bowl Hand Made Kitchen Sink',
                'Double Bowl Hand Made Kitchen Sink',
                'Kitchen Accessories',
                'Kitchen Hood',
                'Kitchen Hob',
            ];

            foreach ($sanitarySubcategories as $subName) {
                $slug = Str::slug($subName);
                DB::table('categories')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'parent_id'   => $sanitary->id,
                        'name'        => $subName,
                        'slug'        => $slug,
                        'description' => $subName . ' range available at Rathore Hardware & Sanitary Store.',
                        'sort_order'  => $sortOrderCounter++,
                        'is_active'   => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        // 3. Seed Plumbing & Valves Subcategories
        $plumbing = DB::table('categories')->where('slug', 'plumbing-fittings')->first();
        if ($plumbing) {
            $plumbingSubcategories = [
                'Gate & Ball Valves',
                'GI & Brass Fittings',
                'Check & Foot Valves',
                'Tank Float Valves',
                'Flexible Connection Hoses',
                'Teflon Tape & Sealants',
            ];

            foreach ($plumbingSubcategories as $subName) {
                $slug = Str::slug($subName);
                DB::table('categories')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'parent_id'   => $plumbing->id,
                        'name'        => $subName,
                        'slug'        => $slug,
                        'description' => $subName . ' available at Rathore Hardware & Sanitary Store.',
                        'sort_order'  => $sortOrderCounter++,
                        'is_active'   => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        // 4. Seed Water Tanks Subcategories
        $waterTanks = DB::table('categories')->where('slug', 'water-tanks')->first();
        if ($waterTanks) {
            $tankSubcategories = [
                'Overhead Plastic Tanks',
                'Underground Water Tanks',
                'Fiberglass Tanks',
                'Tank Adapters Outlets',
                'Automatic Level Controllers',
            ];

            foreach ($tankSubcategories as $subName) {
                $slug = Str::slug($subName);
                DB::table('categories')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'parent_id'   => $waterTanks->id,
                        'name'        => $subName,
                        'slug'        => $slug,
                        'description' => $subName . ' available at Rathore Hardware & Sanitary Store.',
                        'sort_order'  => $sortOrderCounter++,
                        'is_active'   => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        // 5. Seed Water Geyser Subcategories
        $waterGeyser = DB::table('categories')->where('slug', 'water-geyser')->first();
        if ($waterGeyser) {
            $geyserSubcategories = [
                'Instant Gas Water Heater Geyser',
                'Electric Water Heater Geyser',
                'Gas Geyser',
                'Eco Power Watt Control & Solar Water Heaters',
            ];

            foreach ($geyserSubcategories as $subName) {
                $slug = Str::slug($subName);
                DB::table('categories')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'parent_id'   => $waterGeyser->id,
                        'name'        => $subName,
                        'slug'        => $slug,
                        'description' => $subName . ' available at Rathore Hardware & Sanitary Store.',
                        'sort_order'  => $sortOrderCounter++,
                        'is_active'   => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }
        }
    }
}
