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

<section class="panel panel-body">
    @if(in_array("bank-purchase-report-add", $all_permission))
        <div class="container-fluid">
            <a href="{{route('bank_purchase_report.create')}}" class="btn btn-info">
                <i class="dripicons-plus"></i>
            </a>
        </div>
    @endif
    <div class="table-responsive">
        <table id="bank-purchase-table" class="table">
            <thead>
                <tr>
                    <th class="not-exported" style="z-index: 1; background: #fff;"></th>
                    <th style="z-index: 1; background: #fff;">Year</th>
                    <th style="z-index: 1; background: #fff;">Total</th>
                    <th>January</th>
                    <th>February</th>
                    <th>March</th>
                    <th>April</th>
                    <th>May</th>
                    <th>June</th>
                    <th>July</th>
                    <th>August</th>
                    <th>September</th>
                    <th>October</th>
                    <th>November</th>
                    <th>December</th>
                    @if(in_array("bank-purchase-report-edit", $all_permission))
                    <th class="not-exported" style="z-index: 1; background: #fff;">{{trans('file.edit')}}</th>
                    @endif
                    @if(in_array("bank-purchase-report-delete", $all_permission))
                    <th class="not-exported" style="z-index: 1; background: #fff;">{{trans('file.delete')}}</th>
                    @endif
                    @if(in_array("bank-purchase-report", $all_permission))
                    <th class="not-exported" style="z-index: 1; background: #fff;">View</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($lims_bank_purchase as $key=>$data)
                <tr data-id="{{$data->id}}">
                    <td style="z-index: 1; background: #fff;">{{$key}}</td>
                    <td style="z-index: 1; background: #fff;">{{ $data->year }}</td>
                    <td style="z-index: 1; background: #fff;">{{ $data->total }}</td>
                    <td>{{ $data->january }}</td>
                    <td>{{ $data->february }}</td>
                    <td>{{ $data->march }}</td>
                    <td>{{ $data->april }}</td>
                    <td>{{ $data->may }}</td>
                    <td>{{ $data->june }}</td>
                    <td>{{ $data->july }}</td>
                    <td>{{ $data->august }}</td>
                    <td>{{ $data->september }}</td>
                    <td>{{ $data->october }}</td>
                    <td>{{ $data->november }}</td>
                    <td>{{ $data->december }}</td>
                    @if(in_array("bank-purchase-report-edit", $all_permission))
                    <td style="z-index: 1; background: #fff;">
                        <a href="{{ route('bank_purchase_report.edit', $data->id) }}" title="Edit" class="btn btn-link">
                            <i class="dripicons-document-edit"></i>
                        </a>
                    </td>
                    @endif
                    @if(in_array("bank-purchase-report-delete", $all_permission))
                    <td style="z-index: 1; background: #fff;">
                        {{ Form::open(['route' => ['bank_purchase_report.destroy', $data->id], 'method' => 'DELETE'] ) }}
                            <button type="submit" class="btn btn-link" onclick="return confirmDelete()" title="Delete">
                                <i class="dripicons-trash"></i>
                            </button>
                        {{ Form::close() }}
                    </td>
                    @endif
                    @if(in_array("bank-purchase-report", $all_permission))
                    <td style="z-index: 1; background: #fff;">
                        <a href="{{ route('bank_purchase_report.view', $data->id) }}" title="View" class="btn btn-link">
                            <i class="dripicons-preview"></i>
                        </a>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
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

    $('#bank-purchase-table').DataTable( {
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
                'targets': [0, 7]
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
</script>
@endsection
