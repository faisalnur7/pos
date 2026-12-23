<?php

namespace App\Http\Controllers;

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

class StockLedgerController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $sizes = Size::all();
        $grades = Grade::all();
        $product = "";
        $product_id = "";
        $category_id = "";
        $brand_id = "";
        $size_id = "";
        $grade_id = "";
        
        if ($request->filled('product_id'))
        {
            $product_id = $request->product_id;
            $product = Product::find($request->product_id);
        }
        
        if ($request->filled('category_id'))
        {
            $category_id = $request->category_id;
        }
        if ($request->filled('brand_id'))
        {
            $brand_id = $request->brand_id;
        }
        if ($request->filled('size_id'))
        {
            $size_id = $request->size_id;
        }
        if ($request->filled('grade_id'))
        {
            $grade_id = $request->grade_id;
        }
        
        if($request->input('starting_date')) {
            $starting_date = $request->input('starting_date');
            $ending_date = $request->input('ending_date');
        }
        else {
            $starting_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 year', strtotime(date('Y-m-d') )))));
            $ending_date = date("Y-m-d");
        }
        
        return view('stock_ledger.index',[
            'starting_date' => $starting_date,
            'ending_date' => $ending_date,
            'product' => $product,
            'product_id' => $product_id,
            'categories' => $categories,
            'category_id' => $category_id,
            'brands' => $brands,
            'brand_id' => $brand_id,
            'sizes' => $sizes,
            'size_id' => $size_id,
            'grades' => $grades,
            'grade_id' => $grade_id
        ]);
    }

    public function product_list(Request $request)
    {
        $products = Product::where([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'size_id' => $request->size_id,
            'grade_id' => $request->grade_id
        ])->get()->pluck('name','id')->all();

        return response()->json($products);
    }

    public function productData(Request $request)
    {
        $data = array();
        
        if ($request->filled('product_id'))
        {
            //$today = date("Y-m-d");
            //$today = date("Y-m-d", strtotime("-2800 day"));
            $today = $request->input('starting_date');
            //$tomorrow = date("Y-m-d", strtotime("+1 day"));
            $tomorrow = date("Y-m-d", strtotime('+1 day', strtotime($request->input('ending_date'))));
            
            $products = Product::select('products.*')
                ->where('products.id', $request->product_id)
                ->first();
            
            
            
            $tot_sales = Product_Sale::selectRaw('SUM(product_sales.qty) AS qty')
                ->where('product_sales.product_id', $request->product_id)
                ->first();
                    
            $tot_purchases = ProductPurchase::selectRaw('SUM(product_purchases.qty) AS qty')
                ->where('product_purchases.product_id', $request->product_id)
                ->first();
                    
            $tot_return = ProductReturn::selectRaw('SUM(product_returns.qty) AS qty')
                ->where('product_returns.product_id', $request->product_id)
                ->first();
            
            
            
            $p_sales = Product_Sale::selectRaw('SUM(product_sales.qty) AS qty')
                ->where('product_sales.product_id', $request->product_id)
                ->where('product_sales.updated_at', '<', $today)
                ->first();
                    
            $p_purchases = ProductPurchase::selectRaw('SUM(product_purchases.qty) AS qty')
                ->where('product_purchases.product_id', $request->product_id)
                ->where('product_purchases.updated_at', '<', $today)
                ->first();
                    
            $p_return = ProductReturn::selectRaw('SUM(product_returns.qty) AS qty')
                ->where('product_returns.product_id', $request->product_id)
                ->where('product_returns.updated_at', '<', $today)
                ->first();
            
            
            if($products->opening_stock == null)
                $products->opening_stock = 0;
            
            $today_opening = $products->opening_stock + $p_purchases->qty - $p_sales->qty + $p_return->qty;
            $today_closing = $products->opening_stock + $tot_purchases->qty - $tot_sales->qty + $tot_return->qty;
            
            
            
            $product_sales = Product_Sale::selectRaw('sales.reference_no AS ref_no, product_sales.updated_at AS time, 0 AS in_qty, product_sales.qty AS out_qty, 0 AS balance')
                ->where('product_sales.product_id', $request->product_id)
                ->whereBetween('product_sales.updated_at', [$today, $tomorrow])
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id');
                    
            $product_purchases = ProductPurchase::selectRaw('purchases.reference_no AS ref_no, product_purchases.updated_at AS time, product_purchases.qty AS in_qty, 0 AS balance')
                ->where('product_purchases.product_id', $request->product_id)
                ->whereBetween('product_purchases.updated_at', [$today, $tomorrow])
                ->selectSub(function ($query) {
                    $query->selectRaw('0');
                }, 'out_qty')
                ->join('purchases', 'product_purchases.purchase_id', '=', 'purchases.id');
                
            $product_returns = ProductReturn::selectRaw('returns.reference_no AS ref_no, product_returns.updated_at AS time, product_returns.qty AS in_qty, 0 AS balance')
                ->where('product_returns.product_id', $request->product_id)
                ->whereBetween('product_returns.updated_at', [$today, $tomorrow])
                ->selectSub(function ($query) {
                    $query->selectRaw('0');
                }, 'out_qty')
                ->join('returns', 'product_returns.return_id', '=', 'returns.id');
                    
            //$product_close = Product::selectRaw('? AS ref_no, null AS in_qty, ? AS out_qty, 0 AS balance', ['Closing', $today_closing])->where('id', $request->product_id);
                
            
            
            $totalData = Product::selectRaw('? AS ref_no, ? AS time, 0 AS in_qty, null AS out_qty, ? AS balance', ['Opening', $today, $today_opening])
                ->where('id', $request->product_id)
                ->unionAll($product_purchases)
                ->unionAll($product_sales)
                ->unionAll($product_returns)
                //->unionAll($product_close)
                ->count();
            $totalFiltered = $totalData;
    
            if($request->input('length') != -1)
                $limit = $request->input('length');
            else
                $limit = $totalData;
                
            $start = $request->input('start');
            
            $product_stock = Product::selectRaw('? AS ref_no, ? AS time, 0 AS in_qty, null AS out_qty, ? AS balance', ['Opening', $today, $today_opening])
                ->where('id', $request->product_id)
                ->unionAll($product_purchases)
                ->unionAll($product_sales)
                ->unionAll($product_returns)
                //->unionAll($product_close)
                ->offset($start)
                ->limit($limit)
                ->orderBy('time', 'ASC')
                ->get();
            
            foreach ($product_stock as $product_stock)
            {
                // $date = date_create($product_stock->date);
                // $nestedData['date'] = date_format($product_stock,"d-m-Y");
    
                // 'ref_no','opening_balance','in_qty','out_qty','closing_balance'
                $nestedData['ref_no'] = $product_stock->ref_no;
                $nestedData['time'] = $product_stock->time;
                //$nestedData['opening_balance'] = round($product_stock->opening_balance, 2);
                $nestedData['in_qty'] = round($product_stock->in_qty, 2);
                $nestedData['out_qty'] = round($product_stock->out_qty, 2);
                //$nestedData['closing_balance'] = round($product_stock->closing_balance, 2);
                $nestedData['balance'] = round($product_stock->balance, 2);
                $data[] = $nestedData;
            }
        }
        else
        {
            $nestedData['ref_no'] = "";
            $nestedData['time'] = "";
            //$nestedData['opening_balance'] = round(0, 2);
            $nestedData['in_qty'] = round(0, 2);
            $nestedData['out_qty'] = round(0, 2);
            //$nestedData['closing_balance'] = round(0, 2);
            $nestedData['balance'] = round(1, 2);
            $data[] = $nestedData;
            $totalData = 0;
            $totalFiltered = 0;
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }
}
