<?php

namespace App\Http\Controllers;

use DB;
use App\Brand;
use App\Category;
use App\Grade;
use App\Product;
use App\Product_Sale;
use App\ProductPurchase;
use App\ProductReturn;
use App\PurchaseProductReturn;
use App\Size;
use Illuminate\Http\Request;

class ProductStockSftController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $sizes = Size::all();
        $grades = Grade::all();
        
        if(!$request->filled('category_id') && !$request->filled('brand_id') && !$request->filled('size_id') && !$request->filled('grade_id'))
        {
            $products = Product::select(
                    'size_id',
                    DB::raw('SUM(qty) as total_size_sft'), 
                    DB::raw('COUNT(*) as total_tile_types')
                )
                ->groupBy('size_id')
                ->with('size')
                ->where('is_active', 1)
                ->get();
            
            $total_sft = $products->sum('total_size_sft');
            $total_tiles = $products->sum('total_tile_types');
        }
        else
        {
            $products = Product::query();
            
            if ($request->filled('size_id')) {
                $products = $products->select(
                                'size_id',
                                DB::raw('SUM(qty) as total_size_sft'), 
                                DB::raw('COUNT(*) as total_tile_types')
                            )
                            ->groupBy('size_id')
                            ->with('brand','size','grade','category')
                            ->where('is_active', 1)
                            ->where('size_id', $request->size_id);
            }
            if ($request->filled('category_id')) {
                $products = $products->select(
                                'size_id',
                                DB::raw('SUM(qty) as total_size_sft'), 
                                DB::raw('COUNT(*) as total_tile_types')
                            )
                            ->groupBy('size_id')
                            ->with('brand','size','grade','category')
                            ->where('is_active', 1)
                            ->where('category_id', $request->category_id);
            }
            if ($request->filled('brand_id')) {
                $products = $products->select(
                                'size_id',
                                DB::raw('SUM(qty) as total_size_sft'), 
                                DB::raw('COUNT(*) as total_tile_types')
                            )
                            ->groupBy('size_id')
                            ->with('brand','size','grade','category')
                            ->where('is_active', 1)
                            ->where('brand_id', $request->brand_id);
            }
            if ($request->filled('grade_id')) {
                $products = $products->select(
                                'size_id',
                                DB::raw('SUM(qty) as total_size_sft'), 
                                DB::raw('COUNT(*) as total_tile_types')
                            )
                            ->groupBy('size_id')
                            ->with('brand','size','grade','category')
                            ->where('is_active', 1)
                            ->where('grade_id', $request->grade_id);
            }
            
            // Get the results
            // After this call, it is now an Eloquent model
            $products = $products->get();
            $total_sft = $products->sum('total_size_sft');
            $total_tiles = $products->sum('total_tile_types');
        }

        // dd($products->get());
        return view('product_stock_sft.index',[
            'selected_category' => $request->category_id,
            'selected_brand' => $request->brand_id,
            'selected_size' => $request->size_id,
            'selected_grade' => $request->grade_id,
            'categories' => $categories,
            'brands' => $brands,
            'sizes' => $sizes,
            'grades' => $grades,
            'products' =>$products,
            'total_sft' =>$total_sft,
            'total_tiles' =>$total_tiles
        ]);
    }

    public function store(Request $request)
    {
        return $request->all();
        return view('product_stock_sft.index');
    }
}
