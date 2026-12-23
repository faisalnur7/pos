<?php

namespace App\Http\Controllers;

use App\Due;
use App\Purchase;
use App\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DueController extends Controller
{
    public function index()
    {
        $dues = Due::with('customer')->where('balance','>','0')->get();
//dd($dues);
        //echo '<pre>';
        //print_r($dues);
        return view('due.index',compact('dues'));

    }
    public function getDue($customer_id)
    {
        $due = Due::where('customer_id',$customer_id)->first();
        return response()->json($due);
    }

    public function getSupplierDue($supplier)
    {
        $due = Due::where('supplier_id',$supplier)->first();
        return response()->json($due);
    }

    public function dueByCustomer($customer_id)
    {
        $customer_dues = Sale::join('payments','payments.sale_id','=','sales.id')
            ->join('customers','customers.id','=','sales.customer_id')
            ->where('sales.customer_id',$customer_id)
            ->get(['payments.amount','payments.change','sales.*','customers.name']);

        return response()->json($customer_dues);
    }
    public function customer_due()
    {
        $customer_dues = Sale::with('customer')
            ->select('sales.*')
            ->where('payment_status','!=','4')
            ->get()->groupBy('customer_id');
        $dues = [];
        foreach ($customer_dues as $exp) {
            foreach ($exp as $line) {
                if (!isset($dues[$line->customer_id])) {
                    $dues[$line->customer_id] = [
                        'customer_id'   => $line->customer_id,
                        'name'   => $line->customer->name,
                        'mobile' => $line->customer->phone_number,
                        'address' =>$line->customer->address,
                        'total_due'   => 0,
                    ];
                }
                $dues[$line->customer_id]['total_due'] += $line->grand_total - $line->paid_amount;
            }
        }

        return view('due.customer_due',compact('dues'));
    }
    public function supplier_due()
    {
        $supplier_dues = Purchase::with('supplier')
            ->select('purchases.*')
            ->where('payment_status','!=','2')
            ->get()->groupBy('supplier_id');
        $dues = [];
        foreach ($supplier_dues as $exp) {
            foreach ($exp as $line) {
                if (!isset($dues[$line->supplier_id])) {
                    $dues[$line->supplier_id] = [
                        'supplier_id'   => $line->supplier_id,
                        'name'   => $line->supplier->name,
                        'mobile' => $line->supplier->phone_number,
                        'address' =>$line->supplier->address,
                        'total_due'   => 0,
                    ];
                }
                $dues[$line->supplier_id]['total_due'] += $line->grand_total - $line->paid_amount;
            }
        }

        return view('due.supplier_due',compact('dues'));
    }
}
