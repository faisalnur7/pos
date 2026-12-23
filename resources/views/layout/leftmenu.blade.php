<nav id="mainnav-container">
    <div id="mainnav">
        <!--Menu-->
        <!--================================-->
        <div id="mainnav-menu-wrap">
            <div class="nano">
                <div class="nano-content">
                    <!--Shortcut buttons-->
                    <!--================================-->
                    <div id="mainnav-shortcut" class="hidden">
                        <ul class="list-unstyled shortcut-wrap">
                            <li class="col-xs-3" data-content="My Profile">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-mint">
                                        <i class="demo-pli-male"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="col-xs-3" data-content="Messages">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                        <i class="demo-pli-speech-bubble-3"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="col-xs-3" data-content="Activity">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                        <i class="demo-pli-thunder"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="col-xs-3" data-content="Lock Screen">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                        <i class="demo-pli-lock-2"></i>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!--================================-->
                    <!--End shortcut buttons-->


                    <ul id="mainnav-menu" class="list-group">

                        <!--Category name-->
                        <li class="list-header">Navigation</li>

                        <li {!! (Request::is('/') ? 'class="active-sub active"' : '' ) !!}>
                            <a href="{{url('/')}}"> 
                                <i class="dripicons-meter"></i>
                                <span class="menu-title">{{ __('file.dashboard') }}</span>
                            </a>
                        </li>

                        @if($user_index_permission_active || $customer_index_permission_active || $biller_index_permission_active || $supplier_index_permission_active)
                            <li {!! ((Request::is('user')) || (Request::is('user/create')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#"> 
                                    <i class="dripicons-user"></i><span class="menu-title">User Management</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse ">
                                    @if($user_index_permission_active)
                                        <li {!! ((Request::is('user')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('user.index')}}"> 
                                                <span class="menu-title"> {{trans('file.User List')}}</span>
                                            </a>
                                        </li>
                                        <?php 
                                        $user_add_permission_active = DB::table('permissions')
                                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                                            ->where([
                                                ['permissions.name', 'users-add'],
                                                ['role_id', $role->id]
                                            ])->first();
                                        ?>
                                        @if($user_add_permission_active)
                                            <li {!! ((Request::is('user/create')) ? 'class="active-link"' : '') !!}>
                                                <a href="{{route('user.create')}}">
                                                    <span class="menu-title"> {{trans('file.Add User')}}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </li>

                            <li {!! ((Request::is('biller')) || (Request::is('biller/create')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#"> 
                                    <i class="dripicons-user"></i><span class="menu-title">Biller Management</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse ">
                                    @if($biller_index_permission_active)
                                        <li {!! ((Request::is('biller')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('biller.index')}}">
                                                <span class="menu-title"> {{trans('file.Biller List')}}</span>
                                            </a>
                                        </li>
                                        <?php
                                        $biller_add_permission = DB::table('permissions')->where('name', 'billers-add')->first();
                                        $biller_add_permission_active = DB::table('role_has_permissions')->where([
                                            ['permission_id', $biller_add_permission->id],
                                            ['role_id', $role->id]
                                        ])->first();
                                        ?>
                                        @if($biller_add_permission_active)
                                            <li {!! ((Request::is('biller/create')) ? 'class="active-link"' : '') !!}>
                                                <a href="{{route('biller.create')}}">
                                                    <span class="menu-title">{{trans('file.Add Biller')}}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </li>
                        @endif

                        <li {!! ((Request::is('supplier')) || (Request::is('supplier/create')) ? 'class="active-sub active"' : '') !!}>
                            <a href="#"> 
                                <i class="dripicons-user"></i><span class="menu-title">Supplier Management</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                @php
                                    $supplier_index_permission = DB::table('permissions')->where('name', 'suppliers-index')->first();
                                    $supplier_index_permission_active = DB::table('role_has_permissions')->where([
                                        ['permission_id', $supplier_index_permission->id],
                                        ['role_id', $role->id]
                                    ])->first();
                                @endphp
                                @if($supplier_index_permission_active)
                                    <li {!! ((Request::is('supplier')) ? 'class="active-link"' : '') !!}>
                                        <a href="{{route('supplier.index')}}">
                                            <span class="menu-title">{{trans('file.Supplier List')}} </span>
                                        </a>
                                    </li>
                                    <?php
                                    $supplier_add_permission = DB::table('permissions')->where('name', 'suppliers-add')->first();
                                    $supplier_add_permission_active = DB::table('role_has_permissions')->where([
                                        ['permission_id', $supplier_add_permission->id],
                                        ['role_id', $role->id]
                                    ])->first();
                                    ?>
                                    @if($supplier_add_permission_active)
                                        <li {!! ((Request::is('supplier/create')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('supplier.create')}}">
                                                <span class="menu-title">{{trans('file.Add Supplier')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endif
                            </ul>
                        </li>

                        <li {!! ((Request::is('customer')) || (Request::is('customer/create')) ? 'class="active-sub active"' : '') !!}>
                            <a href="#"> 
                                <i class="dripicons-user"></i><span class="menu-title">Customer Management</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                @php
                                    $supplier_index_permission = DB::table('permissions')->where('name', 'suppliers-index')->first();
                                    $supplier_index_permission_active = DB::table('role_has_permissions')->where([
                                        ['permission_id', $supplier_index_permission->id],
                                        ['role_id', $role->id]
                                    ])->first();
                                @endphp
                                @if($customer_index_permission_active)
                                    <li {!! ((Request::is('customer')) ? 'class="active-link"' : '') !!}>
                                        <a href="{{route('customer.index')}}">
                                            <span class="menu-title">{{trans('file.Customer List')}}</span>
                                        </a>
                                    </li>
                                    <?php
                                    $customer_add_permission = DB::table('permissions')->where('name', 'customers-add')->first();
                                    $customer_add_permission_active = DB::table('role_has_permissions')->where([
                                        ['permission_id', $customer_add_permission->id],
                                        ['role_id', $role->id]
                                    ])->first();
                                    ?>
                                    @if($customer_add_permission_active)
                                        <li {!! ((Request::is('customer/create')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('customer.create')}}">
                                                <span class="menu-title">{{trans('file.Add Customer')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endif
                            </ul>
                        </li>

                        <?php
                        $category_permission_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'category'],
                                ['role_id', $role->id]
                        ])->first();
                        
                        $index_permission = DB::table('permissions')->where('name', 'products-index')->first();
                        $index_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $index_permission->id],
                            ['role_id', $role->id]
                        ])->first();

                        $print_barcode = DB::table('permissions')->where('name', 'print_barcode')->first();
                        $print_barcode_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $print_barcode->id],
                            ['role_id', $role->id]
                        ])->first();

                        $stock_count = DB::table('permissions')->where('name', 'stock_count')->first();
                        $stock_count_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $stock_count->id],
                            ['role_id', $role->id]
                        ])->first();

                        $adjustment = DB::table('permissions')->where('name', 'adjustment')->first();
                        $adjustment_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $adjustment->id],
                            ['role_id', $role->id]
                        ])->first();
                        ?>
                        
                        @if($category_permission_active || $index_permission_active || $print_barcode_active || $stock_count_active || $adjustment_active)
                            <li {!! ((Request::is('category')) ||
                                    (Request::is('products')) ||
                                    (Request::is('category')) ||
                                    (Request::is('brand')) ||
                                    (Request::is('unit')) ||
                                    (Request::is('currency')) ||
                                    (Request::is('size')) ||
                                    (Request::is('grade')) ||
                                    (Request::is('products/create')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#">
                                    <i class="dripicons-list"></i><span class="menu-title">Product Management</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse">
                                    @if($category_permission_active)
                                        <li {!! (Request::is('category') ? 'class="active-link"' : '' ) !!}>
                                            <a href="{{route('category.index')}}">
                                                <span class="menu-title"> {{__('file.category')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($index_permission_active)
                                        <li {!! (Request::is('products') ? 'class="active-link"' : '' ) !!}>
                                            <a href="{{route('products.index')}}">
                                                <span class="menu-title"> {{__('file.product_list')}}</span>
                                            </a>
                                        </li>
                                        <?php
                                        $add_permission = DB::table('permissions')->where('name', 'products-add')->first();
                                        $add_permission_active = DB::table('role_has_permissions')->where([
                                            ['permission_id', $add_permission->id],
                                            ['role_id', $role->id]
                                        ])->first();
                                        ?>
                                        @if($add_permission_active)
                                            <li {!! (Request::is('products/create') ? 'class="active-link"' : '' ) !!}>
                                                <a href="{{route('products.create')}}">
                                                    <span class="menu-title">{{__('file.add_product')}}</span>
                                                </a>
                                            </li>
                                            <li {!! (Request::is('category') ? 'class="active-link"' : '' ) !!}>
                                                <a href="{{route('category.index')}}">
                                                    <span class="menu-title"> {{__('file.category')}}</span>
                                                </a>
                                            </li>
                                            <li {!! (Request::is('size') ? 'class="active-link"' : '' ) !!}>
                                                <a href="{{route('size.index')}}">
                                                    <span class="menu-title">Sizes</span>
                                                </a>
                                            </li>
                                            <li {!! (Request::is('grade') ? 'class="active-link"' : '' ) !!}>
                                                <a href="{{route('grade.index')}}">
                                                    <span class="menu-title">Grades</span>
                                                </a>
                                            </li>
                                        @endif
                                        <li {!! (Request::is('brand') ? 'class="active-link"' : '' ) !!}>
                                            <a href="{{route('brand.index')}}">
                                                <span class="menu-title">{{trans('file.Brand')}}</span>
                                            </a>
                                        </li>
                                        <li {!! (Request::is('unit') ? 'class="active-link"' : '' ) !!}>
                                            <a href="{{route('unit.index')}}">
                                                <span class="menu-title">{{trans('file.Unit')}}</span>
                                            </a>
                                        </li>
                                        <li {!! (Request::is('currency') ? 'class="active-link"' : '' ) !!}>
                                            <a href="{{route('currency.index')}}">
                                                <span class="menu-title">{{trans('file.Currency')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        
                        <?php
                        $sale_return_index_permission = DB::table('permissions')->where('name', 'returns-index')->first();
                        $sale_return_index_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $sale_return_index_permission->id],
                            ['role_id', $role->id]
                        ])->first();

                        $purchase_return_index_permission = DB::table('permissions')->where('name', 'purchase-return-index')->first();
                        $purchase_return_index_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $purchase_return_index_permission->id],
                            ['role_id', $role->id]
                        ])->first();
                        ?>
                        
                        {{-- @if($sale_return_index_permission_active || $purchase_return_index_permission_active)
                             <li {!! ((Request::is('return-sale')) || (Request::is('return-purchase')) ? 'class="active-sub active"' : '') !!}>
                                 <a href="#"> 
                                     <i class="dripicons-return"></i><span>{{trans('file.return')}}</span>
                                     <i class="arrow"></i>
                                 </a>
                                 <ul class="collapse">
                                 </ul>
                             </li>
                         @endif--}}


                        <?php
                        $index_permission = DB::table('permissions')->where('name', 'purchases-index')->first();
                        $index_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $index_permission->id],
                            ['role_id', $role->id]
                        ])->first();
                        ?>
                        
                        @if($index_permission_active)
                            <li {!! ((Request::is('purchases')) || (Request::is('purchases/create')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#"> 
                                    <i class="dripicons-card"></i><span class="menu-title">Purchase Management</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse">
                                    <li {!! ((Request::is('purchases')) ? 'class="active-link"' : '') !!}>
                                        <a href="{{route('purchases.index')}}">
                                            <span class="menu-title">{{trans('file.Purchase List')}}</span>
                                        </a>
                                    </li>
                                    <?php
                                    $add_permission = DB::table('permissions')->where('name', 'purchases-add')->first();
                                    $add_permission_active = DB::table('role_has_permissions')->where([
                                        ['permission_id', $add_permission->id],
                                        ['role_id', $role->id]
                                    ])->first();
                                    ?>
                                    <li {!! ((Request::is('purchases/create')) ? 'class="active-link"' : '') !!}>
                                        <a href="{{route('purchases.create')}}">
                                            <span class="menu-title">{{trans('file.Add Purchase')}}</span>
                                        </a>
                                    </li>
                                    @if($purchase_return_index_permission_active)
                                        <li {!! ((Request::is('return-purchase')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('return-purchase.index')}}">
                                                <span class="menu-title">Purchase Return</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        
                        <?php
                        $sale_index_permission = DB::table('permissions')->where('name', 'sales-index')->first();
                        $sale_index_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $sale_index_permission->id],
                            ['role_id', $role->id]
                        ])->first();

                        $gift_card_permission = DB::table('permissions')->where('name', 'gift_card')->first();
                        $gift_card_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $gift_card_permission->id],
                            ['role_id', $role->id]
                        ])->first();

                        $coupon_permission = DB::table('permissions')->where('name', 'coupon')->first();
                        $coupon_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $coupon_permission->id],
                            ['role_id', $role->id]
                        ])->first();

                        $delivery_permission_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'delivery'],
                                ['role_id', $role->id]
                        ])->first();

                        $sale_add_permission = DB::table('permissions')->where('name', 'sales-add')->first();
                        $sale_add_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $sale_add_permission->id],
                            ['role_id', $role->id]
                        ])->first();
                        ?>
                        
                        @if($sale_index_permission_active || $gift_card_permission_active || $coupon_permission_active || $delivery_permission_active)
                            <li {!! ((Request::is('sales')) || (Request::is('challans')) || (Request::is('delivered-challan')) || (Request::is('sales/create')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#"> 
                                    <i class="dripicons-cart"></i><span class="menu-title">Sale Management</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse">
                                    @if($sale_index_permission_active)
                                        @if($sale_add_permission_active)
                                            <li {!! ((Request::is('sales/create')) ? 'class="active-link"' : '') !!}>
                                                <a href="{{route('sales.create')}}">
                                                    <span class="menu-title">{{trans('file.Add Sale')}}</span>
                                                </a>
                                            </li>
                                        @endif
                                        <li {!! ((Request::is('sales')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('sales.index')}}">
                                                <span class="menu-title">{{trans('file.Sale List')}}</span>
                                            </a>
                                        </li>
                                        @if($sale_return_index_permission_active)
                                            <li {!! ((Request::is('return-sale')) ? 'class="active-link"' : '') !!}>
                                                <a href="{{route('return-sale.index')}}">
                                                    <span class="menu-title">Sale Return</span>
                                                </a>
                                            </li>
                                            <li {!! ((Request::is('challans')) ? 'class="active-link"' : '') !!}>
                                                <a href="{{route('challans')}}">
                                                    <span class="menu-title">Sales Challan</span>
                                                </a>
                                            </li>
                                            <li {!! ((Request::is('delivered-challan')) ? 'class="active-link"' : '') !!}>
                                                <a href="{{route('delivered.challan')}}">
                                                    <span class="menu-title">Delivered Challan</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </li>
                        @endif

                        <li {!! (Request::is('/profits') ? 'class="active-sub active"' : '' ) !!}>
                            <!-- {!! Form::open(['route' => 'profits.index', 'method' => 'post', 'id' => 'profit-form']) !!}
                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                            <input type="hidden" name="warehouse_id" value="0"/>
                            <a id="profit-link" href="">
                                <i class="dripicons-meter"></i>
                                <span class="menu-title">Profits</span>
                            </a>
                            {!! Form::close() !!} -->
                            <a id="profit-link" href="{{route('profits.index')}}">
                                <i class="dripicons-meter"></i>
                                <span class="menu-title">Profits</span>
                            </a>
                        </li>

                        <li {!! ((Request::is('customer_due')) || (Request::is('supplier_due')) ? 'class="active-sub active"' : '') !!}>
                            <a href="#"> 
                                <i class="dripicons-wallet"></i>
                                <span class="menu-title">Due Management</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <li {!! ((Request::is('customer_due')) ? 'class="active-link"' : '') !!}>
                                    <a href="{{url('customer_due')}}">
                                        <span class="menu-title">Customer Due</span>
                                    </a>
                                </li>
                                <li {!! ((Request::is('supplier_due')) ? 'class="active-link"' : '') !!}>
                                    <a href="{{url('supplier_due')}}">
                                        <span class="menu-title">Supplier Due</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li {!! ((Request::is('stock_management') || 
                                Request::is('product_stock_sft') ||
                                Request::is('daily_stockout')) ? 'class="active-sub active"' : '') !!}>
                            <a href="#">
                                <i class="dripicons-wallet"></i>
                                <span class="menu-title">Stock Management</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <li {!! ((Request::is('stock_management')) ? 'class="active-link"' : '') !!}>
                                    <a href="{{route('stock_management.index')}}">
                                        <span class="menu-title">All Products</span>
                                    </a>
                                </li>
                                <li {!! ((Request::is('product_stock_sft')) ? 'class="active-link"' : '') !!}>
                                    <a href="{{route('product_stock_sft.index')}}">
                                        <span class="menu-title">Size-wise Stock(SFT)</span>
                                    </a>
                                </li>
                                <li {!! ((Request::is('daily_stockout')) ? 'class="active-link"' : '') !!}>
                                    <a href="{{route('daily_stockout.index')}}">
                                        <span class="menu-title">Daily Stockout(SFT)</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <?php
                        $index_permission = DB::table('permissions')->where('name', 'expenses-index')->first();
                        $index_permission_active = DB::table('role_has_permissions')->where([
                            ['permission_id', $index_permission->id],
                            ['role_id', $role->id]
                        ])->first();
                        ?>
                        
                        @if($index_permission_active)
                            <li {!! ((Request::is('expense_categories')) || (Request::is('expenses')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#"> 
                                    <i class="dripicons-wallet"></i><span class="menu-title">{{trans('file.Expense')}}</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse">
                                    <li {!! ((Request::is('expense_categories')) ? 'class="active-link"' : '') !!}>
                                        <a href="{{route('expense_categories.index')}}">
                                            <span class="menu-title">{{trans('file.Expense Category')}}</span>
                                        </a>
                                    </li>
                                    <li {!! ((Request::is('expenses')) ? 'class="active-link"' : '') !!}>
                                        <a href="{{route('expenses.index')}}">
                                            <span class="menu-title">{{trans('file.Expense List')}}</span>
                                        </a>
                                    </li>
                                    <?php
                                    $add_permission = DB::table('permissions')->where('name', 'expenses-add')->first();
                                    $add_permission_active = DB::table('role_has_permissions')->where([
                                        ['permission_id', $add_permission->id],
                                        ['role_id', $role->id]
                                    ])->first();
                                    ?>
                                    @if($add_permission_active)
                                        <li>
                                            <a id="add-expense" href=""> 
                                                <span class="menu-title">{{trans('file.Add Expense')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        <?php
                        $profit_loss_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'profit-loss'],
                                ['role_id', $role->id]])->first();
                        $best_seller_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'best-seller'],
                                ['role_id', $role->id]])->first();
                        $warehouse_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'warehouse-report'],
                                ['role_id', $role->id]])->first();
                        $warehouse_stock_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'warehouse-stock-report'],
                                ['role_id', $role->id]])->first();
                        $product_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'product-report'],
                                ['role_id', $role->id]])->first();
                        $daily_sale_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'daily-sale'],
                                ['role_id', $role->id]])->first();
                        $daily_sale_sft_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'daily-sale-sft'],
                                ['role_id', $role->id]])->first();
                        $monthly_sale_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'monthly-sale'],
                                ['role_id', $role->id]])->first();
                        $daily_purchase_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'daily-purchase'],
                                ['role_id', $role->id]])->first();
                        $daily_purchase_sft_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'daily-purchase-sft'],
                                ['role_id', $role->id]])->first();
                        $monthly_purchase_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'monthly-purchase'],
                                ['role_id', $role->id]])->first();
                        $purchase_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'purchase-report'],
                                ['role_id', $role->id]])->first();
                        $sale_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'sale-report'],
                                ['role_id', $role->id]])->first();
                        $payment_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'payment-report'],
                                ['role_id', $role->id]])->first();
                        $product_qty_alert_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'product-qty-alert'],
                                ['role_id', $role->id]])->first();
                        $user_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'user-report'],
                                ['role_id', $role->id]])->first();
                        $customer_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'customer-report'],
                                ['role_id', $role->id]])->first();
                        $supplier_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'supplier-report'],
                                ['role_id', $role->id]])->first();
                        $due_report_active = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'due-report'],
                                ['role_id', $role->id]])->first();
                        ?>
                        
                        @if($profit_loss_active || 
                            $best_seller_active || 
                            $warehouse_report_active || 
                            $warehouse_stock_report_active || 
                            $product_report_active || 
                            $daily_sale_active || 
                            $daily_sale_sft_active || 
                            $monthly_sale_active || 
                            $monthly_purchase_active || 
                            $daily_purchase_active || 
                            $daily_purchase_sft_active || 
                            $purchase_report_active || 
                            $sale_report_active || 
                            $payment_report_active || 
                            $product_qty_alert_active || 
                            $user_report_active || 
                            $customer_report_active || 
                            $supplier_report_active || 
                            $due_report_active)
                            <li {!! ((Request::is('report/product_quantity_alert')) ||
                                    (Request::is('report/warehouse_stock')) ||
                                    (Request::is('report/daily_sale/'.date('Y').'/'.date('m'))) ||
                                    (Request::is('report/daily_sale_sft/'.date('Y').'/'.date('m'))) ||
                                    (Request::is('report/monthly_sale/'.date('Y'))) ||
                                    (Request::is('report/daily_purchase/'.date('Y').'/'.date('m'))) ||
                                    (Request::is('report/daily_purchase_sft/'.date('Y').'/'.date('m'))) ||
                                    (Request::is('report/monthly_purchase/'.date('Y'))) ||
                                    (Request::is('report/profit_loss')) ||
                                    (Request::is('report/product_report')) ||
                                    (Request::is('report/purchase')) ||
                                    (Request::is('report/sale_report')) ||
                                    (Request::is('report/warehouse_report')) ||
                                    (Request::is('report/user_report')) ||
                                    (Request::is('report/customer_report')) ||
                                    (Request::is('report/due_report_by_date')) ||
                                    (Request::is('report/supplier')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#">
                                    <i class="dripicons-document-remove"></i><span class="menu-title">{{trans('file.Reports')}}</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse ">
                                    @if($profit_loss_active)
                                        <li>
                                            {!! Form::open(['route' => 'report.profitLoss', 'method' => 'post', 'id' => 'profitLoss-report-form']) !!}
                                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                                            <a id="profitLoss-link" href=""><span class="menu-title">{{trans('file.Summary Report')}}</span></a>
                                            {!! Form::close() !!}
                                        </li>
                                    @endif
                                    @if($product_report_active)
                                        <li>
                                            {!! Form::open(['route' => 'report.product', 'method' => 'get', 'id' => 'product-report-form']) !!}
                                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                                            <input type="hidden" name="warehouse_id" value="0"/>
                                            <a id="report-link" href=""><span class="menu-title">{{trans('file.Product Report')}}</span></a>
                                            {!! Form::close() !!}
                                        </li>
                                    @endif
                                    @if($daily_sale_active)
                                        <li {!! ((Request::is('report/daily_sale/'.date('Y').'/'.date('m'))) ? 'class="active-link"' : '') !!}>
                                            <a href="{{url('report/daily_sale/'.date('Y').'/'.date('m'))}}">
                                                <span class="menu-title">{{trans('file.Daily Sale')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($daily_sale_sft_active)
                                        <li {!! ((Request::is('report/daily_sale_sft/'.date('Y').'/'.date('m'))) ? 'class="active-link"' : '') !!}>
                                            <a href="{{url('report/daily_sale_sft/'.date('Y').'/'.date('m'))}}">
                                                <span class="menu-title">Daily Sale in SFT</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($daily_purchase_sft_active)
                                        <li {!! ((Request::is('report/daily_purchase_sft/'.date('Y').'/'.date('m'))) ? 'class="active-link"' : '') !!}>
                                            <a href="{{url('report/daily_purchase_sft/'.date('Y').'/'.date('m'))}}">
                                                <span class="menu-title">Daily Purchase in SFT</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($monthly_sale_active)
                                        <li {!! ((Request::is('report/monthly_sale/'.date('Y'))) ? 'class="active-link"' : '') !!}>
                                            <a href="{{url('report/monthly_sale/'.date('Y'))}}">
                                                <span class="menu-title">{{trans('file.Monthly Sale')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($daily_purchase_active)
                                        <li {!! ((Request::is('report/daily_purchase/'.date('Y').'/'.date('m'))) ? 'class="active-link"' : '') !!}>
                                            <a href="{{url('report/daily_purchase/'.date('Y').'/'.date('m'))}}">
                                                <span class="menu-title">{{trans('file.Daily Purchase')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($monthly_purchase_active)
                                        <li {!! ((Request::is('report/monthly_purchase/'.date('Y'))) ? 'class="active-link"' : '') !!}>
                                            <a href="{{url('report/monthly_purchase/'.date('Y'))}}">
                                                <span class="menu-title">{{trans('file.Monthly Purchase')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($sale_report_active)
                                        <li>
                                            {!! Form::open(['route' => 'report.sale', 'method' => 'post', 'id' => 'sale-report-form']) !!}
                                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                                            <input type="hidden" name="warehouse_id" value="0"/>
                                            <a id="sale-report-link" href=""><span class="menu-title">{{trans('file.Sale Report')}}</span></a>
                                            {!! Form::close() !!}
                                        </li>
                                    @endif
                                    @if($payment_report_active)
                                        <li>
                                            {!! Form::open(['route' => 'report.paymentByDate', 'method' => 'post', 'id' => 'payment-report-form']) !!}
                                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                                            <input type="hidden" name="warehouse_id" value="0"/>
                                            <a id="payment-report-link" href=""><span class="menu-title">{{trans('file.Payment Report')}}</span></a>
                                            {!! Form::close() !!}
                                        </li>
                                    @endif
                                    @if($purchase_report_active)
                                        <li>
                                            {!! Form::open(['route' => 'report.purchase', 'method' => 'post', 'id' => 'purchase-report-form']) !!}
                                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                                            <input type="hidden" name="warehouse_id" value="0"/>
                                            <a id="purchase-report-link" href=""><span class="menu-title">{{trans('file.Purchase Report')}}</span></a>
                                            {!! Form::close() !!}
                                        </li>
                                    @endif
                                    @if($warehouse_report_active)
                                        <li>
                                            <a id="warehouse-report-link" href="">
                                                <span class="menu-title">{{trans('file.Warehouse Report')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($warehouse_stock_report_active)
                                        <li {!! ((Request::is('report/warehouse_stock')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('report.warehouseStock')}}">
                                                <span class="menu-title">{{trans('file.Warehouse Stock Chart')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($product_qty_alert_active)
                                        <li {!! ((Request::is('report/product_quantity_alert')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('report.qtyAlert')}}">
                                                <span class="menu-title">{{trans('file.Product Quantity Alert')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($user_report_active)
                                        <li>
                                            <a id="user-report-link" href="">
                                                <span class="menu-title">{{trans('file.User Report')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($customer_report_active)
                                        <li>
                                            <a id="customer-report-link" href="">
                                                <span class="menu-title">{{trans('file.Customer Report')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($supplier_report_active)
                                        <li>
                                            <a id="supplier-report-link" href="">
                                                <span class="menu-title">{{trans('file.Supplier Report')}}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($due_report_active)
                                        <li>
                                            {!! Form::open(['route' => 'report.dueByDate', 'method' => 'post', 'id' => 'due-report-form']) !!}
                                            <input type="hidden" name="start_date" value="{{date('Y-m').'-'.'01'}}"/>
                                            <input type="hidden" name="end_date" value="{{date('Y-m-d')}}"/>
                                            <a id="due-report-link" href=""><span class="menu-title">{{trans('file.Due Report')}}</span></a>
                                            {!! Form::close() !!}
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        
                        <?php
                        $bank_sales_report = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'bank-sales-report'],
                                ['role_id', $role->id]])->first();
                        $bank_purchase_report = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'bank-purchase-report'],
                                ['role_id', $role->id]])->first();
                        $bank_daily_sales = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'bank-daily-sales'],
                                ['role_id', $role->id]])->first();
                        $bank_size_wise_stock_value = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'bank-size-wise-stock-value'],
                                ['role_id', $role->id]])->first();
                        ?>
                        
                        @if($bank_sales_report || $bank_purchase_report || $bank_daily_sales || $bank_size_wise_stock_value)
                            <li {!! ((Request::is('bank_report/*')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#">
                                    <i class="dripicons-document-remove"></i><span class="menu-title">Bank Report</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse ">
                                    @if($bank_sales_report)
                                        <li {!! ((Request::is('bank_report/bank_sales_report')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('bank_sales_report.index')}}">
                                                <span class="menu-title">Sales Report</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($bank_purchase_report)
                                        <li {!! ((Request::is('bank_report/bank_purchase_report')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('bank_purchase_report.index')}}">
                                                <span class="menu-title">Purchase Report</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($bank_daily_sales)
                                        <li {!! ((Request::is('bank_report/bank_daily_sales')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('bank_daily_sales.index')}}">
                                                <span class="menu-title">Daily Sales</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($bank_size_wise_stock_value)
                                        <li {!! ((Request::is('bank_report/bank_size_wise_stock_value')) ? 'class="active-link"' : '') !!}>
                                            <a href="{{route('bank_size_wise_stock_value.index')}}">
                                                <span class="menu-title">Sizewise Stock Value</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        
                        <?php
                        $stock_ledger_report = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'stock-ledger-report'],
                                ['role_id', $role->id]])->first();
                        $stock_ledger_report = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'stock-ledger-report'],
                                ['role_id', $role->id]])->first();
                        ?>
                        
                        @if($stock_ledger_report || $stock_ledger_report)
                            <li {!! ((Request::is('stock_ledger_report_warehouse')) || (Request::is('stock_ledger_report')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#">
                                    <i class="dripicons-document-remove"></i><span class="menu-title">Stock Ledger Report</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse ">
                                    @if($stock_ledger_report)
                                        <li>
                                            <a href="{{route('stock_ledger_report.index')}}">
                                                <span class="menu-title">Product-wise Stock Ledger</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($stock_ledger_report)
                                        <li>
                                            <a href="{{route('stock_ledger_report_warehouse.index')}}">
                                                <span class="menu-title">Warehouse-wise Stock Ledger</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        <?php
                        $notification_prod_add = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'notification-product-add'],
                                ['role_id', $role->id]])->first();
                        $notification_prod_edit = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'notification-product-edit'],
                                ['role_id', $role->id]])->first();
                        $notification_prod_del = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'notification-product-delete'],
                                ['role_id', $role->id]])->first();
                        $notification_sale_edit = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'notification-sale-edit'],
                                ['role_id', $role->id]])->first();
                        $notification_sale_del = DB::table('permissions')
                            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                            ->where([
                                ['permissions.name', 'notification-sale-delete'],
                                ['role_id', $role->id]])->first();
                        ?>
                        
                        @if($notification_prod_add || $notification_prod_edit || $notification_prod_del || $notification_sale_edit || $notification_sale_del)
                            <li {!! ((Request::is('notifications/product_add')) || 
                                    (Request::is('notifications/product_edit')) || 
                                    (Request::is('notifications/product_delete')) || 
                                    (Request::is('notifications/sale_edit')) || 
                                    (Request::is('notifications/sale_delete')) ? 'class="active-sub active"' : '') !!}>
                                <a href="#">
                                    <i class="dripicons-document-remove"></i><span class="menu-title">Notification</span>
                                    <i class="arrow"></i>
                                </a>
                                <ul class="collapse ">
                                    @if($notification_prod_add)
                                        <li>
                                            <a href="{{route('notifications.product_add')}}">
                                                <span class="menu-title">Product Add</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($notification_prod_edit)
                                        <li>
                                            <a href="{{route('notifications.product_edit')}}">
                                                <span class="menu-title">Product Edit</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($notification_prod_del)
                                        <li>
                                            <a href="{{route('notifications.product_delete')}}">
                                                <span class="menu-title">Product Delete</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($notification_sale_edit)
                                        <li>
                                            <a href="{{route('notifications.sale_edit')}}">
                                                <span class="menu-title">Sale Edit</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if($notification_sale_del)
                                        <!-- <li>
                                            <a href="{{route('notifications.sale_delete')}}">
                                                <span class="menu-title">Sale Delete</span>
                                            </a>
                                        </li> -->
                                    @endif
                                </ul>
                            </li>
                        @endif
                        
                        <li>
                            <a href="#">
                                <i class="dripicons-gear"></i><span class="menu-title">{{trans('file.settings')}}</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse ">
                                <?php
                                $send_notification_permission = DB::table('permissions')->where('name', 'send_notification')->first();
                                $send_notification_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $send_notification_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $warehouse_permission = DB::table('permissions')->where('name', 'warehouse')->first();
                                $warehouse_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $warehouse_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $customer_group_permission = DB::table('permissions')->where('name', 'customer_group')->first();
                                $customer_group_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $customer_group_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $brand_permission = DB::table('permissions')->where('name', 'brand')->first();
                                $brand_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $brand_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $unit_permission = DB::table('permissions')->where('name', 'unit')->first();
                                $unit_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $unit_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $currency_permission = DB::table('permissions')->where('name', 'currency')->first();
                                $currency_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $currency_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $tax_permission = DB::table('permissions')->where('name', 'tax')->first();
                                $tax_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $tax_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $general_setting_permission = DB::table('permissions')->where('name', 'general_setting')->first();
                                $general_setting_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $general_setting_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $backup_database_permission = DB::table('permissions')->where('name', 'backup_database')->first();
                                $backup_database_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $backup_database_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $mail_setting_permission = DB::table('permissions')->where('name', 'mail_setting')->first();
                                $mail_setting_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $mail_setting_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $sms_setting_permission = DB::table('permissions')->where('name', 'sms_setting')->first();
                                $sms_setting_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $sms_setting_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $create_sms_permission = DB::table('permissions')->where('name', 'create_sms')->first();
                                $create_sms_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $create_sms_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $pos_setting_permission = DB::table('permissions')->where('name', 'pos_setting')->first();
                                $pos_setting_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $pos_setting_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $hrm_setting_permission = DB::table('permissions')->where('name', 'hrm_setting')->first();
                                $hrm_setting_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $hrm_setting_permission->id],
                                    ['role_id', $role->id]
                                ])->first();

                                $reward_point_setting_permission = DB::table('permissions')->where('name', 'reward_point_setting')->first();
                                $reward_point_setting_permission_active = DB::table('role_has_permissions')->where([
                                    ['permission_id', $reward_point_setting_permission->id],
                                    ['role_id', $role->id]
                                ])->first();
                                ?>
                                
                                @if($role->id <= 2)
                                    <li>
                                        <a href="{{route('role.index')}}">
                                            <span class="menu-title">{{trans('file.Role Permission')}}</span>
                                        </a>
                                    </li>
                                @endif

                                @if($warehouse_permission_active)
                                    <li>
                                        <a href="{{route('warehouse.index')}}">
                                            <span class="menu-title">{{trans('file.Warehouse')}}</span>
                                        </a>
                                    </li>
                                @endif
                                
                                {{--@if($customer_group_permission_active)
                                    <li>
                                        <a href="{{route('customer_group.index')}}">{{trans('file.Customer Group')}}</a>
                                    </li>
                                @endif--}}

                                <li>
                                    <a href="{{route('user.profile', ['id' => Auth::id()])}}">
                                        <span class="menu-title">{{trans('file.User Profile')}}</span>
                                    </a>
                                </li>

                                @if($general_setting_permission_active)
                                    <li>
                                        <a href="{{route('setting.general')}}">
                                            <span class="menu-title">{{trans('file.General Setting')}}</span>
                                        </a>
                                    </li>
                                @endif
                                
                                @if($mail_setting_permission_active)
                                    <li>
                                        <a href="{{route('setting.mail')}}">
                                            <span class="menu-title">{{trans('file.Mail Setting')}}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="dripicons-power"></i>
                                <span class="menu-title"> {{trans('file.logout')}}</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>


                </div>
            </div>
        </div>
        <!--================================-->
        <!--End menu-->

    </div>
</nav>


