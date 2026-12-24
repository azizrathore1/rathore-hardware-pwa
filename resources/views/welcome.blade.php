<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Primary Meta Tags -->
        <title>Rathore Hardware &amp; Sanitary Store | Kunjah, Gujrat</title>
        <meta name="title" content="Rathore Hardware &amp; Sanitary Store | Kunjah, Gujrat">
        <meta name="description" content="Quality PVC &amp; PPRC pipes, Master sanitary fittings, plumbing valves, electrical supplies, hardware and tools at Rathore Hardware in Kunjah, Gujrat. Contact for rates and direct WhatsApp quotes.">
        <meta name="keywords" content="Rathore Hardware Kunjah, Sanitary Store Kunjah, PVC pipes Gujrat, PPRC fittings, Master taps, hardware shop Kunjah">
        <meta name="robots" content="index, follow">
        <meta name="theme-color" content="#174c38">

        <!-- Open Graph / WhatsApp / Facebook Share Tags -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:title" content="Rathore Hardware &amp; Sanitary Store | Kunjah, Gujrat">
        <meta property="og:description" content="Your trusted local store for sanitary fittings, PVC/PPRC pipes, electrical tools, and hardware supplies in Kunjah. Request direct WhatsApp quotes!">
        <meta property="og:image" content="{{ asset('images/rathore-hardware-og.png') }}">

        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url('/') }}">
        <meta name="twitter:title" content="Rathore Hardware &amp; Sanitary Store | Kunjah">
        <meta name="twitter:description" content="Quality plumbing, sanitary, and hardware supplies in Kunjah, Gujrat. Direct WhatsApp ordering available.">
        <meta name="twitter:image" content="{{ asset('images/rathore-hardware-og.png') }}">
        <link rel="manifest" href="{{ asset('manifest.json') }}">

        <!-- Local Business Structured Data (JSON-LD Schema for Google) -->
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@type": "HardwareStore",
          "name": "Rathore Hardware & Sanitary Store",
          "image": "{{ asset('images/rathore-hardware-og.png') }}",
          "@id": "{{ url('/') }}",
          "url": "{{ url('/') }}",
          "telephone": "+923338401850",
          "priceRange": "₨₨",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Larri Adda",
            "addressLocality": "Kunjah",
            "addressRegion": "Punjab",
            "postalCode": "50800",
            "addressCountry": "PK"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": 32.5311,
            "longitude": 74.0267
          },
          "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
              "Monday",
              "Tuesday",
              "Wednesday",
              "Thursday",
              "Friday",
              "Saturday"
            ],
            "opens": "08:00",
            "closes": "20:30"
          },
          "sameAs": [
            "https://wa.me/923338401850"
          ]
        }
        </script>

        <!-- Load custom CSS and JS -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <script src="{{ asset('js/app.js') }}" defer></script>
        <!-- Swiper.js CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <!-- Product Slider CSS & JS -->
        <link rel="stylesheet" href="{{ asset('css/slider.css') }}">
        <script src="{{ asset('js/slider.js') }}" defer></script>
        <style>
            .brandSwiper {
                padding: 10px 5px 20px 5px;
            }
            .brand-slide-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 16px 10px;
                text-align: center;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                height: 90px;
                transition: all 0.2s ease-in-out;
            }
            .brand-slide-card:hover {
                border-color: #174c38;
                transform: translateY(-3px);
                box-shadow: 0 6px 14px rgba(23, 76, 56, 0.12);
            }
            .brand-slide-card img {
                max-height: 45px;
                max-width: 85%;
                object-fit: contain;
            }
            .brand-subtext {
                font-size: 10px;
                font-weight: 600;
                color: #64748b;
                margin-top: 6px;
                text-transform: uppercase;
            }

            /* Category Filter Pills & Subcategory Chips */
            .cat-pill {
                background: #ffffff;
                border: 1px solid #cbd5e1;
                color: #334155;
                padding: 10px 18px;
                border-radius: 25px;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .cat-pill:hover, .cat-pill.active {
                background: #174c38;
                color: #ffffff;
                border-color: #174c38;
            }
            .subcat-chip {
                background: #ffffff;
                border: 1px solid #86efac;
                color: #14532d;
                padding: 6px 14px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .subcat-chip:hover, .subcat-chip.active {
                background: #166534;
                color: #ffffff;
                border-color: #166534;
            }
        </style>
    </head>
<body>
        <!-- Top Announcement Bar -->
        <div class="top-bar">
            Your local store for hardware, plumbing and sanitary supplies in Kunjah
        </div>

        <!-- Header / Brand Bar -->
        <header class="header">
            <div class="header-inner">

                <a class="brand" href="{{ url('/') }}">
                    <div class="brand-icon">
                        <img src="{{ asset('images/rathore-hardware-og.png') }}"
                             alt="Rathore Hardware & Sanitary"
                             class="img-fluid rounded">
                    </div>

                    <div>
                        <div class="brand-name">Rathore Hardware</div>
                        <div class="brand-location">
                            Sanitary &amp; Building Supplies &middot; Kunjah, Gujrat
                        </div>
                    </div>
                </a>

                <div style="display: flex; gap: 10px; align-items: center;">
                    @auth
                        <a class="header-link"
                           href="{{ route('dashboard') }}"
                           style="background: #174c38; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-weight: 500;">
                            Admin Dashboard
                        </a>
                    @endauth

                    <a href="https://wa.me/923338401850?text={{ urlencode('Assalam-o-Alaikum Rathore Hardware! I would like to inquire about product prices and quotations.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="header-link"
                       style="background: #25D366; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                        Request Quote 💬
                    </a>
                </div>

            </div>

            <nav class="main-navigation" aria-label="Main navigation">
                <a href="{{ url('/') }}">Home</a>
                <a href="#products">Products</a>
                <a href="#about">About Us</a>
                <a href="#contact">Contact Us</a>
            </nav>

        </header>
        <!-- Main Content Area -->
        <main class="container">
        <!-- Hero Section -->
        <section class="hero">
            <div>
                <span class="eyebrow">WELCOME TO RATHORE HARDWARE</span>

                <h1>Welcome to Rathore Hardware &amp; Sanitary Store</h1>
                <p>
                    Quality sanitary, plumbing, hardware and building materials,
                    right here in Kunjah.
                    From bathroom renovation to home construction and everyday
                    repairs, we help you find the right products at fair prices.
                    Visit us at Larri Adda, Kunjah, or message us on WhatsApp
                    for product inquiries and quotations.
                </p>

                <div class="hero-buttons">
                    <a class="button button-yellow" href="#products">
                     Browse Products
                    </a>

                    <a class="button button-light"
                       href="https://wa.me/923338401850"
                       target="_blank"
                       rel="noopener noreferrer">
                        WhatsApp Us
                    </a>
                </div>
            </div>
            <div class="hero-symbol" aria-hidden="true">
                🛠️
            </div>
        </section>

        <!-- Product Search Section -->
        <section class="search-section" aria-label="Product search">
            <div class="search-box">
                <input
                    id="storefront-search"
                    type="search"
                    placeholder="Search pipes, fittings, sanitary items, brands..."
                    aria-label="Search products"
                    autocomplete="off"
                >
                <button class="button button-yellow" id="clear-search-btn" style="display: none;" onclick="clearStorefrontSearch()">Clear</button>
            </div>
        </section>

        <!-- Categories & Subcategories Filter Section -->
            <section class="section" id="categories">
                <div class="section-heading">
                    <div>
                        <h2>Shop by Category</h2>
                        <p>Find the supplies you need. Click a main category or narrow down with subcategories.</p>
                    </div>
                </div>

                <!-- Main Parent Category Filter Pills -->
                <!-- Replace JS <button> tags with direct dynamic <a> route links -->
                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                    <button type="button" id="pill-all" class="cat-pill active" onclick="selectMainCategory('all')">
                        📦 All Supplies
                    </button>
                    <button type="button" id="pill-sanitary" class="cat-pill" onclick="selectMainCategory('sanitary')">
                        🚿 Sanitary Ware
                    </button>
                    <button type="button" id="pill-pvc-pipes" class="cat-pill" onclick="selectMainCategory('pvc-pipes')">
                        🔵 PVC Pipes
                    </button>

                    <button type="button" id="pill-pvc-fittings" class="cat-pill" onclick="selectMainCategory('pvc-fittings')">
                        🔩 PVC Fittings
                    </button>
                    <button type="button" id="pill-pprc-pipes" class="cat-pill" onclick="selectMainCategory('pprc-pipes')">
                        🟢 PPRC Pipes
                    </button>

                    <button type="button" id="pill-pprc-fittings" class="cat-pill" onclick="selectMainCategory('pprc-fittings')">
                        🔩 PPRC Fittings
                    </button>
                    <button type="button" id="pill-plumbing-fittings" class="cat-pill" onclick="selectMainCategory('plumbing-fittings')">
                        🔧 Plumbing &amp; Valves
                    </button>
                    <button type="button" id="pill-water-tanks" class="cat-pill" onclick="selectMainCategory('water-tanks')">
                        🪣 Water Tanks &amp; Storage
                    </button>
                    <button type="button" id="pill-water-heaters-geysers" class="cat-pill" onclick="selectMainCategory('water-heaters-geysers')">
                        🔥 Water Heaters &amp; Geysers
                    </button>
                    <button type="button" id="pill-hardware" class="cat-pill" onclick="selectMainCategory('hardware')">
                        🔨 Hardware
                    </button>
                    <button type="button" id="pill-tools" class="cat-pill" onclick="selectMainCategory('tools')">
                        🛠️ Tools
                    </button>
                    <button type="button" id="pill-electrical" class="cat-pill" onclick="selectMainCategory('electrical')">
                        ⚡ Electrical
                    </button>
                </div>

                <!-- Interactive Sanitary Subcategories Bar (With Image Cards) -->
                <div id="sanitary-subcategories-bar" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #166534; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🚿 Explore Sanitary &amp; Kitchen Ranges
                    </div>

                    <div class="subcat-grid">
                        <a href="{{ route('category.show', 'one-piece-basin') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/one-piece-basin.webp') }}" alt="One Piece Basin" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Basin';" />
                            </div>
                            <span>One Piece Basin</span>
                        </a>

                        <a href="{{ route('category.show', 'basin-pedestal') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/basin-pedestal.webp') }}" alt="Basin Pedestal" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Pedestal';" />
                            </div>
                            <span>Basin Pedestal</span>
                        </a>

                        <a href="{{ route('category.show', 'one-piece-commode') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/one-piece-commode.webp') }}" alt="One Piece Commode" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Commode';" />
                            </div>
                            <span>One Piece Commode</span>
                        </a>

                        <a href="{{ route('category.show', 'wall-hang-range') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/wall-hang-range.webp') }}" alt="Wall Hang Range" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Wall+Hang';" />
                            </div>
                            <span>Wall Hang Range</span>
                        </a>

                        <a href="{{ route('category.show', 'vanity-platinum-range') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/vanity-platinum-range.webp') }}" alt="Vanity Platinum Range" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Vanity';" />
                            </div>
                            <span>Vanity Platinum Range</span>
                        </a>

                        <a href="{{ route('category.show', 'orissa-range') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/orissa-range.webp') }}" alt="Orissa Range" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Orissa';" />
                            </div>
                            <span>Orissa Range</span>
                        </a>

                        <a href="{{ route('category.show', 'shower-set') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/shower-set.webp') }}" alt="Shower Set" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Shower';" />
                            </div>
                            <span>Shower Set</span>
                        </a>

                        <a href="{{ route('category.show', 'bathroom-accessories') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/bathroom-accessories.webp') }}" alt="Bathroom Accessories" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Accessories';" />
                            </div>
                            <span>Bathroom Accessories</span>
                        </a>

                        <a href="{{ route('category.show', 'bib-cock-range') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/bib-cock-range.webp') }}" alt="Bib Cock Range" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Bib+Cock';" />
                            </div>
                            <span>Bib Cock Range</span>
                        </a>

                        <a href="{{ route('category.show', 'vanity-mixer-range') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/vanity-mixer-range.webp') }}" alt="Vanity Mixer Range" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Vanity+Mixer';" />
                            </div>
                            <span>Vanity Mixer Range</span>
                        </a>

                        <a href="{{ route('category.show', 'sink-mixer-range') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/sink-mixer-range.webp') }}" alt="Sink Mixer Range" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Sink+Mixer';" />
                            </div>
                            <span>Sink Mixer Range</span>
                        </a>

                        <!-- Newly Added Kitchen Hardware Subcategories -->
                        <a href="{{ route('category.show', 'single-bowl-hand-made-kitchen-sink') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/single-bowl-handmade-sink-black.webp') }}" alt="Single Bowl Hand Made Kitchen Sink" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Single+Bowl+Sink';" />
                            </div>
                            <span>Single Bowl Hand Made Sink</span>
                        </a>

                        <a href="{{ route('category.show', 'double-bowl-hand-made-kitchen-sink') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/double-bowl-handmade-sink-black.webp') }}" alt="Double Bowl Hand Made Kitchen Sink" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Double+Bowl+Sink';" />
                            </div>
                            <span>Double Bowl Hand Made Sink</span>
                        </a>

                        <a href="{{ route('category.show', 'kitchen-accessories') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/kitchen-counter-dish-drainer.webp') }}" alt="Kitchen Accessories" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Kitchen+Accessories';" />
                            </div>
                            <span>Kitchen Accessories</span>
                        </a>

                        <a href="{{ route('category.show', 'kitchen-hood') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/super-asia-hood-sa701.webp') }}" alt="Kitchen Hood" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Kitchen+Hood';" />
                            </div>
                            <span>Kitchen Hood</span>
                        </a>
                    </div>
                </div>

                <!-- PVC Subcategories Bar -->
                <div id="pvc-subcategories-bar" style="display: none; background: #f0f9ff; border: 1px solid #bae6fd; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #0369a1; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                       🔵 Explore PVC Pipe Ranges
                    </div>

                    <!-- PVC Pipe Brand Showcase -->
                    <div style="background: #ffffff; border: 1px solid #dbeafe; border-radius: 12px; padding: 16px; margin-bottom: 18px;">
                        <div style="font-size: 13px; font-weight: 700; color: #1e40af; margin-bottom: 12px;">
                            AVAILABLE PVC PIPE BRANDS — ASK FOR DETAILS
                        </div>

                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px;">

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/plaso.png') }}" alt="PLASCO" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">PLASCO</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Popular-Pipe.png') }}" alt="Popular Pipe" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Popular Pipe</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Turk-Plast.png') }}" alt="Turk Plast" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Turk Plast</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <span style="font-size: 18px; font-weight: 700; color: #374151;">JAMIL</span>
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">PVC Pipes</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <span style="font-size: 18px; font-weight: 700; color: #374151;">NAWAB</span>
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">PVC Pipes</span>
                            </div>

                        </div>

                        <p style="font-size: 12px; color: #4b5563; text-align: center; margin: 14px 0 0;">
                            Looking for a particular brand? Contact us or visit Rathore Hardware &amp; Sanitary Store, Kunjah, for details and availability.
                        </p>
                    </div>
                    <!-- End PVC Pipe Brand Showcase -->

                    <div class="subcat-grid">
                        <a href="{{ route('category.show', 'pvc-drainage-pipes') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pvc-drainage-pipes.JFIF') }}" alt="Drainage Pipes" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=PVC+Pipes';" />
                            </div>
                            <span>Drainage Pipes</span>
                        </a>

                    </div>

                </div>

                <!-- PVC Fittings Subcategories Bar -->
                <div id="pvc-fittings-subcategories-bar" style="display: none; background: #fff7ed; border: 1px solid #fed7aa; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #c2410c; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🔩 Explore PVC Fitting Ranges
                    </div>

                    <!-- PVC Fittings Brand Showcase -->
                    <div style="background: #ffffff; border: 1px solid #fed7aa; border-radius: 12px; padding: 16px; margin-bottom: 18px;">
                        <div style="font-size: 13px; font-weight: 700; color: #c2410c; margin-bottom: 12px;">
                            PVC FITTINGS BRANDS — ASK FOR DETAILS
                        </div>

                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px;">

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/plaso.png') }}" alt="PLASCO" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">PLASCO</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/burj.jfif') }}" alt="Burj" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Burj</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/accufit1.jpg') }}" alt="Accufit" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Accufit</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Dura-Flow1.png') }}" alt="Dura-Flow" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Dura-Flow</span>
                            </div>

                        </div>

                        <p style="font-size: 12px; color: #4b5563; text-align: center; margin: 14px 0 0;">
                            Looking for a particular PVC fitting brand? Contact us or visit Rathore Hardware &amp; Sanitary Store, Kunjah, for details and availability.
                        </p>
                    </div>
                    <!-- End PVC Fittings Brand Showcase -->
                    <div class="subcat-grid">

                        <a href="{{ route('category.show', ['slug' => 'pvc-elbows-bends']) }}"
                           class="subcat-card">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pvc-elbows-bends.jpg') }}"
                                     alt="Elbows & Bends">
                            </div>
                            <span>Elbows &amp; Bends</span>
                        </a>

                        <a href="{{ route('category.show', ['slug' => 'pvc-tees-y-sockets']) }}"
                           class="subcat-card">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pvc-tees-y-sockets.jpg') }}"
                                     alt="Tees & Y-Sockets">
                            </div>
                            <span>Tees &amp; Y-Sockets</span>
                        </a>

                        <a href="{{ route('category.show', ['slug' => 'pvc-traps-waste']) }}"
                           class="subcat-card">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pvc-traps-waste.JFIF') }}"
                                     alt="P-Traps & Waste">
                            </div>
                            <span>P-Traps &amp; Waste</span>
                        </a>

                        <a href="{{ route('category.show', ['slug' => 'pvc-sockets-reducers']) }}"
                           class="subcat-card">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pvc-solvents-cement.JFIF') }}"
                                     alt="Sockets & Reducers">
                            </div>
                            <span>Sockets &amp; Reducers</span>
                        </a>

                    </div>
                </div>

                <!-- PPRC Subcategories Bar -->
                <div id="pprc-subcategories-bar" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 14px; margin-bottom: 25px;">

                    <div style="font-size: 13px; font-weight: 700; color: #15803d; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🟢 Explore PPRC Pipe Ranges
                    </div>

                    <!-- PPRC Pipe Brand Showcase -->
                    <div style="background: #ffffff; border: 1px solid #bbf7d0; border-radius: 12px; padding: 16px; margin-bottom: 18px;">

                        <div style="font-size: 13px; font-weight: 700; color: #15803d; margin-bottom: 12px;">
                            AVAILABLE PPRC PIPE BRANDS — ASK FOR DETAILS
                        </div>

                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px;">

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Rolex-Master.jfif') }}" alt="Rolex Master" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Rolex Master</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Popular1.png') }}" alt="Popular" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Popular</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Turk-Plast1.png') }}" alt="Turk-Plast" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Turk-Plast</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/accufit2.jpg') }}" alt="Accufit" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Accufit</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/PLASCO.jpg') }}" alt="PLASCO" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">PLASCO</span>
                            </div>

                        </div>

                        <p style="font-size: 12px; color: #4b5563; text-align: center; margin: 14px 0 0;">
                            Looking for a particular PPRC pipe brand? Contact us or visit Rathore Hardware &amp; Sanitary Store, Kunjah, for details and availability.
                        </p>
                    </div>
                    <!-- End PPRC Pipe Brand Showcase -->


                    <!-- PPRC Pipe Subcategory Cards -->
                    <div class="subcat-grid">
                        <!-- All PPRC Pipes -->
                        <a href="{{ route('category.show', 'pprc-pipes') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pprc-water-pipes.JFIF') }}" alt="All PPRC Pipes" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=PPRC+Pipes';" />
                            </div>
                            <span>All PPRC Pipes</span>
                        </a>
                        <!-- PN-16 Pipes -->
                        <a href="{{ route('category.show', 'pprc-pn16-pipes') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ \App\Support\ProductImage::resolve('products/plasco-pprc-pipe-pn-16-20mm') }}"
                                     alt="PPRC PN-16 Pipes"
                                     onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';" />
                            </div>
                            <span>PN-16 Pipes</span>
                        </a>

                        <!-- PN-20 Pipes -->
                        <a href="{{ route('category.show', 'pprc-pn20-pipes') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ \App\Support\ProductImage::resolve('products/plasco-pprc-pipe-pn-20-20mm') }}"
                                     alt="PPRC PN-20 Pipes"
                                     onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';" />
                            </div>
                            <span>PN-20 Pipes</span>
                        </a>

                        <!-- PN-25 Pipes -->
                        <a href="{{ route('category.show', 'pprc-pn25-pipes') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ \App\Support\ProductImage::resolve('products/plasco-pprc-pipe-pn-25-20mm') }}"
                                     alt="PPRC PN-25 Pipes"
                                     onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';" />
                            </div>
                            <span>PN-25 Pipes</span>
                        </a>

                    </div>
                    <!-- End PPRC Pipe Subcategory Cards -->

                </div>

                <!-- PPRC Fittings Subcategories -->
                <div id="pprc-fittings-subcategories-bar" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 14px; margin-bottom: 25px;">

                    <div style="font-size: 13px; font-weight: 700; color: #15803d; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🟢 Explore PPRC Fitting Ranges
                    </div>

                    <div style="background: #ffffff; border: 1px solid #bbf7d0; border-radius: 12px; padding: 16px; margin-bottom: 18px;">
                        <div style="font-size: 13px; font-weight: 700; color: #15803d; margin-bottom: 12px;">
                            AVAILABLE PPRC FITTINGS BRANDS — ASK FOR DETAILS
                        </div>

                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px;">

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Rolex-Master.jfif') }}" alt="Rolex Master" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Rolex Master</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Popular1.png') }}" alt="Popular" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Popular</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/Turk-Plast1.png') }}" alt="Turk-Plast" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Turk-Plast</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/accufit2.jpg') }}" alt="Accufit" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">Accufit</span>
                            </div>

                            <div style="width: 125px; min-height: 85px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('images/brands/PLASCO.jpg') }}" alt="PLASCO" style="width: 100%; height: 48px; object-fit: contain;">
                                <span style="font-size: 12px; font-weight: 700; margin-top: 5px;">PLASCO</span>
                            </div>

                        </div>

                        <p style="font-size: 12px; color: #4b5563; text-align: center; margin: 14px 0 0;">
                            Looking for a particular PPRC fitting brand? Contact us or visit Rathore Hardware &amp; Sanitary Store, Kunjah, for details and availability.
                        </p>
                    </div>
                    <!-- End PPRC Fittings Brand Showcase -->


                    <div class="subcat-grid">

                        <a href="{{ route('category.show', 'pprc-sockets-elbows') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pprc-sockets-elbows.jpg') }}" alt="Sockets & Elbows" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Sockets';" />
                            </div>
                            <span>Sockets &amp; Elbows</span>
                        </a>

                        <a href="{{ route('category.show', 'pprc-threaded-fittings') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pprc-threaded-fittings.JFIF') }}" alt="Threaded Fittings" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Threaded';" />
                            </div>
                            <span>Threaded Fittings</span>
                        </a>

                        <a href="{{ route('category.show', 'pprc-valves-stopcocks') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/pprc-valves-stopcocks.JFIF') }}" alt="Valves & Stopcocks" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Valves';" />
                            </div>
                            <span>Valves &amp; Stopcocks</span>
                        </a>

                    </div>
                </div>
                <!-- End PPRC Fittings Subcategories -->

                <!-- Plumbing & Valves Subcategories Bar -->
                <div id="plumbing-subcategories-bar" style="display: none; background: #fff7ed; border: 1px solid #fed7aa; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #c2410c; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🔧 Explore Plumbing &amp; Valve Ranges
                    </div>
                    <div class="subcat-grid">
                        <a href="{{ route('category.show', 'gate-ball-valves') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/gate-ball-valves.JFIF') }}" alt="Gate & Ball Valves" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Valves';" />
                            </div>
                            <span>Gate &amp; Ball Valves</span>
                        </a>
                        <a href="{{ route('category.show', 'gi-brass-fittings') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/gi-brass-fittings.JFIF') }}" alt="GI & Brass Fittings" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=GI+Fittings';" />
                            </div>
                            <span>GI &amp; Brass Fittings</span>
                        </a>
                        <a href="{{ route('category.show', 'check-foot-valves') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/check-foot-valves.webp') }}" alt="Check & Foot Valves" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=NRV+Valves';" />
                            </div>
                            <span>Check &amp; Foot Valves</span>
                        </a>
                        <a href="{{ route('category.show', 'tank-float-valves') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/tank-float-valves.JFIF') }}" alt="Tank Float Valves" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Float+Valves';" />
                            </div>
                            <span>Tank Float Valves</span>
                        </a>
                        <a href="{{ route('category.show', 'flexible-connection-hoses') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/flexible-connection-hoses.jpg') }}" alt="Flexible Connection Hoses" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Hoses';" />
                            </div>
                            <span>Flexible Hoses</span>
                        </a>
                        <a href="{{ route('category.show', 'teflon-tape-sealants') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/teflon-tape-sealants.JFIF') }}" alt="Teflon Tape & Sealants" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Teflon';" />
                            </div>
                            <span>Teflon &amp; Sealants</span>
                        </a>
                    </div>
                </div>

                <!-- Water Tanks Subcategories Bar -->
                <div id="watertanks-subcategories-bar" style="display: none; background: #f0f9ff; border: 1px solid #bae6fd; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #0369a1; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🪣 Explore Water Tanks &amp; Accessories
                    </div>
                    <div class="subcat-grid">
                        <a href="{{ route('category.show', 'overhead-plastic-tanks') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/overhead-plastic-tanks.JFIF') }}" alt="Overhead Plastic Tanks" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Overhead+Tanks';" />
                            </div>
                            <span>Overhead Plastic Tanks</span>
                        </a>
                        <a href="{{ route('category.show', 'underground-water-tanks') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/underground-water-tanks.JFIF') }}" alt="Underground Water Tanks" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Underground';" />
                            </div>
                            <span>Underground Tanks</span>
                        </a>
                        <a href="{{ route('category.show', 'fiberglass-tanks') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/fiberglass-tanks.JFIF') }}" alt="Fiberglass Tanks" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Fiberglass';" />
                            </div>
                            <span>Fiberglass Tanks</span>
                        </a>
                        <a href="{{ route('category.show', 'tank-adapters-outlets') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/tank-adapters-outlets.JFIF') }}" alt="Tank Adapters & Outlets" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Tank+Adapters';" />
                            </div>
                            <span>Tank Outlets &amp; Connectors</span>
                        </a>
                        <a href="{{ route('category.show', 'automatic-level-controllers') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/automatic-level-controllers.JFIF') }}" alt="Automatic Level Controllers" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Level+Switches';" />
                            </div>
                            <span>Automatic Float Switches</span>
                        </a>
                    </div>
                </div>

                <!-- Hardware Subcategories Bar -->
                <div id="hardware-subcategories-bar" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #166534; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🔨 Explore Hardware Ranges
                    </div>

                    <div class="subcat-grid">

                        <!-- Bolts, Nuts & Washers -->
                        <a href="{{ route('category.show', 'bolts-nuts-washers') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/bolts-nuts-washers.jpg') }}" alt="Bolts, Nuts & Washers" />
                            </div>
                            <span>Bolts, Nuts &amp; Washers</span>
                        </a>

                        <!-- Screws -->
                        <a href="{{ route('category.show', 'screws') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/screws.jpg') }}" alt="Screws" />
                            </div>
                            <span>Screws</span>
                        </a>

                        <!-- Nails -->
                        <a href="{{ route('category.show', 'nails') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/nails.jpg') }}" alt="Nails" />
                            </div>
                            <span>Nails</span>
                        </a>

                        <!-- Wall Plugs & Anchors -->
                        <a href="{{ route('category.show', 'wall-plugs-anchors') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/wall-plugs-anchors.jpg') }}" alt="Wall Plugs & Anchors" />
                            </div>
                            <span>Wall Plugs &amp; Anchors</span>
                        </a>

                        <!-- Threaded Rods -->
                        <a href="{{ route('category.show', 'threaded-rods') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/threaded-rods.jpg') }}" alt="Threaded Rods" />
                            </div>
                            <span>Threaded Rods</span>
                        </a>

                        <!-- Hooks & U-Bolts -->
                        <a href="{{ route('category.show', 'hooks-u-bolts') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/hooks-u-bolts.jpg') }}" alt="Hooks & U-Bolts" />
                            </div>
                            <span>Hooks &amp; U-Bolts</span>
                        </a>

                        <!-- Existing Hardware Categories -->
                        <a href="{{ route('category.show', 'door-window-hardware') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/door-window-hardware.jpg') }}" alt="Door & Window Hardware" />
                            </div>
                            <span>Door &amp; Window Hardware</span>
                        </a>

                        <a href="{{ route('category.show', 'hand-tools') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/hand-tools.jpg') }}" alt="Hand Tools" />
                            </div>
                            <span>Hand Tools</span>
                        </a>

                        <a href="{{ route('category.show', 'general-hardware-accessories') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/general-hardware-accessories.jpg') }}" alt="General Hardware & Accessories" />
                            </div>
                            <span>General Hardware &amp; Accessories</span>
                        </a>

                    </div>
                </div>
                <!-- Tools Subcategories Bar -->
                <div id="tools-subcategories-bar" style="display: none; background: #fff7ed; border: 1px solid #fed7aa; padding: 20px; border-radius: 14px; margin-bottom: 25px;">

                    <div style="font-size: 13px; font-weight: 700; color: #9a3412; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🛠️ Explore Tools Ranges
                    </div>

                    <div class="subcat-grid">

                        <a href="{{ route('category.show', 'power-tools') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/power-tools.jpg') }}" alt="Power Tools" />
                            </div>
                            <span>Power Tools</span>
                        </a>

                        <a href="{{ route('category.show', 'drill-bits-hole-saws') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/drill-bits-hole-saws.jpg') }}" alt="Drill Bits & Hole Saws" />
                            </div>
                            <span>Drill Bits &amp; Hole Saws</span>
                        </a>

                        <a href="{{ route('category.show', 'cutting-grinding-accessories') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/cutting-grinding-accessories.jpg') }}" alt="Cutting & Grinding Accessories" />
                            </div>
                            <span>Cutting &amp; Grinding Accessories</span>
                        </a>

                        <a href="{{ route('category.show', 'measuring-marking-tools') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/measuring-marking-tools.jpg') }}" alt="Measuring & Marking Tools" />
                            </div>
                            <span>Measuring &amp; Marking Tools</span>
                        </a>

                        <a href="{{ route('category.show', 'tool-storage-accessories') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/tool-storage-accessories.jpg') }}" alt="Tool Storage & Accessories" />
                            </div>
                            <span>Tool Storage &amp; Accessories</span>
                        </a>

                    </div>
                </div>
                 <!-- Electrical Subcategories Bar -->
                <div id="electrical-subcategories-bar" style="display: none; background: #eff6ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #1d4ed8; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        ⚡ Explore Electrical Ranges
                    </div>
                    <div class="subcat-grid">
                        <a href="{{ route('category.show', 'electrical-switches-sockets') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/electrical-switches-sockets.jpg') }}" alt="Switches & Sockets" />
                            </div>
                            <span>Switches &amp; Sockets</span>
                        </a>
                        <a href="{{ route('category.show', 'electrical-wires-cables') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/electrical-wires-cables.jpg') }}" alt="Wires & Cables" />
                            </div>
                            <span>Wires &amp; Cables</span>
                        </a>
                        <a href="{{ route('category.show', 'electrical-lighting-bulbs') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/electrical-lighting-bulbs.jpg') }}" alt="Lighting & Bulbs" />
                            </div>
                            <span>Lighting &amp; Bulbs</span>
                        </a>
                        <a href="{{ route('category.show', 'electrical-protection-distribution') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/electrical-protection-distribution.jpg') }}" alt="Protection & Distribution" />
                            </div>
                            <span>Protection &amp; Distribution</span>
                        </a>
                        <a href="{{ route('category.show', 'electrical-accessories') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('images/subcategories/electrical-accessories.jpg') }}" alt="Electrical Accessories" />
                            </div>
                            <span>Electrical Accessories</span>
                        </a>
                    </div>
                </div>

                <!-- Water Heaters & Geysers Subcategories Bar -->
                <div id="waterheaters-subcategories-bar" style="display: none; background: #fff1f2; border: 1px solid #fecdd3; padding: 20px; border-radius: 14px; margin-bottom: 25px;">
                    <div style="font-size: 13px; font-weight: 700; color: #be123c; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                        🔥 Explore Water Heaters &amp; Geysers
                    </div>

                    <div class="subcat-grid">

                        <a href="{{ route('category.show', 'instant-gas-water-heater-geyser') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/instant-gas-geyser.webp') }}" alt="Instant Gas Water Heater Geyser" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Instant+Geyser';" />
                            </div>
                            <span>Instant Gas Water Heater Geyser</span>
                        </a>

                        <a href="{{ route('category.show','electric-water-heater-geyser') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/electric-water-geyser.webp') }}" alt="Electric Water Heater Geyser" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Electric+Geyser';" />
                            </div>
                            <span>Electric Water Heater Geyser</span>
                        </a>

                        <a href="{{ route('category.show','gas-geyser') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/gas-geyser.webp') }}" alt="Gas Geyser" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Gas+Geyser';" />
                            </div>
                            <span>Gas Geyser</span>
                        </a>

                        <a href="{{ route('category.show', 'eco-power-watt-control-solar-water-heaters') }}" class="subcat-card" style="text-decoration: none; color: inherit;">
                            <div class="subcat-img-wrapper">
                                <img src="{{ asset('storage/products/solar-water-heater.webp') }}" alt="Eco Power Watt Control and Solar Water Heaters" onerror="this.onerror=null; this.src='https://via.placeholder.com/120x100?text=Solar+Heater';" />
                            </div>
                            <span>Eco Power Watt Control &amp; Solar Water Heaters</span>
                        </a>

                    </div>
                </div>

            </section>

            <!-- PPRC & PVC Brands Logo Slider -->
            <section class="brands-slider-wrapper" style="margin: 35px 0 25px 0;">
                <div style="margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #174c38; margin: 0; letter-spacing: 0.3px;">
                        Authorized PPRC &amp; PVC Pipe Brands
                    </h3>
                    <p style="font-size: 13px; color: #64748b; margin: 3px 0 0 0;">
                        Genuine pressure pipes, water supply, and drainage fittings in stock
                    </p>
                </div>

                <!-- Swiper Container -->
                <div class="swiper brandSwiper">
                    <div class="swiper-wrapper">

                        <!-- PLASO -->
                        <div class="swiper-slide">
                            <div class="brand-slide-card">
                                <img src="{{ asset('images/brands/plaso.png') }}" alt="PLASO Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=PLASO';" />
                                <span class="brand-subtext">PPRC &amp; PVC</span>
                            </div>
                        </div>

                        <!-- ACCUFIT -->
                        <div class="swiper-slide">
                            <div class="brand-slide-card">
                                <img src="{{ asset('images/brands/accufit.jpg') }}" alt="ACCUFIT Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=ACCUFIT';" />
                                <span class="brand-subtext">uPVC Systems</span>
                            </div>
                        </div>

                        <!-- TURK PLAST -->
                        <div class="swiper-slide">
                            <div class="brand-slide-card">
                                <img src="{{ asset('images/brands/Turk-Plast.png') }}" alt="Turk-Plast Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=Turk-Plast';" />
                                <span class="brand-subtext">Sanitary Fittings</span>
                            </div>
                        </div>

                        <!-- POPULAR PIPE -->
                        <div class="swiper-slide">
                            <div class="brand-slide-card">
                                <img src="{{ asset('images/brands/Popular-Pipe.png') }}" alt="Popular-Pipe Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=Popular-Pipe';" />
                                <span class="brand-subtext">Sewerage Pipes</span>
                            </div>
                        </div>

                        <!-- DURA FLOW -->
                        <div class="swiper-slide">
                            <div class="brand-slide-card">
                                <img src="{{ asset('images/brands/Dura-Flow.png') }}" alt="Dura-Flow Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=Dura-Flow';" />
                                <span class="brand-subtext">Valves &amp; Fittings</span>
                            </div>
                        </div>

                        <!-- BURJ -->
                        <div class="swiper-slide">
                            <div class="brand-slide-card">
                                <img src="{{ asset('images/brands/burj.JFIF') }}" alt="BURJ Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=BURJ';" />
                                <span class="brand-subtext">PPRC Pipes</span>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- About Us Section -->
            <section class="rhs-about-section" id="about">
                <div class="rhs-about-wrapper">
                    <!-- Centered Header -->
                    <div class="rhs-about-header">
                        <span class="rhs-about-badge">EST. IN KUNJAH, GUJRAT</span>
                        <h2 class="rhs-about-title">About Rathore Hardware & Sanitary Store</h2>
                        <p class="rhs-about-subtitle">Your trusted local hardware and sanitary shop at Larri Adda, Kunjah.</p>
                    </div>

                    <!-- Centered Card -->
                    <div class="rhs-about-card">
                        <p>
                            We are a local hardware and sanitary shop at <strong>Larri Adda, Kunjah, Gujrat, Punjab</strong>, proudly serving homeowners, plumbers, and building contractors.
                        </p>
                        <p>
                            You will find plumbing and sanitary fittings, water supply items, electrical accessories, construction materials, and household maintenance supplies — all under one roof.
                        </p>
                        <p>
                            We believe in <strong>honest advice, practical solutions, and long-term relationships</strong> with our customers. If you are not sure what you need, just ask and we will help you choose the right fit.
                        </p>

                        <div class="rhs-about-highlights">
                            <div class="rhs-highlight-pill">🛠️ Genuine Brands</div>
                            <div class="rhs-highlight-pill">💧 Complete Sanitary & PVC</div>
                            <div class="rhs-highlight-pill">🤝 Expert Guidance</div>
                        </div>
                    </div>
                </div>
            </section>
             <!-- Featured Products Section -->
        <section class="section" id="products">
            <div class="section-heading">
                <div>
                    <h2>Our Products</h2>
                    <p id="product-count-label">
                        Explore our sanitary ware, PVC and PPRC pipes, plumbing fittings,
                        valves, hardware, electrical accessories, tools and other essential supplies.
                        Can't find something? Contact us to ask about availability.
                    </p>
                </div>
                <button id="reset-filter-btn" class="header-link" style="display: none; background: none; border: 0; cursor: pointer;" onclick="selectMainCategory('all')">
                    Show All Products ↺
                </button>
                <a href="{{ route('products.all') }}"
                   class="header-link"
                   style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none; background: #174c38; color: white; padding: 10px 16px; border-radius: 8px; font-weight: 700;">
                    View Full Catalogue →
                </a>
            </div>
            @if (isset($products))
                <div class="category-grid"
                     id="product-grid"
                     data-category-url="{{ url('/home-category') }}"
                     data-product-url="{{ url('/product') }}"
                >

                {{-- Water Heaters & Geysers Showcase Cards --}}
                @php
                    $geyserShowcases = [
                        [
                            'slug' => 'instant-gas-water-heater-geyser',
                            'name' => 'Instant Gas Water Heater Geyser',
                            'image' => 'instant-gas-geyser.webp',
                            'alt' => 'Instant Gas Water Heater Geyser',
                            'type' => 'Instant Heating',
                            'search' => 'instant gas water heater geyser instant heating',
                        ],
                        [
                            'slug' => 'electric-water-heater-geyser',
                            'name' => 'Electric Water Heater Geyser',
                            'image' => 'electric-water-geyser.webp',
                            'alt' => 'Electric Water Heater Geyser',
                            'type' => 'Electric Storage',
                            'search' => 'electric water heater geyser electric storage',
                        ],
                        [
                            'slug' => 'gas-geyser',
                            'name' => 'Gas Geyser',
                            'image' => 'gas-geyser.webp',
                            'alt' => 'Gas Geyser',
                            'type' => 'Gas Storage',
                            'search' => 'gas geyser gas storage',
                        ],
                        [
                            'slug' => 'eco-power-watt-control-solar-water-heaters',
                            'name' => 'Eco Power Watt Control & Solar Water Heaters',
                            'image' => 'solar-water-heater.webp',
                            'alt' => 'Eco Power Watt Control and Solar Water Heaters',
                            'type' => 'Solar Hybrid',
                            'search' => 'eco power watt control solar water heaters hybrid',
                        ],
                    ];
                @endphp

                @foreach ($geyserShowcases as $geyser)
                    <div class="category-card product-card"
                         data-search="{{ $geyser['search'] }}"
                         data-category="water-heaters-geysers"
                         data-parent-category=""
                         style="flex-direction:column;align-items:flex-start;">

                        <a href="{{ route('category.show', $geyser['slug']) }}"
                           style="display:block;width:100%;text-decoration:none;color:inherit;">

                            <img src="{{ asset('storage/products/' . $geyser['image']) }}"
                                 alt="{{ $geyser['alt'] }}"
                                 style="width:100%;height:180px;object-fit:contain;margin-bottom:14px;">

                            <h3>{{ $geyser['name'] }}</h3>
                            <span>{{ $geyser['type'] }}</span>
                            <p>View capacity variants and technical specifications →</p>
                        </a>

                        <div style="margin-top:auto;padding-top:12px;width:100%;display:flex;justify-content:space-between;align-items:center;gap:8px;border-top:1px solid var(--border);">

                            <span style="font-size:12px;font-weight:700;color:#92400e;background:#fef3c7;padding:5px 8px;border-radius:6px;white-space:nowrap;">
                                Price on request
                            </span>

                            <a href="https://wa.me/923338401850?text={{ rawurlencode('Salam! I want to inquire about availability and price for: ' . $geyser['name']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="header-link"
                               style="font-size:12px;background:#e8f5e9;color:#065f46;padding:6px 12px;border-radius:6px;font-weight:700;text-decoration:none;white-space:nowrap;">
                                WhatsApp
                            </a>
                        </div>
                    </div>
                @endforeach

                    @foreach ($products as $product)
                        @php
                            $catSlug = strtolower($product->productCategory?->slug ?? '');
                            $fallbackIcon = '🛠️';
                                if (in_array($catSlug, ['pvc-pipes', 'pprc-pipes', 'pvc-pprc-pipes']))
                                {
                                    $fallbackIcon = '🚰';
                                } elseif (in_array($catSlug, ['plumbing-fittings', 'fittings-valves']))
                                {
                                    $fallbackIcon = '🔧';
                                } elseif ($catSlug === 'sanitary')
                                {
                                    $fallbackIcon = '🚿';
                                }
                        @endphp

                            <div class="category-card product-card" style="flex-direction: column; align-items: flex-start;" data-search="{{ strtolower(($product->name ?? '') . ' ' . ($product->brand ?? '') . ' ' . ($product->productCategory?->name ?? '') . ' ' . ($product->productCategory?->parent?->name ?? '') . ' ' . ($product->description ?? '')) }}"
                                data-category="{{ $product->productCategory?->slug ?? 'uncategorized' }}"
                                data-parent-category="{{ $product->productCategory?->parent?->slug ?? '' }}"
                                data-grandparent-category="{{ $product->productCategory?->parent?->parent?->slug ?? '' }}"
                            >
                                @if ($product->productCategory?->slug)
                                    <a href="{{ route('category.show', $product->productCategory->slug) }}"
                                        style="display: block; width: 100%; text-decoration: none; color: inherit;"
                                    >

                                        <div style="width: 100%; height: 180px; border-radius: 10px; margin-bottom: 14px; background: #ffffff; display: flex; align-items: center; justify-content: center;">
                                            @if ($product->image_path)
                                                <img src="{{ \App\Support\ProductImage::resolve($product->image_path) }}"
                                                    alt="{{ $product->name }}"
                                                    style="width: 100%; height: 180px; object-fit: contain; display: block; margin: 0;"
                                                    loading="lazy"
                                                >
                                            @else
                                                <div class="product-image-placeholder" style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #174c38; border: 1px dashed #cbd5e1;">
                                                    <span style="font-size: 34px;">{{ $fallbackIcon }}</span>
                                                    <span style="font-size: 11px; font-weight: 700; color: #68746b; margin-top: 6px; text-transform: uppercase;">
                                                        {{ $product->productCategory?->name ?? 'Hardware' }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                    </a>
                                @else
                                    <div style="width: 100%; height: 180px; overflow: hidden; border-radius: 10px; margin-bottom: 14px; background: #ffffff;">
                                        @if ($product->image_path)
                                            <img
                                                src="{{ \App\Support\ProductImage::resolve($product->image_path) }}"
                                                alt="{{ $product->name }}"
                                                style="width:100%; height:180px; object-fit:contain; margin-bottom:14px;"
                                                loading="lazy"
                                            >
                                        @else
                                            <div class="product-image-placeholder" style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #174c38; border: 1px dashed #cbd5e1;">
                                                <span style="font-size: 34px;">{{ $fallbackIcon }}</span>
                                                <span style="font-size: 11px; font-weight: 700; color: #68746b; margin-top: 6px; text-transform: uppercase;">
                                                    {{ $product->productCategory?->name ?? 'Hardware' }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                <div style="display: flex; width: 100%; justify-content: space-between; align-items: flex-start; gap: 8px; margin-top: 4px;">
                                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; line-height: 1.4; overflow-wrap: anywhere;">
                                        {{ $product->name }}
                                        </h3>
                                    @if($product->brand)
                                        <span style="font-size: 11px; font-weight: 700; background: #edf4ed; color: var(--primary); padding: 3px 8px; border-radius: 6px; flex-shrink: 0;">
                                            {{ $product->brand }}
                                        </span>
                                    @endif
                                </div>
                                <p style="font-size: 12px; color: var(--muted); margin: 4px 0 8px;">
                                    Category: {{ $product->productCategory?->name ?? 'General' }}   @if($product->unit) &bull; Unit: {{ $product->unit }} @endif
                                </p>
                                @if ($product->description)
                                    <p style="font-size: 13px; color: var(--text); margin: 6px 0 12px; line-height: 1.5; overflow-wrap: anywhere;">
                                        {{ Str::limit($product->description, 80) }}
                                    </p>
                                @endif
                                <div style="margin-top: auto; padding-top: 12px; width: 100%; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border);">
                                    <div>
                                        @if($product->price)
                                            <span style="font-size: 14px; font-weight: 800; color: #174c38;">
                                                PKR {{ number_format($product->price, 2) }}
                                            </span>
                                        @else
                                            <span style="font-size: 12px; font-weight: 700; color: #92400e; background: #fef3c7; padding: 5px 8px; border-radius: 6px;">
                                                Price on request
                                            </span>
                                        @endif
                                    </div>
                                    {{-- Direct WhatsApp Inquiry Button --}}
                                    <a href="https://wa.me/923338401850?text={{ urlencode('Salam! I want to inquire about availability and price for: ' . $product->name . ($product->brand ? ' (' . $product->brand . ')' : '') . ($product->price ? ' [Price: PKR ' . number_format($product->price, 2) . ']' : '')) }}"
                                       target="_blank"
                                       class="header-link"
                                       style="font-size: 12px; background: #e8f5e9; color: #065f46; padding: 6px 12px; border-radius: 6px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                        💬 WhatsApp
                                    </a>
                                </div>
                        </div>
                    @endforeach
                    <!-- Hidden no search results card -->
                    <div id="no-search-results" style="display: none; grid-column: 1 / -1; text-align: center; padding: 40px; background: white; border-radius: 14px; border: 1px solid var(--border);">
                        <p style="margin: 0; color: var(--muted); font-size: 14px;">No matching products found. Please try a different search term or category filter.</p>
                    </div>

                </div>
                    {{-- Homepage category pagination --}}
                    <div id="product-pagination"
                     style="display:none; width:100%; margin:24px 0; text-align:center;">
                    </div>
            @else
                <div class="info-card">

                    <h3>Products coming soon</h3>
                    <p>We are preparing our product catalogue. Please contact our store for product enquiries.</p>
                </div>
            @endif
        </section>
        <!-- Custom WhatsApp Quotation Section -->
        <section class="section" id="quote-section">
            <div style="background: linear-gradient(135deg, #f8faf9, #edf4ed); border: 1px solid #c8d3c6; border-radius: 14px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
                <div style="max-width: 600px;">
                    <span class="eyebrow" style="color: #174c38;">BULK OR CUSTOM ORDERS</span>
                    <h2 style="color: #103828; margin-top: 4px; font-size: 22px;">Request a Price Quotation on WhatsApp</h2>
                    <p style="color: var(--muted); font-size: 14px; margin-bottom: 20px;">
                        Building or renovating in Kunjah or Gujrat? Send us your required material list below, and our store team will reply with rates and availability on WhatsApp immediately.
                    </p>
                </div>

                <form id="whatsappQuoteForm" onsubmit="sendCustomQuotation(event)" style="display: grid; gap: 14px; max-width: 700px;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                        <input type="text" id="customerName" placeholder="Your Name (e.g. Muhammad Usman)" required style="padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; background: white;">
                        <input type="text" id="customerPhone" placeholder="Your Phone / WhatsApp Number" style="padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; background: white;">
                    </div>
                    <textarea id="customerRequirements" rows="3" placeholder="List the items or materials you need (e.g., 4 Plasco pipes 4-inch, 2 Master basin taps, 1 bag PPRC fittings)..." required style="padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; background: white; resize: vertical;"></textarea>

                    <div>
                        <button type="submit" class="button button-yellow" style="background: #25d366; color: white; border: none; padding: 12px 24px; font-weight: bold; border-radius: 8px; cursor: pointer; font-size: 15px; display: inline-flex; align-items: center; gap: 8px;">
                            <span>💬 Send Quotation Request on WhatsApp</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Why Visit Section -->
        <section class="section">
            <div class="section-heading">
                <div>
                    <h2>Why Visit Rathore Hardware?</h2>
                    <p>Helping homeowners and professionals find the right supplies.</p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-card">
                    <div class="info-icon">🏪</div>
                    <h3>Your Local Store</h3>
                    <p>Serving customers in Kunjah and the surrounding Gujrat area.</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">📋</div>
                    <h3>Request a Quotation</h3>
                    <p>Ask us about product prices, sizes and availability before visiting.</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">👷</div>
                    <h3>For Trade &amp; Projects</h3>
                    <p>Browse supplies for household repairs and construction projects.</p>
                </div>
            </div>
        </section>

        <!-- Contact & Location Section -->
        <section class="section" id="contact" style="padding-bottom: 40px;">
            <div class="info-card" style="background: linear-gradient(135deg, #f8faf9, #edf4ed); border-color: #c8d3c6; padding: 32px; border-radius: 14px;">
                <h2 style="margin-top: 0; margin-bottom: 10px; color: #103828; font-size: 26px; font-weight: 700;">
                    Contact Rathore Hardware &amp; Sanitary Store
                </h2>

                <p style="margin: 0 0 24px; color: #475569; font-size: 15px; line-height: 1.7;">
                    Have questions about a product, its price or availability?
                    Visit our store or contact us by phone or WhatsApp.
                    We're happy to help you find the right products.
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 28px; align-items: stretch;">

                    <!-- Left Side: Store Contact Details -->
                    <div style="display: flex; flex-direction: column; justify-content: space-between; background: white; padding: 24px; border-radius: 12px; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                        <div>
                            <div style="margin-bottom: 16px;">
                                <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: #174c38; tracking: 0.5px;">Store Address</span>
                                <p style="margin: 4px 0 0; font-size: 15px; font-weight: 600; color: #1e293b; line-height: 1.4;">
                                    Rathore Hardware &amp; Sanitary Store<br>
                                    <span style="font-weight: 400; color: #475569; font-size: 14px;">Larri Adda, Kunjah, Gujrat, Punjab, Pakistan</span>
                                </p>
                            </div>

                            <div style="margin-bottom: 16px;">
                                <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: #174c38;">Business Hours</span>
                                <p style="margin: 4px 0 0; font-size: 14px; color: #334155; font-weight: 500;">
                                    Monday – Saturday: 8:00 AM – 8:30 PM
                                </p>
                            </div>

                            <div style="margin-bottom: 16px;">
                                <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: #174c38;">Direct Phone &amp; WhatsApp</span>
                                <div style="margin: 4px 0 0; font-size: 15px;">
                                    <p style="color: #174c38; font-weight: 700; margin: 0 0 4px 0;">Direct : +92 312 6276558</p>
                                    <a href="https://wa.me/923338401850" target="_blank" style="color: #174c38; font-weight: 700; text-decoration: none; display: inline-block;">
                                        💬 WhatsApp : +92 333 8401850
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div style="padding-top: 12px; border-top: 1px solid #f1f5f9; font-size: 13px; color: #64748b;">
                            Feel free to call or WhatsApp for bulk orders, PPRC/PVC pipe quotes, or local delivery around Kunjah and Gujrat.
                        </div>
                    </div>

                    <!-- Right Side: Responsive Google Map Embed -->
                    <div style="display: flex; flex-direction: column; border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.03); background: white;">
                        <div style="flex-grow: 1; min-height: 240px; width: 100%;">
                            <iframe
                                title="Rathore Hardware & Sanitary Store Location Map"
                                width="100%"
                                height="100%"
                                style="border:0; min-height: 240px; display: block;"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://maps.google.com/maps?q=Kunjah,%20Gujrat,%20Punjab,%20Pakistan&t=&z=15&ie=UTF8&iwloc=&output=embed">
                            </iframe>
                        </div>
                        <div style="padding: 12px 16px; background: #ffffff; font-size: 13px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0;">
                            <span style="color: #475569; font-weight: 600;">📍 Larri Adda, Kunjah</span>
                            <a href="https://maps.google.com/?q=Kunjah,Gujrat,Pakistan" target="_blank" style="color: #174c38; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                Open in Google Maps ↗
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>


    <!-- Footer -->
    <footer class="footer">
        <strong>Rathore Hardware & Sanitary Store</strong>

        <p>Larri Adda, Kunjah, Gujrat, Punjab, Pakistan</p>

        <p>
            Phone: +92 312 6276558 |
            WhatsApp: +92 333 8401850
        </p>
        <div class="social-links" style="margin-top: 0.75rem;">
             @include('partials.social-links')
        </div>
        <p>
            © {{ date('Y') }} Rathore Hardware & Sanitary Store.
            All rights reserved.
        </p>
    </footer>
    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('PWA Service Worker registered:', reg.scope))
                    .catch(err => console.error('Service Worker registration failed:', err));
            });
        }
    </script>

    <!-- Swiper.js Script & Initialization -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const swiper = new Swiper('.brandSwiper', {
                slidesPerView: 2,
                spaceBetween: 15,
                loop: true,
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 3,
                        spaceBetween: 20,
                    },
                    768: {
                        slidesPerView: 4,
                        spaceBetween: 20,
                    },
                    1024: {
                        slidesPerView: 5,
                        spaceBetween: 25,
                    },
                },
            });
        });
    </script>
</body>
</html>
