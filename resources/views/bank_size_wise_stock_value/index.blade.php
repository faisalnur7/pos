@extends('layout.main') 
@section('content')
@if(session()->has('message1'))
    <div class="alert alert-success alert-dismissible text-center">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>{!! session()->get('message1') !!}
    </div>
@endif
@if(session()->has('message2'))
    <div class="alert alert-success alert-dismissible text-center">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>{{ session()->get('message2') }}
    </div>
@endif
@if(session()->has('message3'))
    <div class="alert alert-danger alert-dismissible text-center">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>{{ session()->get('message3') }}
    </div>
@endif
@if(session()->has('not_permitted'))
    <div class="alert alert-danger alert-dismissible text-center">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>{{ session()->get('not_permitted') }}
    </div>
@endif
    
<style>
    .centered {
        text-align: center;
        align-content: center;
    }
</style>

<section class="panel panel-body">
    <div class="container-fluid">
        @if(in_array("bank-size-wise-stock-value-add", $all_permission))
            <a href="{{route('bank_size_wise_stock_value.create')}}" class="btn btn-info">
                <i class="dripicons-plus"></i>
            </a>
        @endif
        <button id="view-btn" type="button" class="btn btn-info">
            <i class="fa fa-eye"></i> 
        </button>
    </div>
    <div class="table-responsive">
        <table id="bank-size-wise-stock-value-table" class="table">
            <thead>
                <tr>
                    <th class="not-exported" style="z-index: 1; background: #fff;"></th>
                    <th style="z-index: 1; background: #fff;">Size</th>
                    <th style="z-index: 1; background: #fff;">Stock in SFT</th>
                    <th>Stock Value in BDT</th>
                    @if(in_array("bank-size-wise-stock-value-edit", $all_permission))
                    <th class="not-exported" style="z-index: 1; background: #fff;"><i class="dripicons-document-edit"></i></th>
                    @endif
                    @if(in_array("bank-size-wise-stock-value-delete", $all_permission))
                    <th class="not-exported" style="z-index: 1; background: #fff;"><i class="dripicons-trash"></i></th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($lims_bank_size_wise_stock_value as $key=>$data)
                <tr data-id="{{$data->id}}">
                    <td style="z-index: 1; background: #fff;">{{$key}}</td>
                    <td style="z-index: 1; background: #fff;">{{ $data->size }}</td>
                    <td style="z-index: 1; background: #fff;">{{ $data->qty }}</td>
                    <td>{{ $data->stock_value }}</td>
                    @if(in_array("bank-size-wise-stock-value-edit", $all_permission))
                    <td style="z-index: 1; background: #fff;">
                        <a href="{{ route('bank_size_wise_stock_value.edit', $data->id) }}" title="Edit" class="btn btn-link">
                            <i class="dripicons-document-edit"></i>
                        </a>
                    </td>
                    @endif
                    @if(in_array("bank-size-wise-stock-value-delete", $all_permission))
                    <td style="z-index: 1; background: #fff;">
                        {{ Form::open(['route' => ['bank_size_wise_stock_value.destroy', $data->id], 'method' => 'DELETE'] ) }}
                            <button type="submit" class="btn btn-link" onclick="return confirmDelete()" title="Delete">
                                <i class="dripicons-trash"></i>
                            </button>
                        {{ Form::close() }}
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div id="report-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content pad-all">
                <div class="row">
                    <div class="col-md-3">
                        <button id="print-btn" type="button" class="btn btn-default btn-sm d-print-none">
                            <i class="dripicons-print"></i> 
                            {{trans('file.Print')}}
                        </button>
                        
                        {{ Form::open(['route' => 'return-sale.sendmail', 'method' => 'post', 'class' => 'sendmail-form'] ) }}
                        
                        <button class="btn btn-default btn-sm d-print-none">
                            <i class="dripicons-mail"></i> 
                            {{trans('file.Email')}}
                        </button>
                        
                        {{ Form::close() }}
                    </div>
                    <div class="col-md-9">
                        <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close d-print-none">
                            <span aria-hidden="true">
                                <i class="dripicons-cross"></i>
                            </span>
                        </button>
                    </div>
                </div>
                <div>
                    <div class="" style="display: flex; justify-content: center;">
                        @if($lims_warehouse_data->logo)
                            <img src="{{url('public/logo', $lims_warehouse_data->logo)}}" width="50" style="margin:10px 0;">
                        @endif
                    </div>
                    <div class="centered">
                        <h2>
                            {{$lims_warehouse_data->name}}
                        </h2>
        
                        <p>
                            {{trans('file.Address')}}: {{$lims_warehouse_data->address}}
                            <br>
                            {{trans('file.Phone Number')}}: {{$lims_warehouse_data->phone}}
                        </p>
                        
                        <h4 class="text-center" style="border: 3px solid #ccc;display: inline-block;padding: 5px 10px">
                            Size-wise Stock Value Report
                        </h4>
                    </div>
                    <div class="col-md-12 text-center">
                        <i style="font-size: 15px;">Date:</i>
                        <i style="font-size: 15px;" id="date-mod"></i>
                    </div>
                </div>

                <div id="" class="modal-body"></div>
                
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="text-align: left">SL.</th>
                            <th style="text-align: left">Size</th>
                            <th style="text-align: right">Stock in SFT</th>
                            <th style="text-align: right">Stock Value in BDT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $serial = 1;
                        @endphp
                        @foreach($lims_bank_size_wise_stock_value as $key=>$data)
                        <tr>
                            <td>{{ $serial++ }}</td>
                            <td>{{ $data->size }}</td>
                            <td style="text-align: right">{{ $data->qty }}</td>
                            <td style="text-align: right">{{ $data->stock_value }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td style="text-align: left">Total</td>
                            <td style="text-align: left">{{ $lims_bank_size_wise_stock_value_total_size }}</td>
                            <td style="text-align: right">{{ $lims_bank_size_wise_stock_value_total_qty }}</td>
                            <td style="text-align: right">{{ $lims_bank_size_wise_stock_value_total_stock_value }}</td>
                        </tr>
                    </tfoot>
                </table>
                <div id="" class="modal-body"></div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">

    $("ul#people").siblings('a').attr('aria-expanded','true');
    $("ul#people").addClass("show");
    $("ul#people #user-list-menu").addClass("active");

    var user_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var all_permission = <?php echo json_encode($all_permission) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

	function confirmDelete() {
	    if (confirm("Are you sure want to delete?")) {
	        return true;
	    }
	    return false;
	}

    $('#bank-size-wise-stock-value-table').DataTable( {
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
        'scrollY': '500px',
        'scrollX': true,
        'scrollCollapse': true,
        'fixedColumns':   {
            'left': 3,
            'right': 1
        },
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 4, 5]
            },
            {
                'render': function(data, type, row, meta){
                    if(type === 'display'){
                        data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>';
                    }

                   return data;
                },
                'checkboxes': {
                   'selectRow': true,
                   'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'
                },
                'targets': [0]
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
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        user_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                user_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(user_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'user/deletebyselection',
                                data:{
                                    userIdArray: user_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!user_id.length)
                            alert('No user is selected!');
                    }
                    else
                        alert('This feature is disable for demo!');
                }
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ],
    } );

    if(all_permission.indexOf("users-delete") == -1)
        $('.buttons-delete').addClass('d-none');

    
    $("#view-btn").on("click", function () {
        viewData();
    });
    
    function viewData() {
        
        var dt = new Date();
        var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
        
        $('#date-mod').text(dt.getDate()+"-"+monthNames[dt.getMonth()]+"-"+dt.getFullYear());
        $('#report-details').modal('show');
    }

    $("#print-btn").on("click", function(){
        var divContents = document.getElementById("report-details").innerHTML;
        var a = window.open('');
        a.document.write('<html>');
        a.document.write('<head><style>body{font-family: sans-serif;line-height: 1.15;-webkit-text-size-adjust: 100%;}.d-print-none{display:none}.text-center{text-align:center}.row{width:100%;margin-right: -15px;margin-left: -15px;}.col-md-12{width:100%;display:block;padding: 5px 15px;}.col-md-6{width: 50%;float:left;padding: 5px 15px;}table{width:100%;margin-top:30px;}th{text-aligh:left}td{padding:10px}table,th,td{border: 1px solid black; border-collapse: collapse;}.centered{text-align: center;}</style><style>@media  print {.modal-dialog { max-width: 1000px;} }</style></head>');
        a.document.write('<body >');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        setTimeout(function(){a.close();},10);
        a.print();
    });
</script>
@endsection
