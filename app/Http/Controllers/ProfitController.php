<?php

namespace App\Http\Controllers;

use App\Profit;
use App\Sale;
use App\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class ProfitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);

            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            if(empty($all_permission))
                $all_permission[] = 'dummy text';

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
                $end_date = date("Y-m-d");
            }
            
            // $data = $request->all();

            // $start_date = $data['start_date'];
            // $end_date = $data['end_date'];
            // $warehouse_id = $data['warehouse_id'];

            $lims_warehouse_list = Warehouse::where('is_active', true)->get();
            
            if($warehouse_id == 0) {
                $profits = Profit::select('profits.*', 'warehouses.name', 'sales.reference_no')
                ->join('sales', 'profits.sale_id', '=', 'sales.id')
                ->join('warehouses', 'profits.warehouse_id', '=', 'warehouses.id')
                ->whereBetween('profits.date', [$start_date, $end_date])
                ->get();
            }
            else {
                $profits = Profit::select('profits.*', 'warehouses.name', 'sales.reference_no')
                ->join('sales', 'profits.sale_id', '=', 'sales.id')
                ->join('warehouses', 'profits.warehouse_id', '=', 'warehouses.id')
                ->where('profits.warehouse_id', $warehouse_id)
                ->whereBetween('profits.date', [$start_date, $end_date])
                ->get();
            }

            return view('profits.index',compact('start_date', 'end_date', 'warehouse_id', 'profits', 'lims_warehouse_list', 'all_permission'));

    }

    public function profitData(Request $request)
    {

        $data = array();
        $warehouse_id = $request->input('warehouse_id');

        /*if(Auth::user()->role_id > 2 && config('staff_access') == 'own')
            $totalData = Profit::where('user_id', Auth::id())
                ->whereBetween('created_at',[$request->input('start_date') ,$request->input('end_date')])
                ->count();
        elseif($warehouse_id != 0)
            $totalData = Profit::where('warehouse_id', $warehouse_id)->whereBetween('created_at',[$request->input('start_date') ,$request->input('end_date')])->count();
        else*/

        $totalData = Profit::whereBetween('date', [$request->input('start_date'),$request->input('end_date')])->count();
        $totalFiltered = $totalData;

        if($request->input('length') != -1)
            $limit = $request->input('length');
        else
            $limit = $totalData;

        $start = $request->input('start');
            
        if(empty($request->input('search.value')))
        {
            if ($warehouse_id != 0)
            {
                $profits = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->where('profits.warehouse_id', $warehouse_id)
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->offset($start)
                    ->limit($limit)
                    ->get();
                    
                $totalFiltered = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->where('profits.warehouse_id', $warehouse_id)
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->count();
            }else{
                $profits = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->offset($start)
                    ->limit($limit)
                    ->get();
                    
                $totalFiltered = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->count();
            }
    
            foreach ($profits as $profit)
            {
                $date = date_create($profit->date);
    
                //  'sale_id','paid_amount','warehouse_id','profit','date','payment_ref'
                $nestedData['sale_ref'] = $profit->sale->reference_no;
                $nestedData['paid_amount'] = $profit->paid_amount;
                $nestedData['warehouse'] = $profit->sale->warehouse->name;
                $nestedData['profit'] = $profit->profit;
                $nestedData['profit_percentage'] =  round(($profit->profit / $profit->paid_amount) * 100, 2);
                $nestedData['date'] = date_format($date,"d-m-Y");
                $nestedData['payment_ref'] = $profit->payment_ref;
                $data[] = $nestedData;
            }
        }
        else
        {
            $warehouse_id = $request->input('warehouse_id');
            $search = $request->input('search.value');
            
            if ($warehouse_id != 0)
            {
                $profits = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->join('warehouses', 'profits.warehouse_id', '=', 'warehouses.id')
                    ->where('profits.warehouse_id', $request->input('warehouse_id'))
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->where(function($query) use ($search) {
                            $query->where('profits.date', 'LIKE', "%{$search}%")
                                ->orwhere('sales.reference_no', 'LIKE', "%{$search}%")
                                ->orwhere('warehouses.name', 'LIKE', "%{$search}%");
                    })
                    ->offset($start)
                    ->limit($limit)
                    ->get();
            }else{
                $profits = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->join('warehouses', 'profits.warehouse_id', '=', 'warehouses.id')
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->where(function($query) use ($search) {
                            $query->where('profits.date', 'LIKE', "%{$search}%")
                                ->orwhere('sales.reference_no', 'LIKE', "%{$search}%")
                                ->orwhere('warehouses.name', 'LIKE', "%{$search}%");
                    })
                    ->offset($start)
                    ->limit($limit)
                    ->get();
            }
            
            if ($warehouse_id != 0)
            {
                $totalFiltered = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->join('warehouses', 'profits.warehouse_id', '=', 'warehouses.id')
                    ->where('profits.warehouse_id', $warehouse_id)
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->where(function($query) use ($search) {
                            $query->where('profits.date', 'LIKE', "%{$search}%")
                                ->orwhere('sales.reference_no', 'LIKE', "%{$search}%")
                                ->orwhere('warehouses.name', 'LIKE', "%{$search}%");
                    })
                    ->offset($start)
                    ->limit($limit)
                    ->count();
            }else{
                $totalFiltered = Profit::select('profits.*')
                    ->join('sales', 'profits.sale_id', '=', 'sales.id')
                    ->join('warehouses', 'profits.warehouse_id', '=', 'warehouses.id')
                    ->whereBetween('profits.date', [$request->input('start_date'),$request->input('end_date')])
                    ->where(function($query) use ($search) {
                            $query->where('profits.date', 'LIKE', "%{$search}%")
                                ->orwhere('sales.reference_no', 'LIKE', "%{$search}%")
                                ->orwhere('warehouses.name', 'LIKE', "%{$search}%");
                    })
                    ->offset($start)
                    ->limit($limit)
                    ->count();
            }
    
            foreach ($profits as $profit)
            {
                $date = date_create($profit->date);
    
                //  'sale_id','paid_amount','warehouse_id','profit','date','payment_ref'
                $nestedData['sale_ref'] = $profit->sale->reference_no;
                $nestedData['paid_amount'] = $profit->paid_amount;
                $nestedData['warehouse'] = $profit->sale->warehouse->name;
                $nestedData['profit'] = $profit->profit;
                $nestedData['profit_percentage'] =  round(($profit->profit / $profit->paid_amount) * 100, 2);
                $nestedData['date'] = date_format($date,"d-m-Y");
                $nestedData['payment_ref'] = $profit->payment_ref;
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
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
        //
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
        //
    }
}
