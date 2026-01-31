<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function suggestions(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([
                'suggestions' => [],
                'products' => [],
            ]);
        }

        // Get product suggestions (names that match)
        $suggestions = Product::where('is_active', true)
            ->where('name', 'like', '%'.$query.'%')
            ->limit(5)
            ->pluck('name')
            ->unique()
            ->values()
            ->toArray();

        // Get matching products with details
        $products = Product::with('category')
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', '%'.$query.'%')
                    ->orWhere('description', 'like', '%'.$query.'%')
                    ->orWhere('sku', 'like', '%'.$query.'%');
            })
            ->limit(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category->name,
                    'price' => $product->price,
                ];
            });

        return response()->json([
            'suggestions' => $suggestions,
            'products' => $products,
        ]);
    }
}
