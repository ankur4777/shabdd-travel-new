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
