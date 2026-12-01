<?php

namespace App\Support;

use App\Models\Brand;

/** The choices shown in the brand registration form (and checked again on the server). */
class BrandOptions
{
    public const CATEGORIES = [
        'Cinnamon sticks and quills',
        'Cinnamon powder',
        'Cinnamon tea',
        'Cinnamon oil and extracts',
        'Beauty and wellness (balm, perfume)',
        'Full range',
    ];

    public const BRAND_TYPES = [
        'Producer / grower',
        'Manufacturer',
        'Exporter',
        'Wholesaler / distributor',
        'Retail brand',
    ];

    public const BUSINESS_TYPES = [
        'Individual / sole proprietor',
        'Partnership',
        'Private limited company',
        'Cooperative / society',
        'Other',
    ];

    public const COUNTRIES = [
        'Sri Lanka', 'India', 'Maldives', 'Pakistan', 'Bangladesh', 'Nepal',
        'United Arab Emirates', 'Saudi Arabia', 'Qatar', 'Kuwait', 'Oman', 'Bahrain',
        'United Kingdom', 'Ireland', 'Germany', 'France', 'Netherlands', 'Belgium', 'Italy', 'Spain', 'Sweden', 'Switzerland',
        'United States', 'Canada', 'Mexico', 'Brazil',
        'Australia', 'New Zealand', 'Singapore', 'Malaysia', 'Thailand', 'Indonesia', 'Philippines', 'Vietnam',
        'Japan', 'South Korea', 'China', 'Hong Kong',
        'South Africa', 'Kenya', 'Egypt', 'Turkey', 'Russia', 'Other',
    ];

    public const TARGET_MARKETS = [
        'Sri Lanka', 'South Asia', 'Middle East', 'Europe', 'North America', 'Asia Pacific', 'Africa', 'Worldwide',
    ];

    public const SHIPPING_METHODS = [
        'Courier (DHL, FedEx)', 'Air freight', 'Sea freight', 'Postal service', 'Local delivery (Sri Lanka)', 'Customer pickup',
    ];

    public const CERTIFICATIONS = [
        'Organic', 'ISO 22000', 'HACCP', 'GMP', 'SLS (Sri Lanka Standards)', 'Fairtrade', 'Halal', 'Kosher', 'Export Development Board', 'Other',
    ];

    public static function all(): array
    {
        return [
            'districts' => Brand::DISTRICTS,
            'categories' => self::CATEGORIES,
            'brandTypes' => self::BRAND_TYPES,
            'businessTypes' => self::BUSINESS_TYPES,
            'countries' => self::COUNTRIES,
            'targetMarkets' => self::TARGET_MARKETS,
            'shippingMethods' => self::SHIPPING_METHODS,
            'certifications' => self::CERTIFICATIONS,
        ];
    }
}