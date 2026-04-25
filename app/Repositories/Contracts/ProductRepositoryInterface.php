<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    /**
     * Paginate products owned by a vendor.
     */
    public function paginateForVendor(Vendor $vendor, int $perPage): LengthAwarePaginator;

    /**
     * Create a product owned by a vendor.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createForVendor(Vendor $vendor, array $attributes): Product;

    /**
     * Find a vendor-owned product or fail.
     */
    public function findVendorProductOrFail(Vendor $vendor, int $productId): Product;

    /**
     * Paginate active products with optional name search.
     */
    public function paginateActive(int $perPage, string $search = ''): LengthAwarePaginator;

    /**
     * Find a product by id or fail.
     */
    public function findByIdOrFail(int $productId): Product;

    /**
     * Find an active product by id or fail.
     */
    public function findActiveByIdOrFail(int $productId): Product;

    /**
     * Lock a product row for update inside a transaction.
     */
    public function lockForUpdateByIdOrFail(int $productId): Product;

    /**
     * Save and refresh a product model.
     */
    public function save(Product $product): Product;

    /**
     * Delete a product model.
     */
    public function delete(Product $product): void;
}
