<?php

namespace App\Support;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

final class PackageCatalog
{
    public static function currency($price): string
    {
        return is_numeric($price) ? '₹' . number_format((float) $price, 0) : 'Contact for price';
    }

    public static function duration(?string $text, $days): string
    {
        $text = trim((string) $text);
        if (preg_match('/(\d+)\s*nights?/i', $text, $n) && preg_match('/(\d+)\s*days?/i', $text, $d)) {
            $nights = (int) $n[1]; $count = (int) $d[1];
            return $nights . ($nights === 1 ? ' Night' : ' Nights') . ' / ' . $count . ($count === 1 ? ' Day' : ' Days');
        }
        if ($text !== '') return $text;
        if (is_numeric($days) && (int) $days > 0) return (int) $days . ((int) $days === 1 ? ' Day' : ' Days');
        return 'Flexible';
    }

    public static function displayLocation(?string $value): string
    {
        $parts = array_map('trim', explode(',', (string) $value));
        $parts = array_filter($parts, fn ($part) => $part !== '');

        return implode(', ', array_map(fn ($part) => strcasecmp($part, 'india') === 0 ? 'India' : $part, $parts));
    }

    public static function discountPercentage($value): string
    {
        $value = trim((string) $value);
        if (!preg_match('/^(\d+(?:\.\d+)?)\s*%?$/', $value, $matches) || (float) $matches[1] > 100) {
            return '';
        }

        return $matches[1] . '%';
    }

    public static function stayDuration(int $nights, int $days): string
    {
        return $nights . ($nights === 1 ? ' Night' : ' Nights') . ' / ' . $days . ($days === 1 ? ' Day' : ' Days');
    }

    public static function flightLabel(?string $flight): string
    {
        return match (strtolower(trim((string) $flight))) {
            'included' => 'Flight Included',
            'excluded' => 'Flight Excluded',
            default => 'Flight details on request',
        };
    }

    public static function location(Package $package): string
    {
        return collect([$package->city, $package->state, $package->country])
            ->map(fn ($value) => trim((string) $value))->filter()->unique()->implode(', ');
    }

    public static function filter(Collection $packages, Request $request): Collection
    {
        $value = static fn (string $key): string => is_string($request->query($key)) ? trim($request->query($key)) : '';
        $destination = $value('destination');
        $budget = $value('budget');
        $duration = $value('duration');
        $flight = $value('flight');
        $sort = $value('sort');

        $packages = $packages->filter(function (Package $package) use ($destination, $budget, $duration, $flight) {
            if ($destination !== '' && static::location($package) !== $destination) return false;
            $price = (float) $package->price;
            if (!match ($budget) {
                'under-15000' => $price > 0 && $price <= 15000,
                '15001-65000' => $price > 15000 && $price <= 65000,
                'over-65000' => $price > 65000,
                default => true,
            }) return false;
            $days = (int) $package->days;
            if (!match ($duration) {
                '1-3' => $days >= 1 && $days <= 3,
                '4-6' => $days >= 4 && $days <= 6,
                '7-plus' => $days >= 7,
                default => true,
            }) return false;
            return !in_array($flight, ['included', 'excluded'], true) || strtolower(trim((string) $package->flight)) === $flight;
        });

        return match ($sort) {
            'price-asc' => $packages->sortBy('price')->values(),
            'price-desc' => $packages->sortByDesc('price')->values(),
            'rating' => $packages->sortByDesc(fn ($package) => $package->rating ?? -1)->values(),
            default => $packages->values(),
        };
    }
}
