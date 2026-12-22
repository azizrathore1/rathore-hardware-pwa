<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesProducts = [

             'pvc-pipes' =>
             [
                // PLASCO PVC Pipes
                ['name' => 'PLASCO PVC Pipe 1/2 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 1/2 inch size.', 'image_path' => 'products/upvc-pipes.jpeg', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 3/4 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 3/4 inch size.', 'image_path' => 'products/pvc-pipe-34.webp', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 1 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 1 inch size.', 'image_path' => 'products/pvc-pipe-1.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 1-1/4 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 1-1/4 inch size.', 'image_path' => 'products/pvc-pipe-2.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 1-1/2 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 1-1/2 inch size.', 'image_path' => 'products/pvc-pipe-3.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 2 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 2 inch size.', 'image_path' => 'products/pvc-pipe-4.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 3 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 3 inch size.', 'image_path' => 'products/pvc-pipe-5.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 4 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 4 inch size.', 'image_path' => 'products/pvc-pipe-6.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 5 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 5 inch size.', 'image_path' => 'products/pvc-pipe-7.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 6 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 6 inch size.', 'image_path' => 'products/pvc-pipe-8.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 8 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 8 inch size.', 'image_path' => 'products/pvc-pipe-9.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 10 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 10 inch size.', 'image_path' => 'products/pvc-pipe-10.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 12 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 12 inch size.', 'image_path' => 'products/pvc-pipe-11.jfif', 'unit' => 'Piece'],
                ['name' => 'PLASCO PVC Pipe 14 Inch (13 Feet)', 'brand' => 'PLASCO', 'description' => '13 feet long PVC pipe, 14 inch size.', 'image_path' => 'products/pvc-pipe-12.jfif', 'unit' => 'Piece'],
            ],

            'pvc-fittings' => array_map(
                static function (string $name): array {
                    return [
                        'name' => 'PLASCO ' . $name,
                        'brand' => 'PLASCO',
                        'description' => 'PLASCO PVC fitting: ' . $name . '.',
                        'image_path' => 'products/' . Str::slug($name),
                        'unit' => 'Piece',
                    ];
                },
                [
                    'Elbow 90° Female 2 Inch',
                    'Elbow 90° Female 3 Inch',
                    'Elbow 90° Female 4 Inch',
                    'Elbow 90° Female 5 Inch',
                    'Elbow 90° Female 6 Inch',
                    'Elbow 45° Female 2 Inch',
                    'Elbow 45° Female 3 Inch',
                    'Elbow 45° Female 4 Inch',
                    'Elbow 45° Female 5 Inch',
                    'Elbow 45° Female 6 Inch',
                    'Elbow 90° Male 3 Inch',
                    'Elbow 90° Male 4 Inch',
                    'Plug Elbow 90° 3 Inch',
                    'Plug Elbow 90° 4 Inch',
                    'Plug Elbow 90° 5 Inch',
                    'Plug Elbow 90° 6 Inch',
                    'Tee Female 2 Inch',
                    'Tee Female 3 Inch',
                    'Tee Female 4 Inch',
                    'Tee Female 5 Inch',
                    'Tee Female 6 Inch',
                    'Tee Male 3 Inch',
                    'Tee Male 4 Inch',
                    'Plug Tee 3 Inch',
                    'Plug Tee 4 Inch',
                    'Plug Tee 5 Inch',
                    'Plug Tee 6 Inch',
                    'Socket 2 Inch',
                    'Socket 3 Inch',
                    'Socket 4 Inch',
                    'Socket 5 Inch',
                    'Socket 6 Inch',
                    'Yee 2 Inch',
                    'Yee 3 Inch',
                    'Yee 4 Inch',
                    'Yee 5 Inch',
                    'Yee 6 Inch',
                    'Yee Male 3 Inch',
                    'Yee Male 4 Inch',
                    'Cowel 2 Inch',
                    'Cowel 3 Inch',
                    'Cowel 4 Inch',
                    'P-Trap 2 Inch',
                    'P-Trap 3 Inch',
                    'P-Trap 4 Inch',
                    'Clean Out 2 Inch',
                    'Clean Out 3 Inch',
                    'Clean Out 4 Inch',
                    'Clean Out 5 Inch',
                    'Clean Out 6 Inch',
                    'End Cap 2 Inch',
                    'End Cap 3 Inch',
                    'End Cap 4 Inch',
                    'End Cap 5 Inch',
                    'End Cap 6 Inch',
                    'Multi Floor Trap',
                    'Floor Jali + Tile',
                    'Reducer Elbow 3x2 Inch',
                    'Reducer Elbow 4x3 Inch',
                    'Reducer Tee 3x2 Inch',
                    'Reducer Tee 4x3 Inch',
                    'Reducer Tee 4x2 Inch',
                    'Reducer Tee 6x4 Inch',
                    'Red Plug Tee 6x4 Inch',
                    'Reducer Yee 4x3 Inch',
                    'Reducer Yee 6x4 Inch',
                    'Reducer Bush 3x2 Inch',
                    'Reducer Bush 4x3 Inch',
                    'Reducer Bush 4x2 Inch',
                    'Reducer Bush 5x4 Inch',
                    'Reducer Bush 6x4 Inch',
                    'Main Hole Cover 12 Inch',
                    'Bend 90° 3 Inch',
                    'Bend 90° 4 Inch',
                ]
            ),
            'pprc-pipes' => [
                // PLASCO PPRC Pipes — PN-16
                ['name' => 'PLASCO PPRC Pipe PN-16 20mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 20mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 20mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 25mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 25mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 25mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 32mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 32mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 32mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 40mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 40mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 40mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 50mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 50mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 50mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 63mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 63mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 63mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 75mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 75mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 75mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 90mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 90mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 90mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-16 110mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-16, 110mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-16 110mm'), 'unit' => 'Piece'],

                // PLASCO PPRC Pipes — PN-20
                ['name' => 'PLASCO PPRC Pipe PN-20 20mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 20mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 20mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 25mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 25mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 25mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 32mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 32mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 32mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 40mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 40mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 40mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 50mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 50mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 50mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 63mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 63mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 63mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 75mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 75mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 75mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 90mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 90mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 90mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-20 110mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-20, 110mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-20 110mm'), 'unit' => 'Piece'],

                // PLASCO PPRC Pipes — PN-25
                ['name' => 'PLASCO PPRC Pipe PN-25 20mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 20mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 20mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 25mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 25mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 25mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 32mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 32mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 32mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 40mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 40mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 40mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 50mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 50mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 50mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 63mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 63mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 63mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 75mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 75mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 75mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 90mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 90mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 90mm'), 'unit' => 'Piece'],
                ['name' => 'PLASCO PPRC Pipe PN-25 110mm', 'brand' => 'PLASCO', 'description' => 'PLASCO PPRC Pipe PN-25, 110mm.', 'image_path' => 'products/' . Str::slug('PLASCO PPRC Pipe PN-25 110mm'), 'unit' => 'Piece'],
            ],

            'pprc-fittings' => array_map(static function (string $name): array {
                return [
                    'name' => 'PLASCO ' . $name,
                    'brand' => 'PLASCO',
                    'description' => 'PLASCO PPRC fitting: ' . $name . '.',
                    'image_path' => 'products/' . Str::slug('PLASCO ' . $name),
                    'unit' => 'Piece',
                ];
            }, [
                // Standard PPRC Fittings
                'Elbow 90 20mm',
                'Elbow 90 25mm',
                'Elbow 90 32mm',
                'Elbow 90 40mm',
                'Elbow 90 50mm',
                'Elbow 90 63mm',
                'Elbow 90 75mm',
                'Elbow 90 90mm',
                'Elbow 90 110mm',

                'Elbow 45 25mm',
                'Elbow 45 32mm',
                'Elbow 45 40mm',
                'Elbow 45 50mm',
                'Elbow 45 63mm',
                'Elbow 45 75mm',
                'Elbow 45 90mm',
                'Elbow 45 110mm',

                'Tee 20mm',
                'Tee 25mm',
                'Tee 32mm',
                'Tee 40mm',
                'Tee 50mm',
                'Tee 63mm',
                'Tee 75mm',
                'Tee 90mm',
                'Tee 110mm',

                'Socket 20mm',
                'Socket 25mm',
                'Socket 32mm',
                'Socket 40mm',
                'Socket 50mm',
                'Socket 63mm',
                'Socket 75mm',
                'Socket 90mm',
                'Socket 110mm',

                'End Cap 20mm',
                'End Cap 25mm',
                'End Cap 32mm',
                'End Cap 40mm',
                'End Cap 50mm',
                'End Cap 63mm',
                'End Cap 75mm',
                'End Cap 110mm',

                // Reducers
                'Tee Reducer 25x20mm',
                'Tee Reducer 32x20mm',
                'Tee Reducer 32x25mm',
                'Tee Reducer 40x25mm',
                'Tee Reducer 40x32mm',

                'Socket Reducer 25x20mm',
                'Socket Reducer 32x20mm',
                'Socket Reducer 32x25mm',
                'Socket Reducer 40x25mm',

                'Reducer Elbow 25x20mm',
                'Reducer Elbow 32x20mm',
                'Reducer Elbow 32x25mm',

                // Threaded / Brass Fittings
                'Female Elbow 20x1/2',
                'Female Elbow 25x1/2',
                'Female Elbow 25x3/4',
                'Female Elbow 32x1/2',
                'Female Elbow 32x3/4',
                'Female Elbow 32x1',

                'Female Tee 20x1/2',
                'Female Tee 25x1/2',
                'Female Tee 25x3/4',
                'Female Tee 32x1/2',

                'Female Socket 20x1/2',
                'Female Socket 25x1/2',
                'Female Socket 25x3/4',
                'Female Socket 32x1/2',

                'Male Socket 20x1/2',
                'Male Socket 25x1/2',
                'Male Socket 25x3/4',

                'Union 25mm',
                'Union 32mm',
                'Female Union 25x3/4',

                // Valves and Accessories
                'Victorian Gate Valve 25mm',
                'Victorian Gate Valve 32mm',
                'Gate Valve 25mm',
                'Gate Valve 32mm',
                'Ball Valve 25mm',
                'Ball Valve 32mm',
                'Non Return Valve 25mm',
                'Non Return Valve 32mm',
                'Under Ground Gate Valve Plastic 25mm',
                'Pipe Clip 25mm',
                'Pipe Clip 32mm',
                'Pipe Bend 25mm',
                'Bridge Bend 25mm',
                'Over Cross 25mm',
                'End Plug 1/2',
                'End Plug 3/4',
                'End Plug 1',
            ]),

            'gate-ball-valves' => [
                // PLASCO Gate & Ball Valves
                [
                    'name' => 'PLASCO PPRC Ball Valve',
                    'brand' => 'PLASCO',
                    'description' => 'PLASCO PPRC ball valve for plumbing water connections.',
                    'image_path' => 'products/plasco-pprc-ball-valve',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'PLASCO PPRC Gate Valve',
                    'brand' => 'PLASCO',
                    'description' => 'PLASCO PPRC gate valve for plumbing water connections.',
                    'image_path' => 'products/plasco-pprc-gate-valve',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'PLASCO Plastic Ball Valve',
                    'brand' => 'PLASCO',
                    'description' => 'PLASCO plastic ball valve for plumbing water connections.',
                    'image_path' => 'products/plasco-plastic-ball-valve',
                    'unit' => 'Piece',
                ],
            ],
            'check-foot-valves' => [
            // PLASCO Brass Check Valves
            ['name' => 'PLASCO Brass Check Valve 1/2 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO Brass Check Valve 3/4 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO Brass Check Valve 1 Inch', 'brand' => 'PLASCO'],

            // PLASCO Brass Foot Valves
            ['name' => 'PLASCO Brass Foot Valve 1 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO Brass Foot Valve 1-1/4 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO Brass Foot Valve 1-1/2 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO Brass Foot Valve 2 Inch', 'brand' => 'PLASCO'],

            // PLASCO PVC Foot Valves
            ['name' => 'PLASCO PVC Foot Valve 1 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO PVC Foot Valve 1-1/4 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO PVC Foot Valve 1-1/2 Inch', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO PVC Foot Valve 2 Inch', 'brand' => 'PLASCO'],

            // PLASCO Non-Return Valves
            ['name' => 'PLASCO NRV (Non-Return Valve) 25mm', 'brand' => 'PLASCO'],
            ['name' => 'PLASCO NRV (Non-Return Valve) 32mm', 'brand' => 'PLASCO'],
        ],
                'tank-float-valves' => [

            // Plastic Float Ball Valves
            ['name' => 'Plastic Float Ball Valve 1/2 Inch', 'brand' => 'Other Local'],
            ['name' => 'Plastic Float Ball Valve 3/4 Inch', 'brand' => 'Other Local'],
            ['name' => 'Plastic Float Ball Valve 1 Inch', 'brand' => 'Other Local'],

            // Stainless Steel Float Ball Valves
            ['name' => 'Stainless Steel Float Ball Valve 1/2 Inch', 'brand' => 'Other Local'],
            ['name' => 'Stainless Steel Float Ball Valve 3/4 Inch', 'brand' => 'Other Local'],

            // Brass Float Valve
            ['name' => 'Brass Float Valve', 'brand' => 'Other Local'],

            // PVC Float Valve
            ['name' => 'PVC Float Valve', 'brand' => 'Other Local'],

            // LD Float Valve
            ['name' => 'LD Float Valve 3/4 Inch', 'brand' => 'LD'],
            ],

            'flexible-connection-hoses' => [

                // Stainless Steel Flexible Connection Pipes
                ['name' => 'Stainless Steel Flexible Connection Pipe 15cm', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Connection Pipe 20cm', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Connection Pipe 60cm', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Connection Pipe 90cm', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Connection Pipe 18 Inch', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Connection Pipe 24 Inch', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Connection Pipe 36 Inch', 'brand' => 'Other Local'],

                // Stainless Steel Flexible Geyser Pipes
                ['name' => 'Stainless Steel Flexible Geyser Pipe 1 Foot', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Geyser Pipe 2 Foot', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Geyser Pipe 3 Foot', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Geyser Pipe 4 Foot', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Geyser Pipe 5 Foot', 'brand' => 'Other Local'],
                ['name' => 'Stainless Steel Flexible Geyser Pipe 6 Foot', 'brand' => 'Other Local'],

                // Braided Flexible Water Connection Pipes
                ['name' => 'Braided Flexible Water Connection Pipe 18 Inch', 'brand' => 'Other Local'],
                ['name' => 'Braided Flexible Water Connection Pipe 24 Inch', 'brand' => 'Other Local'],
                ['name' => 'Braided Flexible Water Connection Pipe 36 Inch', 'brand' => 'Other Local'],

                // Flexible Mixer Connection Pipe
                ['name' => 'Flexible Mixer Connection Pipe 2 Foot', 'brand' => 'Other Local'],

                // Flexible Water Supply Hoses
                ['name' => 'Flexible Water Supply Hose 2 Foot', 'brand' => 'Other Local'],
                ['name' => 'Flexible Water Supply Hose 3 Foot', 'brand' => 'Other Local'],

                // Flexible Shower Connection Hoses
                ['name' => 'Flexible Shower Connection Hose 1 Meter', 'brand' => 'Other Local'],
                ['name' => 'Flexible Shower Connection Hose 1.5 Meter', 'brand' => 'Other Local'],
            ],
            'teflon-tape-sealants' => [

                // PTFE Teflon Thread Seal Tape
                ['name' => 'PTFE Teflon Thread Seal Tape 12mm x 6m', 'brand' => 'Other Local'],
                ['name' => 'PTFE Teflon Thread Seal Tape 12mm x 10m', 'brand' => 'Other Local'],
                ['name' => 'PTFE Teflon Thread Seal Tape 12mm x 15m', 'brand' => 'Other Local'],
                ['name' => 'PTFE Teflon Thread Seal Tape 19mm x 10m', 'brand' => 'Other Local'],
                ['name' => 'PTFE Teflon Thread Seal Tape 19mm x 15m', 'brand' => 'Other Local'],
                ['name' => 'PTFE Teflon Thread Seal Tape 25mm x 10m', 'brand' => 'Other Local'],

                // Teflon Tape Packs
                ['name' => 'Teflon Tape Pack of 5', 'brand' => 'Other Local'],
                ['name' => 'Teflon Tape Pack of 10', 'brand' => 'Other Local'],
                ['name' => 'Teflon Tape Pack of 20', 'brand' => 'Other Local'],
                ['name' => 'Teflon Tape Pack of 50', 'brand' => 'Other Local'],

                // Other Plumbing Sealants
                ['name' => 'White PTFE Thread Seal Tape', 'brand' => 'Other Local'],
                ['name' => 'High-Density PTFE Thread Seal Tape', 'brand' => 'Other Local'],
                ['name' => 'Gas Thread Seal Tape', 'brand' => 'Other Local'],
            ],
            // 1. One Piece Basin
            'one-piece-basin' => [
                [
                    'name'        => 'Master Designer One Piece Basin - White',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Premium ceramic one-piece vanity basin with pedestal support and chrome waste popup.',
                    'image_path'  => 'products/one-piece-basin1.webp',
                ],
                [
                    'name'        => 'Royal Luxury One Piece Counter Top Basin',
                    'brand'       => 'Royal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'High-gloss glazed ceramic one-piece basin with overflow hole and tap mounting.',
                    'image_path'  => 'products/one-piece-basin2.webp',
                ],
                [
                    'name'        => 'Asian Elite Modern Basin with Cabinet',
                    'brand'       => 'Asian',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Modern architectural design basin featuring deep bowl and scratch-resistant glaze.',
                    'image_path'  => 'products/one-piece-basin3.webp',
                ],
                [
                    'name'        => 'Sonex Executive Basin - Ivory',
                    'brand'       => 'Sonex',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Classic ivory finish one-piece basin engineered for high-durability and easy cleaning.',
                    'image_path'  => 'products/one-piece-basin4.webp',
                ],
                [
                    'name'        => 'Imported Slim Edge Basin - Glossy Black',
                    'brand'       => 'Imported',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Contemporary ultra-slim edge aesthetic in striking glossy black finish.',
                    'image_path'  => 'products/one-piece-basin5.webp',
                ],
                [
                    'name'        => 'Master Square Counter Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Geometric square-profile counter top basin designed for luxury bathrooms.',
                    'image_path'  => 'products/one-piece-basin6.webp',
                ],
            ],

            // 2. Basin Pedestal
            'basin-pedestal' => [
                [
                    'name'        => 'Alpha Royal Wash Basin with Full Pedestal',
                    'brand'       => 'Alpha',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Minimalist design combined with premium ceramic strength for modern interiors.',
                    'image_path'  => 'products/basin-pedestal.webp',
                ],
                [
                    'name'        => 'Glory Elegance Half Pedestal Basin',
                    'brand'       => 'Glory',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'A strong and elegant pedestal basin suitable for residential and commercial installations.',
                    'image_path'  => 'products/basin-pedestal-half.webp',
                ],
                [
                    'name'        => 'Eye Elegance Half Pedestal Basin',
                    'brand'       => 'Eye',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Premium ceramic pedestal basin designed for visual appeal, hygiene, and durability.',
                    'image_path'  => 'products/basin-pedestal-eye.webp',
                ],
                [
                    'name'        => 'Dove Royal Wash Basin with Full Pedestal',
                    'brand'       => 'Dove',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Designed with smooth curves and durable ceramic construction, ideal for contemporary bathrooms.',
                    'image_path'  => 'products/basin-pedestal-dove.webp',
                ],
                [
                    'name'        => 'Fine Elegance Half Pedestal Basin',
                    'brand'       => 'Fine',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'A refined pedestal basin offering modern proportions, premium ceramic quality, and long-lasting performance.',
                    'image_path'  => 'products/basin-pedestal-fine.webp',
                ],
                [
                    'name'        => 'King Elegance Half Pedestal Basin',
                    'brand'       => 'King',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Delivers classic elegance with high-durability vitreous china construction for daily use.',
                    'image_path'  => 'products/basin-pedestal-king.webp',
                ],
                [
                    'name'        => 'Delta Royal Wash Basin with Full Pedestal',
                    'brand'       => 'Delta',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Offers reliable ceramic construction, elegant design, and long-term durability for modern washrooms.',
                    'image_path'  => 'products/basin-pedestal-delta.webp',
                ],
                [
                    'name'        => 'Trend Elegance Half Pedestal Basin',
                    'brand'       => 'Trend',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Sleek semi-pedestal design combining contemporary aesthetic appeal with high-strength ceramic build.',
                    'image_path'  => 'products/basin-pedestal-trend.webp',
                ],
                [
                    'name'        => 'Beauty Royal Wash Basin with Full Pedestal',
                    'brand'       => 'Beauty',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Classic full pedestal basin featuring high-gloss stain-resistant glaze and robust floor support.',
                    'image_path'  => 'products/basin-pedestal-beauty.webp',
                ],
                [
                    'name'        => 'Candy Elegance Half Pedestal Basin',
                    'brand'       => 'Candy',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Compact and stylish half pedestal wash basin engineered for space-saving bathroom layouts.',
                    'image_path'  => 'products/basin-pedestal-candy.webp',
                ],
                [
                    'name'        => 'Diamond Elegance Half Pedestal Basin',
                    'brand'       => 'Diamond',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Premium architectural basin designed for high-end residential and commercial sanitary installations.',
                    'image_path'  => 'products/basin-pedestal-diamond.webp',
                ],
                [
                    'name'        => 'Puma Elegance Half Pedestal Basin',
                    'brand'       => 'Puma',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Features clean lines and robust ceramic construction, offering reliable long-term performance.',
                    'image_path'  => 'products/basin-pedestal-puma.webp',
                ],
                [
                    'name'        => 'Laser Royal Wash Basin with Full Pedestal',
                    'brand'       => 'Laser',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Robust full pedestal wash basin engineered for heavy-duty commercial and home use.',
                    'image_path'  => 'products/basin-pedestal-laser.webp',
                ],
                [
                    'name'        => 'Lady Corner Elegance Half Pedestal Basin',
                    'brand'       => 'Lady Corner',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Specialized corner-fit semi-pedestal basin designed to maximize space in compact washrooms.',
                    'image_path'  => 'products/basin-pedestal-ladycorner.webp',
                ],
                [
                    'name'        => 'Kivi Royal Wash Basin with Full Pedestal',
                    'brand'       => 'Kivi',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Classic aesthetic paired with sturdy floor support and scratch-resistant glossy finish.',
                    'image_path'  => 'products/basin-pedestal-kivi.webp',
                ],
                [
                    'name'        => 'New Super Elegance Half Pedestal Basin',
                    'brand'       => 'New Super',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Affordable pedestal basin solutions offering dependable quality and easy maintenance for daily use.',
                    'image_path'  => 'products/basin-pedestal-newsuper.webp',
                ],
                [
                    'name'        => 'Porta Elegance Half Pedestal Basin',
                    'brand'       => 'Porta',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Trusted Porta craftsmanship delivering sleek proportions and enduring bathroom reliability.',
                    'image_path'  => 'products/basin-pedestal-porta.webp',
                ],
            ],

           // 3. One Piece Commode
            'one-piece-commode' => [
                [
                    'name'        => 'Max Super Flush One Piece Commode',
                    'brand'       => 'Max',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Engineered with premium vitreous china for long-lasting performance and easy maintenance.',
                    'image_path'  => 'products/one-piece-commode-max.webp',
                ],
                [
                    'name'        => 'Candle Super Flush One Piece Commode',
                    'brand'       => 'Candle',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Combines classic design with high-gloss ceramic quality and a double hydraulic soft-closing seat cover.',
                    'image_path'  => 'products/one-piece-commode-candle.webp',
                ],
                [
                    'name'        => 'Wave Super Flush One Piece Commode',
                    'brand'       => 'Wave',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Features rimless design technology for superior hygiene, efficient flushing, and effortless cleaning.',
                    'image_path'  => 'products/one-piece-commode-wave.webp',
                ],
                [
                    'name'        => 'Flat Super Flush One Piece Commode',
                    'brand'       => 'Flat',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Features a sleek, contemporary profile with a smooth stain-resistant glazed surface.',
                    'image_path'  => 'products/one-piece-commode-flat.webp',
                ],
                [
                    'name'        => 'Glow Super Flush One Piece Commode',
                    'brand'       => 'Glow',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Delivers high-efficiency siphonic flushing performance crafted with high-density ceramic.',
                    'image_path'  => 'products/one-piece-commode-glow.webp',
                ],
                [
                    'name'        => 'Rio Super Flush One Piece Commode',
                    'brand'       => 'Rio',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Modern architectural toilet design offering powerful dual-flush capabilities and soft-close seat.',
                    'image_path'  => 'products/one-piece-commode-rio.webp',
                ],
                [
                    'name'        => 'Beauty Super Flush One Piece Commode',
                    'brand'       => 'Beauty',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Offers elegant styling and a double hydraulic seat cover to ensure hygiene, silence, and durability.',
                    'image_path'  => 'products/one-piece-commode-beauty.webp',
                ],
                [
                    'name'        => 'Dolphin Super Flush One Piece Commode',
                    'brand'       => 'Dolphin',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Designed with smooth organic curves and hydraulic soft-close seat cover for water-efficient flushing.',
                    'image_path'  => 'products/one-piece-commode-dolphin.webp',
                ],
                [
                    'name'        => 'Candy Super Flush One Piece Commode',
                    'brand'       => 'Candy',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Crafted from high-grade glazed ceramic featuring double hydraulic seat cover mechanics.',
                    'image_path'  => 'products/one-piece-commode-candy.webp',
                ],
                [
                    'name'        => 'Fine Super Flush One Piece Commode',
                    'brand'       => 'Fine',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Engineered for consistent flush strength and daily reliability with a quiet soft-closing lid.',
                    'image_path'  => 'products/one-piece-commode-fine.webp',
                ],
                [
                    'name'        => 'Stone Super Flush One Piece Commode',
                    'brand'       => 'Stone',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Heavy-duty ceramic construction with scratch-resistant glaze and ergonomic seat layout.',
                    'image_path'  => 'products/one-piece-commode-stone.webp',
                ],
                [
                    'name'        => 'Trend Super Flush One Piece Commode',
                    'brand'       => 'Trend',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Sleek modern bowl architecture equipped with water-saving dual flush mechanism.',
                    'image_path'  => 'products/one-piece-commode-trend.webp',
                ],
                [
                    'name'        => 'Delta Super Flush One Piece Commode',
                    'brand'       => 'Delta',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Delivers premium aesthetic design, anti-bacterial glaze coating, and dependable hydraulic seat cover.',
                    'image_path'  => 'products/one-piece-commode-delta.webp',
                ],
                [
                    'name'        => 'King Super Flush One Piece Commode',
                    'brand'       => 'King',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Executive design toilet featuring extra-large trapway for powerful anti-clog flushing.',
                    'image_path'  => 'products/one-piece-commode-king.webp',
                ],
                [
                    'name'        => 'Porta Super Flush One Piece Commode',
                    'brand'       => 'Porta',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Trusted Porta vitreous china construction providing long-term durability and silent flush.',
                    'image_path'  => 'products/one-piece-commode-porta.webp',
                ],
                [
                    'name'        => 'Glory Super Flush One Piece Commode',
                    'brand'       => 'Glory',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Compact single-piece commode designed for modern master and guest bathroom installations.',
                    'image_path'  => 'products/one-piece-commode-glory.webp',
                ],
                [
                    'name'        => 'Sigma Super Flush One Piece Commode',
                    'brand'       => 'Sigma',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'High-performance siphonic action flush toilet with anti-stain ceramic bowl glazing.',
                    'image_path'  => 'products/one-piece-commode-sigma.webp',
                ],
            ],

            // 4. Wall Hang Range
            'wall-hang-range' => [
                [
                    'name'        => 'Faisal Wall Hung Ceramic Basin',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Designed for compact spaces, offering durability, easy cleaning, and a premium appearance.',
                    'image_path'  => 'products/wall-hang-range.webp',
                ],
                [
                    'name'        => 'Faisal Concealed Flush Tank with Push Button',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'In-wall hidden flushing system featuring a sleek dual-flush actuator plate for minimalist bathroom design.',
                    'image_path'  => 'products/wall-hang-range1.webp',
                ],
                [
                    'name'        => 'Faisal Wall Hang Commode Round',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Elegant round floating toilet bowl with premium glazed ceramic finish and powerful rimless flush.',
                    'image_path'  => 'products/wall-hang-range2.webp',
                ],
                [
                    'name'        => 'Faisal Compact Wall Hung Basin #002',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Modern architectural wall-mounted wash basin engineered for tight spaces and easy maintenance.',
                    'image_path'  => 'products/wall-hang-range3.webp',
                ],
                [
                    'name'        => 'Faisal Compact Wall Hung Basin #001',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Designed for compact spaces, offering durability, easy cleaning, and premium appearance.',
                    'image_path'  => 'products/wall-hang-range4.webp',
                ],
            ],

            // 5. Vanity Platinum Range
            'vanity-platinum-range' => [
                [
                    'name'        => 'Master Lab Sink Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Heavy-duty ceramic basin engineered for laboratories, commercial utility spaces, and high-use counters.',
                    'image_path'  => 'products/vanity-platinum-range.webp',
                ],
                [
                    'name'        => 'Master Triangle Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Architectural corner-fit triangular countertop basin offering modern space efficiency and sleek curves.',
                    'image_path'  => 'products/vanity-platinum-range-1.webp',
                ],
                [
                    'name'        => 'Master Long Square Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Extended rectangular vessel basin designed for spacious double or luxury single vanity counters.',
                    'image_path'  => 'products/vanity-platinum-range-2.webp',
                ],
                [
                    'name'        => 'Master Oval Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Premium smooth oval vessel basin crafted from high-gloss vitreous china for contemporary master suites.',
                    'image_path'  => 'products/vanity-platinum-range-3.webp',
                ],
                [
                    'name'        => 'Master Under Vanity Square Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Seamless undermount square wash basin featuring a smooth rim transition for easy countertop wiping.',
                    'image_path'  => 'products/vanity-platinum-range-4.webp',
                ],
                [
                    'name'        => 'Master Round Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Classic circular countertop bowl basin with high-luster scratch-resistant ceramic glaze.',
                    'image_path'  => 'products/vanity-platinum-range-5.webp',
                ],
                [
                    'name'        => 'Master Square Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Crisp geometric square vessel basin tailored for modern minimalist bathroom vanities.',
                    'image_path'  => 'products/vanity-platinum-range-6.webp',
                ],
                [
                    'name'        => 'Master Stone Top Vanity Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Textured matte stone-finish countertop basin designed for luxury architectural interiors.',
                    'image_path'  => 'products/vanity-platinum-range-7.webp',
                ],
                [
                    'name'        => 'Master Upper Vanity Counter Round Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Semi-recessed circular vanity basin providing a balanced rim height above counter level.',
                    'image_path'  => 'products/vanity-platinum-range-8.webp',
                ],
                [
                    'name'        => 'Master Under Vanity Round Basin',
                    'brand'       => 'Master',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Concealed undermount round ceramic sink designed for flush installation below marble or granite tops.',
                    'image_path'  => 'products/vanity-platinum-range-9.webp',
                ],
            ],

            // 6. Orissa Range
            'orissa-range' => [
                [
                    'name'        => 'Porta Asian Squatting Pan (Orissa Pan)',
                    'brand'       => 'Porta',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Durable vitreous china squatting WC pan with integrated anti-slip footrests and high gloss finish.',
                    'image_path'  => 'products/orissa-range.webp',
                ],
                [
                    'name'        => 'Versace Premium Squat Pan (Orissa Pan)',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'A luxury-designed Orissa pan offering exceptional durability, stain resistance, and a smooth ceramic finish.',
                    'image_path'  => 'products/orissa-range-1.webp',
                ],
                [
                    'name'        => 'HD50 Squatting Pan (Orissa WC)',
                    'brand'       => 'Porta',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Heavy-duty commercial grade squat pan engineered for high-traffic public and residential washrooms.',
                    'image_path'  => 'products/orissa-range-2.webp',
                ],
                [
                    'name'        => 'Asian Orissa Full Size WC-07',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Full-size architectural Orissa squatting pan featuring an optimized trapway and comfortable foot treads.',
                    'image_path'  => 'products/orissa-range-3.webp',
                ],
                [
                    'name'        => 'Asian Orissa Full Size WC-07',
                    'brand'       => 'Asian',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Affordable Orissa pan model offering strong ceramic build and long-term daily reliability.',
                    'image_path'  => 'products/orissa-range-4.webp',
                ],
                [
                    'name'        => 'Dell New Small Ceramics Orissa Pan',
                    'brand'       => 'Dell',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Compact ceramic squat pan. Dimensions: 510x400 mm. Designed for tight washroom spaces with high durability.',
                    'image_path'  => 'products/orissa-range-5.webp',
                ],
                [
                    'name'        => 'Dell Medium Ceramics Orissa Pan (590x495 mm)',
                    'brand'       => 'Dell',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Medium-size vitreous china Orissa pan. Dimensions: 590x495 mm. Features ergonomic anti-slip foot grips.',
                    'image_path'  => 'products/orissa-range-6.webp',
                ],
                [
                    'name'        => 'Dell Medium Model #1003 Ceramics Orissa Pan',
                    'brand'       => 'Dell',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Standard residential squatting pan. Dimensions: 560x470 mm. Engineered with smooth glaze for effortless flushing.',
                    'image_path'  => 'products/orissa-range-7.webp',
                ],
                [
                    'name'        => 'Beauty Orissa Pan',
                    'brand'       => 'Beauty',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Classic aesthetic squatting pan featuring robust floor anchoring support and high-gloss white finish.',
                    'image_path'  => 'products/orissa-range-8.webp',
                ],
                [
                    'name'        => 'Wifi Orissa Pan',
                    'brand'       => 'Wifi',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Modern contour squatting pan built with high-density ceramic to ensure long-term structural integrity.',
                    'image_path'  => 'products/orissa-range-9.webp',
                ],
            ],

            // 7. Shower Set
            'shower-set' => [
                [
                    'name'        => 'King Chrome Rain Shower Set with Handheld Spray',
                    'brand'       => 'King',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The King Bath Set adds a royal touch to your modern bath. This complete and elegant set features a premium wall shower with overhead rain shower and a sleek basin mixer, along with essential accessories including double bib cock, T cock, Muslim shower, and basin waste. Crafted with high-quality materials and finished in luxurious chrome.',
                    'image_path'  => 'products/shower-set.webp',
                ],
                [
                    'name'        => 'Fountain Bath Set',
                    'brand'       => 'Fountain',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Fountain Bath Set is inspired by the beauty of flowing water, bringing graceful elegance and modern functionality to your bathroom. Features a stylish wall shower, basin mixer, basin waste, Muslim shower, T cock, and double bib cock in a brilliant chrome finish.',
                    'image_path'  => 'products/shower-set-1.webp',
                ],
                [
                    'name'        => 'Glory Bath Set',
                    'brand'       => 'Glory',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Glory Bath Set offers a glorious blend of style and strength. Features a sleek wall shower with overhead rain shower and a stylish basin mixer, complemented by essential matching hardware accessories.',
                    'image_path'  => 'products/shower-set-2.webp',
                ],
                [
                    'name'        => 'Stone Bath Set',
                    'brand'       => 'Stone',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Stone Bath Set combines rugged durability with modern aesthetics. Features a high-volume overhead rain shower column, sleek basin mixer, Muslim shower, T cock, double bib cock, and matching waste trap.',
                    'image_path'  => 'products/shower-set-3.webp',
                ],
                [
                    'name'        => 'Puma Bath Set',
                    'brand'       => 'Puma',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Puma Bath Set features a powerful wall shower with overhead rain shower and a striking basin mixer with bold spherical handles, complemented by essential accessories including a 3-piece T cock set.',
                    'image_path'  => 'products/shower-set-4.webp',
                ],
                [
                    'name'        => 'Classic Bath Set',
                    'brand'       => 'Classic',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Classic Bath Set presents a timeless heritage design. Features a traditional wall shower with overhead rain shower and a classic basin mixer with cross handles, along with a full accessory set.',
                    'image_path'  => 'products/shower-set-5.webp',
                ],
                [
                    'name'        => 'Alfa Bath Set',
                    'brand'       => 'Alfa',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Alfa Bath Set combines aerodynamic handle designs with smooth ceramic cartridge operation. Includes overhead shower arm, basin mixer tap, Muslim bidet spray, and full plumbing trim kit.',
                    'image_path'  => 'products/shower-set-6.webp',
                ],
                [
                    'name'        => 'Sigma Bath Set',
                    'brand'       => 'Sigma',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Sigma Bath Set offers sleek architectural lines engineered with solid brass internal valves and ultra-luster chrome plating for high-use commercial and luxury master baths.',
                    'image_path'  => 'products/shower-set-7.webp',
                ],
                [
                    'name'        => 'Lady Bath Set',
                    'brand'       => 'Lady',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Lady Bath Set features smooth contours and ergonomic handle controls designed for residential bathrooms seeking soft modern aesthetic styling and effortless water volume regulation.',
                    'image_path'  => 'products/shower-set-8.webp',
                ],
                [
                    'name'        => 'Brick Bath Set',
                    'brand'       => 'Brick',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Brick Bath Set features a modern geometric profile. Includes a sleek wall shower, rectangular basin mixer, double bib cock, 3-piece T cock set, Muslim shower, and basin waste.',
                    'image_path'  => 'products/shower-set-9.webp',
                ],
                [
                    'name'        => 'Porta Bath Set',
                    'brand'       => 'Porta',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'The Porta Bath Set provides heavy-duty brass construction with smooth dual-lever regulation. Includes wall shower, basin mixer, waste popup, and full chrome accessory set.',
                    'image_path'  => 'products/shower-set-10.webp',
                ],
                [
                    'name'        => 'Project Bath Set',
                    'brand'       => 'Project',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Contractor-preferred complete bathroom set engineered specifically for residential development projects, featuring reliable brass valves and easy-maintenance chrome finishes.',
                    'image_path'  => 'products/shower-set-11.webp',
                ],
                [
                    'name'        => 'Trend Bath Set',
                    'brand'       => 'Trend',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Contemporary minimalist shower package featuring ultra-slim handles and high-pressure rain head technology for high-end master suites.',
                    'image_path'  => 'products/shower-set-12.webp',
                ],
                [
                    'name'        => 'Candy Bath Set',
                    'brand'       => 'Candy',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Compact styling matched with reliable quarter-turn ceramic discs. Complete set includes rain shower arm, basin mixer tap, bidet spray, and waste fittings.',
                    'image_path'  => 'products/shower-set-13.webp',
                ],
                [
                    'name'        => 'Delta Bath Set',
                    'brand'       => 'Delta',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Heavy-gauge solid brass shower and faucet system built for high durability, anti-corrosion resilience, and leak-proof daily performance.',
                    'image_path'  => 'products/shower-set-14.webp',
                ],
                [
                    'name'        => 'Spectra Bath Set',
                    'brand'       => 'Spectra',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'High-luster chrome collection featuring wide-coverage overhead rain shower faceplate and precision smooth-turn basin mixer faucet.',
                    'image_path'  => 'products/shower-set-15.webp',
                ],
                [
                    'name'        => 'Fine Bath Set',
                    'brand'       => 'Fine',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Refined proportions with high-grade mirror finish chrome plating. Offers exceptional flow control across shower and tapware accessories.',
                    'image_path'  => 'products/shower-set-16.webp',
                ],
                [
                    'name'        => 'Dolphin Bath Set',
                    'brand'       => 'Dolphin',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Organic curved aesthetic handles with drip-free ceramic disc technology. Includes overhead wall shower head, basin mixer, and complete hardware kit.',
                    'image_path'  => 'products/shower-set-17.webp',
                ],
                [
                    'name'        => 'Smart Bath Set',
                    'brand'       => 'Smart',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Eco-friendly water-efficient shower setup designed with air-injection spray nozzles for optimum pressure at lower flow rates.',
                    'image_path'  => 'products/shower-set-18.webp',
                ],
                [
                    'name'        => 'Economy Bath Set (4 Knob)',
                    'brand'       => 'Economy',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Budget-friendly 4-knob complete bathroom valve and tap solution engineered for rental units and commercial utility washrooms.',
                    'image_path'  => 'products/shower-set-19.webp',
                ],
                [
                    'name'        => 'Economy Bath Set (2 Knob)',
                    'brand'       => 'Economy',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Value-focused 2-knob compact bath set delivering essential rain shower and tap functionality with durable chrome-plated fittings.',
                    'image_path'  => 'products/shower-set-20.webp',
                ],
            ],

            // 8. Bathroom Accessories
            'bathroom-accessories' => [
                [
                    'name'        => '6-Piece Chrome Bathroom Hardware Accessory Kit',
                    'brand'       => 'Standard',
                    'unit'        => 'Box',
                    'price'       => null,
                    'description' => 'Includes towel rod, soap dish, robe hook, paper holder, toothbrush tumbler, and glass shelf.',
                    'image_path'  => 'products/bathroom-accessories.webp',
                ],
            ],

            // 9. Bib Cock Range
            'bib-cock-range' => [
                [
                    'name'        => 'Faisal Heavy Brass Wall Bib Cock Tap',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Quarter-turn solid brass wall tap with high-luster chrome finish and leak-proof ceramic disc.',
                    'image_path'  => 'products/bib-cock-range.webp',
                ],
                [
                    'name'        => 'Standard Heavy Brass Bib Cock Art 014',
                    'brand'       => 'Standard',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Ergonomic cross-handle solid brass wall bib cock featuring a brilliant mirror-polish chrome coating.',
                    'image_path'  => 'products/bib-cock-range-1.webp',
                ],
                [
                    'name'        => 'Faisal Heavy Brass Bib Cock Art 016',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Modern lever-style heavy brass laundry and utility wall tap engineered for long-term drip-free performance.',
                    'image_path'  => 'products/bib-cock-range-2.webp',
                ],
                [
                    'name'        => 'Faisal Heavy Brass Bib Cock Art 012',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Classic aesthetic wall-mounted tap built with high-grade forged brass for residential and commercial plumbing.',
                    'image_path'  => 'products/bib-cock-range-3.webp',
                ],
                [
                    'name'        => 'Master Heavy Brass Bib Cock Art 011',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Premium Master series brass bib cock designed with smooth-turn ceramic disc valve and anti-corrosive finish.',
                    'image_path'  => 'products/bib-cock-range-4.webp',
                ],
                [
                    'name'        => 'Standard Heavy Brass Bib Cock Art 011',
                    'brand'       => 'Standard',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Durable Standard series utility wall tap offering consistent flow control and high-pressure brass casting.',
                    'image_path'  => 'products/bib-cock-range-5.webp',
                ],
            ],

            // 10. Vanity Mixer Range
            'vanity-mixer-range' => [
                [
                    'name'        => 'Master High-Neck Basin Vanity Mixer Tap',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Single-lever hot & cold water mixer designed for vessel and countertop vanity basins.',
                    'image_path'  => 'products/vanity-mixer-range.webp',
                ],
                [
                    'name'        => 'Alfa Vanity Mixer Basin Tap',
                    'brand'       => 'Alfa',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Streamlined single-lever brass mixer engineered for smooth temperature regulation and water conservation.',
                    'image_path'  => 'products/vanity-mixer-range-1.webp',
                ],
                [
                    'name'        => 'Candy Vanity Mixer Basin Tap',
                    'brand'       => 'Candy',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Compact contemporary deck-mounted faucet featuring polished chrome plating and drip-free ceramic cartridge.',
                    'image_path'  => 'products/vanity-mixer-range-2.webp',
                ],
                [
                    'name'        => 'Candy High-Neck Vanity Mixer Basin Tap',
                    'brand'       => 'Candy',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Extended clearance single-lever mixer tailored specifically for raised glass and ceramic countertop vessel sinks.',
                    'image_path'  => 'products/vanity-mixer-range-3.webp',
                ],
                [
                    'name'        => 'Sigma Vanity Mixer Basin Tap',
                    'brand'       => 'Sigma',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Architectural heavy brass mixer designed with sharp geometric styling and high-luster anti-corrosion coating.',
                    'image_path'  => 'products/vanity-mixer-range-4.webp',
                ],
                [
                    'name'        => 'Smart Vanity Mixer Basin Tap',
                    'brand'       => 'Smart',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Eco-friendly aerator basin mixer offering balanced hot and cold water mixing with effortless single-hand control.',
                    'image_path'  => 'products/vanity-mixer-range-5.webp',
                ],
                [
                    'name'        => 'Brick Vanity Mixer Basin Tap',
                    'brand'       => 'Brick',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Modern square-profile deck-mounted faucet built with rugged internal brass walls for long-lasting performance.',
                    'image_path'  => 'products/vanity-mixer-range-6.webp',
                ],
                [
                    'name'        => 'Dove Vanity Mixer Basin Tap',
                    'brand'       => 'Dove',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Graceful curved spout mixer delivering smooth laminar water flow and reliable daily residential operation.',
                    'image_path'  => 'products/vanity-mixer-range-7.webp',
                ],
                [
                    'name'        => 'Glory Vanity Mixer Basin Tap',
                    'brand'       => 'Glory',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Luxurious deck-mounted mixer combining brilliant mirror-chrome aesthetics with heavy-duty brass internal construction.',
                    'image_path'  => 'products/vanity-mixer-range-8.webp',
                ],
            ],
            // 11. Sink Mixer Range
            'sink-mixer-range' => [
                [
                    'name'        => 'Faisal Flexible Swivel Spout Kitchen Sink Mixer',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Deck-mounted dual-mode kitchen faucet with 360-degree flexible silicone swivel neck.',
                    'image_path'  => 'products/sink-mixer-range.webp',
                ],
                [
                    'name'        => 'Faisal Masjid Heavy Duty Ablution Sink Mixer',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Specialized heavy-duty mixer designed for ablution areas, offering robust durability and continuous water performance.',
                    'image_path'  => 'products/sink-mixer-range-1.webp',
                ],
                [
                    'name'        => 'Master Standard Kitchen Sink Mixer',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Premium kitchen mixer with smooth water flow control, solid brass internal construction, and corrosion resistance.',
                    'image_path'  => 'products/sink-mixer-range-2.webp',
                ],
                [
                    'name'        => 'Naveed Yousaf Contemporary Kitchen Sink Mixer',
                    'brand'       => 'Naveed Yousaf',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'High-quality deck-mounted sink mixer offering an elegant polished design and leak-proof ceramic disc mechanism.',
                    'image_path'  => 'products/sink-mixer-range-3.webp',
                ],
                [
                    'name'        => 'Faisal Deck Mounted Kitchen Sink Mixer',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Durable and stylish single-lever kitchen faucet with smooth swivel spout, ideal for modern residential kitchens.',
                    'image_path'  => 'products/sink-mixer-range-4.webp',
                ],
                [
                    'name'        => 'Super Asia Deluxe Kitchen Sink Mixer',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Premium kitchen faucet from the Deluxe Collection combining sleek ergonomics, durable chrome finish, and smooth water flow control.',
                    'image_path'  => 'products/sink-mixer-range-5.webp',
                ],
                [
                    'name'        => 'Royal Rolex Premium Kitchen Sink Mixer',
                    'brand'       => 'Royal Rolex',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'High-luster chrome-plated kitchen sink mixer featuring a extended swivel spout for multi-basin cleaning convenience.',
                    'image_path'  => 'products/sink-mixer-range-6.webp',
                ],
                [
                    'name'        => 'Super Asia Deluxe Swivel Kitchen Sink Mixer',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'High-clearance swivel neck kitchen tap engineered for deep sink bowls and easy cleaning of large cookware.',
                    'image_path'  => 'products/sink-mixer-range-7.webp',
                ],
                [
                    'name'        => 'Faisal Gemini Deck Mounted Bowl Sink Mixer (Code 1800)',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Deck-mounted single-hole kitchen bowl mixer (Code 1800) offering dual hot and cold mixing through a high-arched spout.',
                    'image_path'  => 'products/sink-mixer-range-8.webp',
                ],
                [
                    'name'        => 'Faisal Adjustable Spout Kitchen Bowl Mixer (Code 4000)',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Deck-mounted kitchen mixer (Code 4000) featuring an adjustable multi-directional swivel spout for flexible basin coverage.',
                    'image_path'  => 'products/sink-mixer-range-9.webp',
                ],
                [
                    'name'        => 'Master Oscar Single Lever Sink Mixer (Code 299)',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Master Oscar Series (Code 299) single-lever faucet featuring a sleek modern handle for precise water volume and temperature control.',
                    'image_path'  => 'products/sink-mixer-range-10.webp',
                ],
                [
                    'name'        => 'Faisal Indus Wall Mounted Single Lever Kitchen Mixer (Code 1700)',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Wall-mounted single-lever kitchen faucet (Code 1700) designed for space-saving installations above single or double bowl sinks.',
                    'image_path'  => 'products/sink-mixer-range-11.webp',
                ],
                [
                    'name'        => 'Faisal Long Neck Wall Mounted Kitchen Sink Mixer (Code 1900)',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Wall-mounted kitchen mixer (Code 1900) featuring an extended reach neck for optimal access across large double-bowl sinks.',
                    'image_path'  => 'products/sink-mixer-range-12.webp',
                ],
            ],

            // 12. Single Bowl Hand Made Kitchen Sink
            'single-bowl-hand-made-kitchen-sink' => [
                [
                    'name'        => '60 x 45 Golden Kitchen Sink Handmade',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Single bowl handmade kitchen sink in luxury golden finish. Heavy-duty 304 stainless steel construction with noise-reduction coating and high-capacity deep bowl layout.',
                    'image_path'  => 'products/single-bowl-handmade-sink-golden.webp',
                ],
                [
                    'name'        => '60 x 45 Matt Black Kitchen Sink Handmade',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Single bowl handmade kitchen sink in modern matt black nano-finish. Scratch-resistant heavy-duty 304 stainless steel with sound-deadening pads.',
                    'image_path'  => 'products/single-bowl-handmade-sink-black.webp',
                ],
                [
                    'name'        => '60 x 45 Satin Silver Kitchen Sink Handmade',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Standard 60 x 45 single bowl handmade kitchen sink in satin silver brushed stainless steel. Corrosion-resistant 304 steel with deep bowl capacity.',
                    'image_path'  => 'products/single-bowl-handmade-sink-silver-6045.webp',
                ],
                [
                    'name'        => '68 x 45 Satin Silver Kitchen Sink Handmade',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Extended 68 x 45 single bowl handmade kitchen sink in satin silver brushed stainless steel. Corrosion-resistant 304 steel with deep bowl capacity.',
                    'image_path'  => 'products/single-bowl-handmade-sink-silver.webp',
                ],
                [
                    'name'        => '50 x 40 Kitchen Sink Handmade',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Extended 50 x 40 single bowl handmade kitchen sink in satin silver brushed stainless steel. Corrosion-resistant 304 steel with deep bowl capacity.',
                    'image_path'  => 'products/single-bowl-handmade-sink-silver-5040.webp',
                ],
            ],

            // 13. Double Bowl Hand Made Kitchen Sink
            'double-bowl-hand-made-kitchen-sink' => [
                [
                    'name'        => '75 x 46 Golden Handmade Luxury Multifunction Kitchen Sink',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Double bowl handmade luxury kitchen sink in golden finish. Features 304 stainless steel construction, noise-reduction coating, knife block holder, drain basket, and waterfall pull-out faucet compatibility.',
                    'image_path'  => 'products/double-bowl-handmade-sink-golden.webp',
                ],
                [
                    'name'        => '75 x 46 Matt Black Double Bowl Handmade Kitchen Sink',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Double bowl handmade kitchen sink in modern matt black nano-finish. Scratch-resistant heavy-duty 304 stainless steel with sound-deadening pads.',
                    'image_path'  => 'products/double-bowl-handmade-sink-black.webp',
                ],
                [
                    'name'        => '82 x 45  Matt Black Double Bowl Handmade Kitchen Sink',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Double bowl handmade kitchen sink in modern matt black nano-finish. Scratch-resistant heavy-duty 304 stainless steel with sound-deadening pads.',
                    'image_path'  => 'products/double-bowl-handmade-sink-black-8245.webp',
                ],
                [
                    'name'        => '82 x 45  Golden Double Bowl Handmade Kitchen Sink',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Double bowl handmade kitchen sink in modern golden nano-finish. Scratch-resistant heavy-duty 304 stainless steel with sound-deadening pads.',
                    'image_path'  => 'products/double-bowl-handmade-sink-golden-8245.webp',
                ],
                [
                    'name'        => '75 x 46 Satin Silver Double Bowl Handmade Kitchen Sink',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Double bowl handmade kitchen sink in satin silver brushed stainless steel. High-capacity dual basins with noise-absorption pads.',
                    'image_path'  => 'products/double-bowl-handmade-sink-silver.webp',
                ],
            ],

            // 14. Kitchen Accessories / Organizers
            'kitchen-accessories' => [
                [
                    'name'        => 'Over-the-Sink Dish Drying Organizer Rack',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => 'Heavy-duty stainless steel over-the-sink dish drying rack and space-saving counter organizer with cutting board and utensil holders.',
                    'image_path'  => 'products/kitchen-dish-rack-over-sink.webp',
                ],
                [
                    'name'        => '2-Tier Stainless Steel Countertop Dish Drainer',
                    'brand'       => 'Imported',
                    'unit'        => 'Set',
                    'price'       => null,
                    'description' => '2-tier rust-resistant stainless steel countertop dish drainer rack with removable drain tray and cutlery holder.',
                    'image_path'  => 'products/kitchen-counter-dish-drainer.webp',
                ],
            ],
            // 15. Kitchen Hoods
            'kitchen-hood' => [
                [
                    'name'        => 'Super Asia Range Hood SA-701 Steel',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Heavy-duty stainless steel suction kitchen range hood with double bimetallic filter, low noise motor, and LED illumination light.',
                    'image_path'  => 'products/super-asia-hood-sa701.webp',
                ],
                [
                    'name'        => 'Super Asia Touch Control Glass Hood SA-705',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Modern tempered glass wall-mount kitchen hood with touch panel, motion sensor controls, and high-capacity centrifugal extraction fan.',
                    'image_path'  => 'products/super-asia-hood-sa705.webp',
                ],
                [
                    'name'        => 'Super Asia Slim Line Range Hood SA-710',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Compact under-cabinet slim range hood designed for modern kitchens. Features 3-speed suction control and washable aluminum grease filters.',
                    'image_path'  => 'products/super-asia-hood-sa710.webp',
                ],
                [
                    'name'        => 'Super Asia Curved Glass Kitchen Hood SA-720',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Premium curved glass kitchen exhaust hood featuring copper motor, automatic auto-clean technology, and high airflow capacity.',
                    'image_path'  => 'products/super-asia-hood-sa720.webp',
                ],
                [
                    'name'        => 'Super Asia Heavy Duty Exhaust Hood SA-750',
                    'brand'       => 'Super Asia',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Commercial-grade kitchen range hood with high suction rate, dual baffle filters, and digital touch controls.',
                    'image_path'  => 'products/super-asia-hood-sa750.webp',
                ],
            ],
            // Instant Gas Water Heater Geysers
            'instant-gas-water-heater-geyser' => [
                [
                    'name' => 'SABRO Instant Gas Water Heater',
                    'brand' => 'SABRO',
                    'description' => 'SABRO instant gas water heater.',
                    'image_path' => 'products/instant-gas-geyser-1',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'Golden Fuji S-5XL Instant Gas Water Heater',
                    'brand' => 'Golden Fuji',
                    'description' => 'Golden Fuji S-5XL instant gas water heater.',
                    'image_path' => 'products/instant-gas-geyser-2',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'Golden Fuji S-4XL Instant Gas Water Heater',
                    'brand' => 'Golden Fuji',
                    'description' => 'Golden Fuji S-4XL instant gas water heater.',
                    'image_path' => 'products/instant-gas-geyser-4',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'Golden Fuji S-3XL Instant Gas Water Heater',
                    'brand' => 'Golden Fuji',
                    'description' => 'Golden Fuji S-3XL instant gas water heater.',
                    'image_path' => 'products/instant-gas-geyser-6',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'Golden Fuji S-2XL Instant Gas Water Heater',
                    'brand' => 'Golden Fuji',
                    'description' => 'Golden Fuji S-2XL instant gas water heater.',
                    'image_path' => 'products/instant-gas-geyser-9',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'Golden Fuji S-1XL Instant Gas Water Heater',
                    'brand' => 'Golden Fuji',
                    'description' => 'Golden Fuji S-1XL instant gas water heater.',
                    'image_path' => 'products/instant-gas-geyser-10',
                    'unit' => 'Piece',
                ],
            ],
            // Electric Water Heater Geysers
            'electric-water-heater-geyser' => [
                [
                    'name' => 'Electric Water Geyser',
                    'brand' => 'Other Local',
                    'description' => 'Electric water storage geyser.',
                    'image_path' => 'products/electric-water-geyser',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'ALPHA Fast Electric Water Heater AWH-15L',
                    'brand' => 'ALPHA',
                    'description' => 'ALPHA Fast Electric Water Heater, model AWH-15L.',
                    'image_path' => 'products/electric-water-geyser-1',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA MEH-30 MEGA Series Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => '30 Liter MEH-30 MEGA Series electric water heater.',
                    'image_path' => 'products/electric-water-geyser-2',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Digital Dura Series Electric Geyser 80 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Digital Dura Series electric geyser, 80 liters.',
                    'image_path' => 'products/electric-water-geyser-3',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Mr Warmer Series Electric Geyser 80 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Mr Warmer Series electric geyser, 80 liters.',
                    'image_path' => 'products/electric-water-geyser-4',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Digital Dura Series Electric Geyser 60 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Digital Dura Series electric geyser, 60 liters.',
                    'image_path' => 'products/electric-water-geyser-5',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Mr Warmer Series Electric Geyser 60 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Mr Warmer Series electric geyser, 60 liters.',
                    'image_path' => 'products/electric-water-geyser-6',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Mr Warmer Series Electric Geyser 50 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Mr Warmer Series electric geyser, 50 liters.',
                    'image_path' => 'products/electric-water-geyser-7',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA EH-670 Electric Water Heater 65 Liter',
                    'brand' => 'SUPER ASIA',
                    'description' => 'EH-670 electric water heater, 65 liters.',
                    'image_path' => 'products/electric-water-geyser-8',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'Golden Fuji GF Electric Water Heater 50 Liter',
                    'brand' => 'Golden Fuji',
                    'description' => 'GF electric water heater, 50 liters.',
                    'image_path' => 'products/electric-water-geyser-9',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Mr Warmer Series Electric Geyser 40 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Mr Warmer Series electric geyser, 40 liters.',
                    'image_path' => 'products/electric-water-geyser-11',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA SEH-15 Star Series Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'SEH-15 Star Series electric water heater.',
                    'image_path' => 'products/instant-gas-geyser-3',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Instanio Series Electric Geyser 40 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Instanio Series electric geyser, 40 liters.',
                    'image_path' => 'products/instant-gas-geyser-5',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA SEH-10 Star Series Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'SEH-10 Star Series electric water heater.',
                    'image_path' => 'products/instant-gas-geyser-7',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Instanio Series Electric Geyser 25 LTR',
                    'brand' => 'SABRO',
                    'description' => 'Instanio Series electric geyser, 25 liters.',
                    'image_path' => 'products/instant-gas-geyser-8',
                    'unit' => 'Piece',
                ],
            ],
            // Conventional Storage Gas Geysers
            'gas-geyser' => [
                [
                    'name' => 'SUPER ASIA GEH 855 Ai Gas and Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'GEH 855 Ai Auto Ignition Heavy Gauge gas and electric water heater.',
                    'image_path' => 'products/gas-geyser-1',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA GEH 735 Ai Gas and Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'GEH 735 Ai Auto Ignition Heavy Gauge gas and electric water heater.',
                    'image_path' => 'products/gas-geyser-2',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Electric Gas Geyser 50 Gallons',
                    'brand' => 'SABRO',
                    'description' => 'SABRO electric gas geyser, 50 gallons.',
                    'image_path' => 'products/gas-geyser-3',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA GEH 730 Ai Gas and Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'GEH 730 Ai Auto Ignition Heavy Gauge gas and electric water heater.',
                    'image_path' => 'products/gas-geyser-4',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Gas Geyser 50 Gallons',
                    'brand' => 'SABRO',
                    'description' => 'SABRO gas geyser, 50 gallons.',
                    'image_path' => 'products/gas-geyser-5',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Electric Gas Geyser 35 Gallons',
                    'brand' => 'SABRO',
                    'description' => 'SABRO electric gas geyser, 35 gallons.',
                    'image_path' => 'products/gas-geyser-6',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA GEH 725 Ai Gas and Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'GEH 725 Ai Auto Ignition Heavy Gauge gas and electric water heater.',
                    'image_path' => 'products/gas-geyser-7',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SUPER ASIA GEH 720Ai Gas and Electric Water Heater',
                    'brand' => 'SUPER ASIA',
                    'description' => 'GEH 720Ai Auto Ignition Heavy Gauge gas and electric water heater.',
                    'image_path' => 'products/gas-geyser-8',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Electric Gas Geyser 25 Gallons',
                    'brand' => 'SABRO',
                    'description' => 'SABRO electric gas geyser, 25 gallons.',
                    'image_path' => 'products/gas-geyser-9',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Gas Geyser 35 Gallons',
                    'brand' => 'SABRO',
                    'description' => 'SABRO gas geyser, 35 gallons.',
                    'image_path' => 'products/gas-geyser-10',
                    'unit' => 'Piece',
                ],
                [
                    'name' => 'SABRO Electric Gas Geyser 15 Gallons',
                    'brand' => 'SABRO',
                    'description' => 'SABRO electric gas geyser, 15 gallons.',
                    'image_path' => 'products/gas-geyser-11',
                    'unit' => 'Piece',
                ],
            ],
            // Solar Water Heaters
            'eco-power-watt-control-solar-water-heaters' => [
                [
                    'name' => 'Solar Water Heater',
                    'brand' => 'Other Local',
                    'description' => 'Solar water heating system with watt-control adjustable electric backup.',
                    'image_path' => 'products/solar-water-heater',
                    'unit' => 'Piece',
                ],
            ],
               // 17. Water Tanks & Storage Collection
            'overhead-plastic-tanks' => [
                [
                    'name'        => 'Overhead Plastic Water Tank 1000L',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Multi-layer food-grade UV-stabilized overhead plastic water storage tank for residential clean water supply.',
                    'image_path'  => 'products/overhead-plastic-tank-1000l',
                ],
            ],

            'underground-water-tanks' => [
                [
                    'name'        => 'Underground Heavy-Duty Water Storage Tank 2000L',
                    'brand'       => 'Master',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Reinforced underground heavy-duty water storage tank designed to withstand ground pressure and prevent leakage.',
                    'image_path'  => 'products/underground-water-tank-2000l',
                ],
            ],

            'fiberglass-tanks' => [
                [
                    'name'        => 'Industrial Fiberglass Storage Tank 5000L',
                    'brand'       => 'Imported',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Corrosion-resistant fiberglass water storage tank for commercial and agricultural high-capacity liquid storage.',
                    'image_path'  => 'products/fiberglass-tank-5000l',
                ],
            ],

            'tank-adapters-outlets' => [
                [
                    'name'        => 'Heavy Brass Tank Adapter & Outlet Connector',
                    'brand'       => 'Standard',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Heavy-duty brass tank adapter fitting with rubber sealing washer for leak-proof water tank outlets.',
                    'image_path'  => 'products/tank-adapter-outlet',
                ],
            ],

            'automatic-level-controllers' => [
                [
                    'name'        => 'Automatic Floating Water Level Switch Controller',
                    'brand'       => 'Standard',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Automatic float switch water level controller to prevent tank overflow and protect water pump motors.',
                    'image_path'  => 'products/automatic-level-controller',
                ],
            ],


            // 17. Floor Drains & Waste Traps
            'floor-drains' => [
                [
                    'name'        => 'Stainless Steel Anti-Odor Tile Insert Floor Drain',
                    'brand'       => 'Standard',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'SUS304 square grating floor waste trap with cockroach trap mechanism.',
                    'image_path'  => 'products/floor-drain.webp',
                ],
            ],

            // 18. Basin Waste & Bottle Traps
            'bottle-traps' => [
                [
                    'name'        => 'Brass Chrome Plated Heavy Bottle Trap',
                    'brand'       => 'Faisal',
                    'unit'        => 'Piece',
                    'price'       => null,
                    'description' => 'Universal 1-1/4 inch round brass basin siphon trap for countertop vanity basins.',
                    'image_path'  => 'products/bottle-trap.webp',
                ],
            ],
        ];

        // Clear out stale records to prevent duplicate counting, then re-seed


        foreach ($categoriesProducts as $categorySlug => $products) {
           if (!in_array($categorySlug, [
                'pvc-pipes',
                'pvc-fittings',
                'pprc-pipes',
                'pprc-fittings',
                'gate-ball-valves',

                'instant-gas-water-heater-geyser',
                'electric-water-heater-geyser',
                'gas-geyser',
                'eco-power-watt-control-solar-water-heaters',

                'overhead-plastic-tanks',
                'underground-water-tanks',
                'fiberglass-tanks',
                'tank-adapters-outlets',
                'automatic-level-controllers',
           ], true)) {
                    continue;
           }

            $category = Category::where('slug', $categorySlug)->first();

            if (!$category) {
                continue;
            }

            foreach ($products as $productData) {

                $slug = Str::slug($productData['name']);

                $existingProduct = Product::where('slug', $slug)->first();

                if ($existingProduct) {

                    if ((int) $existingProduct->category_id !== (int) $category->id) {
                        continue;
                    }

                    $existingProduct->fill(array_merge($productData, [
                        'category_id' => $category->id,
                        'slug' => $slug,
                    ]));

                    $existingProduct->save();

                } else {

                    Product::create(array_merge($productData, [
                        'category_id' => $category->id,
                        'slug' => $slug,
                        'sku' => strtoupper(Str::random(6)),
                        'is_active' => true,
                        'is_featured' => false,
                    ]));
                }
            }
        }
    }
}
