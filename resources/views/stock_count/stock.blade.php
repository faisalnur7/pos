@extends('layout.main')
@section('content')
    <div class="panel">
        <form method="get">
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
                <button class="btn btn-info btn-block" type="submit" id="add_bucket">
                    SUBMIT
                </button>
            </div>
        </div>
        </form>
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
                        <th>Qty (sqft)</th>
                        <th>Price</th>
                        <th>{{trans('file.Cost')}}</th>
                        <th>{{trans('file.Stock Worth (Price/Cost)')}}</th>
                        <th class="not-exported">{{trans('file.action')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->code }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->brand->title }}</td>
                            <td>{{ $product->grade->name }}</td>
                            <td>{{ $product->size->size }}</td>
                            <td>{{ $product->qty }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->cost }}</td>
                            <td>{{ $product->qty * $product->price }} / {{ $product->qty * $product->cost }}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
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
