<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderPlacementService
{
    public function __construct(
        public ProductRepositoryInterface $productRepository,
        public OrderRepositoryInterface $orderRepository
    ) {}

    /**
     * Place an order and reduce stock atomically.
     */
    public function place(
        Product $product,
        int $quantity,
        ?string $customerName = null,
        ?string $customerEmail = null
    ): Order {
        return DB::transaction(function () use ($product, $quantity, $customerName, $customerEmail): Order {
            $lockedProduct = $this->productRepository->lockForUpdateByIdOrFail((int) $product->getKey());

            if ($lockedProduct->status !== Product::STATUS_ACTIVE) {
                throw ValidationException::withMessages([
                    'product_id' => 'Only active products can be ordered.',
                ]);
            }

            if ($lockedProduct->stock_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock for this order.',
                ]);
            }

            $lockedProduct->stock_quantity -= $quantity;
            $this->productRepository->save($lockedProduct);

            $unitPrice = number_format((float) $lockedProduct->price, 2, '.', '');
            $totalPrice = number_format(((float) $lockedProduct->price) * $quantity, 2, '.', '');

            $order = $this->orderRepository->create([
                'vendor_id' => $lockedProduct->vendor_id,
                'product_id' => $lockedProduct->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'status' => Order::STATUS_PLACED,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
            ]);

            return $this->orderRepository->loadRelations($order);
        }, attempts: 5);
    }
}
