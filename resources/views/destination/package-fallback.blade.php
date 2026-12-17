@extends('layouts.app')

@section('content')
<section class="container py-5">
    <nav aria-label="Breadcrumb" class="mb-4">
        <a href="{{ route('home') }}">Home</a> / <a href="{{ route('packages.index') }}">Packages</a> / {{ $package->title }}
    </nav>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="border rounded-4 bg-white p-4 p-md-5 h-100">
                <p class="text-uppercase text-secondary small mb-2">Travel package</p>
                <h1 class="mb-3" style="color:#b91c28">{{ $package->title }}</h1>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @if($location !== '')
                        <span class="badge rounded-pill text-bg-light border">{{ $location }}</span>
                    @endif
                    @if($duration !== '')
                        <span class="badge rounded-pill text-bg-light border">{{ $duration }}</span>
                    @endif
                    @if($package->travel_style)
                        <span class="badge rounded-pill text-bg-light border">{{ $package->travel_style }}</span>
                    @endif
                </div>
                <h2 class="h4">Package overview</h2>
                @if(trim((string) ($package->detail_overview ?: $package->description)) !== '')
                    <p style="white-space:pre-line">{{ $package->detail_overview ?: $package->description }}</p>
                @endif
                <div class="alert alert-light border mt-4 mb-0" role="note">
                    <strong>Personalise your trip with our travel experts.</strong>
                    <p class="mb-0 mt-2">Please contact us to confirm the day-by-day itinerary, hotel options, transfers, inclusions and availability before booking.</p>
                </div>
            </div>
        </div>
        <aside class="col-lg-4">
            <div class="border rounded-4 bg-white p-4 shadow-sm">
                @if(is_numeric($package->price) && $package->price > 0)
                    <p class="text-secondary mb-1">Listed package price</p>
                    @if($package->old_price > $package->price)
                        <del class="text-secondary">₹{{ number_format((float) $package->old_price) }}</del>
                    @endif
                    <h2 class="text-success mb-2">₹{{ number_format((float) $package->price) }}</h2>
                    <p class="small text-secondary">Confirm final pricing and inclusions with our team.</p>
                @else
                    <h2 class="h4">Request a quote</h2>
                @endif
                <a class="btn btn-danger w-100 mb-2" href="{{ route('contact', ['package' => $package->slug, 'package_title' => $package->title]) }}">Send Enquiry</a>
                <a class="btn btn-outline-success w-100" href="https://wa.me/919643305791?text={{ rawurlencode('Hello Shabdd Travels, I would like details about the ' . $package->title . ' package.') }}" target="_blank" rel="noopener noreferrer">WhatsApp Expert</a>
                <a class="btn btn-link w-100 mt-2" href="{{ route('packages.index') }}">Explore all packages</a>
            </div>
        </aside>
    </div>
    {{-- Destination inspiration, not confirmed package inclusions. --}}
    @if($guidePhotos->isNotEmpty())
        <section class="mt-5" aria-labelledby="fallback-gallery-title">
            <h2 id="fallback-gallery-title" class="h3 mb-4">Explore {{ $guideName }} in photos</h2>
            <div class="row g-3">
                @foreach($guidePhotos as $photo)
                    <div class="col-12 col-sm-6 {{ $guidePhotos->count() > 2 ? 'col-lg-4' : '' }}">
                        <figure class="border rounded-4 overflow-hidden bg-white h-100 mb-0">
                            <div class="ratio ratio-16x9 bg-light">
                                <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] }}" loading="lazy" class="w-100 h-100 object-fit-cover">
                            </div>
                            <figcaption class="px-3 py-2 small text-secondary">{{ $photo['caption'] }}</figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if(!empty($guide['overview']))
        <section class="mt-5" aria-labelledby="fallback-about-title">
            <h2 id="fallback-about-title" class="h3 mb-3">About {{ $guideName }}</h2>
            <p class="text-secondary">{{ $guide['overview'] }}</p>
            @if(!empty($guide['best_season']))
                <p><i class="bi bi-calendar3 me-2" aria-hidden="true"></i><strong>Suggested travel season:</strong> {{ $guide['best_season'] }}</p>
            @endif
        </section>
    @endif

    @if(!empty($guide['places']))
        <section class="mt-5" aria-labelledby="fallback-places-title">
            <h2 id="fallback-places-title" class="h3 mb-4">Best places to visit in {{ $guideName }}</h2>
            <div class="row g-3">
                @foreach($guide['places'] as $place)
                    <div class="col-md-6 col-lg-4">
                        <article class="border rounded-4 p-4 h-100 bg-white">
                            <i class="bi bi-geo-alt fs-3 text-danger" aria-hidden="true"></i>
                            <h3 class="h5 mt-3">{{ $place['name'] }}</h3>
                            <p class="text-secondary">{{ $place['description'] ?? '' }}</p>
                            @if(!empty($place['attractions']))
                                <ul class="ps-3 mb-0">
                                    @foreach($place['attractions'] as $attraction)
                                        <li>{{ $attraction }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-5" aria-labelledby="fallback-activities-title">
        <h2 id="fallback-activities-title" class="h3 mb-3">Things to do in {{ $guideName }}</h2>
        <p class="text-secondary">Ideas for personalising your trip. Activities and tickets are subject to availability and are not automatically included in the listed package price.</p>
        <div class="row g-3">
            @forelse(($guide['features'] ?? []) as $feature)
                <div class="col-sm-6 col-lg-4">
                    <article class="border rounded-4 p-3 h-100 bg-white">
                        <i class="{{ $feature['icon'] ?? 'bi bi-compass' }} fs-3 text-danger" aria-hidden="true"></i>
                        <h3 class="h5 mt-2">{{ $feature['title'] }}</h3>
                        <p class="text-secondary mb-0">{{ $feature['desc'] ?? '' }}</p>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <p>Ask our travel experts about sightseeing, local food, cultural experiences and activities suitable for your destination and travel dates.</p>
                </div>
            @endforelse
        </div>
    </section>

    @if($relatedPackages->isNotEmpty())
        <section class="mt-5">
            <h2 class="h3 mb-4">Related travel packages</h2>
            <div class="row g-3">
                @foreach($relatedPackages as $related)
                    <div class="col-md-6 col-lg-4">
                        <article class="border rounded-4 p-4 h-100 bg-white">
                            <h3 class="h5">{{ $related->title }}</h3>
                            <p class="text-secondary">{{ $related->city ?: $related->country }}{{ $related->duration_text ? ' · ' . $related->duration_text : '' }}</p>
                            @if(is_numeric($related->price) && $related->price > 0)
                                <p class="text-success fw-bold">₹{{ number_format((float) $related->price) }}</p>
                            @endif
                            <a class="btn btn-outline-primary" href="{{ route('packages.show', $related->slug) }}">View Details</a>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</section>
@endsection
