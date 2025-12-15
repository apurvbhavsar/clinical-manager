<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Class ProductController
 *
 * Handles API operations for Product resources.
 * Implements RESTful CRUD operations with proper authorization.
 *
 * @package App\Http\Controllers\Api
 */
class ProductController extends Controller
{
    use ApiResponse;

    /**
     * The product service instance.
     *
     * @var ProductService
     */
    protected ProductService $productService;

    /**
     * Create a new controller instance.
     *
     * @param  ProductService  $productService
     */
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of products.
     *
     * Returns all products for admin, or user's own products for clinicians.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $user = auth()->user();
        $products = $user->isAdmin() 
            ? $this->productService->getAllProducts()
            : $this->productService->getUserProducts($user->id);

        return $this->successResponse(
            ProductResource::collection($products),
            'Products retrieved successfully'
        );
    }

    /**
     * Store a newly created product.
     *
     * @param  StoreProductRequest  $request
     * @return JsonResponse
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            $product = $this->productService->createProduct(
                $request->validated(),
                auth()->id()
            );

            return $this->createdResponse(
                new ProductResource($product->load('user')),
                'Product created successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error creating product: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Display the specified product.
     *
     * @param  Product  $product
     * @return JsonResponse
     */
    public function show(Product $product): JsonResponse
    {
        $this->authorize('view', $product);

        return $this->successResponse(
            new ProductResource($product->load('user')),
            'Product retrieved successfully'
        );
    }

    /**
     * Update the specified product.
     *
     * @param  UpdateProductRequest  $request
     * @param  Product  $product
     * @return JsonResponse
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        try {
            $product = $this->productService->updateProduct(
                $product,
                $request->validated()
            );

            return $this->successResponse(
                new ProductResource($product->load('user')),
                'Product updated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error updating product: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove the specified product.
     *
     * @param  Product  $product
     * @return JsonResponse
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        try {
            $this->productService->deleteProduct($product);

            return $this->successResponse(null, 'Product deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error deleting product: ' . $e->getMessage(),
                500
            );
    }
    }
}
