@php
    $catalogLocations = $catalogPackages->map(fn ($package) => \App\Support\PackageCatalog::location($package))->filter()->unique()->sort()->values();
    $catalogOptions = [
        'destination' => ['Destination', $catalogLocations->mapWithKeys(fn ($location) => [$location => $location])->all()],
        'budget' => ['Budget', ['under-15000' => 'Up to ₹15,000', '15001-65000' => '₹15,001–₹65,000', 'over-65000' => 'Above ₹65,000']],
        'duration' => ['Duration', ['1-3' => '1–3 days', '4-6' => '4–6 days', '7-plus' => '7+ days']],
        'flight' => ['Flight', ['included' => 'Included', 'excluded' => 'Excluded']],
        'sort' => ['Sort by', ['price-asc' => 'Price: Low to High', 'price-desc' => 'Price: High to Low', 'rating' => 'Highest rated']],
    ];
@endphp
<form method="get" action="{{ $catalogRoute }}#{{ $catalogAnchor }}" class="travel-catalog-filters" aria-label="Filter tour packages">
    @foreach($catalogOptions as $key => [$label, $options])
        <div>
            <label for="catalog-{{ $key }}">{{ $label }}</label>
            <select class="form-select" id="catalog-{{ $key }}" name="{{ $key }}">
                <option value="">{{ $key === 'sort' ? 'Recommended' : 'All' }}</option>
                @foreach($options as $value => $name)
                    <option value="{{ $value }}" @selected(request($key) === $value)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
    <div class="travel-catalog-actions">
        <button type="submit" class="btn btn-danger">Apply filters</button>
        <a href="{{ $catalogRoute }}#{{ $catalogAnchor }}">Clear</a>
    </div>
</form>
