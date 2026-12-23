@extends('layout.main')
@section('content')
    <div class="panel">
        {!! Form::open(['action' => 'StockLedgerController@index', 'method' => 'GET']) !!}
            <div class="panel-body">
                <div class="col-lg-9 col-sm-6 col-md-6 col-xs-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="category_id" class="control-label">Category :* </label>
                            <select class="form-control select2" required="" id="category_id" name="category_id">
                                @php
                                    $categories = \App\Category::all();
                                @endphp
                                <option value="0">select category</option>
                                @foreach($categories as $category)
                                    <option {{ $category_id == $category->id ? 'selected="selected"' : '' }} value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="brand_id" class="control-label">Brand:* </label>
                            <select class="form-control select2" required="" id="brand_id" name="brand_id">
                                @php
                                    $brands = \App\Brand::all();
                                @endphp
                                <option value="0">select brand</option>
                                @foreach($brands as $brand)
                                    <option {{ $brand_id == $brand->id ? 'selected="selected"' : '' }} value="{{$brand->id}}">{{$brand->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="size_id" class="control-label">Size:</label>
                            <select class="form-control select2" required="" id="size_id" name="size_id">
                                @php
                                    $sizes = \App\Size::all();
                                @endphp
                                <option value="0">select size</option>
                                @foreach($sizes as $size)
                                    <option {{ $size_id == $size->id ? 'selected="selected"' : '' }} value="{{$size->id}}">{{$size->size}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="grade_id" class="control-label">Grade:</label>
                            <select class="form-control select2" required="" id="grade_id" name="grade_id">
                                @php
                                    $grades = \App\Grade::all();
                                @endphp
                                <option value="0">select grade</option>
                                @foreach($grades as $grade)
                                    <option {{ $grade_id == $grade->id ? 'selected="selected"' : '' }} value="{{$grade->id}}">{{$grade->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                            <label for="product_list" class="control-label">Tiles Name:* </label>
                            <select class="form-control select2" required="" id="product_list" name="product_id">
                                @if($product)
                                    <option selected="selected" value="{{$product_id}}">{{$product->name}}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <span style="display: block;height: 10px;width: 100%;background: #fff;"></span>
                            <label class="control-label">Select Date Range: </label>
                            <input type="text" class="daterangepicker-field form-control" value="{{$starting_date}} To {{$ending_date}}" required />
                                    <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                    <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                        </div>
                        <div class="col-lg-3" style="margin-top: 23px">
                            {{ Form::Submit('submit', ['class' => 'btn btn-primary']) }}
                        </div>
                    </div>
                </div>
            </div>
        {{--{{ Form::Submit('submit', ['class' => 'btn btn-primary']) }}--}}
    </div>
    <div class="panel">
        <div class="panel-body">
            <div class="table-responsive">
                <table id="product-data-table" class="table table-striped" style="width: 100%">
                    <thead>
                    <tr>
                        <th style="width: 250px;">Detail</th>
                        <th>Time</th>
                        <th>In (SFT)</th>
                        <th>Out (SFT)</th>
                        <!--<th>Closing Balance (SFT)</th>-->
                        <th>Balance (SFT)</th>
                    </tr>
                    </thead>
                    
                    <tfoot class="tfoot active">
                        <th>Total</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <!--<th></th>-->
                        <th></th>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $(".daterangepicker-field").daterangepicker({
            callback: function(startDate, endDate, period){
                var starting_date = startDate.format('YYYY-MM-DD');
                var ending_date = endDate.format('YYYY-MM-DD');
                var title = starting_date + ' To ' + ending_date;
                $(this).val(title);
                $('input[name="starting_date"]').val(starting_date);
                $('input[name="ending_date"]').val(ending_date);
            }
        });
        
        $('.select2').select2();
        var starting_date = $("input[name=starting_date]").val();
        var ending_date = $("input[name=ending_date]").val();
        var category_id = $('#category_id').val();
        var brand_id = $('#brand_id').val();
        var size_id = $('#size_id').val();
        var grade_id = $('#grade_id').val();
        var product_id = $('#product_list').val();
        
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
        
        var table = $('#product-data-table').DataTable( {
            "processing": true,
            "serverSide": true,
            "ajax":{
                url:"{{ url('stock_ledger_report/productData') }}",
                data:{
                    category_id: category_id,
                    brand_id: brand_id,
                    grade_id: grade_id,
                    size_id: size_id,
                    product_id: product_id,
                    starting_date: starting_date,
                    ending_date: ending_date
                },
                dataType: "json",
                type:"post"
            },
            "columns": [
                {"data": "ref_no"},
                {"data": "time"},
                {"data": "in_qty"},
                {"data": "out_qty"},
                //{"data": "closing_balance"},
                {"data": "balance"}
            ],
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
            'lengthMenu': [[50, 100, 200, -1], [50, 100, 200, "All"]],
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

                //$( dt_selector.column( 1 ).footer() ).html(dt_selector.cells( rows, 1, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 2 ).footer() ).html(dt_selector.cells( rows, 2, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed(2));
                //$( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed(2));
            }
            else {
                //$( dt_selector.column( 1 ).footer() ).html(dt_selector.cells( rows, 1, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 2 ).footer() ).html(dt_selector.cells( rows, 2, { page: 'current' } ).data().sum().toFixed(2));
                $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed(2));
                //$( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed(2));
            }
        }
        
        table.on('draw', function () {
            var previousFieldSixValue = 0;
            table.rows().every( function (rowIdx, tableLoop, rowLoop) { 
                var data = this.data();
                data.balance = parseFloat(parseFloat(previousFieldSixValue) + parseFloat(data.balance) + parseFloat(data.in_qty) - parseFloat(data.out_qty)).toFixed(2);
                //alert(data.balance);
                //console.log(data);
                previousFieldSixValue = data.balance;
                this.invalidate();
            });
        })

    </script>
@endsection
