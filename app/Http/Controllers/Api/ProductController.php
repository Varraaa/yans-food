<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Daftar seluruh produk dan kategori untuk POS mobile
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::query()->with('category');

        if ($request->boolean('pos_only', true)) {
            $query->where('status', 'available');
        } elseif ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products = $query->orderBy('name')->get()->map(function ($p) {
            $imageUrl = null;
            if ($p->image) {
                if (filter_var($p->image, FILTER_VALIDATE_URL)) {
                    $imageUrl = $p->image;
                } else {
                    $imageUrl = asset($p->image);
                }
            }

            return [
                'id' => $p->id,
                'name' => $p->name,
                'category_id' => $p->category_id,
                'category_name' => $p->category?->name ?? 'Lainnya',
                'description' => $p->description,
                'price' => (float) $p->price,
                'stock' => (int) $p->stock,
                'unit' => $p->unit ?? 'porsi',
                'image' => $imageUrl,
                'status' => $p->status,
                'is_beverage' => stripos($p->category?->name ?? '', 'minum') !== false || stripos($p->name, 'teh') !== false || stripos($p->name, 'kopi') !== false || stripos($p->name, 'jeruk') !== false,
            ];
        });

        $categories = ProductCategory::withCount('products')->get()->map(function ($cat) {
            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'products_count' => $cat->products_count,
            ];
        });

        return response()->json([
            'success' => true,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    /**
     * Detail satu produk
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::with('category')->find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }
}
