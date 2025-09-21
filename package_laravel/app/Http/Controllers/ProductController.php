<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // 清單
    public function index()
    {
        $products = Product::all();

        return response()->json($products);
    }

    // 新增
    public function store(StoreProductRequest $request)
    {
        $validatedData = $request->validated();
        $product = Product::create($validatedData);

        return response()->json($product, 201);
    }

    // 刪除
    public function destroy($id)
    {
        $deleted = Product::destroy($id);

        if ($deleted) {
            return response()->json(['message' => 'Product deleted successfully']);
        }

        return response()->json(['message' => 'Product not found'], 404);
    }

    // 搜尋前18個月
    public function get18month(SearchProductRequest $request)
    {
        $search = $request->search;
        $products = Product::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('name', $search)
            ->where('created_at', '>=', Carbon::now()->subMonths(18)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->get();

        return $products;
    }
}
