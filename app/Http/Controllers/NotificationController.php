<?php

namespace App\Http\Controllers;

use App\Product;
use App\Sale;
use App\User;
use App\Warehouse;
use Auth;
use Illuminate\Http\Request;
use App\Notifications\SendNotification;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class NotificationController extends Controller
{
    public function store(Request $request)
    {
    	$user = User::find($request->user_id);
    	$user->notify(new SendNotification($request));
    	return redirect()->back()->with('message', 'Notification send successfully');
    }

    public function markAsRead()
    {
    	Auth::user()->unreadNotifications->markAsRead();
    }

    public function notification_product_add(Request $request)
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
            $start_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 month', strtotime(date('Y-m-d') )))));
            $end_date = date("Y-m-d");
        }

        $final_end_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime($end_date)))));
        $lims_warehouse_list = Warehouse::where('is_active', true)->get();
        
        $products = Product::whereBetween('created_at', [$start_date, $final_end_date])
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('notification.product_add',compact('start_date', 'end_date', 'products', 'all_permission'));
    }

    public function notification_product_edit(Request $request)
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
            $start_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 month', strtotime(date('Y-m-d') )))));
            $end_date = date("Y-m-d");
        }

        $final_end_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime($end_date)))));
        $lims_warehouse_list = Warehouse::where('is_active', true)->get();
        
        $products = Product::whereBetween('updated_at', [$start_date, $final_end_date])
            ->where('created_at', '!=', 'updated_at')
            ->orderBy('updated_at', 'DESC')
            ->get();

        return view('notification.product_edit',compact('start_date', 'end_date', 'products', 'all_permission'));
    }

    public function notification_product_delete(Request $request)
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
            $start_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 month', strtotime(date('Y-m-d') )))));
            $end_date = date("Y-m-d");
        }

        $final_end_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime($end_date)))));
        $lims_warehouse_list = Warehouse::where('is_active', true)->get();
        
        $products = Product::whereBetween('updated_at', [$start_date, $final_end_date])
            ->where('is_active', '=', 0)
            ->orderBy('updated_at', 'DESC')
            ->get();

        return view('notification.product_delete',compact('start_date', 'end_date', 'products', 'all_permission'));
    }

    public function notification_sale_edit(Request $request)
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
            $start_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 month', strtotime(date('Y-m-d') )))));
            $end_date = date("Y-m-d");
        }

        $final_end_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime($end_date)))));
        $lims_warehouse_list = Warehouse::where('is_active', true)->get();

        if($warehouse_id != 0)
            $sales = Sale::select('sales.*', 'profits.profit')
                ->with('biller', 'customer', 'warehouse', 'user')
                ->join('profits', 'profits.sale_id', '=', 'sales.id')
                ->where('sales.created_at', '!=', 'sales.updated_at')
                ->where('sales.warehouse_id', $warehouse_id)
                ->whereBetween('sales.updated_at', [$start_date, $final_end_date])
                ->orderBy('sales.updated_at', 'DESC')
                ->get();
        else
            $sales = Sale::select('sales.*', 'profits.profit')
                ->with('biller', 'customer', 'warehouse', 'user')
                ->join('profits', 'profits.sale_id', '=', 'sales.id')
                ->where('sales.created_at', '!=', 'sales.updated_at')
                ->whereBetween('sales.updated_at', [$start_date, $final_end_date])
                ->orderBy('sales.updated_at', 'DESC')
                ->get();

        return view('notification.sale_edit',compact('start_date', 'end_date', 'warehouse_id', 'lims_warehouse_list', 'sales', 'all_permission'));
    }

    public function notification_sale_delete(Request $request)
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
            $start_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 month', strtotime(date('Y-m-d') )))));
            $end_date = date("Y-m-d");
        }

        $final_end_date = date("Y-m-d", strtotime(date('Y-m-d', strtotime('+1 day', strtotime($end_date)))));
        $lims_warehouse_list = Warehouse::where('is_active', true)->get();

        if($warehouse_id != 0)
            $sales = Sale::select('sales.*', 'profits.profit')
                ->with('biller', 'customer', 'warehouse', 'user')
                ->join('profits', 'profits.sale_id', '=', 'sales.id')
                ->where('sales.warehouse_id', $warehouse_id)
                ->whereBetween('sales.updated_at', [$start_date, $final_end_date])
                ->orderBy('sales.updated_at', 'DESC')
                ->get();
        else
            $sales = Sale::select('sales.*', 'profits.profit')
                ->with('biller', 'customer', 'warehouse', 'user')
                ->join('profits', 'profits.sale_id', '=', 'sales.id')
                ->whereBetween('sales.updated_at', [$start_date, $final_end_date])
                ->orderBy('sales.updated_at', 'DESC')
                ->get();

        return view('notification.sale_delete',compact('start_date', 'end_date', 'warehouse_id', 'lims_warehouse_list', 'sales', 'all_permission'));
    }
}
