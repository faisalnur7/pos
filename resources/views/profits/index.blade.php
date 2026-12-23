@extends('layout.main')
@section('content')

<section class="panel panel-body">
    <div class="container-fluid">
        <div class="panel">
            <div class="panel-heading panel-title mt-2">
                <h3 class="text-center">All Profits</h3>
            </div>
            {!! Form::open(['route' => 'profits.index', 'method' => 'get']) !!}
            <div class="row mb-3">
                <div class="col-md-4 offset-md-1 mt-4">
                    <div class="form-group row">
                        <label class="d-tc mt-2"><strong>{{trans('file.Choose Your Date')}}</strong> &nbsp;</label>
                        <div class="d-tc">
                            <div class="input-group">
                                <input type="text" class="daterangepicker-field form-control" value="{{$start_date}} To {{$end_date}}" required />
                                <input type="hidden" name="start_date" value="{{$start_date}}" />
                                <input type="hidden" name="end_date" value="{{$end_date}}" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-4">
                    <div class="form-group row">
                        <label class="d-tc mt-2"><strong>{{trans('file.Choose Warehouse')}}</strong> &nbsp;</label>
                        <div class="d-tc">
                            <input type="hidden" name="warehouse_id_hidden" value="{{$warehouse_id}}" />
                            <select id="warehouse_id" name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" >
                                <option value="0">{{trans('file.All Warehouse')}}</option>
                                @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-4">
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">{{trans('file.submit')}}</button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
    <div class="table-responsive mb-4">
        <table id="profit_table" class="table table-hover">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Warehouse</th>
                    <th>Sale Ref</th>
                    <th>Paid Amount</th>
                    <th>Profit</th>
                    <th>Profit (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($profits as $profit)
                <tr>
                    <td>{{$profit->created_at}}</td>
                    <td>{{$profit->name}}</td>
                    <td>{{$profit->reference_no}}</td>
                    <td>{{$profit->paid_amount}}</td>
                    <td>{{$profit->profit}}</td>
                    <td>
                        @if($profit->profit != 0 && $profit->paid_amount != 0)
                            {{round((($profit->profit * 100) / $profit->paid_amount), 2)}}
                        @else
                            0
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="tfoot active">
                <th>{{trans('file.Total')}}:</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tfoot>
        </table>
    </div>
</section>


<script type="text/javascript">

    // $.ajaxSetup({
    //     headers: {
    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //     }
    // });
    
    var all_permission = <?php echo json_encode($all_permission) ?>;

    $(".daterangepicker-field").daterangepicker({
        callback: function(startDate, endDate, period){
            var start_date = startDate.format('YYYY-MM-DD');
            var end_date = endDate.format('YYYY-MM-DD');
            var title = start_date + ' To ' + end_date;
            $(this).val(title);
            $('input[name="start_date"]').val(start_date);
            $('input[name="end_date"]').val(end_date);
        }
    });

    $('#warehouse_id').val($('input[name="warehouse_id_hidden"]').val());
    $('.selectpicker').selectpicker('refresh');

    var start_date = $("input[name=start_date]").val();
    var end_date = $("input[name=end_date]").val();
    var warehouse_id = $("#warehouse_id").val();
    
    $('#profit_table').DataTable( {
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
                'targets': []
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
                    columns: ':visible:not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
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
            datatable_sum(api, false);
        }
    } );

    // $('#profit_table').DataTable( {
    //     "processing": true,
    //     "serverSide": true,
    //     "ordering": true,
    //     // "searching":true,
    //     // "select": true,
    //     "ajax":{
    //         url:"{{ url('profitData') }}",
    //         data:{
    //             all_permission: all_permission,
    //             start_date: start_date,
    //             end_date: end_date,
    //             warehouse_id: warehouse_id
    //         },
    //         dataType: "json",
    //         type:"post"
    //     },
    //     "columns": [
    //         {"data": "date"},
    //         {"data": "warehouse"},
    //         {"data": "sale_ref"},
    //         {"data": "paid_amount"},
    //         {"data": "profit"},
    //         {"data": "profit_percentage"}
    //     ],
    //     'language': {

    //         'lengthMenu': '_MENU_ {{trans("file.records per page")}}',
    //         "info":      '<small>{{trans("file.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
    //         "search":  '{{trans("file.Search")}}',
    //         'paginate': {
    //             'previous': '<i class="dripicons-chevron-left"></i>',
    //             'next': '<i class="dripicons-chevron-right"></i>'
    //         }
    //     },
    //     order: [],
    //     'columnDefs': [
    //         {
    //             "orderable": false,
    //             'targets': 5
    //         }
    //     ],
    //     'select': { style: 'multi',  selector: 'td:first-child'},
    //     'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
    //     dom: '<"row"lfB>rtip',
    //     buttons: [
    //         {
    //             extend: 'pdf',
    //             text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
    //             exportOptions: {
    //                 columns: ':visible:Not(.not-exported)',
    //                 rows: ':visible'
    //             },
    //             action: function(e, dt, button, config) {
    //                 datatable_sum(dt, true);
    //                 $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
    //                 datatable_sum(dt, false);
    //             },
    //             footer:true
    //         },
    //         {
    //             extend: 'csv',
    //             text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
    //             exportOptions: {
    //                 columns: ':visible:Not(.not-exported)',
    //                 rows: ':visible'
    //             },
    //             action: function(e, dt, button, config) {
    //                 datatable_sum(dt, true);
    //                 $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
    //                 datatable_sum(dt, false);
    //             },
    //             footer:true
    //         },
    //         {
    //             extend: 'print',
    //             text: '<i title="print" class="fa fa-print"></i>',
    //             exportOptions: {
    //                 columns: ':visible:Not(.not-exported)',
    //                 rows: ':visible'
    //             },
    //             action: function(e, dt, button, config) {
    //                 datatable_sum(dt, true);
    //                 $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
    //                 datatable_sum(dt, false);
    //             },
    //             footer:true
    //         },
    //         {
    //             extend: 'colvis',
    //             text: '<i title="column visibility" class="fa fa-eye"></i>',
    //             columns: ':gt(0)'
    //         },
    //     ],
    //     drawCallback: function () {
    //         var api = this.api();
    //         datatable_sum(api, false);
    //     }
    // } );

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();

            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed(2));
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed(2));

        }
        else {
            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed(2));
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed(2));

        }
    }


</script>
@endsection
