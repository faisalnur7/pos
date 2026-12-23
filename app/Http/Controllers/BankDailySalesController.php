<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Roles;
use App\Warehouse;
use App\BankSales;
use App\BankDailySales;
use Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class BankDailySalesController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-daily-sales')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            $lims_bank_daily_sales = BankDailySales::all();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_daily_sales.index', compact('lims_warehouse_data', 'lims_bank_daily_sales', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-daily-sales-add')){
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_daily_sales.create', compact('lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function store(Request $request)
    {
        $this->validate($request, [
            'year' => 'required',
            'month' => 'required|unique:bank_daily_sales,month,NULL,id,year,' . $request->year,
            'total' => 'required'
        ]);

        $data = $request->all();
        $message = 'Data saved successfully';
        BankDailySales::create($data);
        return redirect('bank_report/bank_daily_sales')->with('message1', $message);
    }
    
    public function edit($id)
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-daily-sales-edit')){
            $lims_bank_daily_sales_data = BankDailySales::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_daily_sales.edit', compact('lims_bank_daily_sales_data', 'lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function update(Request $request, $id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $this->validate($request, [
            'year' => 'required',
            'month' => 'required|unique:bank_daily_sales,month,' . $id . ',id,year,' . $request->year,
            'total' => 'required'
        ]);

        $data = $request->all();
        $message = 'Data updated successfully';
        $lims_bank_daily_sales_data = BankDailySales::find($id);
        $lims_bank_daily_sales_data->update($data);
        return redirect('bank_report/bank_daily_sales')->with('message2', $message);
    }
    
    public function view($id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-daily-sales-edit')){
            $lims_bank_daily_sales_data = BankDailySales::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_daily_sales.view', compact('lims_bank_daily_sales_data', 'lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function destroy($id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $lims_bank_daily_sales_data = BankDailySales::find($id);
        $lims_bank_daily_sales_data->delete();
        return redirect('bank_report/bank_daily_sales')->with('message3', 'Data deleted successfullly');
    }
}
