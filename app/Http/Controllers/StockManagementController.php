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

class StockManagementController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $sizes = Size::all();
        $grades = Grade::all();

        $products = Product::where('is_active', 1);

        if ($request->filled('category_id'))
        {
            $products->with('brand','size','grade','category')
                ->where('category_id',$request->category_id)
                ->where('is_active', 1);
        }
        if ($request->filled('brand_id'))
        {
            $products->with('brand','size','grade','category')
                ->where('brand_id',$request->brand_id)
                ->where('is_active', 1);
        }
        if ($request->filled('size_id'))
        {
            $products->with('brand','size','grade','category')
                ->where('size_id',$request->size_id)
                ->where('is_active', 1);
        }
        if ($request->filled('grade_id'))
        {
            $products->with('brand','size','grade','category')
                ->where('grade_id',$request->grade_id)
                ->where('is_active', 1);
        }


       // dd($products->get());
        return view('stock_management.index',[
            'categories' => $categories,
            'brands' => $brands,
            'sizes' => $sizes,
            'grades' => $grades,
            'products' =>$products->get()
        ]);
    }

    public function store(Request $request)
    {
        return $request->all();
        return view('stock_management.index');
    }

    public function productReportById($id)
    {
        $total_purchase = ProductPurchase::join('purchases','product_purchases.purchase_id','=','purchases.id')
            ->where('product_purchases.product_id',$id)
            ->select('product_purchases.qty','product_purchases.net_unit_cost','product_purchases.total','product_purchases.created_at','product_purchases.product_id','purchases.reference_no')
            ->get();

        $total_sold = Product_Sale::join('sales','product_sales.sale_id','=','sales.id')
            ->where('product_sales.product_id',$id)
            ->select('product_sales.qty','product_sales.net_unit_price','product_sales.total','product_sales.created_at','product_sales.product_id','sales.reference_no')
            ->get();

        $total_sale_return = ProductReturn::with('saleReturn')->where('product_id',$id)->get();
        $total_purchase_return = PurchaseProductReturn::with('purchaseReturn')->where('product_id',$id)->get();

        $product = Product::with('size','brand','grade','category')->find($id);

        $product_details['total_purchased'] = $total_purchase->count();
        $product_details['total_purchased_qty'] = $total_purchase->sum('qty');
        $product_details['total_purchased_amount'] = $total_purchase->sum('total');

        $product_details['total_sold'] = $total_sold->count();
        $product_details['total_sold_qty'] = $total_sold->sum('qty');
        $product_details['total_sold_amount'] = $total_sold->sum('total');

        $product_details['total_purchased_data'] = $total_purchase;
        $product_details['total_sold_data'] = $total_sold;

        $product_details['total_purchased_return'] = $total_purchase_return->count();
        $product_details['total_purchased_return_qty'] = $total_purchase_return->sum('qty');
        $product_details['total_purchased_return_amount'] = $total_purchase_return->sum('total');

        $product_details['total_sold_return'] = $total_sale_return->count();
        $product_details['total_sold_return_qty'] = $total_sale_return->sum('qty');
        $product_details['total_sold_return_amount'] = $total_sale_return->sum('total');

        $product_details['total_sale_return'] = $total_sale_return;
        $product_details['total_purchase_return'] = $total_purchase_return;

        $product_details['product'] = $product;
        echo json_encode($product_details);
        //return view('stock_management.product_report',compact('total_purchase','total_sold','id','product_details'));
    }
    public function productContent($id)
    {
        $total_purchase = ProductPurchase::join('purchases','product_purchases.purchase_id','=','purchases.id')
             ->where('product_purchases.product_id',$id)
            ->select('product_purchases.qty','product_purchases.net_unit_cost','product_purchases.total','product_purchases.created_at','product_purchases.product_id','purchases.reference_no')
            ->get();

        $total_sold = Product_Sale::join('sales','product_sales.sale_id','=','sales.id')
            ->where('product_sales.product_id',$id)
            ->select('product_sales.qty','product_sales.net_unit_price','product_sales.total','product_sales.created_at','product_sales.product_id','sales.reference_no')
            ->get();
        $product = Product::with('size','brand','grade','category')->find($id);
        $total_sale_return = ProductReturn::with('saleReturn')->where('product_id',$id)->get();
        $total_purchase_return = PurchaseProductReturn::with('purchaseReturn')->where('product_id',$id)->get();
        return view('stock_management.product_report',compact('total_purchase','total_sold','product','total_sale_return','total_purchase_return'));
  
    }
}
