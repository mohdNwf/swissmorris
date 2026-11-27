<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Database\Seeder;

/**
 * Product filter groups and their starting values. Safe to re-run: existing
 * values (and any added in the admin) are kept, missing ones are added.
 */
class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            ['code' => 'watch_type', 'name' => 'Watch Type', 'values' => [
                'Analog', 'Analog-Digital', 'Digital',
            ]],
            ['code' => 'case_size', 'name' => 'Case Size', 'values' => [
                '10-25 mm', '26-30 mm', '31-35 mm', '36-40 mm', '41-45 mm', '>46 mm',
            ]],
            ['code' => 'movement', 'name' => 'Movement', 'values' => [
                'Automatic', 'Quartz', 'Manual Winding', 'Spring Drive', 'Solar Powered', 'SuperQuartz™',
            ]],
            ['code' => 'case_material', 'name' => 'Case Material', 'values' => [
                '925 Silver', 'Aluminium', 'Bronze', 'Bronze Gold', 'Carbon', 'Carbon Fibre', 'Carbonium®',
                'Carbonox™', 'Ceramic', 'Platinum', 'Rose Gold', 'Rose Gold PVD', 'Rubber', 'Sapphire Crystal',
                'Sedna™ Gold', 'Stainless Steel', 'Titanium', 'White Gold', 'Yellow Gold', 'Yellow Gold PVD',
            ]],
            ['code' => 'case_shape', 'name' => 'Case Shape', 'values' => [
                'Round', 'Square', 'Rectangular', 'Cushion', 'Oval', 'Tonneau', 'Octagon', 'Hexagon', 'Dodecagon', 'Barrel',
            ]],
            ['code' => 'dial_colour', 'name' => 'Dial Colour', 'values' => [
                'Anthracite', 'Beige', 'Black', 'Black & Red', 'Blue', 'Brown', 'Burgundy', 'Champagne', 'Copper',
                'Cream', 'Gemstone', 'Gold', 'Green', 'Grey', 'Grey & Blue', 'Mother of Pearl', 'Orange', 'Pink',
                'Purple', 'Red', 'Rose Gold', 'Silver', 'Skeleton', 'White', 'Yellow',
            ]],
            ['code' => 'strap_material', 'name' => 'Strap Material', 'values' => [
                'Ceramic', 'Denim', 'Fabric', 'Leather', 'Moonshine™ Gold', 'Nato', 'Nordura', 'Nylon', 'Rubber',
                'Silicone', 'Steel', 'Synthetic', 'Titanium', 'Yellow Gold PVD',
            ]],
            ['code' => 'strap_colour', 'name' => 'Strap Colour', 'values' => [
                'Anthracite', 'Beige', 'Black', 'Blue', 'Brown', 'Burgundy', 'Gold', 'Green', 'Grey', 'Orange',
                'Pink', 'Red', 'Rose Gold', 'Silver', 'Two-Tone', 'White', 'Yellow',
            ]],
            ['code' => 'water_resistance', 'name' => 'Water Resistance (M)', 'values' => [
                '10', '30', '50', '60', '100', '120', '150', '200', '300', '500', '1000',
            ]],
            ['code' => 'precious_stone', 'name' => 'Precious Stone', 'is_multiple' => true, 'values' => [
                'Diamond', 'Sapphire', 'Citrine', 'Tsavorite', 'Swarovski Crystal', 'Ruby', 'Emerald',
            ]],
            ['code' => 'features', 'name' => 'Features', 'is_multiple' => true, 'values' => [
                '1/10th Seconds', '1/100th Seconds', '1/20th Seconds', '1/4th Seconds', '1/5th Seconds',
                '3D Rotating Astronomical Moon Phase', '24 Hour Indicator', '24 Hour Retrograde', '30-Minute Counter',
                '60 Seconds Flying Tourbillon', '60 Seconds Tourbillon', 'Alarm', 'Annual Calendar', 'Chronograph',
                'Date', 'Day-Date', 'Dual Time', 'GMT', 'Luminous Hands', 'Moon Phase', 'Perpetual Calendar',
                'Power Reserve Indicator', 'Screw-Down Crown', 'Small Seconds', 'Tachymeter', 'Tourbillon', 'World Time',
            ]],
        ];

        foreach ($attributes as $index => $data) {
            $attribute = Attribute::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'is_multiple' => $data['is_multiple'] ?? false,
                    'sort_order' => $index + 1,
                ]
            );

            foreach ($data['values'] as $position => $value) {
                $attribute->values()->firstOrCreate(
                    ['slug' => AttributeValue::makeSlug($value)],
                    ['value' => $value, 'sort_order' => $position + 1]
                );
            }
        }
    }
}
