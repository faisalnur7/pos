<?php

namespace App\Http\Controllers;

use App\Account;
use App\Biller;
use App\CashRegister;
use App\Challan;
use App\Coupon;
use App\Customer;
use App\Due;
use App\Payment;
use App\Product;
use App\Product_Sale;
use App\Product_Warehouse;
use App\ProductVariant;
use App\Sale;
use App\SaleChallan;
use App\Unit;
use App\Variant;
use App\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ChallanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sales = Sale::all();

        return view('challan.challans',compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->all();
        //$due_balance = $data['grand_total'] - $data['paid_amount'];
        //return dd($data);
        //exit();

        //$product = Product::find($data['product_id']);
        if(array_key_exists("checked_product_id", $data))
        {
            // for checked items
            $checked_product_id = array_intersect($data['product_id'], $data['checked_product_id']);
            $checked_qty = $data['qty'];
            $checked_box = $data['tiles_box'];
            $checked_pcs = $data['tiles_pcs'];
            $checked_pc = $data['tiles_pc'];
            
            $product_sale = [];

            $saleChallan =  SaleChallan::create($data);
            foreach ($checked_product_id as $i => $id) {
                $lims_product_data = Product::where('id', $id)->first();
                $product_sale['sale_id'] = $data['sale_id'];
                $product_sale['product_id'] = $id;
                $product_sale['qty'] =  $checked_qty[$i];
                $product_sale['box'] = $checked_box[$i];
                $product_sale['pcs'] = $checked_pcs[$i];
                $product_sale['pc'] = $checked_pc[$i];
                $product_sale['sale_challan_id'] = $saleChallan->id;
    
                // $product_sale['total'] = $total[$i];
                Challan::create($product_sale);
            }
        }
        else
        {
            $product_id = $data['product_id'];
            //$product_code = $data['product_code'];
            //$net_unit_price = $data['net_unit_price'];
            $qty = $data['qty'];
            $box = $data['tiles_box'];
            $pcs = $data['tiles_pcs'];
            $pc = $data['tiles_pc'];
            //$total = $data['subtotal'];
            $product_sale = [];
    
            $saleChallan =  SaleChallan::create($data);
            foreach ($product_id as $i => $id) {
                $lims_product_data = Product::where('id', $id)->first();
                $product_sale['sale_id'] = $data['sale_id'] ;
                $product_sale['product_id'] = $id;
                $product_sale['qty'] =  $qty[$i];
                $product_sale['box'] = $box[$i];
                $product_sale['pcs'] = $pcs[$i];
                $product_sale['pc'] = $pc[$i];
                $product_sale['sale_challan_id'] = $saleChallan->id;
    
                // $product_sale['total'] = $total[$i];
                Challan::create($product_sale);
            }
        }

        return redirect('get_challan/'.$data['sale_id']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $challan = SaleChallan::find($id);
        Challan::where('sale_challan_id',$id)->delete();
        $challan->delete();
        return redirect('get_challan/'.$challan->sale_id)->with('success','Challan deleted successfully');
    }

    public function saleChallan($sale_id)
    {
        $sale_products = Product_Sale::where('sale_id',$sale_id)->get();

        $sale = Sale::find($sale_id);
        $ref = $sale->reference_no;

        return view('challan.index',compact('sale_products','ref'));
    }

    public function gen_chalan_invoice($id)
    {
        $saleChallan = SaleChallan::find($id);
        $challan_data = Challan::where('sale_challan_id',$saleChallan->id)->get();
        $lims_sale_data = Sale::find($saleChallan->sale_id);
        $lims_biller_data = Biller::find($lims_sale_data->biller_id);
        $lims_warehouse_data = Warehouse::find($lims_sale_data->warehouse_id);
        $lims_customer_data = Customer::find($lims_sale_data->customer_id);

        return view('challan.invoice',compact('lims_biller_data','lims_customer_data','challan_data','lims_sale_data','lims_warehouse_data'));
    }

    public function get_challan($id)
    {
        $sale_challans = SaleChallan::where('sale_id',$id)->get();
        $sale = Sale::find($id);
        return view('challan.challan-list',compact('sale_challans','sale'));
    }

    public function delivered(Request $request)
    {
        if($request->input('warehouse_id'))
            $warehouse_id = $request->input('warehouse_id');
        else
            $warehouse_id = 0;

        if($request->input('start_date')) {
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
        }
        else {
            $start_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 year', strtotime(date('Y-m-d') )))));
            //$end_date = date("Y-m-d");
            $end_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime(date('Y-m-d') )))));
        }

        $lims_warehouse_list = Warehouse::where('is_active', true)->get();

        if($warehouse_id == 0) {
            $challan_delivered = Sale::selectRaw('challans.sale_challan_id, sum(challans.qty) as tot_delivered_qty, sales.reference_no, sales.warehouse_id, sales.customer_id, challans.updated_at')
                ->join('challans','challans.sale_id','=','sales.id')
                ->whereBetween('challans.created_at', [$start_date, $end_date])
                ->groupBy('challans.sale_challan_id', 'sales.reference_no', 'sales.warehouse_id', 'sales.customer_id', 'challans.updated_at')
                ->get();
        }
        else {
            $challan_delivered = Sale::selectRaw('challans.sale_challan_id, sum(challans.qty) as tot_delivered_qty, sales.reference_no, sales.warehouse_id, sales.customer_id, challans.updated_at')
                ->join('challans','challans.sale_id','=','sales.id')
                ->where('sales.warehouse_id', $warehouse_id)
                ->whereBetween('challans.created_at', [$start_date, $end_date])
                ->groupBy('challans.sale_challan_id', 'sales.reference_no', 'sales.warehouse_id', 'sales.customer_id', 'challans.updated_at')
                ->get();
        }

        return view('challan.delivered',compact('start_date', 'end_date', 'warehouse_id', 'lims_warehouse_list', 'challan_delivered'));
    }
}
