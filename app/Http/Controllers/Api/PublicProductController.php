<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicProductController extends Controller
{
    public function __construct(public ProductRepositoryInterface $productRepository) {}

    /**
     * Display all active products.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max($request->integer('per_page', 15), 1), 100);
        $search = trim((string) $request->query('search', ''));
        $page = max($request->integer('page', 1), 1);
        $cacheVersion = (int) Cache::get('public_products_cache_version', 1);
        $cacheKey = "public_products:{$cacheVersion}:{$perPage}:{$page}:".md5($search);

        $products = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($search, $perPage) {
            return $this->productRepository->paginateActive($perPage, $search);
        });

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => ProductResource::collection($products->getCollection())->resolve($request),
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
     * Display a single active product.
     */
    public function show(Request $request, Product $product): JsonResponse
    {
        $activeProduct = $this->productRepository->findActiveByIdOrFail((int) $product->getKey());

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully.',
            'data' => ProductResource::make($activeProduct)->resolve($request),
        ]);
    }
}
