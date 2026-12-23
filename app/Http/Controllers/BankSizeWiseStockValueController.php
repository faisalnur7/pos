<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Roles;
use App\Warehouse;
use App\Size;
use App\BankSizeWiseStockValue;
use Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class BankSizeWiseStockValueController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-size-wise-stock-value')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            $lims_bank_size_wise_stock_value = BankSizeWiseStockValue::all();
            $lims_bank_size_wise_stock_value_total_size = BankSizeWiseStockValue::count();
            $lims_bank_size_wise_stock_value_total_qty = BankSizeWiseStockValue::sum('qty');
            $lims_bank_size_wise_stock_value_total_stock_value = BankSizeWiseStockValue::sum('stock_value');
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_size_wise_stock_value.index', compact('lims_warehouse_data', 'lims_bank_size_wise_stock_value', 'lims_bank_size_wise_stock_value_total_size', 'lims_bank_size_wise_stock_value_total_qty', 'lims_bank_size_wise_stock_value_total_stock_value', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-size-wise-stock-value-add')){
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            $lims_sizes_list = Size::get();
            return view('bank_size_wise_stock_value.create', compact('lims_role_list', 'lims_warehouse_data', 'lims_sizes_list'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function store(Request $request)
    {
        $this->validate($request, [
            'size' => ['required', Rule::unique('bank_size_wise_stock_value')],
            'qty' => 'required|numeric|min:0',
            'stock_value' => 'required|numeric|min:0'
        ]);

        $data = $request->all();
        $message = 'Data saved successfully';
        BankSizeWiseStockValue::create($data);
        return redirect('bank_report/bank_size_wise_stock_value')->with('message1', $message)->withInput();
    }
    
    public function edit($id)
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-size-wise-stock-value-edit')){
            $lims_bank_size_wise_stock_value_data = BankSizeWiseStockValue::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            $lims_sizes_list = Size::get();
            return view('bank_size_wise_stock_value.edit', compact('lims_bank_size_wise_stock_value_data', 'lims_role_list', 'lims_warehouse_data', 'lims_sizes_list'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function update(Request $request, $id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $this->validate($request, [
            'size' => ['required', Rule::unique('bank_size_wise_stock_value')->ignore($id)],
            'qty' => 'required|numeric|min:0',
            'stock_value' => 'required|numeric|min:0'
        ]);

        $data = $request->all();
        $message = 'Data updated successfully';
        $lims_bank_size_wise_stock_value_data = BankSizeWiseStockValue::find($id);
        $lims_bank_size_wise_stock_value_data->update($data);
        return redirect('bank_report/bank_size_wise_stock_value')->with('message2', $message)->withInput();
    }
    
    public function view($id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-size-wise-stock-value-edit')){
            $lims_bank_size_wise_stock_value_data = BankSizeWiseStockValue::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_size_wise_stock_value.view', compact('lims_bank_size_wise_stock_value_data', 'lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function destroy($id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $lims_bank_size_wise_stock_value_data = BankSizeWiseStockValue::find($id);
        $lims_bank_size_wise_stock_value_data->delete();
        return redirect('bank_report/bank_size_wise_stock_value')->with('message3', 'Data deleted successfullly');
    }
}
