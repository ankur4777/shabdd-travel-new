@extends('layouts.app')

@section('meta')
    <title>{{ $pageTitle }} | Shabdd Travels</title>
    <meta name="description" content="{{ $heroSubtitle }}">
@endsection

@push('styles')
<style>
    .season-specials { background: #f7f7f7; color: #172033; padding-bottom: 48px; }
    .season-specials .season-hero { background: linear-gradient(120deg, #172033, #334155); color: #fff; border-radius: 24px; padding: clamp(24px, 5vw, 64px); margin: 24px auto; }
    .season-specials .season-hero h1 { font-size: clamp(2rem, 4vw, 3.5rem); color: #fff; }
    .season-specials .season-kicker { color: #ffb7b3; font-weight: 700; }
    .season-specials .season-tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; }
    .season-specials .season-tabs a { padding: 12px 16px; border: 1px solid #dfe4eb; border-radius: 10px; background: #fff; color: #172033; text-decoration: none; font-weight: 600; }
    .season-specials .season-tabs a[aria-current="page"] { background: #a31b16; color: #fff; border-color: #a31b16; }
    .season-specials .season-panel { background: #fff; border: 1px solid #e4e7ec; border-radius: 16px; padding: clamp(16px, 3vw, 28px); }
    .season-specials .season-card { overflow: hidden; height: 100%; }
    .season-specials .season-card img { width: 100%; height: 200px; object-fit: cover; display: block; }
    .season-specials .season-card-body { padding: 18px; display: flex; flex-direction: column; gap: 10px; }
    .season-specials .season-card-body h3 { font-size: 1.15rem; overflow-wrap: anywhere; }
    .season-specials .season-price { font-weight: 800; font-size: 1.2rem; }
    .season-specials .season-action { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 10px 16px; border-radius: 8px; background: #a31b16; color: #fff; border: 0; text-decoration: none; font-weight: 700; }
    .season-specials .season-action:hover { background: #861410; color: #fff; }
    .season-specials a:focus-visible, .season-specials button:focus-visible { outline: 2px solid #172033; outline-offset: 3px; }
    .season-specials #season-packages { scroll-margin-top: 110px; }
</style>
@endpush

@section('content')
<main class="season-specials">
    <div class="container pt-2">
        <section class="season-hero" aria-labelledby="season-title">
            <span class="season-kicker">{{ $heroKicker }}</span>
            <h1 id="season-title" class="mt-2">{{ $pageTitle }}</h1>
            <p class="lead">{{ $heroSubtitle }}</p>
            <p>{{ $heroHighlight }}</p>
            <a class="season-action" href="#season-packages">Explore packages</a>
        </section>
        <nav class="season-tabs" aria-label="Seasonal tours">
            @foreach($seasonTabs as $tab)
                <a href="{{ $tab['route'] }}" @if($tab['active']) aria-current="page" @endif>{{ $tab['label'] }}</a>
            @endforeach
        </nav>
        <section id="season-packages" aria-labelledby="season-packages-title">
            <h2 id="season-packages-title">{{ $introTitle }}</h2>
            <p>{{ $introText }}</p>
            <form class="season-panel mb-4" method="get" action="{{ url()->current() }}#season-packages" aria-label="Filter seasonal packages">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-4 col-xl-2">
                        <label for="season-destination" class="form-label">Destination</label>
                        <select id="season-destination" name="destination" class="form-select">
                            <option value="">All destinations</option>
                            @foreach($destinationOptions as $destination)
                                <option value="{{ $destination }}" @selected($selectedDestination === $destination)>{{ $destination }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label for="season-style" class="form-label">Travel style</label>
                        <select id="season-style" name="travel_style" class="form-select">
                            <option value="">All styles</option>
                            @foreach($travelStyleOptions as $style)
                                <option value="{{ $style['value'] }}" @selected($selectedTravelStyle === $style['value'])>{{ $style['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label for="season-duration" class="form-label">Duration</label>
                        <select id="season-duration" name="duration" class="form-select">
                            @foreach($durationOptions as $duration)
                                <option value="{{ $duration['value'] }}" @selected($selectedDuration === $duration['value'])>{{ $duration['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <label for="season-min-price" class="form-label">Min price (₹)</label>
                        <input id="season-min-price" name="min_price" class="form-control" type="number" min="0" step="1" value="{{ $selectedMinPrice }}">
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <label for="season-max-price" class="form-label">Max price (₹)</label>
                        <input id="season-max-price" name="max_price" class="form-control" type="number" min="0" step="1" value="{{ $selectedMaxPrice }}">
                    </div>
                    <div class="col-12 col-md-4 col-xl-2 d-flex flex-wrap gap-2 align-items-center">
                        <button class="season-action" type="submit">Apply</button>
                        <a href="{{ url()->current() }}#season-packages">Clear</a>
                    </div>
                </div>
            </form>
            <p class="fw-semibold">{{ $packages->count() }} {{ \Illuminate\Support\Str::plural('package', $packages->count()) }} found</p>
            <div class="row g-4">
                @forelse($packages as $package)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="season-panel season-card p-0">
                            <a href="{{ route('packages.show', $package->slug) }}">
                                <img src="{{ \App\Support\MediaUrl::asset($package->image) }}" alt="{{ $package->title }}" loading="lazy">
                            </a>
                            <div class="season-card-body">
                                <h3>{{ $package->title }}</h3>
                                <div class="text-secondary">{{ collect([$package->city, $package->state, $package->country])->filter()->implode(', ') ?: 'India' }}</div>
                                <div>{{ $package->duration_text ?: ($package->days ? $package->days . ' ' . \Illuminate\Support\Str::plural('day', $package->days) : 'Flexible duration') }}</div>
                                @if($package->rating !== null)
                                    <div><i class="bi bi-star-fill text-warning" aria-hidden="true"></i> {{ number_format((float) $package->rating, 1) }}</div>
                                @endif
                                <div class="season-price">{{ (int) $package->price > 0 ? 'From ₹' . number_format((int) $package->price) : 'Price on request' }}</div>
                                <a class="season-action" href="{{ route('packages.show', $package->slug) }}">View details</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="season-panel text-center py-5">
                            <h3>No seasonal packages {{ $allPackages->isEmpty() ? 'available yet' : 'match your filters' }}</h3>
                            <p>{{ $allPackages->isEmpty() ? 'Contact our team for help planning your trip.' : 'Try clearing filters or adjusting your budget.' }}</p>
                            @if($allPackages->isNotEmpty())
                                <a class="season-action" href="{{ url()->current() }}#season-packages">Clear filters</a>
                            @else
                                <a class="season-action" href="{{ route('contact') }}">Contact us</a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
        <section class="mt-5" aria-labelledby="season-essentials-title">
            <h2 id="season-essentials-title">{{ $essentialTitle }}</h2>
            <p>{{ $essentialLead }}</p>
            <div class="row g-3">
                @foreach($essentialCards as $card)
                    <div class="col-12 col-md-4">
                        <div class="season-panel h-100">
                            <i class="{{ $card['icon'] }} fs-4 text-danger" aria-hidden="true"></i>
                            <h3 class="h5 mt-2">{{ $card['title'] }}</h3>
                            <p class="mb-0">{{ $card['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="season-panel mt-4" aria-label="Custom tour enquiry">
            <h2 class="h4">{{ $ctaTitle }}</h2>
            <p>{{ $ctaText }}</p>
            <a class="season-action" href="{{ route('contact') }}">Customize tour</a>
        </section>
    </div>
</main>
@endsection
