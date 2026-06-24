<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all products
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(12);

        return response()->json([
            'status' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products,
        ]);
    }

    /**
     * Get product details
     */
    public function show($id)
    {
        $product = Product::with([
            'category',
            'reviews.user',
        ])->find($id);

        if (! $product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $product,
        ]);
    }

    /**
     * Search products
     */
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $products = Product::with('category')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->paginate(12);

        return response()->json([
            'status' => true,
            'data' => $products,
        ]);
    }

    /**
     * Products by category
     */
    public function productsByCategory($categoryId)
    {
        $products = Product::with('category')
            ->where('category_id', $categoryId)
            ->paginate(12);

        return response()->json([
            'status' => true,
            'data' => $products,
        ]);
    }
}
