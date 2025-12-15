<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Class ProductService
 *
 * Handles business logic for Product operations.
 * Separates business logic from controllers following Single Responsibility Principle.
 *
 * Follows:
 * - Single Responsibility Principle: Only handles product-related business logic
 * - Dependency Inversion: Controllers depend on this service, not directly on models
 *
 * @package App\Services
 */
class ProductService
{
    /**
     * Predefined product categories with their subcategories.
     * Centralized configuration for consistency across the application.
     */
    private const CATEGORIES = [
        'Medical Equipment' => [
            'Diagnostic Tools',
            'Surgical Instruments',
            'Patient Monitoring',
        ],
        'Pharmaceuticals' => [
            'Antibiotics',
            'Pain Relief',
            'Vitamins & Supplements',
        ],
        'Medical Supplies' => [
            'Bandages & Dressings',
            'Syringes & Needles',
            'Personal Protective Equipment',
        ],
        'Dental Products' => [
            'Dental Instruments',
            'Dental Materials',
            'Oral Care',
        ],
        'Laboratory' => [
            'Lab Equipment',
            'Test Kits',
            'Lab Supplies',
        ],
    ];

    /**
     * Get products for a specific user.
     *
     * @param  int  $userId
     * @return Collection
     */
    public function getUserProducts(int $userId): Collection
    {
        return Product::with('user')
            ->forUser($userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get all products (admin only).
     *
     * @return Collection
     */
    public function getAllProducts(): Collection
    {
        return Product::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Create a new product.
     *
     * @param  array  $data  Validated product data
     * @param  int  $userId  The ID of the user creating the product
     * @return Product
     *
     * @throws \Exception
     */
    public function createProduct(array $data, int $userId): Product
    {
        try {
            $data['user_id'] = $userId;

            return Product::create($data);
        } catch (\Exception $e) {
            Log::error('Error creating product', [
                'user_id' => $userId,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Update an existing product.
     *
     * @param  Product  $product
     * @param  array  $data  Validated product data
     * @return Product
     *
     * @throws \Exception
     */
    public function updateProduct(Product $product, array $data): Product
    {
        try {
            $product->update($data);

            return $product->fresh();
        } catch (\Exception $e) {
            Log::error('Error updating product', [
                'product_id' => $product->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Delete a product.
     *
     * @param  Product  $product
     * @return bool
     *
     * @throws \Exception
     */
    public function deleteProduct(Product $product): bool
    {
        try {
            return $product->delete();
        } catch (\Exception $e) {
            Log::error('Error deleting product', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get product by ID with user relationship.
     *
     * @param  int  $id
     * @return Product|null
     */
    public function getProductById(int $id): ?Product
    {
        return Product::with('user')->find($id);
    }

    /**
     * Get product categories and their subcategories.
     *
     * @return array<string, array<string>>
     */
    public function getCategoriesWithSubcategories(): array
    {
        return self::CATEGORIES;
    }

    /**
     * Get all category names.
     *
     * @return array<string>
     */
    public function getCategories(): array
    {
        return array_keys(self::CATEGORIES);
    }

    /**
     * Get subcategories for a given category.
     *
     * @param  string  $category
     * @return array<string>
     */
    public function getSubcategories(string $category): array
    {
        return self::CATEGORIES[$category] ?? [];
    }

    /**
     * Get total products count.
     *
     * @param  int  $userId
     * @param  bool  $isAdmin  If true, returns count for all products
     * @return int
     */
    public function getTotalProductsCount(int $userId, bool $isAdmin = false): int
    {
        $query = Product::query();

        if (!$isAdmin) {
            $query->forUser($userId);
        }

        return $query->count();
    }

    /**
     * Get products with low stock.
     *
     * @param  int  $threshold  Stock threshold (default: 10)
     * @param  int|null  $userId  Optional user ID to filter by
     * @return Collection
     */
    public function getLowStockProducts(int $threshold = 10, ?int $userId = null): Collection
    {
        $query = Product::with('user')
            ->where('quantity', '<=', $threshold)
            ->active();

        if ($userId !== null) {
            $query->forUser($userId);
        }

        return $query->orderBy('quantity', 'asc')->get();
    }
}

