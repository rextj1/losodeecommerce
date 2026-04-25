<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PlaceOrderRequest;
use App\Http\Resources\OrderResource;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\OrderPlacementService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function __construct(
        public OrderPlacementService $orderPlacementService,
        public ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Place a product order.
     */
    public function store(PlaceOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $product = $this->productRepository->findByIdOrFail((int) $validated['product_id']);

        $order = $this->orderPlacementService->place(
            $product,
            (int) $validated['quantity'],
            $validated['customer_name'] ?? null,
            $validated['customer_email'] ?? null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully.',
            'data' => OrderResource::make($order)->resolve($request),
        ], 201);
    }
}
