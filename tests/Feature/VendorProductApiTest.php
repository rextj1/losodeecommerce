<?php

use App\Models\Product;
use App\Models\Vendor;

test('vendor can create update list and delete own products', function () {
    $vendor = Vendor::factory()->create();

    $createdResponse = $this
        ->withToken($vendor->createToken('api-test')->plainTextToken)
        ->postJson('/api/vendor/products', [
            'name' => 'Running Shoes',
            'description' => 'Lightweight running shoes',
            'price' => 120.75,
            'stock_quantity' => 10,
            'status' => 'active',
        ]);

    $createdResponse->assertCreated();
    $productId = (int) $createdResponse->json('data.id');

    $this
        ->withToken($vendor->createToken('api-test-2')->plainTextToken)
        ->getJson('/api/vendor/products')
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', $productId);

    $this
        ->withToken($vendor->createToken('api-test-3')->plainTextToken)
        ->patchJson("/api/vendor/products/{$productId}", [
            'stock_adjustment' => -3,
            'price' => 100.00,
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.stock_quantity', 7)
        ->assertJsonPath('data.price', '100.00');

    $this
        ->withToken($vendor->createToken('api-test-4')->plainTextToken)
        ->deleteJson("/api/vendor/products/{$productId}")
        ->assertNoContent();
});

test('vendor cannot update another vendors product', function () {
    $owner = Vendor::factory()->create();
    $otherVendor = Vendor::factory()->create();
    $product = Product::factory()->for($owner)->create();

    $this
        ->withToken($otherVendor->createToken('api-test')->plainTextToken)
        ->patchJson("/api/vendor/products/{$product->id}", [
            'name' => 'Unauthorized Edit',
        ])
        ->assertNotFound();
});

test('stock adjustment cannot reduce stock below zero', function () {
    $vendor = Vendor::factory()->create();
    $product = Product::factory()->for($vendor)->create([
        'stock_quantity' => 2,
        'status' => 'active',
    ]);

    $this
        ->withToken($vendor->createToken('api-test')->plainTextToken)
        ->patchJson("/api/vendor/products/{$product->id}", [
            'stock_adjustment' => -5,
        ])
        ->assertUnprocessable();
});

test('vendor product routes require authentication', function () {
    $this->get('/api/vendor/products')
        ->assertUnauthorized()
        ->assertJsonStructure(['message']);
});
