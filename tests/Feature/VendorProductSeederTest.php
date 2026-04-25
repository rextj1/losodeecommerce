<?php

use App\Models\Vendor;
use Database\Seeders\VendorProductSeeder;

test('sample data seeder creates at least two vendors and five to ten products per vendor', function () {
    $this->seed(VendorProductSeeder::class);

    $vendors = Vendor::query()
        ->withCount('products')
        ->get();

    expect($vendors->count())->toBeGreaterThanOrEqual(2);

    $vendors->each(function (Vendor $vendor): void {
        expect($vendor->products_count)->toBeGreaterThanOrEqual(5);
        expect($vendor->products_count)->toBeLessThanOrEqual(10);
    });
});
