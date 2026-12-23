<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Warehouse;
use App\Sale;
use App\Purchase;
use App\Returns;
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

class StockLedgerWarehouseController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Warehouse::all();
        // $warehouse_id = "";
        
        // if ($request->filled('warehouse_id'))
        // {
        //     $warehouse_id = $request->warehouse_id;
        // }
        
        if($request->input('starting_date')) {
            $starting_date = $request->input('starting_date');
            $ending_date = $request->input('ending_date');
        }
        else {
            $starting_date = date("Y-m-d");
            $ending_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime(date('Y-m-d') )))));
        }
        
        return view('stock_ledger_warehouse.index',[
            'starting_date' => $starting_date,
            'ending_date' => $ending_date,
            // 'warehouse_id' => $warehouse_id
        ]);
    }

    public function productData(Request $request)
    {
        $data = array();
        
        // if ($request->filled('warehouse_id'))
        // {
            //$today = date("Y-m-d");
            //$today = date("Y-m-d", strtotime("-7 day"));
            $today = $request->input('starting_date');
            //$tomorrow = date("Y-m-d", strtotime("+1 day"));
            $tomorrow = date("Y-m-d", strtotime('+1 day', strtotime($request->input('ending_date'))));
                
            $products = Product::selectRaw('SUM(opening_stock) AS qty')
                ->first();
                
                
            
            $p_sales = Product_Sale::selectRaw('SUM(qty * product_sales.unit_cost) AS tot_cost')
                //->where('sales.warehouse_id', $request->warehouse_id)
                ->where('product_sales.updated_at', '<', $today)
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->first();
                    
            $p_purchases = ProductPurchase::selectRaw('SUM(qty * product_purchases.net_unit_cost) AS tot_cost')
                //->where('purchases.warehouse_id', $request->warehouse_id)
                ->where('product_purchases.updated_at', '<', $today)
                ->join('purchases', 'product_purchases.purchase_id', '=', 'purchases.id')
                ->first();
                    
            $p_return = ProductReturn::selectRaw('SUM(qty * product_returns.unit_cost) AS tot_cost')
                //->where('returns.warehouse_id', $request->warehouse_id)
                ->where('product_returns.updated_at', '<', $today)
                ->join('returns', 'product_returns.return_id', '=', 'returns.id')
                ->first();
            
            
            
            $tot_sales = Product_Sale::selectRaw('SUM(qty * product_sales.unit_cost) AS tot_cost')
                //->where('sales.warehouse_id', $request->warehouse_id)
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->first();
                    
            $tot_purchases = ProductPurchase::selectRaw('SUM(qty * product_purchases.net_unit_cost) AS tot_cost')
                //->where('purchases.warehouse_id', $request->warehouse_id)
                ->join('purchases', 'product_purchases.purchase_id', '=', 'purchases.id')
                ->first();
                    
            $tot_return = ProductReturn::selectRaw('SUM(qty * product_returns.unit_cost) AS tot_cost')
                //->where('returns.warehouse_id', $request->warehouse_id)
                ->join('returns', 'product_returns.return_id', '=', 'returns.id')
                ->first();
            
            
                
            //$today_opening = $products->qty + $p_purchases->qty - $p_sales->qty + $p_return->qty;
            //$today_closing = $products->qty + $tot_purchases->qty - $tot_sales->qty + $tot_return->qty;
            $today_opening = $p_purchases->tot_cost - $p_sales->tot_cost + $p_return->tot_cost;
            $today_closing = $tot_purchases->tot_cost - $tot_sales->tot_cost + $tot_return->tot_cost;
            
            
            
            $product_sales = Product_Sale::selectRaw('sales.reference_no AS ref_no, product_sales.updated_at AS time, 0 AS in_balance, (qty * unit_cost) AS out_balance')
                //->where('sales.warehouse_id', $request->warehouse_id)
                ->whereBetween('product_sales.updated_at', [$today, $tomorrow])
                ->selectSub(function ($query) {
                    $query->selectRaw('null');
                }, 'balance')
                ->join('sales', 'product_sales.sale_id', '=', 'sales.id');
                    
            $product_purchases = ProductPurchase::selectRaw('purchases.reference_no AS ref_no, product_purchases.updated_at AS time, (qty * net_unit_cost) AS in_balance')
                //->where('purchases.warehouse_id', $request->warehouse_id)
                ->whereBetween('product_purchases.updated_at', [$today, $tomorrow])
                ->selectSub(function ($query) {
                    $query->selectRaw('0');
                }, 'out_balance')
                ->selectSub(function ($query) {
                    $query->selectRaw('null');
                }, 'balance')
                ->join('purchases', 'product_purchases.purchase_id', '=', 'purchases.id');
                
            $product_returns = ProductReturn::selectRaw('returns.reference_no AS ref_no, product_returns.updated_at AS time, (qty * unit_cost) AS in_balance')
                //->where('returns.warehouse_id', $request->warehouse_id)
                ->whereBetween('product_returns.updated_at', [$today, $tomorrow])
                ->selectSub(function ($query) {
                    $query->selectRaw('0');
                }, 'out_balance')
                ->selectSub(function ($query) {
                    $query->selectRaw('null');
                }, 'balance')
                ->join('returns', 'product_returns.return_id', '=', 'returns.id');
                    
            //$product_close = Product::selectRaw('? AS ref_no, null AS in_balance, null AS out_balance, ? AS closing_balance', ['Today Closing', $today_closing])->take(1);
            
            $totalData = Product::selectRaw('? AS ref_no, ? AS time, null AS in_balance, null AS out_balance, ? AS balance', ['Opening', $today, $today_opening])
                ->take(1)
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
            
            $product_stock = Product::selectRaw('? AS ref_no, ? AS time, null AS in_balance, null AS out_balance, ? AS balance', ['Opening', $today, $today_opening])
                ->take(1)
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
    
                // 'ref_no','time','in_balance','out_balance','balance'
                $nestedData['ref_no'] = $product_stock->ref_no;
                $nestedData['time'] =  $product_stock->time;
                $nestedData['in_balance'] =  round($product_stock->in_balance, 2);
                $nestedData['out_balance'] =  round($product_stock->out_balance, 2);
                $nestedData['balance'] =  round($product_stock->balance, 2);
                $data[] = $nestedData;
            }
        // }
        // else
        // {
        //     $nestedData['ref_no'] = "";
        //     $nestedData['time'] =  "";
        //     $nestedData['in_balance'] =  round(0, 2);
        //     $nestedData['out_balance'] =  round(0, 2);
        //     $nestedData['balance'] =  round(0, 2);
        //     $data[] = $nestedData;
        //     $totalData = 0;
        //     $totalFiltered = 0;
        // }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }
}
