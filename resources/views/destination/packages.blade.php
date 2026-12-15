@extends('layouts.app')

@section('content')
    {{-- Mobile Filter Trigger (sticky) --}}
    <div class="df-mobile-filter-bar d-lg-none">
        <button class="df-mobile-filter-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#dfFilterOffcanvas"
            aria-controls="dfFilterOffcanvas" aria-label="Open package filters" title="Open filters">
            <i class="bi bi-sliders2"></i>
            <span>Filters</span>
            <span class="df-filter-badge" id="dfMobileFilterBadge" style="display:none;">0</span>
        </button>
        <div class="df-mobile-sort-wrap">
            <select class="df-mobile-sort-select" id="dfMobileSortSelect" aria-label="Sort by" title="Sort packages">
                <option value="popular">Most Popular</option>
                <option value="budget">Budget Friendly</option>
                <option value="luxury">Luxury</option>
                <option value="trending">Trending</option>
                <option value="duration">Duration</option>
            </select>
            <i class="bi bi-chevron-down df-mobile-sort-chevron"></i>
        </div>
    </div>

    {{-- Mobile Offcanvas Sidebar --}}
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

    <section class="df-section" id="dfSection">
        <div class="df-wrapper">
            {{-- LEFT SIDEBAR --}}
            <aside class="df-sidebar d-none d-lg-flex" id="dfSidebar" aria-label="Filter destinations">
                <div class="df-sidebar-inner">
                    <div class="df-sidebar-head">
                        <div class="df-sidebar-head-icon">
                            <i class="bi bi-compass"></i>
                        </div>
                        <div>
                            <h2 class="df-sidebar-title">Find Your Perfect Journey</h2>
                            <p class="df-sidebar-subtitle">Filter curated travel experiences based on your travel style.</p>
                        </div>
                    </div>

                    <div class="df-filter-group" id="dfDesktopDestGroup">
                        <label class="df-filter-label" for="dfDestination">
                            <i class="bi bi-geo-alt"></i> Destination
                        </label>
                        <div class="df-select-wrap">
                            <select class="df-select" id="dfDestination" aria-label="Select destination">
                                <option value="">All Destinations</option>
                                <option value="bali">Bali</option>
                                <option value="goa">Goa</option>
                                <option value="dubai">Dubai</option>
                                <option value="thailand">Thailand</option>
                                <option value="maldives">Maldives</option>
                                <option value="kashmir">Kashmir</option>
                                <option value="kerala">Kerala</option>
                                <option value="switzerland">Switzerland</option>
                            </select>
                            <i class="bi bi-chevron-down df-select-chevron"></i>
                        </div>
                    </div>

                    <div class="df-filter-group" id="dfDesktopBudgetGroup">
                        <label class="df-filter-label">
                            <i class="bi bi-currency-rupee"></i> Budget
                        </label>
                        <div class="df-budget-options" id="dfBudgetOptions" role="radiogroup" aria-label="Budget range">
                        </div>
                    </div>

                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-clock"></i> Duration
                        </label>
                        <div class="df-chip-group" id="dfDurationGroup" role="group" aria-label="Duration">
                            <button class="df-chip" data-filter="duration" data-value="weekend"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-weekend" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> Weekend</button>
                            <button class="df-chip" data-filter="duration" data-value="3-5"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-3-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> 3–5 Days</button>
                            <button class="df-chip" data-filter="duration" data-value="5-7"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-5-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> 5–7 Days</button>
                            <button class="df-chip" data-filter="duration" data-value="7+"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-7-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> 7+ Days</button>
                        </div>
                    </div>

                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-heart"></i> Travel Style
                        </label>
                        <div class="df-chip-group df-chip-group--wrap" id="dfStyleGroup" role="group"
                            aria-label="Travel style">
                            <button class="df-chip" data-filter="style" data-value="honeymoon"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-honeymoon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg> Honeymoon</button>
                            <button class="df-chip" data-filter="style" data-value="adventure"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-adventure" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5L16 8Z"/></svg> Adventure</button>
                            <button class="df-chip" data-filter="style" data-value="family"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-family" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/></svg> Family</button>
                            <button class="df-chip" data-filter="style" data-value="solo"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-solo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="6" width="14" height="15" rx="4"/><path d="M9 6V4a3 3 0 0 1 6 0v2M8 13h8v5H8z"/></svg> Solo</button>
                            <button class="df-chip" data-filter="style" data-value="friends"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-friends" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 2 2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4L12 2Z"/></svg> Friends</button>
                            <button class="df-chip" data-filter="style" data-value="luxury"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-luxury" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 9 4-5h10l4 5-9 11L3 9Z M3 9h18M7 4l5 16 5-16"/></svg> Luxury</button>
                            <button class="df-chip" data-filter="style" data-value="corporate-tour"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-corporate-tour" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 21V7h9v14M12 21V3h9v18M1 21h22M6 11h3m-3 4h3m6-8h3m-3 4h3m-3 4h3"/></svg> Corporate Tour</button>
                        </div>
                    </div>

                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-globe2"></i> Trip Type
                        </label>
                        <div class="df-toggle-pill" id="dfTripToggle" role="radiogroup" aria-label="Trip type">
                            <button class="df-toggle-btn df-toggle-btn--active" data-value="all"
                                aria-pressed="true">All</button>
                            <button class="df-toggle-btn" data-value="domestic" aria-pressed="false">Domestic</button>
                            <button class="df-toggle-btn" data-value="international"
                                aria-pressed="false">International</button>
                        </div>
                    </div>

                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-sun"></i> Season
                        </label>
                        <div class="df-chip-group df-chip-group--wrap" id="dfSeasonGroup" role="group" aria-label="Season">
                            <button class="df-chip" data-filter="season" data-value="summer"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-summer" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/></svg> Summer</button>
                            <button class="df-chip" data-filter="season" data-value="winter"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-winter" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2v20M3.3 7l17.4 10M3.3 17 20.7 7M9 4l3 3 3-3M9 20l3-3 3 3"/></svg> Winter</button>
                            <button class="df-chip" data-filter="season" data-value="monsoon"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-monsoon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 15a4 4 0 1 1 1-7 6 6 0 0 1 11 2 3 3 0 0 1 0 5H5Zm2 3-1 3m6-3-1 3m6-3-1 3"/></svg> Monsoon</button>
                            <button class="df-chip" data-filter="season" data-value="december"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-december" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> December</button>
                        </div>
                    </div>

                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-star"></i> Minimum Rating
                        </label>
                        <div class="df-chip-group" id="dfRatingGroup" role="radiogroup" aria-label="Minimum rating">
                            <button class="df-chip" data-filter="rating" data-value="4"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg> 4 &amp; above</button>
                            <button class="df-chip" data-filter="rating" data-value="4.5"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg> 4.5 &amp; above</button>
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
                            <i class="bi bi-search"></i> Explore Packages
                        </button>
                    </div>
                </div>
            </aside>

            {{-- RIGHT CONTENT --}}
            <div class="df-results" id="dfResults">
                <div class="df-results-topbar">
                    <div class="df-results-meta">
                        <h2 class="df-results-title">Explore Travel Packages</h2>
                        <p class="df-results-subtitle">Handpicked journeys curated based on your travel preferences.</p>
                    </div>
                    <div class="df-results-controls">
                        <span class="df-results-count" id="dfResultsCount" data-result-label="packages">{{ count($allPackages) }} packages found</span>
                        <div class="df-active-filters" id="dfActiveFilters" aria-live="polite"></div>
                        <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">Back to Home</a>
                    </div>
                </div>

                <div class="df-cards-grid df-cards2" id="dfCardsGrid" aria-live="polite" aria-label="Package results">

                    @forelse ($allPackages as $package)
                        <article class="df-card" data-destination="{{ strtolower($package['destination_name'] ?? 'other') }}"
                            data-type="{{ $package['type'] ?? 'domestic' }}"
                            data-style="{{ $package['style'] ?? 'family,friends' }}"
                            data-season="{{ $package['season'] ?? 'summer,winter' }}"
                            data-duration="{{ $package['duration_code'] ?? '5-7' }}"
                            data-rating="{{ $package['rating'] ?? 4.5 }}"
                            data-price="{{ $package['price_numeric'] ?? (is_numeric($package['discounted_price'] ?? null) ? (float) $package['discounted_price'] : ($package['price_numeric'] ?? 25000)) }}"
                            data-category="{{ $package['category_key'] ?? \Illuminate\Support\Str::slug($package['category'] ?? $package['tag'] ?? '') }}"
                            data-detail-url="{{ $package['detail_url'] }}"
                            data-tag="{{ $package['tag'] ?? '' }}"
                            style="position: relative;">
                            <a href="{{ $package['detail_url'] }}" class="df-card-full-link"
                                style="position: absolute; inset: 0; z-index: 3; border-radius: inherit; text-decoration: none;"
                                aria-label="View details for {{ $package['name'] }}"></a>
                            <div class="df-card-img-wrap">
                                <img src="{{ $package['image'] }}" alt="{{ $package['name'] }}" class="df-card-img"
                                    loading="lazy">
                                <div class="df-card-overlay"></div>
                                @if (!empty($package['tag']))
                                    <div class="df-card-badges">
                                        <span class="df-badge df-badge--{{ $package['tag'] }}">{{ ucfirst($package['tag']) }}</span>
                                    </div>
                                @endif
                                <button class="df-wishlist-btn" aria-label="Add {{ $package['name'] }} to wishlist" title="Add to wishlist" data-wishlisted="false">
                                    <i class="bi bi-heart"></i>
                                </button>
                                <div class="df-card-rating">
                                    <i class="bi bi-star-fill"></i>
                                    {{ $package['rating'] ?? number_format($package['destination']->rating ?? 4.6, 1) }}
                                </div>
                            </div>
                            <div class="df-card-body">
                                <div class="df-card-header">
                                    <div>
                                        <h3 class="df-card-name">{{ $package['name'] }}</h3>
                                        <p class="df-card-location"><i class="bi bi-geo-alt-fill"></i>
                                            {{ \App\Support\PackageCatalog::displayLocation($package['destination_country'] ?? $package['destination_name']) }}</p>
                                    </div>
                                    <div class="df-card-price-block">
                                        <span class="df-price-from">From</span>
                                        <span class="df-price">{{ $package['discounted_price'] ?? $package['price'] }}</span>
                                    </div>
                                </div>
                                <div class="df-card-highlights">
                                    <span><i class="bi bi-clock"></i> {{ \App\Support\PackageCatalog::duration($package['duration'], null) }}</span>
                                    <span><i class="bi bi-check-circle"></i> Hotel Included</span>
                                    <span><i class="bi bi-camera"></i> Sightseeing</span>
                                </div>
                                <div class="df-card-tags">
                                    @foreach(explode(',', $package['style_labels'] ?? 'Family,Friends') as $style)
                                        <span class="df-tag">{{ trim($style) }}</span>
                                    @endforeach
                                </div>
                                <a href="{{ $package['detail_url'] }}" class="df-card-btn">View Details <i
                                        class="bi bi-arrow-right"></i></a>
                            </div>
                        </article>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0">No packages found yet.</div>
                        </div>
                    @endforelse
                </div>

                <div class="df-no-results" id="dfNoResults" style="display:none;" aria-live="assertive">
                    <div class="df-no-results-inner">
                        <div class="df-no-results-icon"><i class="bi bi-search-heart"></i></div>
                        <h3>No packages found</h3>
                        <p>Try adjusting your filters or clearing them to discover more destinations.</p>
                        <button class="df-btn-search" id="dfClearFiltersAlt" type="button">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
