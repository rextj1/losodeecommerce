<?php

use App\Models\Product;
use App\Models\Vendor;

test('guests can list active products and search by name', function () {
    $vendor = Vendor::factory()->create();

    $matchingProduct = Product::factory()->for($vendor)->create([
        'name' => 'Blue Shirt',
        'status' => Product::STATUS_ACTIVE,
    ]);

    Product::factory()->for($vendor)->create([
        'name' => 'Blue Hoodie',
        'status' => Product::STATUS_INACTIVE,
    ]);

    Product::factory()->for($vendor)->create([
        'name' => 'Red Shirt',
        'status' => Product::STATUS_ACTIVE,
    ]);

    $response = $this->getJson('/api/products?search=Blue');

    $response
        ->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $matchingProduct->id);
});

test('guests can view one active product', function () {
    $product = Product::factory()->create([
        'status' => Product::STATUS_ACTIVE,
    ]);

    $this
        ->getJson("/api/products/{$product->id}")
        ->assertSuccessful()
        ->assertJsonPath('data.id', $product->id);
});

test('guests cannot view inactive product', function () {
    $product = Product::factory()->create([
        'status' => Product::STATUS_INACTIVE,
    ]);

    $this
        ->getJson("/api/products/{$product->id}")
        ->assertNotFound();
});
