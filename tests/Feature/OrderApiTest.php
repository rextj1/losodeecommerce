<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;

test('guest can place order and stock is reduced', function () {
    $vendor = Vendor::factory()->create();
    $product = Product::factory()->for($vendor)->create([
        'price' => 50.00,
        'stock_quantity' => 10,
        'status' => Product::STATUS_ACTIVE,
    ]);

    $response = $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 3,
        'customer_name' => 'Jane Doe',
        'customer_email' => 'jane@example.com',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.quantity', 3)
        ->assertJsonPath('data.total_price', '150.00')
        ->assertJsonPath('data.status', Order::STATUS_PLACED);

    expect($product->fresh()->stock_quantity)->toBe(7);
});

test('order is rejected when stock is insufficient', function () {
    $product = Product::factory()->create([
        'stock_quantity' => 2,
        'status' => Product::STATUS_ACTIVE,
    ]);

    $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 5,
    ])->assertUnprocessable();

    expect(Order::query()->count())->toBe(0);
    expect($product->fresh()->stock_quantity)->toBe(2);
});

test('order is rejected for inactive product', function () {
    $product = Product::factory()->create([
        'stock_quantity' => 10,
        'status' => Product::STATUS_INACTIVE,
    ]);

    $this->postJson('/api/orders', [
        'product_id' => $product->id,
        'quantity' => 1,
    ])->assertUnprocessable();
});
