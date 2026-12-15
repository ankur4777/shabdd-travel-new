@php
    $profile = $destinationProfile ?? [];
    // Destination is expected from parent view/controller.
    // Guard to prevent IDE/static warnings when the section is included in isolation.
    $primaryColor = isset($destination) && $destination ? ($destination->theme_color ?: ($profile['primary_color'] ?? '#2563eb')) : ($profile['primary_color'] ?? '#2563eb');

    $mediaUrl = function ($path) {
        $path = trim((string) $path);

        if ($path === '') {
            return asset('images/couple-bg.jpg');
        }

        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        if (\Illuminate\Support\Str::startsWith($path, ['/storage/', 'storage/', '/images/', 'images/'])) {
            return asset(ltrim($path, '/'));
        }

        return asset('storage/' . ltrim($path, '/'));
    };

    $destinationImage = $mediaUrl($destination->image_url);

    $displayPrice = $destination->formatted_price ?: '₹18,999';
    $displayIdealDays = $destination->ideal_duration ?: ($destination->ideal_days ?: ($profile['ideal_days'] ?? '5-7 Days'));
    $displayBestSeason = $destination->best_season ?: ($profile['best_season'] ?? 'All year');

    $hasAdminOverview = trim(strip_tags((string) ($destination->overview ?? ''))) !== '';
    $overviewText = trim((string) ($destination->overview ?: ($destination->about ?? '')));
    if (!$hasAdminOverview && \Illuminate\Support\Str::length(strip_tags($overviewText)) < 380 && !empty($profile['overview'])) {
        $overviewText = trim((string) $profile['overview']);
    }
    if ($overviewText === '') {
        $overviewText = e($destination->name) . ' is a well-rounded destination for sightseeing, local culture, and memorable experiences planned around your travel style.';
    }
    $hasLongOverview = \Illuminate\Support\Str::length(strip_tags($overviewText)) > 420;

    $cityPackages = !empty($destination->city_packages) ? $destination->city_packages : ($profile['city_packages'] ?? []);
    if (empty($cityPackages)) {
        $cityPackages = [
            ['city_name' => $destination->name, 'url' => route('destinations.index', ['city' => \Illuminate\Support\Str::slug($destination->name)])],
        ];
    }

    $places = !empty($destination->places) ? $destination->places : ($profile['places'] ?? []);
    $packages = $destinationPackages ?? (!empty($destination->packages) ? $destination->packages : ($profile['packages'] ?? []));
    $features = !empty($destination->features) ? $destination->features : ($profile['features'] ?? []);
    $seasons = !empty($destination->seasons) ? $destination->seasons : ($profile['seasons'] ?? []);
    // Show only admin-uploaded blogs linked to this destination.
    $blogs = $databaseBlogs ?? [];
    $testimonials = !empty($destination->testimonials) ? $destination->testimonials : ($profile['testimonials'] ?? []);
    $faqs = !empty($destination->faqs) ? $destination->faqs : ($profile['faqs'] ?? []);
    $popularFor = collect(!empty($destination->popular_for) ? $destination->popular_for : ($profile['popular_for'] ?? ['Culture', 'Sightseeing']))
        ->map(fn ($item) => is_array($item) ? ($item['value'] ?? $item['label'] ?? '') : $item)
        ->filter(fn ($item) => trim((string) $item) !== '')
        ->values()
        ->all();

    $quickFacts = collect([
        ['label' => 'Location', 'value' => $destination->location ?: $destination->country],
        ['label' => 'Language', 'value' => $destination->language],
        ['label' => 'Currency', 'value' => $destination->currency],
        ['label' => 'Ideal Duration', 'value' => $displayIdealDays],
        ['label' => 'Best Season', 'value' => $displayBestSeason],
        ['label' => 'Popular For', 'value' => implode(', ', array_slice($popularFor, 0, 3))],
    ])->filter(fn ($fact) => trim((string) $fact['value']) !== '')->values()->all();

    $whyChooseItems = collect([
        $destination->why_choose_1,
        $destination->why_choose_2,
        $destination->why_choose_3,
        $destination->why_choose_4,
    ])
        ->filter(fn ($item) => trim((string) $item) !== '')
        ->map(function ($item, int $index) {
            $lines = preg_split('/\r\n|\r|\n/', trim((string) $item));
            $title = trim((string) ($lines[0] ?? ''));
            $description = trim(implode(' ', array_filter(array_slice($lines, 1))));

            return [
                'title' => $title !== '' ? $title : 'Why Choose ' . ($index + 1),
                'description' => $description,
            ];
        })
        ->values()
        ->all();

    if (empty($whyChooseItems)) {
        $whyChooseItems = [
            [
                'title' => 'Handpicked Destinations',
                'description' => 'Thoughtfully selected destinations for every traveler.',
            ],
            [
                'title' => 'Customized Tour Packages',
                'description' => 'Personalized journeys matched to your travel needs.',
            ],
            [
                'title' => '24/7 Travel Assistance',
                'description' => 'Support before, during, and after your trip.',
            ],
            [
                'title' => 'Experienced Travel Experts',
                'description' => 'Destination guidance from travel specialists.',
            ],
            [
                'title' => 'Safe & Comfortable Travel',
                'description' => 'Trusted stays, reliable transport, and verified services.',
            ],
        ];
    }

    $whyChooseIcons = ['bi-award', 'bi-people', 'bi-clock-history', 'bi-hand-thumbs-up'];
    $whyChooseFallbacks = [
        [
            'title' => 'Quality First',
            'description' => 'We design every trip with careful planning, verified services, and attention to detail.',
        ],
        [
            'title' => 'Expert Team',
            'description' => 'Our experienced travel specialists bring destination knowledge to every journey.',
        ],
        [
            'title' => 'On-Time Planning',
            'description' => 'We value your time and keep itineraries, transfers, and support well coordinated.',
        ],
        [
            'title' => 'Client Satisfaction',
            'description' => 'Your comfort is our priority, from first enquiry to the final day of travel.',
        ],
    ];
    $whyChooseItems = collect(array_slice($whyChooseItems, 0, 4))
        ->map(function ($item, int $index) use ($whyChooseFallbacks) {
            $fallback = $whyChooseFallbacks[$index] ?? ['title' => 'Why Choose Us', 'description' => 'Thoughtful travel planning for a smoother holiday.'];
            $title = trim((string) ($item['title'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));

            return [
                'title' => $title === '' || strtolower($title) === 'why choose' ? $fallback['title'] : $title,
                'description' => $description !== '' ? $description : $fallback['description'],
            ];
        })
        ->values()
        ->all();

    if (empty($seasons) && trim((string) $displayBestSeason) !== '') {
        $seasons = [[
            'name' => $displayBestSeason,
            'weather' => $destination->weather ?: 'Recommended travel season',
            'activities' => array_slice($popularFor, 0, 3),
            'recommendation' => 'Best suited for a comfortable ' . $destination->name . ' trip.',
            'icon' => 'bi bi-cloud-sun',
        ]];
    }

    $offerTitle = $destination->offer_title ?: ('Get Free Expert ' . $destination->name . ' Itinerary');
    $offerDescription = $destination->offer_description ?: ('Unlock seasonal deals and custom routes for your next ' . $destination->name . ' holiday.');
    $offerDiscount = \App\Support\PackageCatalog::discountPercentage($destination->discount_percentage);

    $relatedPackageItems = collect($relatedPackages ?? [])->take(4)->values()->all();

    $gallerySpans = [
        ['cols' => 3, 'rows' => 4],
        ['cols' => 5, 'rows' => 4],
        ['cols' => 4, 'rows' => 4],
        ['cols' => 4, 'rows' => 4],
        ['cols' => 3, 'rows' => 4],
        ['cols' => 5, 'rows' => 4],
        ['cols' => 4, 'rows' => 4],
        ['cols' => 3, 'rows' => 4],
        ['cols' => 4, 'rows' => 4],
        ['cols' => 5, 'rows' => 4],
        ['cols' => 3, 'rows' => 4],
        ['cols' => 4, 'rows' => 4],
    ];

    $galleryItems = collect($destination->gallery ?? [])
        ->map(function ($item, int $index) use ($mediaUrl, $gallerySpans) {
            $image = '';
            $label = '';

            if (is_array($item)) {
                $image = $item['image'] ?? $item['path'] ?? $item['url'] ?? '';
                $label = $item['caption'] ?? $item['text'] ?? $item['title'] ?? $item['label'] ?? '';
            } else {
                $image = (string) $item;
            }

            return [
                'image' => trim((string) $image) !== '' ? $mediaUrl($image) : '',
                'label' => trim((string) $label),
                'cols' => $gallerySpans[$index]['cols'] ?? 4,
                'rows' => $gallerySpans[$index]['rows'] ?? 4,
            ];
        })
        ->filter(fn ($item) => $item['image'] !== '')
        ->values();

    if ($galleryItems->isEmpty()) {
        $galleryItems = collect()
            ->push([
                'image' => $mediaUrl($destination->hero_image ?: $destination->image_url),
                'label' => $destination->name . ' highlights',
            ])
            ->push([
                'image' => $mediaUrl($destination->image_url ?: $destination->hero_image),
                'label' => $destination->name . ' travel view',
            ])
            ->merge(
                collect($places)
                    ->map(fn ($place) => is_array($place) ? [
                        'image' => $mediaUrl($place['image'] ?? ''),
                        'label' => trim((string) ($place['name'] ?? '')),
                    ] : null)
                    ->filter()
            )
            ->merge(
                collect($blogs)
                    ->map(fn ($blog) => is_array($blog) ? [
                        'image' => $mediaUrl($blog['image'] ?? ''),
                        'label' => trim((string) ($blog['title'] ?? '')),
                    ] : null)
                    ->filter()
            )
            ->filter(fn ($item) => trim((string) ($item['image'] ?? '')) !== '')
            ->unique('image')
            ->take(6)
            ->values();
    }
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        .seo-dd-form .seo-dd-month-field { display: grid; gap: 7px; min-width: 0; }
        .seo-dd-form .seo-dd-month-field [hidden] { display: none !important; }
        .seo-dd-form .seo-dd-month-trigger {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            width: 100%; min-height: 42px; padding: 0 10px; text-align: left;
            border: 1px solid var(--dd-border); border-radius: 13px;
            background: var(--form-accent-bg); color: var(--form-accent-color);
            font: inherit; font-size: 0.9rem; cursor: pointer;
        }
        .seo-dd-form .seo-dd-month-trigger::after {
            content: ''; width: 8px; height: 8px; flex: 0 0 8px;
            border-right: 2px solid currentColor; border-bottom: 2px solid currentColor;
            transform: rotate(45deg); margin-right: 3px; margin-top: -4px;
        }
        .seo-dd-form .seo-dd-month-list {
            max-height: min(220px, 35vh); overflow-y: auto; overscroll-behavior: contain;
            border: 1px solid var(--dd-border, #c9d7e7); border-radius: 10px;
            padding: 4px; background: #fff; color: #111;
        }
        .seo-dd-form .seo-dd-month-option {
            display: block; width: 100%; min-height: 36px; border: 0; border-radius: 6px;
            padding: 7px 9px; text-align: left; background: transparent; color: inherit;
            font: inherit; font-size: 0.9rem; cursor: pointer;
        }
        .seo-dd-form .seo-dd-month-option[aria-selected="true"],
        .seo-dd-form .seo-dd-month-option:hover {
            background: color-mix(in srgb, var(--dd-primary, #2563eb) 12%, #fff);
        }
        .seo-dd-form .seo-dd-month-trigger:focus-visible,
        .seo-dd-form .seo-dd-month-option:focus-visible {
            outline: 2px solid var(--dd-primary, #2563eb); outline-offset: -2px;
        }
    </style>
@endpush

<section class="seo-dd" style="--dd-primary: {{ $primaryColor }};">
    <div class="container seo-dd-container">


        <div class="offcanvas offcanvas-start seo-dd-offcanvas" tabindex="-1" id="seoTripOffcanvas"
            aria-labelledby="seoTripOffcanvasLabel">
            <div class="offcanvas-header seo-dd-offcanvas-header">
                <h5 class="offcanvas-title" id="seoTripOffcanvasLabel">Plan {{ $destination->name }} Trip</h5>
                <button type="button" class="seo-dd-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="offcanvas-body seo-dd-offcanvas-body">
                <article class="seo-dd-card seo-dd-booking-card">
                    <p class="seo-dd-kicker">Book Your Trip</p>
                    <h3>Plan {{ $destination->name }} Vacation</h3>


                    <form action="#" method="POST" class="seo-dd-form">
                        @csrf
                        <label>
                            Travel Month
                            <select name="month">
                                <option value="">Select month</option>
                                @foreach($monthOptions ?? ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $month)
                                    <option value="{{ $month }}">{{ $month }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            Guests
                            <select name="guests">
                                @for($guest = 1; $guest <= 10; $guest++)
                                    <option value="{{ $guest }}">{{ $guest }} {{ $guest === 1 ? 'Guest' : 'Guests' }}
                                    </option>
                                @endfor
                            </select>
                        </label>
                        <div class="filter-send-query-button">
                        <button type="submit"
                            class="seo-dd-btn seo-dd-btn-primary seo-dd-btn-enquiry  seo-dd-btn-block">Send
                            Enquiry</button>
                        <a href="https://wa.me/919643305791" target="_blank" rel="noopener"
                            class="seo-dd-btn seo-dd-btn-whatsapp seo-dd-btn-block">WhatsApp Expert</a>

                            </div>
                    </form>
                </article>

                <article class="seo-dd-card seo-dd-quick-facts">
                    <h4>Quick Destination Facts</h4>
                    <ul>
                        @foreach($quickFacts as $fact)
                            <li><span>{{ $fact['label'] }}</span><strong>{{ $fact['value'] }}</strong></li>
                        @endforeach
                        <li><span>Rating</span><strong>{{ number_format((float) $destination->rating, 1) }}/5</strong></li>
                    </ul>
                </article>
            </div>
        </div>

        <div class="offcanvas offcanvas-end seo-dd-offcanvas seo-dd-offcanvas-nav" tabindex="-1"
            id="seoPageNavOffcanvas" aria-labelledby="seoPageNavOffcanvasLabel">
            <div class="offcanvas-header seo-dd-offcanvas-header">
                <h5 class="offcanvas-title" id="seoPageNavOffcanvasLabel">On This Page</h5>
                <button type="button" class="seo-dd-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="offcanvas-body seo-dd-offcanvas-body">
                <article class="seo-dd-card seo-dd-sticky-nav seo-dd-mobile-nav-card">
                    <h4>On This Page</h4>
                    <nav>
                        <a href="#overview" class="seo-dd-anchor is-active" data-seo-offcanvas-anchor>Overview</a>
                        <a href="#gallery" class="seo-dd-anchor" data-seo-offcanvas-anchor>Gallery</a>
                        <a href="#city-packages" class="seo-dd-anchor" data-seo-offcanvas-anchor>City Packages</a>
                        <a href="#packages" class="seo-dd-anchor" data-seo-offcanvas-anchor>Packages</a>
                        <a href="#besttime" class="seo-dd-anchor" data-seo-offcanvas-anchor>Best Time</a>
                        <a href="{{ route('blog.index') }}" class="seo-dd-anchor" data-seo-offcanvas-anchor>Blogs</a>
                        <a href="#faq" class="seo-dd-anchor" data-seo-offcanvas-anchor>FAQs</a>
                    </nav>
                </article>
                <article class="seo-dd-card seo-dd-cta-card">
                    <p class="seo-dd-kicker">Limited Offer</p>
                    <h4>{{ $offerTitle }}</h4>
                    <p>{{ $offerDescription }}</p>
                    @if($offerDiscount !== '')
                        <span class="seo-dd-badge">{{ $offerDiscount }} Off</span>
                    @endif
                    <a href="{{ route('contact', ['offer_destination' => $destination->slug, 'offer' => $offerTitle]) }}#contactFormTitle" class="seo-dd-btn seo-dd-btn-primary seo-dd-btn-block">Claim Offer</a>
                </article>
            </div>
        </div>

        <section class="seo-dd-quick-strip" aria-label="Quick destination information">
            <article class="seo-dd-quick-card">
                <p>Starting Price</p>
                <strong>{{ $displayPrice }}</strong>
            </article>
            <article class="seo-dd-quick-card">
                <p>Location</p>
                <strong>{{ $destination->location ?: $destination->country }}</strong>
            </article>
            <article class="seo-dd-quick-card">
                <p>Best Time To Visit</p>
                <strong>{{ $displayBestSeason }}</strong>
            </article>
            <article class="seo-dd-quick-card">
                <p>Ideal Duration</p>
                <strong>{{ $displayIdealDays }}</strong>
            </article>
            <article class="seo-dd-quick-card">
                <p>Popular For</p>
                <strong>{{ implode(', ', array_slice($popularFor, 0, 3)) }}</strong>
            </article>
        </section>

        <div class="seo-dd-grid">
            <main class="seo-dd-main" itemscope itemtype="https://schema.org/TouristDestination">
                <meta itemprop="name" content="{{ $destination->name }} Tour Packages">

                <section id="overview" class="seo-dd-section seo-dd-glass" id="seo-dd-overview">

                    <div class="seo-dd-title-wrap">
                        <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>{{ $destination->name }} Destination Overview</span></p>
                    </div>
                    <div class="seo-dd-copy {{ $hasLongOverview ? 'is-collapsed' : '' }}" data-seo-readmore
                        itemprop="description">
                        {!! $overviewText !!}
                    </div>
                    @if($hasLongOverview)
                        <button type="button" class="seo-dd-link" data-seo-toggle aria-expanded="false">Read More</button>
                    @endif
                </section>

                {{-- <section id="places" class="seo-dd-section">
                    <div class="seo-dd-title-wrap">
                        <p class="seo-dd-kicker">Places To Explore</p>
                        <h2 class="seo-dd-title">Top Places To Explore In {{ $destination->name }}</h2>
                    </div>
                    <div class="seo-dd-card-grid seo-dd-place-grid">
                        @foreach($places as $place)
                        <article class="seo-dd-card seo-dd-place-card">
                            <img src="{{ $place['image'] ?? $destination->image_url }}" alt="{{ $place['name'] }}"
                                loading="lazy">
                            <div class="seo-dd-card-body">
                                <div class="seo-dd-row-between">
                                    <h3>{{ $place['name'] }}</h3>
                                    <span class="seo-dd-duration">{{ $place['duration'] ?? '2-4 Days' }}</span>
                                </div>
                                <p>{{ $place['description'] ?? '' }}</p>
                                <div class="seo-dd-badges">
                                    @foreach(array_slice(($place['attractions'] ?? []), 0, 3) as $attraction)
                                    <span class="seo-dd-badge">{{ $attraction }}</span>
                                    @endforeach
                                </div>
                                <a href="#" class="seo-dd-btn seo-dd-btn-ghost">Explore {{ $place['name'] }}</a>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </section> --}}

                <section id="packages" class="seo-dd-section">
                    <div class="seo-dd-title-wrap">
                        <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>Explore {{ $destination->name }} Packages</span></p>
                    </div>
                    @php
                        $dfBudgetOptions = [
                            ['label' => 'Under ₹25K', 'value' => 'u25', 'min' => 0, 'max' => 25000],
                            ['label' => '₹25K - ₹50K', 'value' => '25-50', 'min' => 25000, 'max' => 50000],
                            ['label' => '₹50K - ₹1L', 'value' => '50-1l', 'min' => 50000, 'max' => 100000],
                            ['label' => 'Luxury ₹1L+', 'value' => 'lux', 'min' => 100000, 'max' => null],
                        ];
                    @endphp

                    <div class="df-mobile-filter-bar d-lg-none" aria-label="Mobile package filters">
                        <button class="df-mobile-filter-btn" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#dfFilterOffcanvas" aria-controls="dfFilterOffcanvas">
                            <i class="bi bi-sliders2"></i>
                            <span>Filter</span>
                            <span class="df-filter-badge" id="dfMobileFilterBadge" style="display:none;">0</span>
                        </button>
                        <div class="df-mobile-sort-wrap">
                            <select class="df-mobile-sort-select" id="dfMobileSortSelect" aria-label="Sort by">
                                <option value="popular">Most Popular</option>
                                <option value="budget">Budget Friendly</option>
                                <option value="luxury">Luxury</option>
                                <option value="trending">Trending</option>
                                <option value="duration">Duration</option>
                            </select>
                            <i class="bi bi-chevron-down df-mobile-sort-chevron"></i>
                        </div>
                    </div>

                    <div class="offcanvas offcanvas-start df-offcanvas" tabindex="-1" id="dfFilterOffcanvas"
                        aria-labelledby="dfFilterOffcanvasLabel">
                        <div class="offcanvas-header df-offcanvas-header">
                            <div>
                                <h5 class="offcanvas-title df-sidebar-title" id="dfFilterOffcanvasLabel">Find Your Perfect Journey</h5>
                                <p class="df-sidebar-subtitle">Filter curated travel experiences.</p>
                            </div>
                            <button type="button" class="df-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="offcanvas-body df-offcanvas-body">
                            <div id="dfOffcanvasContent"></div>
                        </div>
                    </div>

                    <div class="df-section" id="dfSection">
                       
                        <div class="df-wrapper">
                            <aside class="df-sidebar d-none d-lg-flex" id="dfSidebar" aria-label="Filter packages">
                                <div class="df-sidebar-inner">
                                    <div class="df-sidebar-head">
                                        <div class="df-sidebar-head-icon">
                                            <i class="bi bi-compass"></i>
                                        </div>
                                        <div>
                                            <h2 class="df-sidebar-title">Find Your Perfect Journey</h2>
                                            <p class="df-sidebar-subtitle">Filter {{ $destination->name }} packages by price, duration, style, and rating.</p>
                                        </div>
                                    </div>

                                    <div class="df-filter-group" id="dfDesktopBudgetGroup">
                                        <label class="df-filter-label">
                                            <i class="bi bi-currency-rupee"></i> Budget
                                        </label>
                                        <div class="df-budget-options" id="dfBudgetOptions" role="radiogroup" aria-label="Budget range"></div>
                                    </div>

                                    <div class="df-filter-group">
                                        <label class="df-filter-label">
                                            <i class="bi bi-clock"></i> Duration
                                        </label>
                                        <div class="df-chip-group" id="dfDurationGroup" role="group" aria-label="Duration">
                                            <button class="df-chip" data-filter="duration" data-value="weekend">Weekend</button>
                                            <button class="df-chip" data-filter="duration" data-value="3-5">3-5 Days</button>
                                            <button class="df-chip" data-filter="duration" data-value="5-7">5-7 Days</button>
                                            <button class="df-chip" data-filter="duration" data-value="7+">7+ Days</button>
                                        </div>
                                    </div>

                                    <div class="df-filter-group">
                                        <label class="df-filter-label">
                                            <i class="bi bi-heart"></i> Travel Style
                                        </label>
                                        <div class="df-chip-group df-chip-group--wrap" id="dfStyleGroup" role="group" aria-label="Travel style">
                                            <button class="df-chip" data-filter="style" data-value="honeymoon">Honeymoon</button>
                                            <button class="df-chip" data-filter="style" data-value="adventure">Adventure</button>
                                            <button class="df-chip" data-filter="style" data-value="family">Family</button>
                                            <button class="df-chip" data-filter="style" data-value="solo">Solo</button>
                                            <button class="df-chip" data-filter="style" data-value="friends">Friends</button>
                                            <button class="df-chip" data-filter="style" data-value="luxury">Luxury</button>
                                            <button class="df-chip" data-filter="style" data-value="corporate-tour">Corporate Tour</button>
                                        </div>
                                    </div>

                                    <div class="df-filter-group">
                                        <label class="df-filter-label">
                                            <i class="bi bi-star"></i> Minimum Rating
                                        </label>
                                        <div class="df-chip-group" id="dfRatingGroup" role="radiogroup" aria-label="Minimum rating">
                                            <button class="df-chip" data-filter="rating" data-value="4">4★ & above</button>
                                            <button class="df-chip" data-filter="rating" data-value="4.5">4.5★ & above</button>
                                        </div>
                                    </div>

                                    <div class="df-filter-group">
                                        <label class="df-filter-label" for="dfSort">
                                            <i class="bi bi-sort-down"></i> Sort By
                                        </label>
                                        <div class="df-select-wrap">
                                            <select class="df-select" id="dfSort" aria-label="Sort results">
                                                <option value="popular">Most Popular</option>
                                                <option value="budget">Budget Friendly</option>
                                                <option value="luxury">Luxury</option>
                                                <option value="trending">Trending</option>
                                                <option value="duration">Duration</option>
                                            </select>
                                            <i class="bi bi-chevron-down df-select-chevron"></i>
                                        </div>
                                    </div>

                                    <div class="df-sidebar-actions">
                                        <button class="df-btn-clear" id="dfClearFilters" type="button" aria-label="Clear all filters">
                                            <i class="bi bi-x-circle"></i> Clear Filters
                                        </button>
                                        <button class="df-btn-search" id="dfExploreBtn" type="button">
                                            <i class="bi bi-search"></i> Apply Filters
                                        </button>
                                    </div>
                                </div>
                            </aside>

                            <div class="df-results" id="dfResults">
                                <div class="df-results-topbar">
                                    <div class="df-results-meta">
                                        <h2 class="df-results-title">Packages that match your travel mood</h2>
                                        <p class="df-results-subtitle">Filter by budget, duration, style, rating, and sort preference.</p>
                                    </div>
                                    <div class="df-results-controls">
                                        <span class="df-results-count" id="dfResultsCount" data-result-label="packages">{{ count($packages) }} packages found</span>
                                        <div class="df-active-filters" id="dfActiveFilters" aria-live="polite"></div>
                                    </div>
                                </div>

                                <div class="df-results-carousel-shell">
                                    

                                    <div class="df-cards-viewport">
                                        <div class="df-cards-grid" id="dfCardsGrid" aria-live="polite" aria-label="Package results">
                                    @forelse($packages as $package)
                                        @php
                                            $packageDuration = \App\Support\PackageCatalog::duration($package['duration'] ?? '4D/3N', null);
                                            $packageRating = number_format((float) ($package['rating'] ?? 4.5), 1);
                                            $packageOldPrice = $package['price'] ?? $destination->formatted_price;
                                            $packageNewPrice = $package['discounted_price'] ?? ($package['discounted price'] ?? '');
                                            $packageType = \Illuminate\Support\Str::lower((string) ($package['type'] ?? 'domestic'));
                                            $packageStyle = \Illuminate\Support\Str::slug((string) ($package['style'] ?? 'family'));
                                            $packagePriceValue = (float) ($package['price_numeric'] ?? 0);
                                            $packageCategory = $packagePriceValue <= 25000
                                                ? 'budget-friendly'
                                                : ($packagePriceValue >= 100000
                                                    ? 'luxury'
                                                    : (((float) ($package['rating'] ?? 4.5)) >= 4.7 ? 'trending' : 'popular'));
                                            $inclusionOne = $package['inclusion_one'] ?? 'Hotel stay included';
                                            $inclusionTwo = $package['inclusion_two'] ?? 'Local transfers covered';
                                            $inclusionThree = $package['inclusion_three'] ?? 'Top sightseeing spots';
                                            $packageDetailUrl = $package['detail_url'] ?? route('destinations.packages.show', [
                                                'destination' => $destination,
                                                'packageSlug' => $package['package_slug'] ?? \Illuminate\Support\Str::slug(($package['name'] ?? 'package') . '-' . $loop->iteration),
                                            ]);
                                        @endphp
                                        <article class="df-card"
                                            data-destination="{{ $destination->slug }}"
                                            data-type="{{ $packageType }}"
                                            data-style="{{ $packageStyle }}"
                                            data-season="all"
                                            data-duration="{{ $package['duration_code'] ?? '5-7' }}"
                                            data-rating="{{ $package['rating'] ?? 4.5 }}"
                                            data-price="{{ $package['price_numeric'] ?? 0 }}"
                                            data-category="{{ $packageCategory }}"
                                            data-tag="{{ $package['tag'] ?? '' }}">
                                            <div class="df-card-img-wrap">
                                                <img src="{{ $mediaUrl($package['image'] ?? $destinationImage) }}" alt="{{ $package['name'] }}" class="df-card-img" loading="lazy">
                                                <div class="df-card-overlay"></div>
                                                <div class="df-card-badges">
                                                    <span class="df-badge df-badge--trending">{{ $packageDuration }}</span>
                                                </div>
                                                <div class="df-card-rating">
                                                    <i class="bi bi-star-fill"></i>
                                                    {{ $packageRating }} Rating
                                                </div>
                                            </div>
                                            <div class="df-card-body">
                                                <div class="df-card-header">
                                                    <div>
                                                        <h3 class="df-card-name">{{ $package['name'] }}</h3>
                                                        <p class="df-card-location"><i class="bi bi-geo-alt-fill"></i> {{ $destination->name }}</p>
                                                    </div>
                                                    <div class="df-card-price-block">
                                                        <span class="df-price-from">From</span>
                                                        <span class="df-price">{{ $packageNewPrice ?: $packageOldPrice }}</span>
                                                    </div>
                                                </div>
                                                <div class="df-card-highlights">
                                                    <span><i class="bi bi-clock"></i> {{ $packageDuration }}</span>
                                                    <span><i class="bi bi-check-circle"></i> {{ $packageType === 'international' ? 'International trip' : 'Domestic trip' }}</span>
                                                    <span><i class="bi bi-camera"></i> Sightseeing</span>
                                                </div>
                                                <div class="df-card-tags">
                                                    @if(!empty($package['style_labels']))
                                                        @foreach(explode(',', $package['style_labels']) as $styleLabel)
                                                            <span class="df-tag">{{ trim($styleLabel) }}</span>
                                                        @endforeach
                                                    @endif
                                                    @foreach(array_slice($popularFor, 0, 2) as $popularTag)
                                                        <span class="df-tag">{{ $popularTag }}</span>
                                                    @endforeach
                                                </div>
                                                <a href="{{ $packageDetailUrl }}" class="df-card-btn">View Details <i class="bi bi-arrow-right"></i></a>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="seo-dd-card seo-dd-empty-card ">
                                            <h3>No packages uploaded yet</h3>
                                            <p>Packages added from the admin panel with {{ $destination->name }} in the package name will appear here.</p>
                                        </div>
                                    @endforelse
                                        </div>
                                    </div>


                                    <div class="destination-cart-icon-slide-x-axis">

                                    <button class="df-carousel-arrow df-carousel-arrow--left d-none d-lg-flex  left-button-destination" type="button"
                                        id="dfCardsScrollLeft" aria-label="Scroll packages left">
                                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                    </button>


                                    <button class="df-carousel-arrow df-carousel-arrow--right d-none d-lg-flex  right-button-destination" type="button"
                                        id="dfCardsScrollRight" aria-label="Scroll packages right">
                                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                    </button>

                                    </div>
                  
                                </div>
                                <div class="df-no-results" id="dfNoResults" style="display:none;" aria-live="assertive">
                                    <div class="df-no-results-inner">
                                        <div class="df-no-results-icon"><i class="bi bi-search-heart"></i></div>
                                        <h3>No packages found</h3>
                                        <p>Try adjusting your filters or clearing them to discover more packages.</p>
                                        <button class="df-btn-search" id="dfClearFiltersAlt" type="button">
                                            <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- @if(false)
                        <article class="seo-dd-card seo-dd-empty-card">
                            <h3>No packages uploaded yet</h3>
                            <p>Packages added from the admin panel with {{ $destination->name }} in the package name will appear here.</p>
                        </article>
                    @else
                    <div class="swiper seo-dd-swiper" data-swiper-packages>
                        <div class="swiper-wrapper">
                            @foreach($packages as $package)
                                @php
                                    $packageDuration = \App\Support\PackageCatalog::duration($package['duration'] ?? '4D/3N', null);
                                    $packageRating = number_format((float) ($package['rating'] ?? 4.5), 1);
                                    $packageOldPrice = $package['price'] ?? $destination->formatted_price;
                                    $packageNewPrice = $package['discounted_price'] ?? ($package['discounted price'] ?? '');
                                    $packageType = $popularFor[0] ?? 'Leisure';
                                    $inclusionOne = $package['inclusion_one'] ?? 'Hotel stay included';
                                    $inclusionTwo = $package['inclusion_two'] ?? 'Local transfers covered';
                                    $inclusionThree = $package['inclusion_three'] ?? 'Top sightseeing spots';
                                    $packageDetailUrl = $package['detail_url'] ?? route('destinations.packages.show', [
                                        'destination' => $destination,
                                        'packageSlug' => $package['package_slug'] ?? \Illuminate\Support\Str::slug(($package['name'] ?? 'package') . '-' . $loop->iteration),
                                    ]);
                                @endphp
                                <article class="swiper-slide seo-dd-card seo-dd-package-card">
                                    <img src="{{ $mediaUrl($package['image'] ?? $destinationImage) }}"
                                        alt="{{ $package['name'] }}" loading="lazy">
                                    <div class="seo-dd-package-media-bar">
                                        
                                        <span
                                            class="seo-dd-package-chip seo-dd-package-chip-muted">{{ $packageDuration }}</span>
                                    </div>
                                    <div class="seo-dd-card-body">
                                        <h3>{{ $package['name'] }}</h3>
                                        <div class="seo-dd-package-meta">
                                            <span>{{ $packageDuration }}</span>
                                            <span>★ {{ $packageRating }} Rating</span>
                                        </div>
                                        <ul class="seo-dd-package-points">
                                            <li>{{ $inclusionOne }}</li>
                                            <li>{{ $inclusionTwo }}</li>
                                            <li>{{ $inclusionThree }}</li>
                                        </ul>
                                        <div class="seo-dd-package-footer">
                                            <div class="seo-dd-package-price-wrap">
                                                <p class="seo-dd-price normal-price">{{ $packageOldPrice }}</p>
                                                <p class="seo-dd-price discounted-price">{{ $packageNewPrice }}</p>
                                                <span class="seo-dd-price-note">Per person</span>
                                            </div>
                                            <a href="{{ $packageDetailUrl }}"
                                                class="seo-dd-btn View-package-btn seo-dd-btn-primary">View Details</a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="seo-dd-swiper-nav">
                            <button class="seo-dd-swiper-btn prev" type="button" aria-label="Previous package"><i
                                    class="bi bi-arrow-left"></i></button>
                            <button class="seo-dd-swiper-btn next" type="button" aria-label="Next package"><i
                                    class="bi bi-arrow-right"></i></button>
                        </div>
                    </div>
                    @endif --}}
                </section>


                <section id="why" class="seo-dd-section seo-dd-why-section">
                    <div class="seo-dd-why-head">
                         <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>Why Choose Us?</span></p>
                        <span class="seo-dd-why-divider" aria-hidden="true"></span>
                    </div>
                    <div class="seo-dd-card-grid seo-dd-feature-grid seo-dd-why-grid">
                        @foreach($whyChooseItems as $item)
                            @php
                                $tone = $loop->odd ? 'red' : 'teal';
                                $icon = $whyChooseIcons[$loop->index] ?? 'bi-stars';
                            @endphp
                            <article class="seo-dd-why-card seo-dd-why-card--{{ $tone }}">
                                <div class="seo-dd-why-icon" aria-hidden="true">
                                    <i class="bi {{ $icon }}"></i>
                                </div>
                                <span class="seo-dd-why-rule" aria-hidden="true"></span>
                                <h3>{{ $item['title'] }}</h3>
                                @if($item['description'] !== '')
                                    <p>{{ $item['description'] }}</p>
                                @endif
                                <span class="seo-dd-why-wave" aria-hidden="true"></span>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="besttime" class="seo-dd-section">
                    <div class="seo-dd-title-wrap">
                        <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>Season Guide</span></p>
                    </div>
                    <div class="seo-dd-card-grid seo-dd-season-grid">
                        @foreach($seasons as $season)
                            @php
                                $seasonName = $season['name'] ?? 'Best Season';
                                $seasonWeather = $season['weather'] ?? 'Comfortable weather';
                                $seasonActivities = collect($season['activities'] ?? [])
                                    ->map(fn ($activity) => is_array($activity) ? ($activity['value'] ?? $activity['label'] ?? '') : $activity)
                                    ->filter(fn ($activity) => trim((string) $activity) !== '')
                                    ->values()
                                    ->all();
                                $activityLine = !empty($seasonActivities) ? implode(', ', $seasonActivities) : 'Sightseeing, local exploration';
                                $seasonRecommendation = $season['recommendation'] ?? 'Great for balanced travel plans.';
                                $seasonNameLower = strtolower($seasonName . ' ' . $seasonWeather);
                                $crowdLevel = $season['crowd_level'] ?? (str_contains($seasonNameLower, 'peak') || str_contains($seasonNameLower, 'july') || str_contains($seasonNameLower, 'november') || str_contains($seasonNameLower, 'december') ? 'High - book ahead' : (str_contains($seasonNameLower, 'off') || str_contains($seasonNameLower, 'monsoon') ? 'Low to medium' : 'Moderate'));
                                $packingTip = $season['packing_tip'] ?? (str_contains($seasonNameLower, 'winter') || str_contains($seasonNameLower, 'snow') || str_contains($seasonNameLower, '-') ? 'Carry warm layers and comfortable boots' : (str_contains($seasonNameLower, 'summer') || str_contains($seasonNameLower, 'warm') ? 'Light cottons, sunscreen, and sunglasses' : 'Layered clothing and comfortable walking shoes'));
                                $seasonHighlight = $season['highlight'] ?? (!empty($seasonActivities) ? ($seasonActivities[0] . ' and scenic local experiences') : 'Balanced weather and flexible sightseeing plans');
                            @endphp
                            <article class="seo-dd-card seo-dd-season-card">
                                <span class="seo-dd-season-icon"><i
                                        class="{{ $season['icon'] ?? 'bi bi-cloud-sun' }}"></i></span>
                                <h3>{{ $seasonName }}</h3>
                                <p class="seo-dd-weather">{{ $seasonWeather }}</p>
                                <div class="seo-dd-badges">
                                    @foreach($seasonActivities as $activity)
                                        <span class="seo-dd-badge">{{ $activity }}</span>
                                    @endforeach
                                </div>
                                <p class="seo-dd-reco">{{ $seasonRecommendation }}</p>
                                <div class="seo-dd-season-details">
                                    <p><strong>Best activities:</strong> {{ $activityLine }}</p>
                                    <p><strong>Packing tip:</strong> {{ $packingTip }}</p>
                                    <p><strong>Crowd level:</strong> {{ $crowdLevel }}</p>
                                    <p><strong>Highlight:</strong> {{ $seasonHighlight }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="blogs" class="seo-dd-section">
                    <div class="seo-dd-title-wrap">
                        <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>Travel Guides & Blogs</span></p>
                    </div>
                    @php
                        $blogCards = collect($blogs)->values();
                    @endphp
                    @if($blogCards->isEmpty())
                        <article class="seo-dd-card seo-dd-empty-card">
                            <h3>No blogs uploaded yet</h3>
                            <p>Blogs linked to {{ $destination->name }} from the admin panel will appear here.</p>
                        </article>
                    @else
                        <div class="seo-dd-card-grid seo-dd-blog-grid">
                            @foreach($blogCards as $index => $blog)
                                @php
                                    $isFeaturedBlog = !empty($blog['is_featured']) || $index < 2;
                                    $blogTitle = $blog['title'] ?? 'Travel Guide';
                                    $blogDate = !empty($blog['date']) ? \Carbon\Carbon::parse($blog['date'])->format('d M') : '';
                                    $blogAuthor = $blog['author'] ?? 'Travel Team';
                                    $blogRole = $blog['role'] ?? 'Verified writer';
                                    $blogSlug = \Illuminate\Support\Str::slug($blog['slug'] ?? $blogTitle) ?: 'travel-guide';
                                    $blogUrl = $blog['url'] ?? route('blog.show', [
                                        'destination' => $destination,
                                        'blog' => $blogSlug,
                                    ]);
                                @endphp
                                <a href="{{ $blogUrl }}"
                                    class="seo-dd-card seo-dd-blog-card {{ $isFeaturedBlog ? 'is-featured' : 'is-compact' }}">
                                    <img src="{{ $mediaUrl($blog['image'] ?? $destinationImage) }}" alt="{{ $blogTitle }}"
                                        loading="lazy">
                                    <div class="seo-dd-blog-overlay"></div>
                                    <div class="seo-dd-blog-content">
                                        @if($isFeaturedBlog)
                                            <span class="seo-dd-blog-pill">Featured</span>
                                        @endif
                                        <h3>{{ $blogTitle }}</h3>
                                        <p>{{ $blog['excerpt'] ?? '' }}</p>
                                        <div class="seo-dd-blog-meta">
                                            <div class="seo-dd-blog-author">
                                                <span
                                                    class="seo-dd-blog-avatar">{{ strtoupper(substr($blogAuthor, 0, 1)) }}</span>
                                                <div>
                                                    <strong>{{ $blogAuthor }}</strong>
                                                    <small>{{ $blogRole }}</small>
                                                </div>
                                            </div>
                                            @if($blogDate !== '')
                                                <time datetime="{{ $blog['date'] ?? '' }}">{{ $blogDate }}</time>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

            </main>

            <aside class="seo-dd-sidebar">
                <div class="seo-dd-sidebar-sticky">
                    <article class="seo-dd-card seo-dd-booking-card">
                        <p class="seo-dd-kicker">Book Your Trip</p>
                        <h3>Plan {{ $destination->name }} Vacation</h3>

                        <form action="#" method="POST" class="seo-dd-form">
                            @csrf
                            
                            <label>
                                Travel Month
                                <select name="month">
                                    <option value="">Select month</option>
                                    @foreach($monthOptions ?? ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $month)
                                        <option value="{{ $month }}">{{ $month }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <label>
                                Guests
                                <select name="guests">
                                    @for($guest = 1; $guest <= 10; $guest++)
                                        <option value="{{ $guest }}">{{ $guest }} {{ $guest === 1 ? 'Guest' : 'Guests' }}
                                        </option>
                                    @endfor
                                </select>
                            </label>

                            <button type="submit"
                                class="seo-dd-btn seo-dd-btn-primary seo-dd-btn-enquiry seo-dd-btn-block">Send
                                Enquiry</button>
                            <a href="https://wa.me/919643305791" target="_blank" rel="noopener"
                                class="seo-dd-btn seo-dd-btn-whatsapp seo-dd-btn-block">WhatsApp Expert</a>
                        </form>
                    </article>

                    <article class="seo-dd-card seo-dd-quick-facts">
                        <h4>Quick Destination Facts</h4>
                        <ul>
                            @foreach($quickFacts as $fact)
                                <li><span>{{ $fact['label'] }}</span><strong>{{ $fact['value'] }}</strong></li>
                            @endforeach
                            <li><span>Rating</span><strong>{{ number_format((float) $destination->rating, 1) }}/5</strong></li>
                        </ul>
                    </article>

                    <article class="seo-dd-card seo-dd-sticky-nav">
                        <h4>On This Page</h4>
                        <nav>
                            <a href="#overview" class="seo-dd-anchor is-active">Overview</a>
                            <a href="#gallery" class="seo-dd-anchor">Gallery</a>
                            <a href="#city-packages" class="seo-dd-anchor">City Packages</a>
                            <a href="#packages" class="seo-dd-anchor">Packages</a>
                            <a href="#besttime" class="seo-dd-anchor">Best Time</a>
                            <a href="#blogs" class="seo-dd-anchor">Blogs</a>
                            <a href="#faq" class="seo-dd-anchor">FAQs</a>
                        </nav>
                    </article>

                    <article class="seo-dd-card seo-dd-cta-card">
                        <p class="seo-dd-kicker">Limited Offer</p>
                        <h4>{{ $offerTitle }}</h4>
                        <p>{{ $offerDescription }}</p>
                        @if($offerDiscount !== '')
                            <span class="seo-dd-badge">{{ $offerDiscount }} Off</span>
                        @endif
                        <a href="{{ route('contact', ['offer_destination' => $destination->slug, 'offer' => $offerTitle]) }}#contactFormTitle" class="seo-dd-btn seo-dd-btn-primary seo-dd-btn-block">Claim Offer</a>
                    </article>
                </div>
            </aside>
        </div>

        @if($galleryItems->isNotEmpty())
            @include('destination.partials.gallery-scroller', [
                'items' => $galleryItems,
                'galleryId' => 'destination-gallery',
                'sectionId' => 'gallery',
                'sectionClass' => 'travel-gallery-section--destination',
                'eyebrow' => $destination->name . ' Gallery',
                'title' => '',
                'description' => 'Explore the sights and experiences that make this destination special.',
                'modalTitle' => $destination->name,
                'speed' => '64s',
            ])
        @endif

        <div class="seo-dd-lower-stack">
                <section id="testimonials" class="seo-dd-section">
                    <div class="seo-dd-title-wrap seo-dd-testimonial-head">
                        <div>
                            <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>Social Proof</span></p>
                        </div>
                        <div class="seo-dd-testimonial-stats">
                            <span>4.9 Avg Rating</span>
                            <span>2k+ Happy Travelers</span>
                        </div>
                    </div>

                    <div class="seo-dd-testimonial-slider" data-testimonial-slider>
                        <div class="seo-dd-testimonial-track" data-testimonial-track>
                            @foreach($testimonials as $testimonial)
                                <article class="seo-dd-card seo-dd-testimonial-card" data-testimonial-card>
                                    <span class="seo-dd-quote-mark">“</span>
                                    <p class="seo-dd-review">{{ $testimonial['review'] ?? ($testimonial['text'] ?? '') }}</p>
                                    @if(!empty($testimonial['images']) && is_array($testimonial['images']))
                                        <div class="seo-dd-review-gallery">
                                            @foreach(array_slice($testimonial['images'], 0, 5) as $imageIndex => $image)
                                                <a href="{{ $mediaUrl($image) }}" target="_blank" rel="noopener">
                                                    <img src="{{ $mediaUrl($image) }}"
                                                        alt="Travel photo {{ $imageIndex + 1 }} shared by {{ $testimonial['name'] ?? 'Traveler' }}"
                                                        loading="lazy">
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="seo-dd-user">
                                        @if(!empty($testimonial['image']))
                                            <img src="{{ $mediaUrl($testimonial['image']) }}" alt="{{ $testimonial['name'] ?? 'Traveler' }}">
                                        @endif
                                        <div class="seo-dd-user-meta">
                                            <h3>{{ $testimonial['name'] ?? 'Traveler' }}</h3>
                                            <p>{{ $testimonial['location'] ?? '' }}</p>
                                        </div>
                                        <p class="seo-dd-stars"><span>★</span> {{ number_format((float) ($testimonial['rating'] ?? 5), 1) }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="seo-dd-testimonial-controls">
                            <button class="seo-dd-swiper-btn seo-dd-testimonial-prev" type="button" data-testimonial-prev
                                aria-label="Previous testimonial"><i class="bi bi-arrow-left"></i></button>
                            <div class="seo-dd-testimonial-pagination" data-testimonial-pagination></div>
                            <button class="seo-dd-swiper-btn seo-dd-testimonial-next" type="button" data-testimonial-next
                                aria-label="Next testimonial"><i class="bi bi-arrow-right"></i></button>
                        </div>
                    </div>
                </section>

                <section id="faq" class="seo-dd-section seo-dd-faq-section" itemscope itemtype="https://schema.org/FAQPage">
                    <div class="seo-dd-faq-copy">
                        <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>FAQs</span></p>
                        <h2>General Questions asked by customers.</h2>
                        <div class="seo-dd-faq-support">
                            <p>Our friendly team is always here to help you with quick, clear, and reliable answers whenever needed.</p>
                            <a href="{{ route('contact') }}" class="seo-dd-faq-cta">Contact Sales</a>
                        </div>
                    </div>
                    <div class="seo-dd-faq-list">
                        @foreach($faqs as $index => $faq)
                            <article class="seo-dd-faq-item" itemscope itemprop="mainEntity"
                                itemtype="https://schema.org/Question">
                                <button class="seo-dd-faq-btn {{ $index === 0 ? 'is-open' : '' }}" type="button"
                                    data-faq-toggle aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                    <span itemprop="name">{{ $faq['question'] ?? ($faq['q'] ?? '') }}</span>
                                    <span class="seo-dd-faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="seo-dd-faq-panel {{ $index === 0 ? 'is-open' : '' }}" itemscope
                                    itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                    <p itemprop="text">{{ $faq['answer'] ?? ($faq['a'] ?? '') }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="related" class="seo-dd-section">
                    <div class="seo-dd-title-wrap">
                        <p class="seo-dd-kicker seo-dd-section-eyebrow"><span>Related Packages</span></p>
                    </div>
                    @if(empty($relatedPackageItems))
                        <article class="seo-dd-card seo-dd-empty-card">
                            <h3>No related packages found</h3>
                            <p>Packages with the same category or travel style will appear here after they are uploaded from admin.</p>
                        </article>
                    @else
                        <div class="seo-dd-card-grid seo-dd-related-grid">
                            @foreach($relatedPackageItems as $related)
                                @php
                                    $relatedMeta = collect([$related['category'] ?? null, $related['travel_style'] ?? null])
                                        ->filter(fn ($item) => trim((string) $item) !== '')
                                        ->implode(' • ');
                                @endphp
                                <a href="{{ $related['url'] ?? '#' }}" class="seo-dd-related-card">
                                    <img src="{{ $mediaUrl($related['image'] ?? $destinationImage) }}" alt="{{ $related['name'] }}">
                                    <span class="seo-dd-related-fav" aria-hidden="true"><i class="bi bi-heart"></i></span>
                                    <span class="seo-dd-related-shade"></span>
                                    <span class="seo-dd-related-content">
                                        <span class="seo-dd-related-name">{{ $related['name'] }}</span>
                                        @if($relatedMeta !== '')
                                            <span class="seo-dd-related-type">{{ $relatedMeta }}</span>
                                        @endif
                                        <span class="seo-dd-related-meta">
                                            @if(!empty($related['price']))
                                                <span><i class="bi bi-tag"></i> from {{ $related['price'] }}</span>
                                            @endif
                                            @if(!empty($related['duration']))
                                                <span><i class="bi bi-clock"></i> {{ $related['duration'] }}</span>
                                            @endif
                                        </span>
                                        <span class="seo-dd-related-action">View package</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.seo-dd-form select[name="month"]').forEach(function (select, index) {
                const label = select.closest('label');
                if (!label || !label.parentNode || !select.form) return;

                const id = 'seoTravelMonth-' + index;
                const field = document.createElement('div');
                field.className = 'seo-dd-month-field';
                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.id = id + '-trigger';
                trigger.className = 'seo-dd-month-trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.setAttribute('aria-controls', id + '-list');
                const valueText = document.createElement('span');
                valueText.id = id + '-value';
                trigger.appendChild(valueText);
                trigger.setAttribute('aria-labelledby', id + '-label ' + valueText.id);

                const list = document.createElement('div');
                list.id = id + '-list';
                list.className = 'seo-dd-month-list';
                list.setAttribute('role', 'listbox');
                list.setAttribute('aria-labelledby', id + '-label');
                list.hidden = true;
                const options = Array.from(select.options).map(function (option, optionIndex) {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'seo-dd-month-option';
                    item.setAttribute('role', 'option');
                    item.tabIndex = -1;
                    item.disabled = option.disabled;
                    item.textContent = option.textContent;
                    item.addEventListener('click', function () {
                        select.selectedIndex = optionIndex;
                        select.dispatchEvent(new Event('input', { bubbles: true }));
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        sync();
                        close(true);
                    });
                    list.appendChild(item);
                    return item;
                });
                function sync() {
                    const selected = select.selectedIndex;
                    valueText.textContent = select.options[selected]?.textContent || 'Select month';
                    options.forEach((item, i) => item.setAttribute('aria-selected', String(i === selected)));
                }
                function close(restoreFocus = false) {
                    list.hidden = true;
                    trigger.setAttribute('aria-expanded', 'false');
                    if (restoreFocus) trigger.focus();
                }
                function open() {
                    sync();
                    list.hidden = false;
                    trigger.setAttribute('aria-expanded', 'true');
                    const selected = options[select.selectedIndex];
                    (selected && !selected.disabled ? selected : options.find(item => !item.disabled))?.focus();
                }
                trigger.addEventListener('click', () => list.hidden ? open() : close(true));
                trigger.addEventListener('keydown', function (event) {
                    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                        event.preventDefault();
                        open();
                    }
                });
                list.addEventListener('keydown', function (event) {
                    const enabled = options.filter(item => !item.disabled);
                    const current = enabled.indexOf(document.activeElement);
                    let next;
                    if (event.key === 'ArrowDown') next = Math.min(current + 1, enabled.length - 1);
                    else if (event.key === 'ArrowUp') next = Math.max(current - 1, 0);
                    else if (event.key === 'Home') next = 0;
                    else if (event.key === 'End') next = enabled.length - 1;
                    else if (event.key === 'Escape') {
                        event.preventDefault();
                        event.stopPropagation();
                        close(true);
                        return;
                    } else return;
                    event.preventDefault();
                    enabled[next]?.focus();
                });
                document.addEventListener('click', function (event) {
                    if (!field.contains(event.target)) close();
                });
                field.addEventListener('focusout', function (event) {
                    if (!field.contains(event.relatedTarget)) close();
                });
                select.addEventListener('change', sync);
                select.form.addEventListener('reset', () => requestAnimationFrame(function () { sync(); close(); }));
                sync();

                // Keep the real select and its original name/values for form submission and no-JS fallback.
                label.parentNode.insertBefore(field, label);
                field.appendChild(label);
                field.appendChild(select);
                label.id = id + '-label';
                label.htmlFor = trigger.id;
                field.appendChild(trigger);
                field.appendChild(list);
                select.hidden = true;
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const destinationFilterOffcanvas = document.getElementById('dfFilterOffcanvas');
        if (destinationFilterOffcanvas && destinationFilterOffcanvas.parentElement !== document.body) {
            document.body.appendChild(destinationFilterOffcanvas);
        }

                    // ✅ Use getElementsByClassName correctly
    const scrollContainer = document.getElementsByClassName("df-cards-grid")[0];
    const scrollLeft = document.getElementsByClassName("left-button-destination")[0];
    const scrollRight = document.getElementsByClassName("right-button-destination")[0];

    scrollLeft.addEventListener("click", () => {
        scrollContainer.scrollBy({
            left: -200,
            behavior: "smooth"
        });
    });

    scrollRight.addEventListener("click", () => {
        scrollContainer.scrollBy({
            left: 200,
            behavior: "smooth"
        });
    });

        document.addEventListener('DOMContentLoaded', function () {
            const desktopSidebarToggle = document.getElementById('dfDesktopSidebarToggle');
            const desktopSidebarSection = document.getElementById('dfSection');

            if (desktopSidebarToggle && desktopSidebarSection) {
                desktopSidebarToggle.addEventListener('click', function () {
                    const isCollapsed = desktopSidebarSection.classList.toggle('df-sidebar-collapsed');
                    desktopSidebarToggle.setAttribute('aria-pressed', isCollapsed ? 'true' : 'false');
                    const label = desktopSidebarToggle.querySelector('span');
                    if (label) {
                        label.textContent = isCollapsed ? 'Show Filters' : 'Slide Filters';
                    }
                });
            }

            const readMoreContent = document.querySelector('[data-seo-readmore]');
            const readMoreToggle = document.querySelector('[data-seo-toggle]');

            if (readMoreContent && readMoreToggle) {
                readMoreToggle.addEventListener('click', function () {
                    const isExpanded = readMoreContent.classList.toggle('is-expanded');
                    readMoreContent.classList.toggle('is-collapsed', !isExpanded);
                    readMoreToggle.textContent = isExpanded ? 'Read Less' : 'Read More';
                    readMoreToggle.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
                });
            }

            document.querySelectorAll('.seo-dd-anchor').forEach(function (anchor) {
                anchor.addEventListener('click', function (event) {
                    const target = document.querySelector(anchor.getAttribute('href'));
                    if (!target) {
                        return;
                    }
                    event.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            document.querySelectorAll('[data-seo-offcanvas-anchor]').forEach(function (anchor) {
                anchor.addEventListener('click', function () {
                    const offcanvasElement = anchor.closest('.offcanvas');
                    if (!offcanvasElement || typeof bootstrap === 'undefined' || !bootstrap.Offcanvas) {
                        return;
                    }
                    const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(offcanvasElement);
                    offcanvasInstance.hide();
                });
            });

            const sections = Array.from(document.querySelectorAll('#overview, #gallery, #city-packages, #packages, #besttime, #blogs, #faq'));
            const anchors = Array.from(document.querySelectorAll('.seo-dd-anchor'));

            if (sections.length && anchors.length && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) {
                            return;
                        }
                        const activeId = '#' + entry.target.id;
                        anchors.forEach(function (anchor) {
                            anchor.classList.toggle('is-active', anchor.getAttribute('href') === activeId);
                        });
                    });
                }, {
                    rootMargin: '-35% 0px -55% 0px',
                    threshold: 0.1,
                });

                sections.forEach(function (section) {
                    observer.observe(section);
                });
            }

            document.querySelectorAll('[data-faq-toggle]').forEach(function (toggle) {
                toggle.addEventListener('click', function () {
                    const panel = toggle.nextElementSibling;
                    const faqSection = toggle.closest('.seo-dd-faq-section') || document;
                    if (!panel) {
                        return;
                    }
                    const isOpen = panel.classList.contains('is-open');

                    faqSection.querySelectorAll('.seo-dd-faq-btn').forEach(function (btn) {
                        btn.classList.remove('is-open');
                        btn.setAttribute('aria-expanded', 'false');
                    });
                    faqSection.querySelectorAll('.seo-dd-faq-panel').forEach(function (item) {
                        item.classList.remove('is-open');
                    });

                    if (!isOpen) {
                        toggle.classList.add('is-open');
                        toggle.setAttribute('aria-expanded', 'true');
                        panel.classList.add('is-open');
                    }
                });
            });

            if (typeof Swiper !== 'undefined') {
                const packageSwiperElement = document.querySelector('[data-swiper-packages]');
                if (packageSwiperElement) {
                    new Swiper(packageSwiperElement, {
                        slidesPerView: 1.15,
                        spaceBetween: 16,
                        navigation: {
                            nextEl: '.seo-dd-swiper-btn.next',
                            prevEl: '.seo-dd-swiper-btn.prev',
                        },
                        breakpoints: {
                            640: { slidesPerView: 2.1 },
                            992: { slidesPerView: 2.4 },
                            1200: { slidesPerView: 2.8 }
                        }
                    });
                }

            }

            const testimonialSlider = document.querySelector('[data-testimonial-slider]');
            if (testimonialSlider) {
                const track = testimonialSlider.querySelector('[data-testimonial-track]');
                const cards = Array.from(testimonialSlider.querySelectorAll('[data-testimonial-card]'));
                const prevButton = testimonialSlider.querySelector('[data-testimonial-prev]');
                const nextButton = testimonialSlider.querySelector('[data-testimonial-next]');
                const pagination = testimonialSlider.querySelector('[data-testimonial-pagination]');

                if (track && cards.length) {
                    let activeIndex = 0;

                    const getGap = function () {
                        return parseFloat(window.getComputedStyle(track).columnGap || '22') || 22;
                    };

                    const getVisibleCards = function () {
                        return window.matchMedia('(min-width: 992px)').matches ? 2 : 1;
                    };

                    const isMobileView = function () {
                        return window.matchMedia('(max-width: 767px)').matches;
                    };

                    const getMaxIndex = function () {
                        return Math.max(0, cards.length - getVisibleCards());
                    };

                    const getPageCount = function () {
                        return getMaxIndex() + 1;
                    };

                    const getStep = function () {
                        return cards[0].getBoundingClientRect().width + getGap();
                    };

                    const goTo = function (index) {
                        activeIndex = Math.max(0, Math.min(getMaxIndex(), index));
                        if (isMobileView()) {
                            track.style.transform = 'translateX(0)';
                            track.scrollTo({
                                left: cards[activeIndex].offsetLeft,
                                behavior: 'smooth',
                            });
                        } else {
                            track.scrollLeft = 0;
                            track.style.transform = 'translateX(-' + (activeIndex * getStep()) + 'px)';
                        }
                        updatePagination();
                    };

                    const updatePagination = function () {
                        pagination?.querySelectorAll('button').forEach(function (dot, index) {
                            dot.classList.toggle('swiper-pagination-bullet-active', index === activeIndex);
                        });
                    };

                    const buildPagination = function () {
                        pagination?.replaceChildren(...Array.from({ length: getPageCount() }, function (_item, index) {
                            const dot = document.createElement('button');
                            dot.type = 'button';
                            dot.className = 'swiper-pagination-bullet' + (index === activeIndex ? ' swiper-pagination-bullet-active' : '');
                            dot.setAttribute('aria-label', 'Go to testimonial ' + (index + 1));
                            dot.addEventListener('click', function () {
                                goTo(index);
                            });
                            return dot;
                        }));
                    };

                    const refreshSlider = function () {
                        activeIndex = Math.min(activeIndex, getMaxIndex());
                        if (isMobileView()) {
                            track.style.transform = 'translateX(0)';
                        }
                        testimonialSlider.querySelector('.seo-dd-testimonial-controls')?.toggleAttribute('hidden', getPageCount() <= 1);
                        buildPagination();
                        goTo(activeIndex);
                    };

                    prevButton?.addEventListener('click', function () {
                        goTo(activeIndex - 1);
                    });

                    nextButton?.addEventListener('click', function () {
                        goTo(activeIndex + 1);
                    });

                    track.addEventListener('scroll', function () {
                        if (!isMobileView()) {
                            return;
                        }

                        const scrolledIndex = Math.round(track.scrollLeft / getStep());
                        const nextIndex = Math.max(0, Math.min(getMaxIndex(), scrolledIndex));
                        if (nextIndex !== activeIndex) {
                            activeIndex = nextIndex;
                            updatePagination();
                        }
                    });

                    window.addEventListener('resize', refreshSlider);

                    refreshSlider();
                }
            }
        });
    </script>

    <script type="application/ld+json">
                            {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($faq) {
            return [
                '@type' => 'Question',
                'name' => $faq['question'] ?? ($faq['q'] ?? ''),

'acceptedAnswer' => [
    '@type' => 'Answer',
    'text' => $faq['answer'] ?? ($faq['a'] ?? ''),
],
            ];
        }, $faqs),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
                        </script>
@endpush
