@extends('layouts.app')

@section('content')
    <div class="travel-style-page">

    {{-- HERO SECTION --}}
    <section class="honeymoon-hero family-trip-hero" style="background-image: linear-gradient(90deg, rgba(255,255,255,.96), rgba(255,255,255,.45)), url('{{ asset('images/packages-image/Familiy.webp') }}');">
        <div class="container">
            <div class="honeymoon-hero-wrapper">

                {{-- LEFT CONTENT --}}
                <div class="honeymoon-content">

                    <div class="hero-badge">
                        <span>Family adventures for every generation</span>
                    </div>

                    <h1 class="honeymoon-title">
                        Unforgettable Family Holidays<br>
                        Start Here
                    </h1>

                    <p class="honeymoon-desc">
                        From beach breaks to mountain adventures, explore family-friendly holidays with flexible itineraries and experiences for all ages.
                    </p>

                    <div class="honeymoon-buttons">
                        <a href="#trip-packages" class="hero-btn-primary">
                            Explore Packages
                        </a>

                        <a href="{{ route('contact') }}" class="hero-btn-outline">
                            Customize Tour
                        </a>
                    </div>

                </div>


            </div>
        </div>
    </section>

    @include('partials.package-listing', [
        'listingKey' => 'family',
        'listingRoute' => route('family-trips'),
        'sectionKicker' => 'Family Trips',
        'sectionTitle' => 'Popular Family Trip Packages',
        'defaultTag' => 'Family',
    ])

    </div>
@endsection
