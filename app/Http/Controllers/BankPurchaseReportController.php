<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Roles;
use App\Warehouse;
use App\BankPurchase;
use Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class BankPurchaseReportController extends Controller
{

    public function index()
    {
        
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-purchase-report')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            $lims_bank_purchase = BankPurchase::all();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_purchase_report.index', compact('lims_warehouse_data', 'lims_bank_purchase', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('bank-purchase-report-add')){
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_purchase_report.create', compact('lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function store(Request $request)
    {
        $this->validate($request, [
            'year' => ['required', Rule::unique('bank_purchase')],
            'total' => 'required'
        ]);

        $data = $request->all();
        $message = 'Data saved successfully';
        BankPurchase::create($data);
        return redirect('bank_purchase_report')->with('message1', $message);
    }
    
    public function edit($id)
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-edit')){
            $lims_bank_purchase_data = BankPurchase::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_purchase_report.edit', compact('lims_bank_purchase_data', 'lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function view($id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-edit')){
            $lims_bank_purchase_data = BankPurchase::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            $lims_warehouse_data = Warehouse::find(Auth::user()->warehouse_id);
            return view('bank_purchase_report.view', compact('lims_bank_purchase_data', 'lims_role_list', 'lims_warehouse_data'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }
    
    public function update(Request $request, $id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $this->validate($request, [
            'year' => ['required', Rule::unique('bank_purchase')->ignore($id)],
            'total' => 'required'
        ]);

        $data = $request->all();
        $message = 'Data updated successfully';
        $lims_bank_purchase_data = BankPurchase::find($id);
        $lims_bank_purchase_data->update($data);
        return redirect('bank_purchase_report')->with('message2', $message);
    }
    
    public function destroy($id)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $lims_bank_purchase_data = BankPurchase::find($id);
        $lims_bank_purchase_data->delete();
        return redirect('bank_purchase_report')->with('message3', 'Data deleted successfullly');
    }
    
}
