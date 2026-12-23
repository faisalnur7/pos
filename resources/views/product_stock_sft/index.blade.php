@extends('layout.main')
@section('content')
    <div class="panel">
        {!! Form::open(['action' => 'ProductStockSftController@index', 'method' => 'GET']) !!}
            <div class="panel-body">
                <div class="col-lg-9 col-sm-6 col-md-6 col-xs-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="categories" class="control-label">Category : </label>
                            <select class="form-control" name="category_id" id="category_id">
                                <option value="">Select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @if($selected_category == $category->id) selected="selected" @endif> {{ $category->name }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="brands" class="control-label">Brand : </label>
                            <select class="form-control" name="brand_id" id="brand_id">
                                <option value="">Select</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" @if($selected_brand == $brand->id) selected="selected" @endif> {{ $brand->title }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="sizes" class="control-label">Size : </label>
                            <select class="form-control" name="size_id" id="size_id">
                                <option value="">Select</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}" @if($selected_size == $size->id) selected="selected" @endif> {{ $size->size }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                            <label for="grade" class="control-label">Grade : </label>
                            <select class="form-control" name="grade_id" id="grade_id">
                                <option value="">Select</option>
                                @foreach($grades as $grade)
                                    <option value="{{ $grade->id }}" @if($selected_grade == $grade->id) selected="selected" @endif> {{ $grade->name }} </option>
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
                        <th>Size</th>
                        <th style="text-align: right;">Types of Tiles</th>
                        <th style="text-align: right;">Qty (sqft)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr  data-product="{{ $product->id }}" data-imagedata="{{ $product->image }}">
                            <td class="product-link">{{ $product->size->size }}</td>
                            <td class="product-link" style="text-align: right;">{{ $product->total_tile_types }}</td>
                            <td class="product-link" style="text-align: right;">{{ number_format(round($product->total_size_sft, 2), 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Total</th>
                        <th style="text-align: right;">{{ number_format(round($total_tiles, 2), 2) }}</th>
                        <th style="text-align: right;">{{ number_format(round($total_sft, 2), 2) }}</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <script>
    
        $('#product-data-table').DataTable( {
            "order": [],
            'language': {
                'lengthMenu': '_MENU_ {{trans("file.records per page")}}',
                "info":      '<small>{{trans("file.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
                "search":  '{{trans("file.Search")}}'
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
            'bPaginate': false,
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

    </script>
@endsection
