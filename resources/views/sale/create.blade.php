@extends('layout.main') @section('content')
    @if(session()->has('not_permitted'))
        <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
    @endif
    <section class="panel panel-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-xs-12 ">
                                        <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                        <label for="category_id" class="control-label">Category :* </label>
                                        <select class="form-control select2" required="" id="category_id" name="category_id">
                                            @php
                                                $categories = \App\Category::all();
                                            @endphp
                                            <option value="0">select category</option>
                                            @foreach($categories as $category)
                                                <option value="{{$category->id}}">{{$category->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xs-6">
                                        <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                        <label for="size_id" class="control-label">Size:</label>
                                        <select class="form-control select2" required="" id="size_id" name="size_id">
                                            @php
                                                $sizes = \App\Size::all();
                                            @endphp
                                            <option value="0">select size</option>
                                            @foreach($sizes as $size)
                                                <option value="{{$size->id}}">{{$size->size}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xs-6">
                                        <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                        <label for="grade_id" class="control-label">Grade:</label>
                                        <select class="form-control select2" required="" id="grade_id" name="grade_id">
                                            @php
                                                $grades = \App\Grade::all();
                                            @endphp
                                            <option value="0">select grade</option>
                                            @foreach($grades as $grade)
                                                <option value="{{$grade->id}}">{{$grade->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xs-12">
                                        <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                        <label for="product" class="control-label">Brand:* </label>
                                        <select class="form-control select2" required="" id="brand_id" name="brand_id">
                                            @php
                                                $brands = \App\Brand::all();
                                            @endphp
                                            <option value="0">select brand</option>
                                            @foreach($brands as $brand)
                                                <option value="{{$brand->id}}">{{$brand->title}}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="col-xs-12">
                                        <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                        <label for="product_list" class="control-label">Tiles Name:* </label>
                                        <select class="form-control select2" required="" id="product_list" name="product_id">

                                        </select>
                                    </div>
                                    <div class="col-xs-12">
                                        <label for="" class="control-label">Price per sqft</label>
                                        <input type="number" class="form-control" name="pricePerSqft" id="pricePerSqft">
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="" class="control-label">Sqft</label>
                                        <input type="number" class="form-control" name="perProductSft" id="perProductSft">
                                    </div>
<!--                                    <div class="col-xs-4">
                                        <label for="" class="control-label">Tiles Pcs</label>
                                        <input id="product_qty" class="form-control" name="qty" type="number" step="1">
                                    </div>-->
                                    <div class="col-xs-4">
                                        <label for="" class="control-label">Box</label>
                                        <input type="number" class="form-control" name="tiles_box" id="tiles_box" readonly>
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="" class="control-label">Pcs</label>
                                        <input type="number" class="form-control" name="tiles_pcs" id="tiles_pcs" readonly>
                                    </div>
<!--                                    <input type="hidden" name="perProductSft" id="perProductSft">-->
                                    <!--                                <input type="number" name="tiles_box" id="tiles_box" readonly>-->
                                    <!--                                <input type="number" name="tiles_pcs" id="tiles_pcs" readonly>-->
                                    <input id="price" name="price" type="hidden">
                                    <div class="col-xs-12">
                                        <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                        <div class="form-group">
                                            <button class="btn btn-primary" type="button" id="add_bucket">
                                                Add To Bucket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                <div class="col-md-8">
                    <div class="panel">
                        <div class="panel-heading d-flex align-items-center">
                            <h4 class="panel-title">{{trans('file.Add Sale')}}</h4>
                        </div>
                        <div class="panel-body">
                            <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
                            {!! Form::open(['route' => 'sales.store', 'method' => 'post', 'files' => true, 'class' => 'payment-form']) !!}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">

                                                <input type="hidden" name="reference_no"/>



                                        <div class="col-md-4">
                                            <div class="form-group">

<!--                                                <select required name="customer_id" id="customer_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select customer...">
                                                    <?php
                                                    $deposit = [];
                                                    $points = [];
                                                    ?>
                                                    @foreach($lims_customer_list as $customer)
                                                        <?php
                                                        $deposit[$customer->id] = $customer->deposit - $customer->expense;

                                                        $points[$customer->id] = $customer->points;
                                                        ?>
                                                        <option value="{{$customer->id}}">{{$customer->name . ' (' . $customer->phone_number . ')'}}</option>
                                                    @endforeach
                                                </select>-->
                                            </div>
                                        </div>
<!--                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{trans('file.Warehouse')}} *</label>
                                                <select required name="warehouse_id" id="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                                                    @foreach($lims_warehouse_list as $warehouse)
                                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>-->
                                        <input type="hidden" name="warehouse_id" value="{{\Illuminate\Support\Facades\Auth::user()->warehouse_id}}">
                                        <div class="col-md-4">
                                            <div class="form-group">
<!--                                                <label>{{trans('file.Biller')}} *</label>
                                                <select required name="biller_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Biller...">
                                                    @foreach($lims_biller_list as $biller)
                                                        <option value="{{$biller->id}}">{{$biller->name . ' (' . $biller->company_name . ')'}}</option>
                                                    @endforeach
                                                </select>-->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-5">
                                        <div class="col-md-12">
                                            <h5>{{trans('file.Order Table')}} *</h5>
                                            <div class="table-responsive mt-3">
                                                <table id="myTable" class="table table-hover order-list">
                                                    <thead>
                                                    <tr>
                                                        <th>{{trans('file.name')}}</th>
                                                        <th>{{trans('file.Code')}}</th>
                                                        <th>SQFT</th>
                                                        <th>Box</th>
                                                        <th>Pc(s)</th>
                                                        <th>Price <br> <span style="font-size: 10px">(per sqft)</span></th>
                                                        <th>{{trans('file.Subtotal')}}</th>
                                                        <th><i class="dripicons-trash"></i></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                    <tfoot class="tfoot active">
                                                    <th colspan="2">{{trans('file.Total')}}</th>
                                                    <th id="total-qty">0</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th id="total">0.00</th>
                                                    <th><i class="dripicons-trash"></i></th>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <input type="hidden" name="warehouse" id="warehouse" value="1">
                                                        <h4 class="text-center bg-primary" style="padding: 8px 0">Customer & Biller</h4>
                                                        <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
                                                            <label>{{trans('file.Biller')}} *</label>
                                                            <select required name="biller_id" class="select2 form-control">
                                                                <option value="">Select Biller</option>
                                                                @foreach($lims_biller_list as $biller)
                                                                    <option value="{{$biller->id}}">{{$biller->name . ' (' . $biller->company_name . ')'}}</option>
                                                                @endforeach
                                                            </select>
                                                            <label for="searchsupplier" class="label-control">Search
                                                                Customer</label>
                                                            <select name="customer_id" id="customer_id" class="form-control select2">
                                                                <option value="">Select Customer</option>
                                                                <?php
                                                                $deposit = [];
                                                                $points = [];
                                                                ?>
                                                                @foreach($lims_customer_list as $customer)
                                                                    <?php
                                                                    $deposit[$customer->id] = $customer->deposit - $customer->expense;

                                                                    $points[$customer->id] = $customer->points;
                                                                    ?>
                                                                    <option value="{{$customer->id}}">{{$customer->name . ' (' . $customer->phone_number . ')'}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12" style="margin-top: 10px">
                                                            <div class="form-group">
                                                                    <input name="create_customer" id="create_customer" class="magic-checkbox" type="checkbox">
                                                                    <label for="create_customer">Create New Customer</label>
                                                                <input type="hidden" name="new_customer" id="new_customer">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-sm-6 col-xs-12 ">
                                                        <span
                                                            style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                                            <label for="customername" class="label-control">Customer Name
                                                                : </label>
                                                            <input class="form-control" id="name" placeholder="Ex. Mr.xyz"
                                                                   name="customer_name" readonly type="text" required>

                                                        </div>
                                                        <div class="col-lg-6 col-sm-6 col-xs-12 ">
                                                        <span
                                                            style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                                            <label for="customerphone" class="label-control">Customer Phone
                                                                : </label>
                                                            <input class="form-control" placeholder="Ex : 923584596"
                                                                   id="phone" name="customer_phone"
                                                                   type="number" readonly required>
                                                            <input name="product_type" type="hidden" value="standard">
                                                        </div>
                                                        <div class="col-lg-12 col-sm-12 col-xs-12">
                                                        <span
                                                            style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                                            <label for="customeraddress" class="label-control">Customer
                                                                Address : </label>
                                                            <textarea id="address" class="form-control"
                                                                      placeholder="New York City" rows="5"
                                                                      cols="10" name="customer_address" readonly required></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-responsive table-borderless">
                                                        <tbody>
                                                        <tr>
                                                            <td>Carrying & Loading Charge</td>
                                                            <td>
                                                                <input type="number" id="carrying_charge" name="carrying_charge" class="form-control" placeholder="0.00">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Vat</td>
                                                            <td>
                                                                <input type="number" name="vat_charge" id="vat_charge" class="form-control" placeholder="0.00">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Discount</td>
                                                            <td>
                                                                <input type="number" name="order_discount" class="form-control" step="any"/>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>Others</td>
                                                            <td>
                                                                <input type="number" name="others" min="1" class="form-control" step="any"/>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>Payment Status</td>
                                                            <td>
                                                                <select name="payment_status" class="form-control">
                                                                    <option value="1">{{trans('file.Pending')}}</option>
                                                                    <option value="2">{{trans('file.Due')}}</option>
                                                                    <option value="3">{{trans('file.Partial')}}</option>
                                                                    <option value="4">{{trans('file.Paid')}}</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table id="payment" class="table table-sm">

                                                        <tr>
                                                            <td>
                                                                Paid By
                                                            </td>
                                                            <td>
                                                                <select name="paid_by_id" class="form-control">
                                                                    <option value="1">Cash</option>
                                                                    <option value="2">Bank Cheque</option>
                                                                    <option value="6">Cash Bank Cheque</option>
                                                                    <option value="3">Bkash</option>
                                                                    <option value="4">Rocket</option>
                                                                    <option value="5">Nagad</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label>{{trans('file.Recieved Amount')}} *</label>
                                                                <input type="number" name="paying_amount" class="form-control" id="paying-amount" step="any" />
                                                            </td>
                                                            <td>
                                                                <label>{{trans('file.Paying Amount')}} *</label>
                                                                <input type="number" name="paid_amount" class="form-control" id="paid-amount" step="any"/>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label>{{trans('file.Change')}}</label></td>
                                                            <td>
                                                                <p id="change" class="ml-2">0.00</p></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">

                                                                    <div id="cash_cheque">
                                                                        <div class="form-group">
                                                                            <label>Cash Amount *</label>
                                                                            <input type="number" name="cash_amount" class="form-control">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Cheque Amount</label>
                                                                            <input type="number" name="cheque_amount" class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div id="cheque">
                                                                        <div class="form-group">
                                                                            <label>{{trans('file.Cheque Number')}} *</label>
                                                                            <input type="text" name="cheque_no" class="form-control">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Bank Name</label>
                                                                            <input type="text" name="bank_name" class="form-control">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Branch Name</label>
                                                                            <input type="text" name="branch_name" class="form-control">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Other Details</label>
                                                                            <input type="text" name="other_details" class="form-control">
                                                                        </div>
                                                                    </div>

                                                                    <div id="mobile_banking">
                                                                        <div class="form-group">
                                                                            <label>Account No *</label>
                                                                            <input type="text" name="pay_from" class="form-control">
                                                                        </div>
                                                                    </div>

                                                            </td>
                                                        </tr>

                                                    </table>
                                                    <table class="table">
                                                        <tr>
                                                            <td>
                                                                <label>{{trans('file.Attach Document')}}</label> <i class="dripicons-question" data-toggle="tooltip" title="Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported"></i>
                                                                <input type="file" name="document" class="form-control" />
                                                                @if($errors->has('extension'))
                                                                    <span>
                                                   <strong>{{ $errors->first('extension') }}</strong>
                                                </span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="hidden" name="total_qty" />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="hidden" name="total_discount" />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="hidden" name="total_tax" />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="hidden" name="total_price" />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="hidden" name="item" />
                                                <input type="hidden" name="order_tax" />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="hidden" name="grand_total" />
                                                <input type="hidden" name="used_points" />
                                                <input type="hidden" name="pos" value="0" />
                                                <input type="hidden" name="coupon_active" value="0" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
<!--                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{trans('file.Attach Document')}}</label> <i class="dripicons-question" data-toggle="tooltip" title="Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported"></i>
                                                <input type="file" name="document" class="form-control" />
                                                @if($errors->has('extension'))
                                                    <span>
                                                   <strong>{{ $errors->first('extension') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>-->
                                        <input type="hidden" name="sale_status" value="1">
<!--                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{trans('file.Sale Status')}} *</label>
                                                <select name="sale_status" class="form-control">
                                                    <option value="1">{{trans('file.Completed')}}</option>
                                                    <option value="2">{{trans('file.Pending')}}</option>
                                                </select>
                                            </div>
                                        </div>-->
<!--                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{trans('file.Payment Status')}} *</label>
                                                <select name="payment_status" class="form-control">
                                                    <option value="1">{{trans('file.Pending')}}</option>
                                                    <option value="2">{{trans('file.Due')}}</option>
                                                    <option value="3">{{trans('file.Partial')}}</option>
                                                    <option value="4">{{trans('file.Paid')}}</option>
                                                </select>
                                            </div>
                                        </div>-->
                                    </div>
                                    <div class="payment">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">

<!--                                                    <select name="paid_by_id" class="form-control">
                                                        <option value="1">Cash</option>
                                                        <option value="2">Bank Cheque</option>
                                                        <option value="6">Cash Bank Cheque</option>
                                                        <option value="3">Bkash</option>
                                                        <option value="4">Rocket</option>
                                                        <option value="5">Nagad</option>
                                                    </select>-->
                                                </div>

                                            </div>
<!--                                            <div class="col-md-9">
                                                <div id="cash_cheque">
                                                    <div class="form-group">
                                                        <label>Cash Amount *</label>
                                                        <input type="number" name="cash_amount" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Cheque Amount</label>
                                                        <input type="number" name="cheque_amount" class="form-control">
                                                    </div>
                                                </div>
                                                <div id="cheque">
                                                    <div class="form-group">
                                                        <label>{{trans('file.Cheque Number')}} *</label>
                                                        <input type="text" name="cheque_no" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Bank Name</label>
                                                        <input type="text" name="bank_name" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Branch Name</label>
                                                        <input type="text" name="branch_name" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Other Details</label>
                                                        <input type="text" name="other_details" class="form-control">
                                                    </div>
                                                </div>

                                                <div id="mobile_banking">
                                                    <div class="form-group">
                                                        <label>Account No *</label>
                                                        <input type="text" name="pay_from" class="form-control">
                                                    </div>
                                                </div>
                                            </div>-->
<!--                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>{{trans('file.Recieved Amount')}} *</label>
                                                    <input type="number" name="paying_amount" class="form-control" id="paying-amount" step="any" />
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>{{trans('file.Paying Amount')}} *</label>
                                                    <input type="number" name="paid_amount" class="form-control" id="paid-amount" step="any"/>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>{{trans('file.Change')}}</label>
                                                    <p id="change" class="ml-2">0.00</p>
                                                </div>
                                            </div>-->
                                        </div>

<!--                                        <div class="row" id="cheque">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>{{trans('file.Cheque Number')}} *</label>
                                                    <input type="text" name="cheque_no" class="form-control">
                                                </div>
                                            </div>
                                        </div>-->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label>{{trans('file.Payment Note')}}</label>
                                                <textarea rows="3" class="form-control" name="payment_note"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{trans('file.Sale Note')}}</label>
                                                <textarea rows="5" class="form-control" name="sale_note"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{trans('file.Staff Note')}}</label>
                                                <textarea rows="5" class="form-control" name="staff_note"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="customername" class="label-control">Customer Note : </label>
                                            <textarea class="form-control" rows="2" cols="8" name="customer_note">Thank you so much for staying with us.</textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="submit" value="{{trans('file.submit')}}" class="btn btn-primary" id="submit-button">
                                    </div>
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <table class="table table-bordered table-condensed totals">
                <td><strong>{{trans('file.Items')}}</strong>
                    <span class="pull-right" id="item">0.00</span>
                </td>
                <td><strong>{{trans('file.Total')}}</strong>
                    <span class="pull-right" id="subtotal">0.00</span>
                </td>

                <td><strong>{{trans('file.Order Discount')}}</strong>
                    <span class="pull-right" id="order_discount">0.00</span>
                </td>

                <td><strong>{{trans('file.grand total')}}</strong>
                    <span class="pull-right" id="grand_total">0.00</span>
                </td>
            </table>
        </div>
        <div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
            <div role="document" class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="modal_header" class="modal-title"></h5>
                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="form-group">
                                <label>{{trans('file.Quantity')}}</label>
                                <input type="number" name="edit_qty" class="form-control" step="any">
                            </div>
<!--                            <div class="form-group">
                                <label>{{trans('file.Unit Discount')}}</label>
                                <input type="number" name="edit_discount" class="form-control" step="any">
                            </div>-->
                            <div class="form-group">
                                <label>{{trans('file.Unit Price')}}</label>
                                <input type="number" name="edit_unit_price" class="form-control" step="any">
                            </div>
                            <?php
                            $tax_name_all[] = 'No Tax';
                            $tax_rate_all[] = 0;
                            foreach($lims_tax_list as $tax) {
                                $tax_name_all[] = $tax->name;
                                $tax_rate_all[] = $tax->rate;
                            }
                            ?>
<!--                            <div class="form-group">
                                <label>{{trans('file.Tax Rate')}}</label>
                                <select name="edit_tax_rate" class="form-control selectpicker">
                                    @foreach($tax_name_all as $key => $name)
                                        <option value="{{$key}}">{{$name}}</option>
                                    @endforeach
                                </select>
                            </div>-->
                            <div id="edit_unit" class="form-group">
                                <label>{{trans('file.Product Unit')}}</label>
                                <select name="edit_unit" class="form-control selectpicker">
                                </select>
                            </div>
                            <button type="button" name="update_btn" class="btn btn-primary">{{trans('file.update')}}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- add cash register modal -->
        <div id="cash-register-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
            <div role="document" class="modal-dialog">
                <div class="modal-content">
                    {!! Form::open(['route' => 'cashRegister.store', 'method' => 'post']) !!}
                    <div class="modal-header">
                        <h5 id="exampleModalLabel" class="modal-title">{{trans('file.Add Cash Register')}}</h5>
                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                    </div>
                    <div class="modal-body">
                        <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
                        <div class="row">
                            <div class="col-md-6 form-group warehouse-section">
                                <label>{{trans('file.Warehouse')}} * </label>
                                <select required name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{trans('file.Cash in Hand')}} * </label>
                                <input type="number" name="cash_in_hand" required class="form-control">
                            </div>
                            <div class="col-md-12 form-group">
                                <button type="submit" class="btn btn-primary">{{trans('file.submit')}}</button>
                            </div>
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </section>
    <script type="text/javascript">

        $("ul#sale").siblings('a').attr('aria-expanded','true');
        $("ul#sale").addClass("show");
        $("ul#sale #sale-create-menu").addClass("active");

        var public_key = <?php echo json_encode($lims_pos_setting_data->stripe_public_key) ?>;
        var currency = <?php echo json_encode($currency) ?>;

        $("#payment").hide();
        $(".card-element").hide();
        $("#gift-card").hide();
        $("#cheque").hide();
        $("#mobile_banking").hide();

        // array data depend on warehouse
        var lims_product_array = [];
        var product_code = [];
        var product_name = [];
        var product_qty = [];
        var product_type = [];
        var product_id = [];
        var product_list = [];
        var qty_list = [];

        // array data with selection
        var product_price = [];
        var product_discount = [];
        var tax_rate = [];
        var tax_name = [];
        var tax_method = [];
        var unit_name = [];
        var unit_operator = [];
        var unit_operation_value = [];
        var gift_card_amount = [];
        var gift_card_expense = [];
        // temporary array
        var temp_unit_name = [];
        var temp_unit_operator = [];
        var temp_unit_operation_value = [];

        var deposit = <?php echo json_encode($deposit) ?>;
        var points = <?php echo json_encode($points) ?>;
        var reward_point_setting = <?php echo json_encode($lims_reward_point_setting_data) ?>;

        var customer_due;
        var rowindex;
        var perBox = [];
        var perSizeSquareft = [];
        var customer_group_rate;
        var row_product_price;
        var pos;
        var role_id = <?php echo json_encode(Auth::user()->role_id)?>;

        $('.selectpicker').selectpicker({
            style: 'btn-link',
        });

        $('[data-toggle="tooltip"]').tooltip();

        $('select[name="customer_id"]').on('change', function() {
            var id = $(this).val();
            $.get('{{url('getDue')}}/' + id, function(data) {
                console.log("Due: "+data.balance);
                //customer_group_rate = (data / 100);
                customer_due = data.balance;
                //$("#change").text(customer_due);
            });
        });



        $('select[name="warehouse_id"]').on('change', function() {
            var id = $(this).val();
            $.get('getproduct/' + id, function(data) {
                lims_product_array = [];
                product_code = data[1];
                product_name = data[0];
                product_qty = data[2];
                product_type = data[3];
                product_id = data[4];
                product_list = data[5];
                qty_list = data[6];
                product_warehouse_price = data[2];
                batch_no = data[8];
                product_batch_id = data[9];
                $.each(product_code, function(index) {
                    lims_product_array.push(product_code[index] + ' (' + product_name[index] + ')');
                });
            });

            isCashRegisterAvailable(id);
        });

        $('#lims_productcodeSearch').on('input', function(){
            var customer_id = $('#customer_id').val();
            var warehouse_id = $('#warehouse_id').val();
            temp_data = $('#lims_productcodeSearch').val();
            if(!customer_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Customer!');
            }
            else if(!warehouse_id){
                $('#lims_productcodeSearch').val(temp_data.substring(0, temp_data.length - 1));
                alert('Please select Warehouse!');
            }

        });

        var lims_productcodeSearch = $('#lims_productcodeSearch');

        lims_productcodeSearch.autocomplete({
            source: function(request, response) {
                var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
                response($.grep(lims_product_array, function(item) {
                    return matcher.test(item);
                }));
            },
            response: function(event, ui) {
                if (ui.content.length == 1) {
                    var data = ui.content[0].value;
                    $(this).autocomplete( "close" );
                    productSearch(data);
                };
            },
            select: function(event, ui) {
                var data = ui.item.value;
                productSearch(data);
            }
        });

        //Change quantity
        $("#myTable").on('input', '.qty', function() {
            rowindex = $(this).closest('tr').index();
            if($(this).val() < 0 && $(this).val() != '') {
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(1);
                alert("Quantity can't be less than 0");
            }
            checkQuantity($(this).val(), true);
        });


        //Delete product
        $("table.order-list tbody").on("click", ".ibtnDel", function(event) {
            rowindex = $(this).closest('tr').index();
            product_price.splice(rowindex, 1);
            product_discount.splice(rowindex, 1);
            tax_rate.splice(rowindex, 1);
            tax_name.splice(rowindex, 1);
            tax_method.splice(rowindex, 1);
            unit_name.splice(rowindex, 1);
            unit_operator.splice(rowindex, 1);
            unit_operation_value.splice(rowindex, 1);
            $(this).closest("tr").remove();
            calculateTotal();
        });

        //Edit product
        $("table.order-list").on("click", ".edit-product", function() {
            rowindex = $(this).closest('tr').index();
            edit();
        });

        //Update product
        $('button[name="update_btn"]').on("click", function() {
            //var edit_discount = $('input[name="edit_discount"]').val();
            var edit_qty = $('input[name="edit_qty"]').val();
            var edit_unit_price = $('input[name="edit_unit_price"]').val();

            /*if (parseFloat(edit_discount) > parseFloat(edit_unit_price)) {
                alert('Invalid Discount Input!');
                return;
            }*/

            if(edit_qty < 1) {
                $('input[name="edit_qty"]').val(1);
                edit_qty = 1;
                alert("Quantity can't be less than 1");
            }

            //var tax_rate_all = <?php echo json_encode($tax_rate_all) ?>;
            //tax_rate[rowindex] = parseFloat(tax_rate_all[$('select[name="edit_tax_rate"]').val()]);
           // tax_name[rowindex] = $('select[name="edit_tax_rate"] option:selected').text();
            if(product_type[pos] == 'standard'){
                var row_unit_operator = unit_operator[rowindex].slice(0, unit_operator[rowindex].indexOf(","));
                var row_unit_operation_value = unit_operation_value[rowindex].slice(0, unit_operation_value[rowindex].indexOf(","));
                if (row_unit_operator == '*') {
                    product_price[rowindex] = $('input[name="edit_unit_price"]').val() / row_unit_operation_value;
                } else {
                    product_price[rowindex] = $('input[name="edit_unit_price"]').val() * row_unit_operation_value;
                }
                var position = $('select[name="edit_unit"]').val();
                var temp_operator = temp_unit_operator[position];
                var temp_operation_value = temp_unit_operation_value[position];
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sale-unit').val(temp_unit_name[position]);
                temp_unit_name.splice(position, 1);
                temp_unit_operator.splice(position, 1);
                temp_unit_operation_value.splice(position, 1);

                temp_unit_name.unshift($('select[name="edit_unit"] option:selected').text());
                temp_unit_operator.unshift(temp_operator);
                temp_unit_operation_value.unshift(temp_operation_value);

                unit_name[rowindex] = temp_unit_name.toString() + ',';
                unit_operator[rowindex] = temp_unit_operator.toString() + ',';
                unit_operation_value[rowindex] = temp_unit_operation_value.toString() + ',';
            }
            else {
                product_price[rowindex] = $('input[name="edit_unit_price"]').val();
            }
           // product_discount[rowindex] = $('input[name="edit_discount"]').val();
            checkQuantity(edit_qty, false);
        });

        $("#myTable").on("change", ".batch-no", function () {
            rowindex = $(this).closest('tr').index();
            var product_id = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-id').val();
            var warehouse_id = $('#warehouse_id').val();
            $.get('../check-batch-availability/' + product_id + '/' + $(this).val() + '/' + warehouse_id, function(data) {
                if(data['message'] != 'ok') {
                    alert(data['message']);
                    $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.batch-no').val('');
                    $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-batch-id').val('');
                }
                else {
                    $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-batch-id').val(data['product_batch_id']);
                    code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-code').val();
                    pos = product_code.indexOf(code);
                    product_qty[pos] = data['qty'];
                }
            });
        });

        function isCashRegisterAvailable(warehouse_id) {
            $.ajax({
                url: '../cash-register/check-availability/'+warehouse_id,
                type: "GET",
                success:function(data) {
                    if(data == 'false') {
                        $('#cash-register-modal select[name=warehouse_id]').val(warehouse_id);
                        $('.selectpicker').selectpicker('refresh');
                        if(role_id <= 2){
                            $("#cash-register-modal .warehouse-section").removeClass('d-none');
                        }
                        else {
                            $("#cash-register-modal .warehouse-section").addClass('d-none');
                        }
                        $("#cash-register-modal").modal('show');
                    }
                }
            });
        }

        function productSearch(data) {
            var sqft = $("#perProductSft").val();
            var total_price = $("#price").val();
            var box = $("#tiles_box").val();
            var pcs = $("#tiles_pcs").val();
            var perPrice = $("#pricePerSqft").val();

            $.ajax({
                type: 'GET',
                url: 'lims_product_search',
                data: {
                    id: data
                },
                success: function(data) {
                    console.log(JSON.parse(JSON.stringify(data)));
                    var flag = 1;
                    $(".product-code").each(function(i) {
                        if ($(this).val() == data[1]) {
                            rowindex = i;
                            var qty = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val()) + product_size_sqft;
                            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
                            checkQuantity(String(qty), true);
                            flag = 0;
                        }
                    });
                    $("input[name='product_code_name']").val('');
                    if(flag){
                        var newRow = $("<tr>");
                        var cols = '';
                        pos = product_code.indexOf(data[1]);
                        temp_unit_name = (data[6]).split(',');
                        cols += '<td>' + data[0] + '<button type="button" class="edit-product btn btn-link" data-toggle="modal" data-target="#editModal"> <i class="dripicons-document-edit"></i></button>' + '</td>';
                        cols += '<td>' + data[1] + '</td>';
                        cols += '<td><input type="number" class="form-control qty" name="qty[]" value="'+sqft+'" step="any" required/></td>';

                        cols += '<td><input type="text" id="tiles_box" class="form-control" name="box[]" value="'+box+'" readonly/></td>';
                        cols += '<td><input type="text" id="tiles_pcs" class="form-control" name="pcs[]" value="'+pcs+'" readonly/></td>';

                        cols += '<td class="net_unit_price"></td>';
                        cols += '<td class="sub-total"></td>';
                        cols += '<td><button type="button" class="ibtnDel btn btn-md btn-danger">{{trans("file.delete")}}</button></td>';
                        cols += '<input type="hidden" class="product-code" name="product_code[]" value="' + data[1] + '"/>';
                        cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[9] + '"/>';
                        cols += '<input type="hidden" class="sale-unit" name="sale_unit[]" value="' + temp_unit_name[0] + '"/>';
                        cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" />';
                        cols += '<input type="hidden" class="discount-value" name="discount[]" />';
                        cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="' + data[3] + '"/>';
                        cols += '<input type="hidden" class="tax-value" name="tax[]" />';
                        cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" />';
                        cols += '<input type="hidden" class="perBox" name="perBox[]" />';
                        cols += '<input type="hidden" class="perSizeSquareft" name="perSizeSquareft[]" />';

                        newRow.append(cols);
                        $("table.order-list tbody").prepend(newRow);
                        rowindex = newRow.index();
                        product_price.splice(rowindex, 0, parseFloat(perPrice));
                        product_discount.splice(rowindex, 0, '0.00');
                        tax_rate.splice(rowindex, 0, parseFloat(data[3]));
                        tax_name.splice(rowindex, 0, data[4]);
                        tax_method.splice(rowindex, 0, data[5]);
                        unit_name.splice(rowindex, 0, data[6]);
                        unit_operator.splice(rowindex, 0, data[7]);
                        unit_operation_value.splice(rowindex, 0, data[8]);
                        perBox.splice(rowindex, 0, data[13]);
                        perSizeSquareft.splice(rowindex, 0, data[14]);
                        checkQuantity(sqft, true);
                    }
                }
            });
        }

        function edit()
        {
            var row_product_name = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(1)').text();
            var row_product_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(2)').text();
            $('#modal_header').text(row_product_name + '(' + row_product_code + ')');

            var qty = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val();
            $('input[name="edit_qty"]').val(qty);

            $('input[name="edit_discount"]').val(parseFloat(product_discount[rowindex]).toFixed(2));

            var tax_name_all = <?php echo json_encode($tax_name_all) ?>;
            pos = tax_name_all.indexOf(tax_name[rowindex]);
            $('select[name="edit_tax_rate"]').val(pos);

            pos = product_code.indexOf(row_product_code);
            if(product_type[pos] == 'standard'){
                unitConversion();
                temp_unit_name = (unit_name[rowindex]).split(',');
                temp_unit_name.pop();
                temp_unit_operator = (unit_operator[rowindex]).split(',');
                temp_unit_operator.pop();
                temp_unit_operation_value = (unit_operation_value[rowindex]).split(',');
                temp_unit_operation_value.pop();
                $('select[name="edit_unit"]').empty();
                $.each(temp_unit_name, function(key, value) {
                    $('select[name="edit_unit"]').append('<option value="' + key + '">' + value + '</option>');
                });
                $("#edit_unit").show();
            }
            else{

                row_product_price = product_price[rowindex];
                $("#edit_unit").hide();
            }

            $('input[name="edit_unit_price"]').val(row_product_price);
            $('.selectpicker').selectpicker('refresh');
        }

        function checkQuantity(sale_qty, flag) {
            var row_product_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(2)').text();
            pos = product_code.indexOf(row_product_code);
            if(product_type[pos] == 'standard'){
                var operator = unit_operator[rowindex].split(',');
                var operation_value = unit_operation_value[rowindex].split(',');
                if(operator[0] == '*')
                    total_qty = sale_qty * operation_value[0];
                else if(operator[0] == '/')
                    total_qty = sale_qty / operation_value[0];
                if (total_qty > parseFloat(product_qty[pos])) {
                    alert('Quantity exceeds stock quantity!');
                    if (flag) {
                        sale_qty = sale_qty.substring(0, sale_qty.length - 1);
                        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(sale_qty);
                    }
                    else {
                        edit();
                        return;
                    }
                }
            }
            else if(product_type[pos] == 'combo'){
                child_id = product_list[pos].split(',');
                child_qty = qty_list[pos].split(',');
                $(child_id).each(function(index) {
                    var position = product_id.indexOf(parseInt(child_id[index]));
                    if( parseFloat(sale_qty * child_qty[index]) > product_qty[position] ) {
                        alert('Quantity exceeds stock quantity!');
                        if (flag) {
                            sale_qty = sale_qty.substring(0, sale_qty.length - 1);
                            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(sale_qty);
                        }
                        else {
                            edit();
                            flag = true;
                            return false;
                        }
                    }
                });
            }

            if(!flag){
                $('#editModal').modal('hide');
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(sale_qty);
            }
            calculateRowProductData(sale_qty);
        }
        function calculateRowProductData(quantity) {
            if(product_type[pos] == 'standard')
                unitConversion();
            else
                row_product_price = product_price[rowindex];

            //$('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount').text((product_discount[rowindex] * quantity).toFixed(2));
            //$('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount-value').val((product_discount[rowindex] * quantity).toFixed(2));
           // $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-rate').val(tax_rate[rowindex].toFixed(2));


                var sub_total_unit = row_product_price;
                var net_unit_price =  sub_total_unit;
               // var tax = (sub_total_unit - net_unit_price) * quantity;
                var sub_total = sub_total_unit * quantity;

                var qty = Math.round(quantity / perSizeSquareft[rowindex]);
                //var box = Math.floor(qty / per_box);
                var box = qty / perBox[rowindex];
                var pcs = qty % perBox[rowindex];

                //console.log("box: "+box);
                //console.log("quantity: "+quantity);


                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('#tiles_pcs').val(qty);
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('#tiles_box').val(box);
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.perBox').val(perBox[rowindex]);
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.perSizeSquareft').val(perSizeSquareft[rowindex]);

                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.net_unit_price').text(net_unit_price);
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.net_unit_price').val(net_unit_price);
               // $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax').text(tax.toFixed(2));
               // $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-value').val(tax.toFixed(2));
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sub-total').text(sub_total.toFixed(2));
                $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.subtotal-value').val(sub_total.toFixed(2));


            calculateTotal();
        }

        function unitConversion() {
            var row_unit_operator = unit_operator[rowindex].slice(0, unit_operator[rowindex].indexOf(","));
            var row_unit_operation_value = unit_operation_value[rowindex].slice(0, unit_operation_value[rowindex].indexOf(","));

            if (row_unit_operator == '*') {
                row_product_price = product_price[rowindex] * row_unit_operation_value;
            } else {
                row_product_price = product_price[rowindex] / row_unit_operation_value;
            }
        }

        function calculateTotal() {
            //Sum of quantity
            var total_qty = 0;
            $(".qty").each(function() {
                if ($(this).val() == '') {
                    total_qty += 0;
                } else {
                    total_qty += parseFloat($(this).val());
                }
            });
            $("#total-qty").text(total_qty.toFixed(2));
            $('input[name="total_qty"]').val(total_qty.toFixed(2));

            //Sum of discount
            var total_discount = 0;
            $(".discount").each(function() {
                total_discount += parseFloat($(this).text());
            });
            $("#total-discount").text(total_discount.toFixed(2));
            $('input[name="total_discount"]').val(total_discount.toFixed(2));


            //Sum of subtotal
            var total = 0;
            $(".sub-total").each(function() {
                total += parseFloat($(this).text());
            });
            $("#total").text(total.toFixed(2));
            $('input[name="total_price"]').val(total.toFixed(2));

            calculateGrandTotal();
        }

        function calculateGrandTotal() {

            var item = $('table.order-list tbody tr:last').index();

            var total_qty = parseFloat($('#total-qty').text());
            var subtotal = parseFloat($('#total').text());
            var order_discount = parseFloat($('input[name="order_discount"]').val());
            var carrying_charge = parseFloat($('input[name="carrying_charge"]').val());
            var vat_charge = parseFloat($('input[name="vat_charge"]').val());
             var others = parseFloat($('input[name="others"]').val());

            if (!order_discount)
                order_discount = 0.00;

            if (!carrying_charge)
                carrying_charge = 0.00;

            if (!vat_charge)
                vat_charge = 0.00;

            if (!others)
                others = 0.00;

            item = ++item + '(' + total_qty + ')';
            var grand_total = (subtotal + vat_charge + carrying_charge + others) - order_discount;

            $('#item').text(item);
            $('input[name="item"]').val($('table.order-list tbody tr:last').index() + 1);
            $('#subtotal').text(subtotal.toFixed(2));
            $('#order_discount').text(order_discount.toFixed(2));
            $('#grand_total').text(grand_total.toFixed(2));
            if( $('select[name="payment_status"]').val() == 4 ){
                $('#paying-amount').val('');
                $('#paid-amount').val(grand_total.toFixed(2));
            }
            $('input[name="grand_total"]').val(grand_total.toFixed(2));

            var payment_status = $('select[name="payment_status"]').val();
            if (payment_status == 3 || payment_status == 4) {
                $("#paid-amount").prop('disabled',false);
                $("#payment").show();
                $("#paying-amount").prop('required',true);
                $("#paid-amount").prop('required',true);
                if(payment_status == 4){
                    $("#paid-amount").prop('disabled',true);
                    $('input[name="paying_amount"]').val($('input[name="grand_total"]').val());
                    $('input[name="paid_amount"]').val($('input[name="grand_total"]').val());
                }
                if(payment_status == 3){
                    $("#paying-amount").attr('readonly', true);
                    $('input[name="paying_amount"]').val($('input[name="grand_total"]').val());
                    $('input[name="paid_amount"]').val($('input[name="grand_total"]').val());
                }
            }
            else{
                $("#paying-amount").prop('required',false);
                $("#paid-amount").prop('required',false);
                $('input[name="paying_amount"]').val('');
                $('input[name="paid_amount"]').val('');
                $("#payment").hide();
            }
        }

        $('input[name="order_discount"]').on("input", function() {
            calculateGrandTotal();
        });

        $('input[name="carrying_charge"]').on("input", function() {
            calculateGrandTotal();
        });

        $('input[name="vat_charge"]').on("input", function() {
            calculateGrandTotal();
        });

        $('input[name="others"]').on("input", function() {
            calculateGrandTotal();
        });

        $('select[name="payment_status"]').on("change", function() {
            var payment_status = $(this).val();
            if (payment_status == 3 || payment_status == 4) {
                $("#paid-amount").prop('disabled',false);
                $("#payment").show();
                $("#paying-amount").prop('required',true);
                $("#paid-amount").prop('required',true);
                if(payment_status == 4){
                    $("#paid-amount").prop('disabled',true);
                    $('input[name="paying_amount"]').val($('input[name="grand_total"]').val());
                    $('input[name="paid_amount"]').val($('input[name="grand_total"]').val());
                }
                if(payment_status == 3){
                    $("#paying-amount").attr('readonly', true);
                    $('input[name="paying_amount"]').val($('input[name="grand_total"]').val());
                    $('input[name="paid_amount"]').val($('input[name="grand_total"]').val());
                }
            }
            else{
                $("#paying-amount").prop('required',false);
                $("#paid-amount").prop('required',false);
                $('input[name="paying_amount"]').val('');
                $('input[name="paid_amount"]').val('');
                $("#payment").hide();
            }
        });

        $("#cash_cheque").hide();
        $('select[name="paid_by_id"]').on("change", function() {
            var id = $(this).val();
            $(".payment-form").off("submit");
            //$('input[name="cheque_no"]').attr('required', false);
            //var total = $("#total").val();
            //$("#paying-amount").val(total);
            $('input[name="paying_amount"]').val($('input[name="grand_total"]').val());
            if(id == 2) {
                $("#cheque").show();
                $("#mobile_banking").hide();
                $("#cash_cheque").hide();
            }
            else if (id == 3) {
                $("#cheque").hide();
                $("#cash_cheque").hide();
                $("#mobile_banking").show();
            }
            else if (id == 4) {
                $("#cheque").hide();
                $("#cash_cheque").hide();
                $("#mobile_banking").show();
            }
            else if (id == 5){
                $("#cheque").hide();
                $("#cash_cheque").hide();
                $("#mobile_banking").show();
            }else if (id == 6){
                $("#mobile_banking").hide();
                $("#cheque").show();
                $("#cash_cheque").show();
            }else{
                $("#mobile_banking").hide();
                $("#cheque").hide();
                $("#cash_cheque").hide();
            }
        });

        function pointCalculation() {
            paid_amount = $('input[name=paid_amount]').val();
            required_point = Math.ceil(paid_amount / reward_point_setting['per_point_amount']);
            if(required_point > points[$('#customer_id').val()]) {
                alert('Customer does not have sufficient points. Available points: '+points[$('#customer_id').val()]);
            }
            else {
                $("input[name=used_points]").val(required_point);
            }
        }

        $('select[name="gift_card_id"]').on("change", function() {
            var balance = gift_card_amount[$(this).val()] - gift_card_expense[$(this).val()];
            if($('input[name="paid_amount"]').val() > balance){
                alert('Amount exceeds card balance! Gift Card balance: '+ balance);
            }
        });

        $('input[name="paid_amount"]').on("input", function() {
            if( $(this).val() > parseFloat($('input[name="paying_amount"]').val()) ) {
                alert('Paying amount cannot be bigger than recieved amount');
                $(this).val('');
            }
            else if( $(this).val() > parseFloat($('#grand_total').text()) ){
                alert('Paying amount cannot be bigger than grand total');
                $(this).val('');
            }

            $("#change").text( parseFloat($("#paying-amount").val() - $(this).val()).toFixed(2) );
            var id = $('select[name="paid_by_id"]').val();
            if(id == 2){
                var balance = gift_card_amount[$("#gift_card_id").val()] - gift_card_expense[$("#gift_card_id").val()];
                if($(this).val() > balance)
                    alert('Amount exceeds card balance! Gift Card balance: '+ balance);
            }
            else if(id == 6){
                if( $('input[name="paid_amount"]').val() > deposit[$('#customer_id').val()] )
                    alert('Amount exceeds customer deposit! Customer deposit : '+ deposit[$('#customer_id').val()]);
            }
        });

        $('input[name="paying_amount"]').on("input", function() {
            $("#change").text( parseFloat( $(this).val() - $("#paid-amount").val()).toFixed(2));
        });

        $(window).keydown(function(e){
            if (e.which == 13) {
                var $targ = $(e.target);
                if (!$targ.is("textarea") && !$targ.is(":button,:submit")) {
                    var focusNext = false;
                    $(this).find(":input:visible:not([disabled],[readonly]), a").each(function(){
                        if (this === e.target) {
                            focusNext = true;
                        }
                        else if (focusNext){
                            $(this).focus();
                            return false;
                        }
                    });
                    return false;
                }
            }
        });

        $(document).on('submit', '.payment-form', function(e) {
            var rownumber = $('table.order-list tbody tr:last').index();
            if ( rownumber < 0 ) {
                alert("Please insert product to order table!")
                e.preventDefault();
            }
            else if( parseFloat($("#paying-amount").val()) < parseFloat($("#paid-amount").val()) ){
                alert('Paying amount cannot be bigger than recieved amount');
                e.preventDefault();
            }
            else if( $('select[name="payment_status"]').val() == 3 && parseFloat($("#paid-amount").val()) == parseFloat($('input[name="grand_total"]').val()) ) {
                alert('Paying amount equals to grand total! Please change payment status.');
                e.preventDefault();
            }
            else {
                $("#paid-amount").prop('disabled',false);
                $(".batch-no").prop('disabled', false);
            }
        });

        $("ul#sale").siblings('a').attr('aria-expanded','true');
        $("ul#sale").addClass("show");
        $("ul#sale li").eq(2).addClass("active");


        function product_load() {
            var category_id = $('#category_id').val();
            var brand_id = $('#brand_id').val();
            var size_id = $('#size_id').val();
            var grade_id = $('#grade_id').val();
            var up = $('#product_list').empty();
            $.ajax({
                method: "get",
                url: "product_list",
                data: {grade_id: grade_id, size_id: size_id, category_id: category_id, brand_id: brand_id},
                success: function (response) {
                    console.log(response);
                    var len = response.length;

                    up.append('<option value="0">Please Choose</option>');
                    $.each(response, function (id, name) {
                        //console.log(name);
                        up.append($('<option>', {value: id, text: name}));
                    });

                    //$('#product_name').html(response)
                }
            })
        }

        $(document).on('change', '#brand_id', function () {
            product_load();
        });

        $(document).on('change', '#size_id', function () {
            product_load();
        });

        $(document).on('change', '#grade_id', function () {
            product_load();
        });

        $(document).on('change', '#category_id', function () {
            product_load();
        });

        var sqft_price = 0;
        var product_size_sqft = 0;
        var per_box = 0;
        $(document).on('change', '#product_list', function () {
            $("#price").val("");
            //$(".loader").css("display","block");
            var product = $(this).val();
            if (product != 0) {
                $.ajax({
                    method: "get",
                    url: "{{url('get_product_value')}}",
                    data: {id: product},
                    dataType: "json",
                    success: function (response) {
                       //alert(response);
                        console.log(JSON.parse(JSON.stringify(response)));
                        $("#tiles_pcs").val("");
                        $("#tiles_box").val("");
                        $("#perProductSft").val("");
                        $("#price").val("");
                        $("#product_qty").val("");
                        $("#pricePerSqft").val("");
                        sqft_price = response.price;
                        row_product_price = sqft_price;
                        product_size_sqft = response.size.sqft;
                        per_box = response.per_box;
                        var price = sqft_price * product_size_sqft;
                        $("#pricePerSqft").val(response.price);
                        $('#price').prop("disabled", false);
                        //$('#qty').prop("disabled", false);
                        $('#free').prop("disabled", false);
                        $('#mrpprice').prop("disabled", false);
                        $(".loader").css("display", "none");
//                        $("#price").val(response.price);
                        //console.log(response.size.sqft);
                        $('#price').val(price);
                        //$('#mrpprice').val(response[1]);
                        //$('#unit_id').html(response[2]);
                        $('#perProductSft').val(response.size.sqft);
                        $('#tiles_pcs').val(1);

                    },
                    error: function (err) {
                        console.log(err);
                    }
                });
            } else {


            }
        });

        $(document).on('input', '#product_qty', function () {
            var product_qty = $("#product_qty").val();
            var total_sqft = parseFloat(product_qty * product_size_sqft).toFixed(4);
            var qty = parseFloat(product_qty / product_size_sqft).toFixed(4);
            var price = Math.ceil(total_sqft * sqft_price);
            var box = product_qty / per_box;
            var pcs = product_qty % per_box;
            $("#tiles_pcs").val(qty);
            $("#tiles_box").val(box);
            $("#perProductSft").val(total_sqft);
            $("#price").val(price);

        });
        $(document).on('input', '#perProductSft', function () {
            var total_sqft = $("#perProductSft").val();
            var qty = Math.round(total_sqft / product_size_sqft);
            var price = total_sqft * sqft_price;
            var box = qty / per_box;
            var pcs = qty % per_box;
            $("#product_qty").val(qty);
            $("#price").val(price);
            $("#tiles_pcs").val(qty);
            $("#tiles_box").val(box);
        });

        $(document).on('click', '#add_bucket', function () {
            var id = $("#product_list").val();
            productSearch(id);
            $('#product_list').val(0);
            $("#tiles_pcs").val("");
            $("#tiles_box").val("");
            $("#perProductSft").val("");
            $("#price").val("");
            $("#product_qty").val("");
            $("#pricePerSqft").val("");
        });

        $(document).on('change', '#customer_id', function () {
            var customer_id = $(this).val();
            if (customer_id != 0) {
                $.ajax({
                    method: "get",
                    url: "{{url('customer_info')}}",
                    data: {customer_id: customer_id},
                    dataType: 'json',
                    success: function (response) {
                        console.log(response);
                        $("#name").val(response.name);
                        $("#phone").val(response.phone);
                        $("#address").val(response.address);
                    },
                    error: function (err) {
                        console.log("Error List : " + err);
                    }
                });
            }
        });

        $("#create_customer").on("click",function () {
           if ($('#create_customer').is(":checked"))
           {
               $("#new_customer").val(1);
               $("#name").val("");
               $("#phone").val("");
               $("#address").val("");
               $("#customer_id").prop("disabled",true);
               $("#name").prop("readonly",false);
               $("#phone").prop("readonly",false);
               $("#address").prop("readonly",false);
           }else{
               $("#new_customer").val(0);
               $('#customer_id ').select2("val","");
               $("#customer_id").prop("disabled",false);
               $("#name").prop("readonly",true);
               $("#phone").prop("readonly",true);
               $("#address").prop("readonly",true);
           }
        });

        $('.select2').select2();
    </script>
@endsection

