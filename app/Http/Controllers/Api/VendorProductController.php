<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreProductRequest;
use App\Http\Requests\Api\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class VendorProductController extends Controller
{
    public function __construct(
        public InventoryService $inventoryService,
        public ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $vendor = $request->user()->vendor;

        // Ensure the logged-in user actually has a vendor profile
        abort_unless($vendor, 403, 'Unauthorized: User is not a vendor.');

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $products = $this->productRepository->paginateForVendor($vendor, $perPage);

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => ProductResource::collection($products->items()),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
            ],
            'links' => [
                'first' => $products->url(1),
                'last' => $products->url($products->lastPage()),
                'prev' => $products->previousPageUrl(),
                'next' => $products->nextPageUrl(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $vendor = $request->user()->vendor;
        abort_unless($vendor, 403);

        $product = $this->productRepository->createForVendor($vendor, $request->validated());
        $this->invalidatePublicProductCache();

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => ProductResource::make($product)->resolve($request),
        ], 201);
    }

    public function show(Request $request, Product $product): JsonResponse
    {
        $vendorProduct = $this->resolveVendorProduct($request, $product);

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully.',
            'data' => ProductResource::make($vendorProduct)->resolve($request),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $vendorProduct = $this->resolveVendorProduct($request, $product);
        $updatedProduct = $this->inventoryService->updateProduct($vendorProduct, $request->validated());
        $this->invalidatePublicProductCache();

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'data' => ProductResource::make($updatedProduct)->resolve($request),
        ]);
    }

    public function destroy(Request $request, Product $product): Response
    {
        $vendorProduct = $this->resolveVendorProduct($request, $product);
        $this->productRepository->delete($vendorProduct);
        $this->invalidatePublicProductCache();

        return response()->noContent();
    }

    /**
     * Resolve a vendor-owned product.
     */
    private function resolveVendorProduct(Request $request, Product $product): Product
    {
        $vendor = $request->user()->vendor;
        abort_unless($vendor, 403);

        return $this->productRepository->findVendorProductOrFail($vendor, (int) $product->getKey());
    }

    private function invalidatePublicProductCache(): void
    {
        Cache::increment('public_products_cache_version');
    }
}
