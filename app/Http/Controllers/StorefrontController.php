<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StorefrontController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    public function allProducts()
    {
        $products = DB::table('products')
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(24);

        return view('all-products', compact('products'));
    }


    public function showCategory($slug)
    {
        $category = DB::table('categories')
            ->where('slug', $slug)
            ->first();

        if (!$category) {
            // Delegate fallback check if slug belongs to an interactive showcase
            return $this->showcaseProduct($slug);
        }

        // 1. Fetch active subcategories
        $subcategories = DB::table('categories')
            ->where('parent_id', $category->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // 2. Fetch products
        // Sanitary and Plumbing Fittings include products from their subcategories
        if (in_array($category->slug, ['sanitary', 'plumbing-fittings', 'pvc-drainage-pipes', 'pvc-fittings'], true)) {

            $categoryIds = $subcategories->pluck('id')->push($category->id);

            $products = DB::table('products')
                ->whereIn('category_id', $categoryIds)
                ->get();

        } else {

            // Other categories show only their own products
            $products = DB::table('products')
                ->where('category_id', $category->id)
                ->get();
        }

        // 3. Return category page
        return view('category-products', compact(
            'category',
            'subcategories',
            'products'
        ));
    }

    public function showProduct($slug)
    {
        // 1. Find the individual active product
        $product = DB::table('products')
            ->where('slug', $slug)
            ->first();

        if (!$product) {
            abort(404, 'Product not found.');
        }

        // 2. Find its category
        $category = DB::table('categories')
            ->where('id', $product->category_id)
            ->first();

        if (!$category) {
            abort(404, 'Product category not found.');
        }

        // 3. Geyser series information
        $seriesData = [

            'instant-gas-water-heater-geyser' => [
                'description' => 'Energy-efficient instant gas water heaters providing continuous hot water on demand with zero storage standby heat loss.',
                'specs' => [
                    'Exchanger Type' => 'Oxygen-Free Heavy Copper Heat Exchanger',
                    'Ignition Type' => 'Automatic Battery Ignition (Zero Water Pressure Start)',
                    'Safety Features' => 'Overheat Protection, Flameout Sensor, 20-Min Timer',
                ],
                'variants' => [
                    ['capacity' => '6 Liters / Min Compact Instant Geyser', 'dimensions' => 'Single Tap Unit', 'price' => 'Call for Price'],
                    ['capacity' => '8 Liters / Min Medium Family Geyser', 'dimensions' => 'Shower Unit', 'price' => 'Call for Price'],
                    ['capacity' => '10 Liters / Min Heavy-Duty Dual Outlet', 'dimensions' => 'Multi-Shower', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! I want to inquire about Instant Gas Water Heater Geysers.',
            ],

            'electric-water-heater-geyser' => [
                'description' => 'Heavy-duty electric storage water geysers featuring rust-proof enameled tanks and Italian heating elements.',
                'specs' => [
                    'Element Type' => 'Italian Copper Heating Element',
                    'Tank Protection' => 'Glass-Lined Enameled Steel Tank with Magnesium Anode',
                    'Insulation' => 'High-Density PUF Insulation (Keeps Water Hot 24+ Hours)',
                ],
                'variants' => [
                    ['capacity' => '30L Compact Family', 'dimensions' => 'Compact Storage Unit', 'price' => 'Call for Price'],
                    ['capacity' => '50L Standard Family', 'dimensions' => 'Standard Storage Unit', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Electric Geysers.',
            ],

            'gas-geyser' => [
                'description' => 'Heavy-duty galvanized gas storage geysers for continuous high-volume hot water supply during winter months.',
                'specs' => [
                    'Tank Material' => 'Heavy Gauge Galvanized Sheet Steel (X-Ray Welded)',
                    'Burner Type' => 'Cast Iron Main Burner with Pilot Assembly',
                    'Safety Valve' => 'Temperature & Pressure Safety Release Valve Included',
                ],
                'variants' => [
                    ['capacity' => '30 Gallon Medium Household', 'dimensions' => 'Medium Storage Unit', 'price' => 'Call for Price'],
                    ['capacity' => '35 Gallon Standard Household', 'dimensions' => 'Standard Storage Unit', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Gas Geysers.',
            ],

            'eco-power-watt-control-solar-water-heaters' => [
                'description' => 'Energy-saving hybrid solar water heating systems equipped with variable watt-control electric backup technology.',
                'specs' => [
                    'Collector Type' => 'Vacuum Glass Tubes with Selective Coating',
                    'Backup System' => 'Watt-Control Adjustable Electric Heating Element',
                    'Thermal Loss' => 'Under 5°C Heat Loss per 24 Hours',
                ],
                'variants' => [
                    ['capacity' => '150 Liters Solar Water Heater System', 'dimensions' => 'Residential Roof', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Solar Water Heaters.',
            ],
        ];

        // 4. Get the specifications for this product's category
        $series = $seriesData[$category->slug] ?? [];

        // 5. Resolve the product's existing database image
        $imageUrl = \App\Support\ProductImage::resolve($product->image_path);

        // 6. Accufit water tank dimensions
        $dimensions = [];

        if (strtolower(trim($product->brand ?? '')) === 'accufit') {
            $dimensions = [
                ['capacity' => '500 L',   'height' => 994,  'diameter' => 875],
                ['capacity' => '600 L',   'height' => 1052, 'diameter' => 927],
                ['capacity' => '750 L',   'height' => 1128, 'diameter' => 997],
                ['capacity' => '1,000 L', 'height' => 1200, 'diameter' => 1100],
                ['capacity' => '1,200 L', 'height' => 1272, 'diameter' => 1166],
                ['capacity' => '1,500 L', 'height' => 1371, 'diameter' => 1222],
                ['capacity' => '2,000 L', 'height' => 1560, 'diameter' => 1380],
            ];
        }

        // 7. Prepare data for the existing detail page
        $item = [
            'title' => $product->name,
            'category_url' => url('/product-category/' . $category->slug),
            'badge' => !empty($product->brand) ? $product->brand : 'Featured Product',
            'description' => !empty($product->description)
                ? $product->description
                : ($series['description'] ?? 'Product details and specifications.'),
            'images' => [
                [
                    'full' => $imageUrl,
                    'thumb' => $imageUrl,
                    'alt' => $product->name,
                ],
            ],
            'specs' => $series['specs'] ?? [],
            'variants' => $series['variants'] ?? [],
            'dimensions' => $dimensions,
            'whatsapp_msg' => $series['whatsapp_msg']
                ?? 'Assalam-o-Alaikum Rathore Hardware! I want to inquire about ' . $product->name . '.',
        ];

        return view('product-detail-showcase', compact('item'));
    }

    public function showcaseProduct($slug)
    {
        // 1. Guard check: If slug exists in database categories, delegate to category view
        $category = DB::table('categories')->where('slug', $slug)->first();
        if ($category && in_array($slug, ['sanitary', 'pvc-pipes', 'pprc-pipes', 'plumbing-fittings', 'one-piece-basin', 'basin-pedestal', 'one-piece-commode', 'wall-hang-range', 'vanity-platinum-range', 'orissa-range', 'shower-set', 'bathroom-accessories', 'bib-cock-range', 'vanity-mixer-range', 'sink-mixer-range'])) {
            $subcategories = DB::table('categories')->where('parent_id', $category->id)->where('is_active', true)->get();
            $products = DB::table('products')->where('category_id', $category->id)->get();
            return view('category-products', compact('category', 'subcategories', 'products'));
        }

        // 2. Interactive Showcase Matrix (Sinks, Hoods, Hobs, Tanks, Geysers)
        $showcaseData = [
            // --- KITCHEN SINKS ---
            'single-bowl-handmade-sink-golden' => [
                'title' => '60 x 45 Golden Handmade Kitchen Sink',
                'badge' => 'Premium Gold',
                'images' => [
                    ['thumb' => asset('storage/products/single-bowl-handmade-sink-golden.webp'), 'full' => asset('storage/products/single-bowl-handmade-sink-golden.webp'), 'alt' => 'Golden Sink Main View'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! I want to inquire about 60 x 45 Golden Kitchen Sink.'
            ],
            'single-bowl-hand-made-kitchen-sink' => [
                'title' => 'Single Bowl Hand Made Kitchen Sink Series',
                'badge' => 'Handmade Stainless Steel',
                'description' => 'Premium 304-grade stainless steel handmade kitchen sinks with sound insulation pads and nano-coating.',
                'images' => [
                    ['thumb' => asset('storage/products/single-bowl-handmade-sink-golden.webp'), 'full' => asset('storage/products/single-bowl-handmade-sink-golden.webp'), 'alt' => 'Single Bowl Sink View'],
                ],
                'specs' => ['Material' => 'SUS 304 Stainless Steel', 'Thickness' => '3.0mm Rim / 1.2mm Bowl'],
                'variants' => [
                    ['capacity' => '60 x 45 cm Single Bowl (Golden)', 'dimensions' => '60x45 cm', 'price' => 'Call for Price'],
                    ['capacity' => '60 x 45 cm Single Bowl (Black)',  'dimensions' => '60x45 cm', 'price' => 'Call for Price'],
                    ['capacity' => '60 x 45 cm Single Bowl (Silver)', 'dimensions' => '60x45 cm', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Single Bowl Kitchen Sinks.'
            ],
            'double-bowl-hand-made-kitchen-sink' => [
                'title' => 'Double Bowl Hand Made Kitchen Sink Series',
                'badge' => 'Luxury Double Bowl',
                'description' => 'Multi-function double bowl handmade sinks for modern kitchen utility.',
                'images' => [
                    ['thumb' => asset('storage/products/double-bowl-handmade-sink-golden.webp'), 'full' => asset('storage/products/double-bowl-handmade-sink-golden.webp'), 'alt' => 'Double Bowl Sink View'],
                ],
                'specs' => ['Material' => '304 Stainless Steel', 'Drainage' => 'Square Strainer Trap System'],
                'variants' => [
                    ['capacity' => '75 x 46 cm Golden Double Bowl', 'dimensions' => '75x46 cm', 'price' => 'Call for Price'],
                    ['capacity' => '75 x 46 cm Black Double Bowl',  'dimensions' => '75x46 cm', 'price' => 'Call for Price'],
                    ['capacity' => '82 x 45 cm Black Double Bowl',  'dimensions' => '82x45 cm', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Double Bowl Kitchen Sinks.'
            ],
            'kitchen-accessories' => [
                'title' => 'Kitchen Organizer & Dish Rack Accessories',
                'badge' => 'Stainless Steel Organizer',
                'description' => 'Over-the-sink and countertop dish drying racks and kitchen organizers.',
                'images' => [
                    ['thumb' => asset('storage/products/kitchen-dish-rack-over-sink.webp'), 'full' => asset('storage/products/kitchen-dish-rack-over-sink.webp'), 'alt' => 'Over Sink Dish Rack'],
                ],
                'variants' => [
                    ['capacity' => 'Over-the-Sink Dish Drying Rack', 'dimensions' => 'Adjustable', 'price' => 'Call for Price'],
                    ['capacity' => '2-Tier Countertop Dish Drainer',  'dimensions' => 'Standard',   'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Kitchen Accessories.'
            ],
            'kitchen-hood' => [
                'title' => 'Super Asia Kitchen Range Hood Series',
                'badge' => 'Touch & Motion Sensor Hoods',
                'description' => 'High-suction power kitchen range hoods featuring touch control and auto-clean technology.',
                'images' => [
                    ['thumb' => asset('storage/products/super-asia-hood-sa701.webp'), 'full' => asset('storage/products/super-asia-hood-sa701.webp'), 'alt' => 'Super Asia Range Hood'],
                ],
                'variants' => [
                    ['capacity' => 'Super Asia Range Hood SA-701 Steel',       'dimensions' => 'Standard', 'price' => 'Call for Price'],
                    ['capacity' => 'Super Asia Touch Control Glass Hood SA-705', 'dimensions' => 'Standard', 'price' => 'Call for Price'],
                    ['capacity' => 'Super Asia Slim Line Range Hood SA-710',   'dimensions' => 'Slim',     'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Kitchen Range Hoods.'
            ],
            'kitchen-hob' => [
                'title' => 'Built-in Gas Kitchen Hob Series',
                'badge' => 'Tempered Glass Cooktop',
                'description' => 'Heavy-duty brass burners mounted on sleek black tempered glass tops with automatic ignition.',
                'images' => [
                    ['thumb' => asset('storage/products/kitchen-hob.webp'), 'full' => asset('storage/products/kitchen-hob.webp'), 'alt' => 'Kitchen Hob View'],
                ],
                'variants' => [
                    ['capacity' => '2-Burner Built-in Glass Kitchen Hob', 'dimensions' => '2-Burner', 'price' => 'Call for Price'],
                    ['capacity' => '3-Burner Built-in Glass Kitchen Hob', 'dimensions' => '3-Burner', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Kitchen Hobs.'
            ],

            // --- WATER TANKS ---
            'overhead-plastic-tanks' => [
                'title' => 'Overhead Plastic Water Storage Tanks',
                'badge' => 'Multi-Brand Premium Tanks',
                'description' => 'Top-quality food-grade overhead plastic water storage tanks from Dura, Turk Plast, Prime Master, and Popular.',
                'images' => [
                    ['thumb' => asset('storage/products/overhead-plastic-tank-1000l.jpg'), 'full' => asset('storage/products/overhead-plastic-tank-1000l.jpg'), 'alt' => 'Overhead Plastic Tank'],
                ],
                'variants' => [
                    ['capacity' => 'Dura Plus Water Tank (3-Layer)',        'dimensions' => '500L - 2000L', 'price' => 'Call for Price'],
                    ['capacity' => 'Turk Plast Premium Water Tank',         'dimensions' => '500L - 2000L', 'price' => 'Call for Price'],
                    ['capacity' => 'Popular Water Tank (Rotomolded)',       'dimensions' => '500L - 2500L', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Overhead Water Tanks.'
            ],
            'underground-water-tanks' => [
                'title' => 'Underground Heavy-Duty Water Storage Tank 2000L',
                'badge' => 'Heavy Duty Underground',
                'images' => [
                    ['thumb' => asset('storage/products/underground-water-tank-2000l.png'), 'full' => asset('storage/products/underground-water-tank-2000l.png'), 'alt' => 'Underground Tank View'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Underground Water Tanks.'
            ],
            'fiberglass-tanks' => [
                'title' => 'Industrial Fiberglass Storage Tank 5000L',
                'badge' => 'Industrial Fiberglass',
                'images' => [
                    ['thumb' => asset('storage/products/fiberglass-tank-5000l.jfif'), 'full' => asset('storage/products/fiberglass-tank-5000l.jfif'), 'alt' => 'Fiberglass Tank View'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Fiberglass Storage Tanks.'
            ],
            'tank-adapters-outlets' => [
                'title' => 'Heavy Brass Tank Adapter & Outlet Connector',
                'badge' => 'Brass Fitting',
                'images' => [
                    ['thumb' => asset('storage/products/tank-adapter-outlet.jpg'), 'full' => asset('storage/products/tank-adapter-outlet.jpg'), 'alt' => 'Tank Adapter View'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Tank Adapters & Outlets.'
            ],
            'automatic-level-controllers' => [
            'title'       => 'Automatic Floating Water Level Switch Controller',
            'badge'       => 'Auto Level Control',
            'description' => 'Automated floating level switch controllers for overhead and underground tanks to prevent water overflow and dry pump motor operation.',
            'images'      => [
                [
                    'thumb' => asset('storage/products/automatic-level-controller.jfif'),
                    'full'  => asset('storage/products/automatic-level-controller.jfif'),
                    'alt'   => 'Automatic Level Controller Main View'
                ],
                [
                    'thumb' => asset('storage/products/automatic-level-controller-1.jfif'),
                    'full'  => asset('storage/products/automatic-level-controller-1.jfif'),
                    'alt'   => 'Automatic Level Controller Cable & Float Assembly'
                ],
                [
                    'thumb' => asset('storage/products/automatic-level-controller-2.jfif'),
                    'full'  => asset('storage/products/automatic-level-controller-2.jfif'),
                    'alt'   => 'Automatic Level Controller Dual Chamber View'
                ],
                [
                    'thumb' => asset('storage/products/automatic-level-controller-3.jfif'),
                    'full'  => asset('storage/products/automatic-level-controller-3.jfif'),
                    'alt'   => 'Automatic Level Controller Wiring Diagram & Contacts'
                ],
                [
                    'thumb' => asset('storage/products/automatic-level-controller-4.jfif'),
                    'full'  => asset('storage/products/automatic-level-controller-4.jfif'),
                    'alt'   => 'Automatic Level Controller Installed Package View'
                ],
            ],
            'specs' => [
                'Voltage Rating'   => '220V / 240V AC 50Hz',
                'Max Current'      => '16A Heavy Duty Switch',
                'Cable Length'     => '2 Meter / 3 Meter Waterproof Cable',
                'Protection Rating'=> 'IP68 Submersible Waterproof',
            ],
            'variants' => [
                ['capacity' => 'Automatic Float Switch (Standard 2M Cable)', 'dimensions' => 'Single Pump', 'price' => 'Call for Price'],
                ['capacity' => 'Heavy Duty Float Switch (3M Cable)',        'dimensions' => 'Dual Tank',   'price' => 'Call for Price'],
            ],
            'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! I want to inquire about the price of Automatic Floating Water Level Switch Controller.'
        ],

            // --- WATER TANKS ---
    'overhead-plastic-tanks' => [
        'title'       => 'Overhead Plastic Water Storage Tanks',
        'badge'       => 'Multi-Brand Premium Plastic Tanks',
        'description' => 'Top-quality food-grade overhead plastic water storage tanks available from Pakistan\'s leading brands including Dura, Turk Plast, Prime Master, and Popular.',
        'images'      => [
            ['thumb' => asset('storage/products/overhead-plastic-tank-1000l.jpg'), 'full' => asset('storage/products/overhead-plastic-tank-1000l.jpg'), 'alt' => 'Overhead Plastic Water Tank Main View'],
            ['thumb' => asset('storage/products/dura-plus-tank.jpg'), 'full' => asset('storage/products/dura-plus-tank.jpg'), 'alt' => 'Dura Plus Water Tank'],
            ['thumb' => asset('storage/products/dura-plus-tank-1.jpg'), 'full' => asset('storage/products/dura-plus-tank-1.jpg'), 'alt' => 'Dura Flow 4 Layer Water Tank'],
            ['thumb' => asset('storage/products/dura-plus-tank-2.jpg'), 'full' => asset('storage/products/dura-plus-tank-2.jpg'), 'alt' => 'Dura Max Water Tank'],
            ['thumb' => asset('storage/products/turk-plast-tank.jpg'), 'full' => asset('storage/products/turk-plast-tank.jpg'), 'alt' => 'Turk Plast Water Tank'],
            ['thumb' => asset('storage/products/Turk-Plast-Blow-Mould-Water-Tank.jpg'), 'full' => asset('storage/products/Turk-Plast-Blow-Mould-Water-Tank.jpg'), 'alt' => 'Turk Plast Blow Mould Tank'],
            ['thumb' => asset('storage/products/popular-water-tank.jpg'), 'full' => asset('storage/products/popular-water-tank.jpg'), 'alt' => 'Popular Water Tank'],
            ['thumb' => asset('storage/products/Insulated-Water-Tank.jpg'), 'full' => asset('storage/products/Insulated-Water-Tank.jpg'), 'alt' => 'Insulated Water Tank'],
            ['thumb' => asset('storage/products/Prime-Master-Water-Tank.jpg'), 'full' => asset('storage/products/Prime-Master-Water-Tank.jpg'), 'alt' => 'Prime Master Water Tank'],
        ],
        'specs' => [
            'Available Brands' => 'Dura, Turk Plast, Prime Master, Popular',
            'Material Grade'   => '100% Virgin LLDPE / HDPE (Food Grade)',
            'Technology'       => 'Rotomolded & Blow Molded Series',
            'Layer Specs'      => '3-Layer / 4-Layer Insulated UV Safe',
            'Warranty'         => '10 Years Manufacturer Warranty',
        ],
        'variants' => [
            ['capacity' => 'Dura Plus Water Tank (3-Layer)',             'dimensions' => '500L - 2000L', 'price' => 'Call for Price'],
            ['capacity' => 'Dura Max Roto Water Tank (Heavy Duty)',      'dimensions' => '500L - 3000L', 'price' => 'Call for Price'],
            ['capacity' => 'Dura Max Blow Mold Water Tank',              'dimensions' => '300L - 1500L', 'price' => 'Call for Price'],
            ['capacity' => 'Turk Plast Premium Water Tank',              'dimensions' => '500L - 2000L', 'price' => 'Call for Price'],
            ['capacity' => 'TP Tank Plus Series',                        'dimensions' => '500L - 1500L', 'price' => 'Call for Price'],
            ['capacity' => 'Prime Master Overhead Tank',                'dimensions' => '400L - 2000L', 'price' => 'Call for Price'],
            ['capacity' => 'Popular Water Tank (Rotomolded)',            'dimensions' => '500L - 2500L', 'price' => 'Call for Price'],
        ],
        'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! I want to inquire about Overhead Plastic Water Tanks (Dura, Turk Plast, Popular, Prime Master).'
    ],

    // --- WATER GEYSERS & HEATERS ---
            'instant-gas-water-heater-geyser' => [
                'title'       => 'Instant Gas Water Heater Geyser Series',
                'badge'       => 'Heavy-Duty Copper Exchanger',
                'description' => 'Energy-efficient instant gas water heaters providing continuous hot water on demand with zero storage standby heat loss.',
                'images'      => [
                    ['thumb' => asset('storage/products/instant-gas-geyser-1.webp'), 'full' => asset('storage/products/instant-gas-geyser-1.webp'), 'alt' => 'SABRO Home Appliances View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-2.webp'), 'full' => asset('storage/products/instant-gas-geyser-2.webp'), 'alt' => 'Instant Water Heater S-5XL Golden Fuji Gyeser View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-3.webp'), 'full' => asset('storage/products/instant-gas-geyser-3.webp'), 'alt' => 'SEH-15 STAR SERIES ELECTRIC WATER HEATER SUPER ASIA View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-4.webp'), 'full' => asset('storage/products/instant-gas-geyser-4.webp'), 'alt' => 'Instant Water Heater S-4XL Golden Fuji Gyeser View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-5.webp'), 'full' => asset('storage/products/instant-gas-geyser-5.webp'), 'alt' => 'Instanio Series Sabro Electric Geyser 40 LTR View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-6.webp'), 'full' => asset('storage/products/instant-gas-geyser-6.webp'), 'alt' => 'Instant Water Heater S-3XL Golden Fuji Gyeser LTR View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-7.webp'), 'full' => asset('storage/products/instant-gas-geyser-7.webp'), 'alt' => 'SEH-10 STAR SERIES ELECTRIC WATER HEATER SUPER ASIA View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-8.webp'), 'full' => asset('storage/products/instant-gas-geyser-8.webp'), 'alt' => 'Instanio Series Sabro Electric Geyser 25 LTR View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-9.webp'), 'full' => asset('storage/products/instant-gas-geyser-9.webp'), 'alt' => 'Instant Water Heater S-2XL Golden Fuji Gyeser View'],
                    ['thumb' => asset('storage/products/instant-gas-geyser-10.webp'), 'full' => asset('storage/products/instant-gas-geyser-10.webp'), 'alt' => 'Instant Water Heater S-1XL Golden Fuji Gyeser View'],
                ],
                'specs' => [
                    'Exchanger Type'  => 'Oxygen-Free Heavy Copper Heat Exchanger',
                    'Ignition Type'   => 'Automatic Battery Ignition (Zero Water Pressure Start)',
                    'Safety Features' => 'Overheat Protection, Flameout Sensor, 20-Min Timer',
                ],
                'variants' => [
                    ['capacity' => '6 Liters / Min Compact Instant Geyser',   'dimensions' => 'Single Tap Unit', 'price' => 'Call for Price'],
                    ['capacity' => '8 Liters / Min Medium Family Geyser',    'dimensions' => 'Shower Unit',     'price' => 'Call for Price'],
                    ['capacity' => '10 Liters / Min Heavy-Duty Dual Outlet', 'dimensions' => 'Multi-Shower',    'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! I want to inquire about Instant Gas Water Heater Geysers.'
            ],
            'electric-water-heater-geyser' => [
                'title' => 'Electric Storage Water Heater Geyser Series',
                'badge' => 'High-Density PUF Insulation',
                'description' => 'Heavy-duty electric storage water geysers featuring rust-proof enameled tanks and Italian heating elements.',
                'images' => [
                    ['thumb' => asset('storage/products/electric-water-geyser.webp'), 'full' => asset('storage/products/electric-water-geyser.webp'), 'alt' => 'Electric Geyser View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-1.webp'), 'full' => asset('storage/products/electric-water-geyser-1.webp'), 'alt' => 'ALPHA Fast Electric Water Heater AWH-15L View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-2.webp'), 'full' => asset('storage/products/electric-water-geyser-2.webp'), 'alt' => 'MEH-30 MEGA SERIES 30 Liters SUPER ASIA ELECTRIC WATER HEATER View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-3.webp'), 'full' => asset('storage/products/electric-water-geyser-3.webp'), 'alt' => 'Digital Dura Series Sabro Electric Geyser 80 LTR View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-4.webp'), 'full' => asset('storage/products/electric-water-geyser-4.webp'), 'alt' => 'Mr Warmer Series Sabro Electric Geyser 80 LTR View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-5.webp'), 'full' => asset('storage/products/electric-water-geyser-5.webp'), 'alt' => 'Digital Dura Series Sabro Electric Geyser 60 LTR View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-6.webp'), 'full' => asset('storage/products/electric-water-geyser-6.webp'), 'alt' => 'Mr Warmer Series Sabro Electric Geyser 60 LTR View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-7.webp'), 'full' => asset('storage/products/electric-water-geyser-7.webp'), 'alt' => 'Mr Warmer Series Sabro Electric Geyser 50 LTR View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-8.webp'), 'full' => asset('storage/products/electric-water-geyser-8.webp'), 'alt' => 'EH-670 65 Liter Super Asia Electric Water Heater View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-9.webp'), 'full' => asset('storage/products/electric-water-geyser-9.webp'), 'alt' => 'Electric Water Heater GF 50 Liters Golden Fuji Gyesers View'],
                    ['thumb' => asset('storage/products/electric-water-geyser-11.webp'), 'full' => asset('storage/products/electric-water-geyser-11.webp'), 'alt' => 'Mr Warmer Series Sabro Electric Geyser 40 LTR View'],

                ],
                'specs' => [
                    'Element Type'    => 'Italian Copper Heating Element',
                    'Tank Protection' => 'Glass-Lined Enameled Steel Tank with Magnesium Anode',
                    'Insulation'      => 'High-Density PUF Insulation (Keeps Water Hot 24+ Hours)',
                ],
                'variants' => [
                    ['capacity' => '30 Liters Electric Storage Geyser',  'dimensions' => 'Compact Family', 'price' => 'Call for Price'],
                    ['capacity' => '50 Liters Electric Storage Geyser',  'dimensions' => 'Standard Family', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Electric Geysers.'
            ],
            'gas-geyser' => [
                'title' => 'Conventional Storage Gas Geyser',
                'badge' => 'Heavy Gauge Storage Tank',
                'description' => 'Heavy-duty galvanized gas storage geysers for continuous high-volume hot water supply during winter months.',
                'images' => [
                    ['thumb' => asset('storage/products/gas-geyser-1.webp'), 'full' => asset('storage/products/gas-geyser-1.webp'), 'alt' => 'GEH 855 Ai Auto Ignition Heavy Gauge Super Asia Gas and Electric Water Heater View'],
                    ['thumb' => asset('storage/products/gas-geyser-2.webp'), 'full' => asset('storage/products/gas-geyser-2.webp'), 'alt' => 'GEH 735 Ai Auto Ignition Heavy Gauge Super Asia Gas and Electric Water Heater View'],
                    ['thumb' => asset('storage/products/gas-geyser-3.webp'), 'full' => asset('storage/products/gas-geyser-3.webp'), 'alt' => 'Sabro Electric Gas Geyser 50 Gallons View'],
                    ['thumb' => asset('storage/products/gas-geyser-4.webp'), 'full' => asset('storage/products/gas-geyser-4.webp'), 'alt' => 'GEH 730 Ai Auto Ignition Heavy Gauge Super Asia Gas and Electric Water Heater View'],
                    ['thumb' => asset('storage/products/gas-geyser-5.webp'), 'full' => asset('storage/products/gas-geyser-5.webp'), 'alt' => 'Sabro Gas Geyser 50 Gallons View'],
                    ['thumb' => asset('storage/products/gas-geyser-6.webp'), 'full' => asset('storage/products/gas-geyser-6.webp'), 'alt' => 'Sabro Electric Gas Geyser 35 Gallons View'],
                    ['thumb' => asset('storage/products/gas-geyser-7.webp'), 'full' => asset('storage/products/gas-geyser-7.webp'), 'alt' => 'GEH 725 Ai Auto Ignition Heavy Gauge Super Asia Gas and Electric Water Heater View'],
                    ['thumb' => asset('storage/products/gas-geyser-8.webp'), 'full' => asset('storage/products/gas-geyser-8.webp'), 'alt' => 'GEH 720Ai Auto Ignition Heavy Gauge Super Asia Gas and Electric Water Heater View'],
                    ['thumb' => asset('storage/products/gas-geyser-9.webp'), 'full' => asset('storage/products/gas-geyser-9.webp'), 'alt' => 'Sabro Electric Gas Geyser 25 Gallons View'],
                    ['thumb' => asset('storage/products/gas-geyser-10.webp'), 'full' => asset('storage/products/gas-geyser-10.webp'), 'alt' => 'Sabro Gas Geyser 35 Gallons View'],
                    ['thumb' => asset('storage/products/gas-geyser-11.webp'), 'full' => asset('storage/products/gas-geyser-11.webp'), 'alt' => 'Sabro Electric Gas Geyser 15 Gallons View'],
                ],
                'specs' => [
                    'Tank Material' => 'Heavy Gauge Galvanized Sheet Steel (X-Ray Welded)',
                    'Burner Type'   => 'Cast Iron Main Burner with Pilot Assembly',
                    'Safety Valve'  => 'Temperature & Pressure Safety Release Valve Included',
                ],
                'variants' => [
                    ['capacity' => '30 Gallon Storage Gas Geyser', 'dimensions' => 'Medium Household', 'price' => 'Call for Price'],
                    ['capacity' => '35 Gallon Heavy Duty Gas Geyser', 'dimensions' => 'Standard Household', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Gas Geysers.'
            ],
            'eco-power-watt-control-solar-water-heaters' => [
                'title' => 'Eco Power Watt Control & Solar Water Heaters',
                'badge' => 'Solar & Watt Control Hybrid',
                'description' => 'Energy-saving hybrid solar water heating systems equipped with variable watt-control electric backup technology.',
                'images' => [
                    ['thumb' => asset('storage/products/solar-water-heater.webp'), 'full' => asset('storage/products/solar-water-heater.webp'), 'alt' => 'Solar Water Heater View'],
                ],
                'specs' => [
                    'Collector Type' => 'Vacuum Glass Tubes with Selective Coating',
                    'Backup System'  => 'Watt-Control Adjustable Electric Heating Element',
                    'Thermal Loss'   => 'Under 5°C Heat Loss per 24 Hours',
                ],
                'variants' => [
                    ['capacity' => '150 Liters Solar Water Heater System', 'dimensions' => 'Residential Roof', 'price' => 'Call for Price'],
                ],
                'whatsapp_msg' => 'Assalam-o-Alaikum Rathore Hardware! Inquiry about Solar Water Heaters.'
            ],
        ];

        if (!isset($showcaseData[$slug])) {
            abort(404, 'Product showcase or category not found.');
        }

        $item = $showcaseData[$slug];

        return view('product-detail-showcase', compact('item'));
    }

    /**
     * Load active products for homepage category filtering
     */
    public function loadCategoryProducts($slug)
    {
        $category = DB::table('categories')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$category) {
            return response()->json(['products' => []], 404);
        }

        // Include this category, its children and grandchildren.
        $categoryIds = collect([$category->id]);

        $childIds = DB::table('categories')
            ->where('parent_id', $category->id)
            ->where('is_active', true)
            ->pluck('id');

        $categoryIds = $categoryIds->merge($childIds);

        if ($childIds->isNotEmpty()) {
            $grandchildIds = DB::table('categories')
                ->whereIn('parent_id', $childIds)
                ->where('is_active', true)
                ->pluck('id');

            $categoryIds = $categoryIds->merge($grandchildIds);
        }

        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->leftJoin('categories as parent', 'c.parent_id', '=', 'parent.id')
            ->leftJoin('categories as grandparent', 'parent.parent_id', '=', 'grandparent.id')
            ->whereIn('p.category_id', $categoryIds)
            ->where('p.is_active', true)
            ->when(request()->filled('search'), function ($query) {
                $search = trim(request('search'));

                $query->where(function ($q) use ($search) {
                    $q->where('p.name', 'like', "%{$search}%")
                        ->orWhere('p.brand', 'like', "%{$search}%")
                        ->orWhere('p.description', 'like', "%{$search}%")
                        ->orWhere('c.name', 'like', "%{$search}%");
                });
            })
            ->orderBy('p.name')
            ->select(
                'p.id',
                'p.name',
                'p.slug',
                'p.sku',
                'p.brand',
                'p.description',
                'p.image_path',
                'p.unit',
                'p.price',
                'c.name as category_name',
                'c.slug as category_slug',
                'parent.slug as parent_slug',
                'grandparent.slug as grandparent_slug'
            )
            ->paginate(24)
            ->through(function ($product) {
                $product->image_url = $product->image_path
                    ? \App\Support\ProductImage::resolve($product->image_path)
                    : null;

                return $product;
            });

        return response()->json([
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
            ],
        ]);
    }
}
