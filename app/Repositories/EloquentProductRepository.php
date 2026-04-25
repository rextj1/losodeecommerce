<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Vendor;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function paginateForVendor(Vendor $vendor, int $perPage): LengthAwarePaginator
    {
        return Product::query()
            ->whereBelongsTo($vendor)
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createForVendor(Vendor $vendor, array $attributes): Product
    {
        return $vendor->products()->create($attributes);
    }

    public function findVendorProductOrFail(Vendor $vendor, int $productId): Product
    {
        return Product::query()
            ->whereBelongsTo($vendor)
            ->whereKey($productId)
            ->firstOrFail();
    }

    public function paginateActive(int $perPage, string $search = ''): LengthAwarePaginator
    {
        return Product::query()
            ->active()
            ->when(trim($search) !== '', function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findByIdOrFail(int $productId): Product
    {
        return Product::query()->findOrFail($productId);
    }

    public function findActiveByIdOrFail(int $productId): Product
    {
        return Product::query()
            ->active()
            ->whereKey($productId)
            ->firstOrFail();
    }

    public function lockForUpdateByIdOrFail(int $productId): Product
    {
        return Product::query()
            ->whereKey($productId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function save(Product $product): Product
    {
        $product->save();

        return $product->fresh();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
