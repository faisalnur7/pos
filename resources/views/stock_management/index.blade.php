@extends('layout.main')
@section('content')
    <div class="panel">
        {!! Form::open(['action' => 'StockManagementController@index', 'method' => 'GET']) !!}
            <div class="panel-body">
                <div class="col-lg-9 col-sm-6 col-md-6 col-xs-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="categories" class="control-label">Category : </label>
                            <select class="form-control" name="category_id" id="category_id">
                                <option value="">Select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"> {{ $category->name }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="brands" class="control-label">Brand : </label>
                            <select class="form-control" name="brand_id" id="brand_id">
                                <option value="">Select</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}"> {{ $brand->title }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="sizes" class="control-label">Size : </label>
                            <select class="form-control" name="size_id" id="size_id">
                                <option value="">Select</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}"> {{ $size->size }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="grade" class="control-label">Grade : </label>
                            <select class="form-control" name="grade_id" id="grade_id">
                                <option value="">Select</option>
                                @foreach($grades as $grade)
                                    <option value="{{ $grade->id }}"> {{ $grade->name }} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3" style="margin-top: 23px">
                    {{ Form::Submit('submit', ['class' => 'btn btn-primary']) }}
                </div>
            </div>
{{--        {{ Form::Submit('submit', ['class' => 'btn btn-primary']) }}--}}
    </div>
    <div class="panel">
        <div class="panel-body">
            <div class="table-responsive">
                <table id="product-data-table" class="table table-striped" style="width: 100%">
                    <thead>
                    <tr>
                        <th>{{trans('file.name')}}</th>
                        <th>Model No.</th>
                        <th>{{trans('file.category')}}</th>
                        <th>{{trans('file.Brand')}}</th>
                        <th>Grade</th>
                        <th>Size</th>
                        <th>Pcs/Box</th>
                        <th>Qty (sqft)</th>
                        <th>Price</th>
                        <th>{{trans('file.Cost')}}</th>
                        <th>{{trans('file.Stock Worth (Price/Cost)')}}</th>
                        <th>Action</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr  data-product="{{ $product->id }}" data-imagedata="{{ $product->image }}">
                            <td class="product-link">{{ $product->name }}</td>
                            <td class="product-link">{{ $product->code }}</td>
                            <td class="product-link">{{ $product->category->name }}</td>
                            <td class="product-link">{{ $product->brand->title ?? '' }}</td>
                            <td class="product-link">{{ $product->grade->name ?? '' }}</td>
                            <td class="product-link">{{ $product->size->size ?? ''}}</td>
                            <td class="product-link">{{ $product->per_box ?? '' }}</td>
                            <td class="product-link">{{ $product->qty ?? ''}}</td>
                            <td class="product-link">{{ $product->price ?? ''}}</td>
                            <td class="product-link">{{ $product->cost ??''}}</td>
                            <td class="product-link">{{ $product->qty * $product->price }} / {{ $product->qty * $product->cost }}</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="{{ route('product.content', $product->id) }}">Details</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="product-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content modal-dialog-centered">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title text-center text-uppercase">{{trans('Product Details')}}</h5>
                    <hr>
<!--                    <button id="print-btn" type="button" class="btn btn-default btn-sm ml-3"><i class="dripicons-print"></i> {{trans('file.Print')}}</button>-->
                    <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
<div id="product_image"></div>
                        </div>
                        <div class="col-md-6">
<div id="product_content"></div>
                        </div>
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <div class="panel">
                                <div class="colored-box">
                                    <i class="fa fa-shopping-cart"></i>
                                    <h3>Purchase</h3>
                                    <table class="table purchase-report">
                                        <tr>
                                            <td>Total Purchased</td>
                                            <td class="text-right" id="total_purchased"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Purchased Qty</td>
                                            <td class="text-right" id="total_purchased_qty"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Purchased Amount</td>
                                            <td class="text-right" id="total_purchased_amount"></td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                            <table class="table table-striped table-sm table-bordered purchase-list">
                                <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Qty</th>
                                    <th>Cost</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="panel">
                                <div class="colored-box">
                                    <i class="fa fa-shopping-cart"></i>
                                    <h3>Sale</h3>
                                    <table class="table sold-report">
                                        <tr>
                                            <td>Total Sold</td>
                                            <td class="text-right" id="total_sold"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Sold Qty</td>
                                            <td class="text-right" id="total_sold_qty"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Sold Amount</td>
                                            <td class="text-right" id="total_sold_amount"></td>
                                        </tr>
                                    </table>
                                </div>


                            </div>
                            <table class="table table-striped table-sm table-bordered sold-list">
                                <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <div class="panel">
                                <div class="colored-box">
                                    <i class="fa fa-shopping-cart"></i>
                                    <h3>Purchase Return</h3>
                                    <table class="table purchase-return-report">
                                        <tr>
                                            <td>Total Purchased Return</td>
                                            <td class="text-right" id="total_purchased_return"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Purchased Return Qty</td>
                                            <td class="text-right" id="total_purchased_return_qty"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Purchased Return Amount</td>
                                            <td class="text-right" id="total_purchased_return_amount"></td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                            <table class="table table-striped table-sm table-bordered purchase-return-list">
                                <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Qty</th>
                                    <th>Cost</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="panel">
                                <div class="colored-box">
                                    <i class="fa fa-shopping-cart"></i>
                                    <h3>Sale Return</h3>
                                    <table class="table sold-return-report">
                                        <tr>
                                            <td>Total Sold Return</td>
                                            <td class="text-right" id="total_sold_return"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Sold Return Qty</td>
                                            <td class="text-right" id="total_sold_return_qty"></td>
                                        </tr>
                                        <tr>
                                            <td>Total Sold Return Amount</td>
                                            <td class="text-right" id="total_sold_return_amount"></td>
                                        </tr>
                                    </table>
                                </div>


                            </div>
                            <table class="table table-striped table-sm table-bordered sold-return-list">
                                <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        $("#product-data-table").on("click", " td.product-link", function() {
            var rowindex = $(this).closest('tr').data('product');
            var imagedata = $(this).closest('tr').data('imagedata');
            //$('#product-details').modal('show');
            $.ajax({
                method: "get",
                url: "{{url('product-report')}}/"+rowindex,
                dataType: 'json',
                success: function (response) {
                    //console.log(response);
                    htmltext = '<p><strong>Name: </strong>'+response.product.name+'</p><p><strong>Model: </strong>'+response.product.code+ '</p><p><strong>Brand: </strong>'+response.product.brand.title+'</p><p><strong>Category: </strong>'+response.product.category.name+'</p><p><strong>Size: </strong>'+response.product.size.size+'</p><p><strong>Grade: </strong>'+response.product.grade.name+'</p><p><strong>Quantity: </strong>'+response.product.qty;
                    $("#total_purchased").text(response.total_purchased +" times");
                    $("#total_purchased_qty").text(response.total_purchased_qty +" SQ FT");
                    $("#total_purchased_amount").text(response.total_purchased_amount +" Taka");
                    $("#total_sold").text(response.total_sold +" times");
                    $("#total_sold_qty").text(response.total_sold_qty +" SQ FT");
                    $("#total_sold_amount").text(response.total_sold_amount +" Taka");

                    $("#total_purchased_return").text(response.total_purchased_return +" times");
                    $("#total_purchased_return_qty").text(response.total_purchased_return_qty +" SQ FT");
                    $("#total_purchased_return_amount").text(response.total_purchased_return_amount +" Taka");
                    $("#total_sold_return").text(response.total_sold_return +" times");
                    $("#total_sold_return_qty").text(response.total_sold_return_qty +" SQ FT");
                    $("#total_sold_return_amount").text(response.total_sold_return_amount +" Taka");

                    $("#product_content").html(htmltext);

                    //$("table.purchase-list thead").remove();
                    //$("table.purchase-list tbody").remove();

                   // $("table.sold-list thead").remove();
                   // $("table.sold-list tbody").remove();

                    $(".sold-list").empty();
                    $(".purchase-list").empty();

                    $(".sold-return-list").empty();
                    $(".purchase-return-list").empty();

                    var purchase_data = response.total_purchased_data;
                    var sold_data = response.total_sold_data;

                    var total_purchase_return = response.total_purchase_return;
                    var total_sale_return = response.total_sale_return;

                    //console.log(total_sale_return);

                    var newHead = $("<thead>");
                    var newBody = $("<tbody>");
                    var newRow = $("<tr>");
                    newRow.append('<th>Date</th><th>Reference</th><th>Qty</th><th>Cost</th><th>Total</th>');
                    newHead.append(newRow);

                    var newHead1 = $("<thead>");
                    var newBody1 = $("<tbody>");
                    var newRow1 = $("<tr>");
                    newRow1.append('<th>Date</th><th>Reference</th><th>Qty</th><th>Price</th><th>Total</th>');
                    newHead1.append(newRow1);

                    var newHead3 = $("<thead>");
                    var newBody3 = $("<tbody>");
                    var newRow3 = $("<tr>");
                    newRow3.append('<th>Date</th><th>Reference</th><th>Qty</th><th>Cost</th><th>Total</th>');
                    newHead3.append(newRow3);

                    var newHead4 = $("<thead>");
                    var newBody4 = $("<tbody>");
                    var newRow4 = $("<tr>");
                    newRow4.append('<th>Date</th><th>Reference</th><th>Qty</th><th>Price</th><th>Total</th>');
                    newHead4.append(newRow4);

                    $.each( purchase_data, function(index) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + purchase_data[index].created_at + '</td>';
                        cols += '<td>' + purchase_data[index].reference_no + '</td>';
                        cols += '<td>' + purchase_data[index].qty + '</td>';
                        cols += '<td>' + purchase_data[index].net_unit_cost + '</td>';
                        cols += '<td>' + purchase_data[index].total + '</td>';

                        newRow.append(cols);
                        newBody.append(newRow);
                        $("table.purchase-list").append(newHead);
                        $("table.purchase-list").append(newBody);
                    });
                    $.each( sold_data, function(index) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + sold_data[index].created_at + '</td>';
                        cols += '<td>' + sold_data[index].reference_no + '</td>';
                        cols += '<td>' + sold_data[index].qty + '</td>';
                        cols += '<td>' + sold_data[index].net_unit_price + '</td>';
                        cols += '<td>' + sold_data[index].total + '</td>';

                        newRow.append(cols);
                        newBody1.append(newRow);
                        $("table.sold-list").append(newHead1);
                        $("table.sold-list").append(newBody1);
                    });


                    $.each( total_purchase_return, function(index) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + total_purchase_return[index].created_at + '</td>';
                        cols += '<td>' + total_purchase_return[index].purchase_return.reference_no + '</td>';
                        cols += '<td>' + total_purchase_return[index].qty + '</td>';
                        cols += '<td>' + total_purchase_return[index].net_unit_cost + '</td>';
                        cols += '<td>' + total_purchase_return[index].total + '</td>';

                        newRow.append(cols);
                        newBody3.append(newRow);
                        $("table.purchase-return-list").append(newHead3);
                        $("table.purchase-return-list").append(newBody3);
                    });
                    $.each( total_sale_return, function(index) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + total_sale_return[index].created_at + '</td>';
                        cols += '<td>' + total_sale_return[index].sale_return.reference_no + '</td>';
                        cols += '<td>' + total_sale_return[index].qty + '</td>';
                        cols += '<td>' + total_sale_return[index].net_unit_price + '</td>';
                        cols += '<td>' + total_sale_return[index].total + '</td>';

                        newRow.append(cols);
                        newBody4.append(newRow);
                        $("table.sold-return-list").append(newHead4);
                        $("table.sold-return-list").append(newBody4);
                    });


                },
                error: function (err) {
                    console.log("Error List : " + err);
                }
            });

            $("#product-details").modal("show");
            if(imagedata) {
                var product_image = imagedata.split(",");
                if(product_image.length > 1) {
                    slidertext = '<div id="product-img-slider" class="carousel slide" data-ride="carousel"><div class="carousel-inner">';
                    for (var i = 0; i < product_image.length; i++) {
                        if(!i)
                            slidertext += '<div class="carousel-item active"><img src="public/images/product/'+product_image[i]+'" width="100%"></div>';
                        else
                            slidertext += '<div class="carousel-item"><img src="public/images/product/'+product_image[i]+'" width="100%"></div>';
                    }
                    slidertext += '</div><a class="carousel-control-prev" href="#product-img-slider" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Previous</span></a><a class="carousel-control-next" href="#product-img-slider" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Next</span></a></div>';
                }
                else {
                    slidertext = '<img src="public/images/product/'+imagedata+'" width="100%">';
                }

                $("#product_image").html(slidertext);
            }
        });






        $('#product-data-table').DataTable( {
            "order": [],
            'language': {
                'lengthMenu': '_MENU_ {{trans("file.records per page")}}',
                "info":      '<small>{{trans("file.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
                "search":  '{{trans("file.Search")}}',
                'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
                }
            },
            'columnDefs': [
                {
                    "orderable": false,
                    'targets': 0
                },
                {
                    'render': function(data, type, row, meta){
                        if(type === 'display'){
                            data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>';
                        }

                        return data;
                    }
                }
            ],
            'select': { style: 'multi',  selector: 'td:first-child'},
            'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
            dom: '<"row"lfB>rtip',
            buttons: [
                {
                    extend: 'pdf',
                    text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported-purchase)',
                        rows: ':visible'
                    },
                    action: function(e, dt, button, config) {
                        datatable_sum_purchase(dt, true);
                        $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                        datatable_sum_purchase(dt, false);
                    },
                    footer:true
                },
                {
                    extend: 'csv',
                    text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported-purchase)',
                        rows: ':visible'
                    },
                    action: function(e, dt, button, config) {
                        datatable_sum_purchase(dt, true);
                        $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                        datatable_sum_purchase(dt, false);
                    },
                    footer:true
                },
                {
                    extend: 'print',
                    text: '<i title="print" class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported-purchase)',
                        rows: ':visible'
                    },
                    action: function(e, dt, button, config) {
                        datatable_sum_purchase(dt, true);
                        $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                        datatable_sum_purchase(dt, false);
                    },
                    footer:true
                },
                {
                    extend: 'colvis',
                    text: '<i title="column visibility" class="fa fa-eye"></i>',
                    columns: ':gt(0)'
                }
            ],
            drawCallback: function () {
                var api = this.api();
                datatable_sum_purchase(api, false);
            }
        } );

        function datatable_sum_purchase(dt_selector, is_calling_first) {
            if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
                var rows = dt_selector.rows( '.selected' ).indexes();

                $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed(2));
            }
            else {
                $( dt_selector.column( 3 ).footer() ).html(dt_selector.column( 3, {page:'current'} ).data().sum().toFixed(2));
                $( dt_selector.column( 4 ).footer() ).html(dt_selector.column( 4, {page:'current'} ).data().sum().toFixed(2));
                $( dt_selector.column( 5 ).footer() ).html(dt_selector.column( 5, {page:'current'} ).data().sum().toFixed(2));
                $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed(2));
            }
        }

    </script>
@endsection
