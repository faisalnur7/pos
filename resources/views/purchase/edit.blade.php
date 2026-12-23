@extends('layout.main') @section('content')
@if(session()->has('not_permitted'))
  <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
@endif
<section class="forms">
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
                                    <option value="">Select category</option>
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
                                    <option value="">Select size</option>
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
                                    <option value="">Select grade</option>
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
                                    <option value="">Select brand</option>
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
                            <div class="col-xs-4">
                                <label for="" class="control-label">Sqft</label>
                                <input type="number" class="form-control" name="perProductSft" id="perProductSft">
                                <!--                                    <input id="product_qty" class="form-control" name="qty" type="number" step="1">-->
                            </div>
                            <div class="col-xs-4">
                                <label for="" class="control-label">Box</label>
                                <input type="number" class="form-control" name="tiles_box" id="tiles_box" readonly>
                            </div>
                            <div class="col-xs-4">
                                <label for="" class="control-label">Pcs</label>
                                <input type="number" class="form-control" name="tiles_pcs" id="tiles_pcs" readonly>
                            </div>
                            <!--                                <input type="hidden" name="perProductSft" id="perProductSft">-->
                            <!--                                <input type="number" name="tiles_box" id="tiles_box" readonly>-->
                            <!--                                <input type="number" name="tiles_pcs" id="tiles_pcs" readonly>-->
                            <input id="price" name="price" type="hidden">
                            <div class="col-xs-12">
                                <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                                <div class="form-group">
                                    <button class="btn btn-info" type="button" id="add_bucket">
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
                    <div class="panel-heading panel-title d-flex align-items-center">
                        <h4>{{trans('file.Update Purchase')}}</h4>
                    </div>
                    <div class="panel-body">
                        <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
                        {!! Form::open(['route' => ['purchases.update', $lims_purchase_data->id], 'method' => 'put', 'files' => true, 'id' => 'purchase-form']) !!}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{trans('file.Reference No')}}</label>
                                            <p><strong>{{ $lims_purchase_data->reference_no }}</strong> </p>
                                        </div>
                                    </div>
                                    <input type="hidden" name="warehouse_id_hidden" value="{{$lims_purchase_data->warehouse_id}}" />
<!--                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{trans('file.Warehouse')}} *</label>
                                            <input type="hidden" name="warehouse_id_hidden" value="{{$lims_purchase_data->warehouse_id}}" />
                                            <select required name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                                                @foreach($lims_warehouse_list as $warehouse)
                                                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>-->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{trans('file.Supplier')}}</label>
                                            <input type="hidden" name="supplier_id_hidden" value="{{ $lims_purchase_data->supplier_id }}" />
                                            <select name="supplier_id" class="selectpicker form-control" data-live-search="true" id="supplier-id" data-live-search-style="begins" title="Select supplier...">
                                                @foreach($lims_supplier_list as $supplier)
                                                <option value="{{$supplier->id}}">{{$supplier->name .' ('. $supplier->company_name .')'}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                	<div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{trans('file.Purchase Status')}}</label>
                                            <input type="hidden" name="status_hidden" value="{{$lims_purchase_data->status}}">
                                            <select name="status" class="form-control">
                                                <option value="1">{{trans('file.Recieved')}}</option>
                                                <option value="2">{{trans('file.Partial')}}</option>
                                                <option value="3">{{trans('file.Pending')}}</option>
                                                <option value="4">{{trans('file.Ordered')}}</option>
                                            </select>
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
                                                    <th rowspan="2">Name</th>
                                                    <th rowspan="2">Code</th>
                                                    <th rowspan="2">SQFT</th>
                                                    <th class="text-center" colspan="2" scope="colgroup">Quantity
                                                    </th>
                                                    <th rowspan="2">Cost <br> <span style="font-size: 10px">(per sqft)</span>
                                                    </th>
                                                    <th rowspan="2">Sub Total</th>
                                                    <th rowspan="2"><i class="dripicons-trash"></i></th>
                                                </tr>
                                                <tr>
                                                    <th scope="col">Box</th>
                                                    <th scope="col">Pc(s)</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $temp_unit_name = [];
                                                    $temp_unit_operator = [];
                                                    $temp_unit_operation_value = [];
                                                    ?>
                                                    @foreach($lims_product_purchase_data as $product_purchase)
                                                    <tr>
                                                    <?php
                                                        $product_data = DB::table('products')->find($product_purchase->product_id);
                                                        if($product_purchase->variant_id) {
                                                            $product_variant_data = \App\ProductVariant::FindExactProduct($product_data->id, $product_purchase->variant_id)->select('item_code')->first();
                                                            $product_data->code = $product_variant_data->item_code;
                                                        }

                                                        $tax = DB::table('taxes')->where('rate', $product_purchase->tax_rate)->first();

                                                        $units = DB::table('units')->where('base_unit', $product_data->unit_id)->orWhere('id', $product_data->unit_id)->get();

                                                        $unit_name = array();
                                                        $unit_operator = array();
                                                        $unit_operation_value = array();

                                                        foreach($units as $unit) {
                                                            if($product_purchase->purchase_unit_id == $unit->id) {
                                                                array_unshift($unit_name, $unit->unit_name);
                                                                array_unshift($unit_operator, $unit->operator);
                                                                array_unshift($unit_operation_value, $unit->operation_value);
                                                            }
                                                            else {
                                                                $unit_name[]  = $unit->unit_name;
                                                                $unit_operator[] = $unit->operator;
                                                                $unit_operation_value[] = $unit->operation_value;
                                                            }
                                                        }
                                                        if($product_data->tax_method == 1){
                                                            $product_cost = ($product_purchase->net_unit_cost + ($product_purchase->discount / $product_purchase->qty)) / $unit_operation_value[0];
                                                        }
                                                        else{
                                                            $product_cost = (($product_purchase->total + ($product_purchase->discount / $product_purchase->qty)) / $product_purchase->qty) / $unit_operation_value[0];
                                                        }


                                                        $temp_unit_name = $unit_name = implode(",",$unit_name) . ',';

                                                        $temp_unit_operator = $unit_operator = implode(",",$unit_operator) .',';

                                                        $temp_unit_operation_value = $unit_operation_value =  implode(",",$unit_operation_value) . ',';

                                                        $product_batch_data = \App\ProductBatch::select('batch_no', 'expired_date')->find($product_purchase->product_batch_id);

                                                    ?>

<?php
                                                        $sizes = \App\Size::where('id',$product_data->size_id)->first();
?>
                                                        <input type="hidden" name="size" value="{{$sizes->sqft}}" id="size">
                                                        <input type="hidden" name="per_box2" value="{{$product_data->per_box}}" id="per_box2">
                                                        <td>{{$product_data->name}} </td>
                                                        <td>{{$product_data->code}}</td>

                                                        <td><input type="number" class="form-control old-qty qty" name="qty[]" value="{{$product_purchase->qty}}" step="any" required /></td>
                                                        <td><input type="text" id="tiles_box" class="form-control" name="box[]" value="{{$product_purchase->box}}" readonly/></td>
                                                        <td><input type="text" id="tiles_pcs" class="form-control" name="pcs[]" value="{{$product_purchase->pcs}}" readonly/></td>

                                                        <td class="net_unit_cost">{{ number_format((float)$product_purchase->net_unit_cost, 2, '.', '') }} </td>
                                                        <td class="sub-total">{{ number_format((float)$product_purchase->total, 2, '.', '') }}</td>
                                                        <td><button type="button" class="ibtnDel"><i class="dripicons-trash"></i></button></td>
                                                        <input type="hidden" class="product-id" name="product_id[]" value="{{$product_data->id}}"/>
                                                        <input type="hidden" class="product-code" name="product_code[]" value="{{$product_data->code}}"/>
                                                        <input type="hidden" class="product-cost" name="product_cost[]" value="{{ $product_cost}}"/>

                                                        <input type="hidden" class="purchase-unit" name="purchase_unit[]" value="{{$unit_name}}"/>
                                                        <input type="hidden" class="purchase-unit-operator" value="{{$unit_operator}}"/>
                                                        <input type="hidden" class="purchase-unit-operation-value" value="{{$unit_operation_value}}"/>

                                                        <input type="hidden" class="net_unit_cost" name="net_unit_cost[]" value="{{$product_purchase->net_unit_cost}}" />
                                                        <input type="hidden" class="discount-value" name="discount[]" value="{{$product_purchase->discount}}" />

                                                        <input type="hidden" class="subtotal-value" name="subtotal[]" value="{{$product_purchase->total}}" />
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot class="tfoot active">
                                                    <th colspan="2">{{trans('file.Total')}}</th>
                                                    <th id="total-qty">{{$lims_purchase_data->total_qty}}</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="recieved-product-qty d-none"></th>
                                                    <th id="total">{{ number_format((float)$lims_purchase_data->total_cost, 2, '.', '') }}</th>
                                                    <th><i class="dripicons-trash"></i></th>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_qty" value="{{$lims_purchase_data->total_qty}}" />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_discount" value="{{$lims_purchase_data->total_discount}}" />
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_cost" value="{{$lims_purchase_data->total_cost}}" />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="item" value="{{$lims_purchase_data->item}}" />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="grand_total" value="{{$lims_purchase_data->grand_total}}" />
                                            <input type="hidden" name="paid_amount" value="{{$lims_purchase_data->paid_amount}}" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-5">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>
                                                <strong>{{trans('file.Discount')}}</strong>
                                            </label>
                                            <input type="number" name="order_discount" class="form-control" value="{{$lims_purchase_data->order_discount}}" step="any" />
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>{{trans('file.Note')}}</label>
                                            <textarea rows="5" class="form-control" name="note" >{{ $lims_purchase_data->note }}</textarea>
                                        </div>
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
                        <div class="form-group">
                            <label>{{trans('file.Unit Discount')}}</label>
                            <input type="number" name="edit_discount" class="form-control" step="any">
                        </div>
                        <div class="form-group">
                            <label>{{trans('file.Unit Cost')}}</label>
                            <input type="number" name="edit_unit_cost" class="form-control" step="any">
                        </div>

                            <div class="form-group">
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
</section>

<script type="text/javascript">

    $("ul#purchase").siblings('a').addClass("active");
    $("ul#purchase").addClass("show");

// array data depend on warehouse
var lims_product_array = [];
var product_code = [];
var product_name = [];
var product_qty = [];

// array data with selection
var product_cost = [];
var product_discount = [];
var tax_rate = [];
var tax_name = [];
var tax_method = [];
var unit_name = [];
var unit_operator = [];
var unit_operation_value = [];

// temporary array
var temp_unit_name = [];
var temp_unit_operator = [];
var temp_unit_operation_value = [];

var rowindex;
var customer_group_rate;
var row_product_cost;

var rownumber = $('table.order-list tbody tr:last').index();

for(rowindex  =0; rowindex <= rownumber; rowindex++){

    product_cost.push(parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-cost').val()));
    var total_discount = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount').text());
    var quantity = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val());
    product_discount.push((total_discount / quantity).toFixed(2));
    tax_rate.push(parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-rate').val()));
    tax_name.push($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-name').val());
    tax_method.push($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax-method').val());
    //temp_unit_name = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.purchase-unit').val().split(',');
    unit_name.push($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.purchase-unit').val());
    unit_operator.push($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.purchase-unit-operator').val());
    unit_operation_value.push($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.purchase-unit-operation-value').val());
    $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.purchase-unit').val(temp_unit_name[0]);
}

$('.selectpicker').selectpicker({
    style: 'btn-link',
});

$('[data-toggle="tooltip"]').tooltip();

//assigning value
$('select[name="supplier_id"]').val($('input[name="supplier_id_hidden"]').val());
$('select[name="warehouse_id"]').val($('input[name="warehouse_id_hidden"]').val());
$('select[name="status"]').val($('input[name="status_hidden"]').val());
$('select[name="order_tax_rate"]').val($('input[name="order_tax_rate_hidden"]').val());
$('select[name="purchase_status"]').val($('input[name="purchase_status_hidden"]').val());
$('.selectpicker').selectpicker('refresh');

$('#item').text($('input[name="item"]').val() + '(' + $('input[name="total_qty"]').val() + ')');
$('#subtotal').text(parseFloat($('input[name="total_cost"]').val()).toFixed(2));
$('#order_tax').text(parseFloat($('input[name="order_tax"]').val()).toFixed(2));
if($('select[name="status"]').val() == 2){
    $(".recieved-product-qty").removeClass("d-none");

}
if(!$('input[name="order_discount"]').val())
    $('input[name="order_discount"]').val('0.00');
$('#order_discount').text(parseFloat($('input[name="order_discount"]').val()).toFixed(2));
if(!$('input[name="shipping_cost"]').val())
    $('input[name="shipping_cost"]').val('0.00');
$('#shipping_cost').text(parseFloat($('input[name="shipping_cost"]').val()).toFixed(2));
$('#grand_total').text(parseFloat($('input[name="grand_total"]').val()).toFixed(2));

$('select[name="status"]').on('change', function() {
    if($('select[name="status"]').val() == 2){
        $(".recieved-product-qty").removeClass("d-none");
        $(".qty").each(function() {
            rowindex = $(this).closest('tr').index();
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.recieved').val($(this).val());
        });

    }
    else if(($('select[name="status"]').val() == 3) || ($('select[name="status"]').val() == 4)){
        $(".recieved-product-qty").addClass("d-none");
        $(".recieved").each(function() {
            $(this).val(0);
        });
    }
    else {
        $(".recieved-product-qty").addClass("d-none");
        $(".qty").each(function() {
            rowindex = $(this).closest('tr').index();
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.recieved').val($(this).val());
        });
    }
});


var lims_product_code = [
    @foreach($lims_product_list_without_variant as $product)
        <?php
            $productArray[] = htmlspecialchars($product->code . ' (' . $product->name . ')');
        ?>
    @endforeach
    @foreach($lims_product_list_with_variant as $product)
        <?php
            $productArray[] = htmlspecialchars($product->item_code . ' (' . $product->name . ')');
        ?>
    @endforeach
        <?php
        echo  '"'.implode('","', $productArray).'"';
        ?>
];

    var lims_productcodeSearch = $('#lims_productcodeSearch');

    lims_productcodeSearch.autocomplete({
    source: function(request, response) {
        var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
        response($.grep(lims_product_code, function(item) {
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

$('body').on('focus',".expired-date", function() {
    $(this).datepicker({
        format: "yyyy-mm-dd",
        startDate: "<?php echo date("Y-m-d", strtotime('+ 1 days')) ?>",
        autoclose: true,
        todayHighlight: true
    });
});

//Change quantity
$("#myTable").on('input', '.qty', function() {
    rowindex = $(this).closest('tr').index();
    if($(this).val() < 1 && $(this).val() != '') {
      $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(1);
      alert("Quantity can't be less than 1");
    }
    checkQuantity($(this).val(), true);
});


//Delete product
$("table.order-list tbody").on("click", ".ibtnDel", function(event) {
    rowindex = $(this).closest('tr').index();
    product_cost.splice(rowindex, 1);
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
    var row_product_name = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(1)').text();
    var row_product_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(2)').text();
    $('#modal_header').text(row_product_name + '(' + row_product_code + ')');

    var qty = $(this).closest('tr').find('.qty').val();
    $('input[name="edit_qty"]').val(qty);

    $('input[name="edit_discount"]').val(parseFloat(product_discount[rowindex]).toFixed(2));

    unitConversion();
    $('input[name="edit_unit_cost"]').val(row_product_cost.toFixed(2));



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
    $('.selectpicker').selectpicker('refresh');
});

//Update product
$('button[name="update_btn"]').on("click", function() {
    var edit_discount = $('input[name="edit_discount"]').val();
    var edit_qty = $('input[name="edit_qty"]').val();
    var edit_unit_cost = $('input[name="edit_unit_cost"]').val();

    if (parseFloat(edit_discount) > parseFloat(edit_unit_cost)) {
        alert('Invalid Discount Input!');
        return;
    }

    if(edit_qty < 1) {
        $('input[name="edit_qty"]').val(1);
        edit_qty = 1;
        alert("Quantity can't be less than 1");
    }

    var row_unit_operator = unit_operator[rowindex].slice(0, unit_operator[rowindex].indexOf(","));
    var row_unit_operation_value = unit_operation_value[rowindex].slice(0, unit_operation_value[rowindex].indexOf(","));
    row_unit_operation_value = parseFloat(row_unit_operation_value);


    if (row_unit_operator == '*') {
        product_cost[rowindex] = $('input[name="edit_unit_cost"]').val() / row_unit_operation_value;
    } else {
        product_cost[rowindex] = $('input[name="edit_unit_cost"]').val() * row_unit_operation_value;
    }

    product_discount[rowindex] = $('input[name="edit_discount"]').val();
    var position = $('select[name="edit_unit"]').val();
    var temp_operator = temp_unit_operator[position];
    var temp_operation_value = temp_unit_operation_value[position];
    $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.purchase-unit').val(temp_unit_name[position]);
    temp_unit_name.splice(position, 1);
    temp_unit_operator.splice(position, 1);
    temp_unit_operation_value.splice(position, 1);

    temp_unit_name.unshift($('select[name="edit_unit"] option:selected').text());
    temp_unit_operator.unshift(temp_operator);
    temp_unit_operation_value.unshift(temp_operation_value);

    unit_name[rowindex] = temp_unit_name.toString() + ',';
    unit_operator[rowindex] = temp_unit_operator.toString() + ',';
    unit_operation_value[rowindex] = temp_unit_operation_value.toString() + ',';
    checkQuantity(edit_qty, false);
});

    function productSearch(data) {
        var sqft = $("#perProductSft").val();
        var total_price = $("#price").val();
        var box = $("#tiles_box").val();
        var pcs = $("#tiles_pcs").val();

        if (pcs === "") {
            pcs = 1;
        }

        $.ajax({
            type: 'GET',
            url: '{{url('lims_product_search')}}',
            data: {
                data: data
            },
            success: function (data) {
                console.log(data);
                var flag = 1;
                $(".product-code").each(function (i) {
                    if ($(this).val() == data[1]) {
                        rowindex = i;
                        var qty = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val()) + product_size_sqft;
                        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
                        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .recieved').val(qty);
                        calculateRowProductData(qty);
                        flag = 0;
                    }
                });
                $("input[name='product_code_name']").val('');
                if (flag) {
                    var newRow = $("<tr>");
                    var cols = '';
                    temp_unit_name = (data[6]).split(',');
                    cols += '<td>' + data[0] + '</td>';
                    cols += '<td>' + data[1] + '</td>';
                    cols += '<td><input type="number" class="form-control qty" name="qty[]" value="' + sqft + '" step="any" required/></td>';

                    cols += '<td><input type="text" class="form-control tiles_box" name="box[]" value="' + box + '" readonly/></td>';
                    cols += '<td><input type="text" class="form-control tiles_pcs" name="pcs[]" value="' + pcs + '" readonly/></td>';

                    cols += '<td class="net_unit_cost"></td>';
                    cols += '<td class="sub-total"></td>';
                    cols += '<td><button type="button" class="ibtnDel"><i class="dripicons-trash"></i></button></td>';
                    cols += '<input type="hidden" class="product-code" name="product_code[]" value="' + data[1] + '"/>';
                    cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[9] + '"/>';
                    cols += '<input type="hidden" class="purchase-unit" name="purchase_unit[]" value="' + temp_unit_name[0] + '"/>';
                    cols += '<input type="hidden" class="net_unit_cost" name="net_unit_cost[]" />';
                    cols += '<input type="hidden" class="discount-value" name="discount[]" />';
                    cols += '<input type="hidden" class="subtotal-value" name="subtotal[]"/>';

                    newRow.append(cols);
                    $("table.order-list tbody").prepend(newRow);

                    rowindex = newRow.index();
                    product_cost.splice(rowindex, 0, parseFloat(data[2]));
                    product_discount.splice(rowindex, 0, '0.00');
                    unit_name.splice(rowindex, 0, data[6]);
                    unit_operator.splice(rowindex, 0, data[7]);
                    unit_operation_value.splice(rowindex, 0, data[8]);
                    calculateRowProductData(sqft);
                }

                var markup = "<tr><td>" + sl + "</td><td>" + data[0].name + "</td><td>" + sqft + "</td><td>" + box + "</td><td>" + pcs + "</td><td>" + data[0].price + "</td><td class=\"text-right\">" + total_price + "</td></tr>";
                $("table#tiles_cart tbody").append(markup);
                sl++;
            }
        });
    }

    function checkQuantity(purchase_qty, flag) {
        var row_product_code = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(2)').text();
        var pos = product_code.indexOf(row_product_code);
        var operator = unit_operator[rowindex].split(',');
        var operation_value = unit_operation_value[rowindex].split(',');
        if (operator[0] == '*')
            total_qty = purchase_qty * operation_value[0];
        else if (operator[0] == '/')
            total_qty = purchase_qty / operation_value[0];

        $('#editModal').modal('hide');
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val(purchase_qty);
        var status = $('select[name="status"]').val();
        if (status == '1' || status == '2')
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.recieved').val(purchase_qty);
        calculateRowProductData(purchase_qty);
    }

    function calculateRowProductData(quantity) {
        unitConversion();
        var sub_total_unit = row_product_cost;
        var net_unit_cost = row_product_cost;
        var sub_total = row_product_cost * quantity;
        var qty = Math.round(quantity / product_size_sqft);
        var box = Math.floor(qty / per_box);
        var pcs = qty % per_box;


        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tiles_pcs').val(qty);
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tiles_box').val(box);
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.net_unit_cost').text(net_unit_cost.toFixed(2));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.net_unit_cost').val(net_unit_cost.toFixed(2));

        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sub-total').text(sub_total.toFixed(2));
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.subtotal-value').val(sub_total.toFixed(2));
        calculateTotal();
    }

    function unitConversion() {
        var row_unit_operator = unit_operator[rowindex].slice(0, unit_operator[rowindex].indexOf(","));
        var row_unit_operation_value = unit_operation_value[rowindex].slice(0, unit_operation_value[rowindex].indexOf(","));
        row_unit_operation_value = parseFloat(row_unit_operation_value);
        if (row_unit_operator == '*') {
            row_product_cost = product_cost[rowindex] * row_unit_operation_value;
        } else {
            row_product_cost = product_cost[rowindex] / row_unit_operation_value;
        }
    }

    function calculateTotal() {
        //Sum of quantity
        var total_qty = 0;
        $(".qty").each(function () {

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
        $(".discount").each(function () {
            total_discount += parseFloat($(this).text());
        });
        $("#total-discount").text(total_discount.toFixed(2));
        $('input[name="total_discount"]').val(total_discount.toFixed(2));


        //Sum of subtotal
        var total = 0;
        $(".sub-total").each(function () {
            total += parseFloat($(this).text());
        });
        $("#total").text(total.toFixed(2));
        $('input[name="total_cost"]').val(total.toFixed(2));

        calculateGrandTotal();
    }

    function calculateGrandTotal() {

        var item = $('table.order-list tbody tr:last').index();

        var total_qty = parseFloat($('#total-qty').text());
        var subtotal = parseFloat($('#total').text());

        var order_discount = parseFloat($('input[name="order_discount"]').val());


        if (!order_discount)
            order_discount = 0.00;

        item = ++item + '(' + total_qty + ')';
        //order_tax = (subtotal - order_discount) * (order_tax / 100);
        var grand_total = subtotal - order_discount;

        $('#item').text(item);
        $('input[name="item"]').val($('table.order-list tbody tr:last').index() + 1);
        $('#subtotal').text(subtotal.toFixed(2));

        $('#order_discount').text(order_discount.toFixed(2));

        $('#grand_total').text(grand_total.toFixed(2));
        $('input[name="grand_total"]').val(grand_total.toFixed(2));
        $("#paying_amount").val(grand_total.toFixed(2))
    }

$('input[name="order_discount"]').on("input", function() {
    calculateGrandTotal();
});

$('input[name="shipping_cost"]').on("input", function() {
    calculateGrandTotal();
});

$('select[name="order_tax_rate"]').on("change", function() {
    calculateGrandTotal();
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

$('#purchase-form').on('submit',function(e){
    var rownumber = $('table.order-list tbody tr:last').index();
    if (rownumber < 0) {
        alert("Please insert product to order table!")
        e.preventDefault();
    }

    else if($('select[name="status"]').val() != 1)
    {
        flag = 0;
        $(".qty").each(function() {
            rowindex = $(this).closest('tr').index();
            quantity =  $(this).val();
            recieved = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.recieved').val();

            if(quantity != recieved){
                flag = 1;
                return false;
            }
        });
        if(!flag){
            alert('Quantity and Recieved value is same! Please Change Purchase Status or Recieved value');
            e.preventDefault();
        }
    }
    else
        $(".batch-no, .expired-date").prop('disabled', false);
});

    function product_load() {
        var category_id = $('#category_id').val();
        var brand_id = $('#brand_id').val();
        var size_id = $('#size_id').val();
        var grade_id = $('#grade_id').val();
        var up = $('#product_list').empty();
        $.ajax({
            method: "get",
            url: "edit_product_list",
            data: {grade_id: grade_id, size_id: size_id, category_id: category_id, brand_id: brand_id},
            success: function (response) {
                console.log(response);
                var len = response.length;

                up.append('<option value="0">Please Choose</option>');
                $.each(response, function (code, name) {
                    //console.log(name);
                    up.append($('<option>', {value: code, text: name}));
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
//                        alert(response);
                    //console.log("response:" + response);
                    $("#tiles_pcs").val("");
                    $("#tiles_box").val("");
                    $("#perProductSft").val("");
                    $("#price").val("");
                    $("#product_qty").val("");
                    sqft_price = response.cost;
                    product_size_sqft = response.size.sqft;
                    per_box = response.per_box;
                    var price = sqft_price * product_size_sqft;
                    $('#price').prop("disabled", false);
                    //$('#qty').prop("disabled", false);
                    $('#free').prop("disabled", false);
                    $('#mrpprice').prop("disabled", false);
                    $(".loader").css("display", "none");
//                        $("#price").val(response.price);
                    console.log(response['sft']);
                    $('#price').val(price);
                    $('#mrpprice').val(response[1]);
                    $('#unit_id').html(response[2]);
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
        var price = Math.ceil(total_sqft * sqft_price);
        var box = Math.floor(product_qty / per_box);
        var pcs = product_qty % per_box;
        $("#tiles_pcs").val(pcs);
        $("#tiles_box").val(box);
        $("#perProductSft").val(total_sqft);
        $("#price").val(price);

    })

    $(document).on('input', '#perProductSft', function () {
        var total_sqft = $("#perProductSft").val();
        var qty = Math.round(total_sqft / product_size_sqft);
        var price = total_sqft * sqft_price;
        var box = Math.floor(qty / per_box);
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
    });

    $(document).on('change', '#supplier_id', function () {
        var supplier_id = $(this).val();
        if (supplier_id != 0) {
            $.ajax({
                method: "get",
                url: "{{url('supplier_info')}}",
                data: {supplier_id: supplier_id},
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

    $(document).on('input', 'table#myTable tbody .old-qty', function () {
        rowindex = $(this).closest('tr').index();
        console.log(rowindex+1);
        var product_size_sqft = $('table#myTable tbody tr:nth-child(' + (rowindex + 1) + ')').find('#size').val();
        var total_sqft = $('table#myTable tbody tr:nth-child(' + (rowindex + 1) + ')').find('.old-qty').val();
        var per_box = $('table#myTable tbody tr:nth-child(' + (rowindex + 1) + ')').find('#per_box2').val();
        var qty = Math.round(total_sqft / product_size_sqft);
        // var price = total_sqft * sqft_price;
        //var box = Math.floor(qty / per_box);
        var box = qty / per_box;
        var pcs = qty % per_box;
        //console.log(box)
        console.log(box);
        //$("#product_qty").val(qty);
        //$("#price").val(price);
        $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find("#tiles_pcs").val(qty);
        $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find("#tiles_box").val(box);
    });
    
     $('.select2').select2();
</script>
@endsection
