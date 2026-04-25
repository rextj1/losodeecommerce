<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function __construct(public ProductRepositoryInterface $productRepository) {}

    /**
     * Update a product and apply stock changes atomically.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateProduct(Product $product, array $attributes): Product
    {
        return DB::transaction(function () use ($product, $attributes): Product {
            $lockedProduct = $this->productRepository->lockForUpdateByIdOrFail((int) $product->getKey());

            if (array_key_exists('stock_adjustment', $attributes)) {
                $adjustedStock = $lockedProduct->stock_quantity + (int) $attributes['stock_adjustment'];

                if ($adjustedStock < 0) {
                    throw ValidationException::withMessages([
                        'stock_adjustment' => 'Stock cannot go below zero.',
                    ]);
                }

                $lockedProduct->stock_quantity = $adjustedStock;
            }

            $lockedProduct->fill(Arr::except($attributes, ['stock_adjustment']));

            return $this->productRepository->save($lockedProduct);
        }, attempts: 5);
    }
}
