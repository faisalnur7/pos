@extends('layout.main') @section('content')
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible text-center">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>{!! session()->get('message') !!}</div>
    @endif
    @if(session()->has('not_permitted'))
        <div class="alert alert-danger alert-dismissible text-center">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
    @endif

    <style>
        .centered {
            text-align: center;
            align-content: center;
        }
    </style>

    <section class="panel panel-body">
        <div class="container-fluid">
            @if(in_array("returns-add", $all_permission))
                <a href="{{route('return-sale.create')}}" class="btn btn-info"><i
                        class="dripicons-plus"></i> {{trans('file.Add Return')}}</a>
            @endif
        </div>
        <div class="container-fluid">
            <div class="panel">
                <div class="panel-heading panel-title mt-2">
                    <h3 class="text-center" style="margin-top: 5px;">All Returns</h3>
                </div>
                {!! Form::open(['route' => 'return-sale.index', 'method' => 'get']) !!}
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
                        <div class="">&nbsp;</div>
                        <div class="form-group" style="margin-top: 5px;">
                            <button class="btn btn-primary" type="submit">{{trans('file.submit')}}</button>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
        <div class="">
            <table id="return-table" class="table return-list">
                <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{trans('file.Date')}}</th>
                    <th>{{trans('file.reference')}}</th>
                    <th>Created by</th>
                    <th>{{trans('file.customer')}}</th>
                    <th>{{trans('file.Warehouse')}}</th>
                    <th>{{trans('file.grand total')}}</th>
                    <th class="not-exported">{{trans('file.action')}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($lims_return_all as $key=>$return)
                    <tr class="return-link"
                        data-return='["{{date($general_setting->date_format, strtotime($return->created_at->toDateString()))}}", "{{$return->reference_no}}", "{{$return->warehouse->name}}", "{{$return->user->name}}", "{{$return->user->company_name}}","{{$return->user->email}}", "{{$return->user->phone_number}}", "{{$return->user->address}}", "{{$return->user->city}}", "{{$return->customer->name}}", "{{$return->customer->phone_number}}", "{{$return->customer->address}}", "{{$return->customer->city}}", "{{$return->id}}", "{{$return->total_discount}}", "{{$return->total_price}}", "{{$return->grand_total}}", "{{$return->return_note}}", "{{$return->staff_note}}", "{{$return->user->name}}", "{{$return->user->email}}", "{{$return->return_penalty_percentage}}", "{{$return->return_penalty_charge}}", "{{$return->warehouse->logo}}", "{{$return->warehouse->address}}", "{{$return->warehouse->phone}}", "{{$return->warehouse->name}}"]'>
                        <td>{{$key}}</td>
                        <td>{{ date($general_setting->date_format, strtotime($return->created_at->toDateString())) . ' '. $return->created_at->toTimeString() }}</td>
                        <td>{{ $return->reference_no }}</td>
                        <td>{{ $return->user->name }}</td>
                        <td>{{ $return->customer->name }}<span style="display:none;">{{ $return->customer->phone_number }}</span></td>
                        <td>{{$return->warehouse->name}}</td>
                        <td class="grand-total">{{ $return->grand_total }}</td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">{{trans('file.action')}}
                                    <span class="caret"></span>
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">
                                    <li><a href="{{ route('return-sale.invoice', $return->id) }}" class="btn btn-link"><i class="fa fa-copy"></i> {{ trans('file.Generate Invoice') }}</a></li>
                                    <li>
                                        <button type="button" class="btn btn-link view"><i
                                                class="fa fa-eye"></i> {{trans('file.View')}}</button>
                                    </li>
                                   @if(in_array("returns-edit", $all_permission))
                                    <li>
                                        <a href="{{ route('return-sale.edit', $return->id) }}" class="btn btn-link"><i class="dripicons-document-edit"></i> {{trans('file.edit')}}</a>
                                    </li>
                                    @endif
                                    <li class="divider"></li>
                                    @if(in_array("returns-delete", $all_permission))
                                        {{ Form::open(['route' => ['return-sale.destroy', $return->id], 'method' => 'DELETE'] ) }}
                                        <li>
                                            <button type="submit" class="btn btn-link" onclick="return confirmDelete()">
                                                <i class="dripicons-trash"></i> {{trans('file.delete')}}</button>
                                        </li>
                                        {{ Form::close() }}
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot class="tfoot active">
                <th></th>
                <th>{{trans('file.Total')}}</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                </tfoot>
            </table>
        </div>
        <div id="return-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
             class="modal fade text-left">
            <div role="document" class="modal-dialog modal-lg" style="width: 90%">
                <div class="modal-content pad-all">

                        <div class="row">
                            <div class="col-md-3">
                                <a id="print-link" href="">
                                    <button id="print-tn" type="button" class="btn btn-default btn-sm d-print-none">
                                        <i class="dripicons-print"></i> {{trans('file.Print')}}
                                    </button>
                                </a>
                                {{ Form::open(['route' => 'return-sale.sendmail', 'method' => 'post', 'class' => 'sendmail-form'] ) }}
                                <input type="hidden" name="return_id">
                                <button class="btn btn-default btn-sm d-print-none"><i
                                        class="dripicons-mail"></i> {{trans('file.Email')}}</button>
                                {{ Form::close() }}
                            </div>
                            <div class="col-md-6 centered">
                                <img id="logo" src="" width="50" style="margin:10px 0;">
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close d-print-none">
                                    <span aria-hidden="true"><i class="dripicons-cross"></i></span>
                                </button>
                            </div>
                            <div class="col-md-12 centered">
                                <h3 class="modal-title text-center" id="warehouse-name" style="font-size:36px;"></h3>
                                <p>
                                    Address: <span id="address"></span>
                                    <br>Phone Number: <span id="phone_number"></span>
                                </p>
                            </div>
                            <div class="col-md-12 text-center">
                                <h4 class="text-center" style="border: 3px solid #ccc;display: inline-block;padding: 5px 10px">Return Invoice</h4>
                            </div>
                        </div>

                    <div id="return-content" class="modal-body">
                    </div>
                    <br>
                    <table class="table table-bordered product-return-list">
                        <thead>
                        <th style="text-align: left"></th>
                        <th style="text-align: left">Product</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Grade</th>
                        <th>Size</th>
                        <th>Pcs <br><span style="font-size: 10px">(per box)</span></th>
                        <th>Box</th>
                        <th>Pcs</th>
                        <th>Sqft</th>
                        <th>Price <br><span style="font-size: 10px">(per sqft)</span></th>
                        <th style="text-align: right">SubTotal</th>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                    <div id="return-footer" class="modal-body"></div>
                </div>
            </div>
        </div>
    </section>
    <script type="text/javascript">
        $("ul#return").siblings('a').attr('aria-expanded', 'true');
        $("ul#return").addClass("show");
        $("ul#return #sale-return-menu").addClass("active");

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

        var all_permission = <?php echo json_encode($all_permission) ?>;
        var return_id = [];
        var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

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

        $("tr.return-link td:not(:first-child, :last-child)").on("click", function () {
            var returns = $(this).parent().data('return');
            returnDetails(returns);
        });

        $(".view").on("click", function () {
            var returns = $(this).parent().parent().parent().parent().parent().data('return');
            returnDetails(returns);
        });

        $("#print-btn").on("click", function(){
            var divContents = document.getElementById("return-details").innerHTML;
            var a = window.open('');
            a.document.write('<html>');
            a.document.write('<head><style>body{font-family: sans-serif;line-height: 1.15;-webkit-text-size-adjust: 100%;}.d-print-none{display:none}.text-center{text-align:center}.row{width:100%;margin-right: -15px;margin-left: -15px;}.col-md-12{width:100%;display:block;padding: 5px 15px;}.col-md-6{width: 50%;float:left;padding: 5px 15px;}table{width:100%;margin-top:30px;}th{text-aligh:left}td{padding:10px}table,th,td{border: 1px solid black; border-collapse: collapse;}</style><style>@media  print {.modal-dialog { max-width: 1000px;} }</style></head>');
            a.document.write('<body >');
            a.document.write(divContents);
            a.document.write('</body></html>');
            a.document.close();
            setTimeout(function(){a.close();},10);
            a.print();
        });

        $('#return-table').DataTable({
            "order": [],
            'language': {
                'lengthMenu': '_MENU_ {{trans("file.records per page")}}',
                "info": '<small>{{trans("file.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
                "search": '{{trans("file.Search")}}',
                'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
                }
            },
            'columnDefs': [
                {
                    "orderable": false,
                    'targets': [0, 7]
                },
                {
                    'render': function (data, type, row, meta) {
                        if (type === 'display') {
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
            'select': {style: 'multi', selector: 'td:first-child'},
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
                    action: function (e, dt, button, config) {
                        datatable_sum(dt, true);
                        $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                        datatable_sum(dt, false);
                    },
                    footer: true
                },
                {
                    extend: 'csv',
                    text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible'
                    },
                    action: function (e, dt, button, config) {
                        datatable_sum(dt, true);
                        $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                        datatable_sum(dt, false);
                    },
                    footer: true
                },
                {
                    extend: 'print',
                    text: '<i title="print" class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible'
                    },
                    action: function (e, dt, button, config) {
                        datatable_sum(dt, true);
                        $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                        datatable_sum(dt, false);
                    },
                    footer: true
                },
                {
                    text: '<i title="delete" class="dripicons-cross"></i>',
                    className: 'buttons-delete',
                    action: function (e, dt, node, config) {
                        if (user_verified == '1') {
                            return_id.length = 0;
                            $(':checkbox:checked').each(function (i) {
                                if (i) {
                                    var returns = $(this).closest('tr').data('return');
                                    return_id[i - 1] = returns[13];
                                }
                            });
                            if (return_id.length && confirm("Are you sure want to delete?")) {
                                $.ajax({
                                    type: 'POST',
                                    url: 'return-sale/deletebyselection',
                                    data: {
                                        returnIdArray: return_id
                                    },
                                    success: function (data) {
                                        alert(data);
                                        dt.rows({page: 'current', selected: true}).remove().draw(false);
                                    }
                                });
                                //dt.rows({ page: 'current', selected: true }).remove().draw(false);
                            } else if (!return_id.length)
                                alert('Nothing is selected!');
                        } else
                            alert('This feature is disable for demo!');
                    }
                },
                {
                    extend: 'colvis',
                    text: '<i title="column visibility" class="fa fa-eye"></i>',
                    columns: ':gt(0)'
                },
            ],
            drawCallback: function () {
                var api = this.api();
                datatable_sum(api, false);
            }
        });

        function datatable_sum(dt_selector, is_calling_first) {
            if (dt_selector.rows('.selected').any() && is_calling_first) {
                var rows = dt_selector.rows('.selected').indexes();

                $(dt_selector.column(6).footer()).html(dt_selector.cells(rows, 6, {page: 'current'}).data().sum().toFixed(2));
            } else {
                $(dt_selector.column(6).footer()).html(dt_selector.cells(rows, 6, {page: 'current'}).data().sum().toFixed(2));
            }
        }

        function returnDetails(returns) {
            console.log(returns);
            $('#print-link').attr('href', 'return-sale/gen_invoice/'+returns[13]);
            $('input[name="return_id"]').val(returns[13]);
            $('#logo').attr('src','public/logo/' + returns[23]);
            $('#address').text(returns[24]);
            $('#phone_number').text(returns[25]);
            $('#warehouse-name').text(returns[26]);
            
            // var htmltext = '<strong>{{trans("file.Date")}}: </strong>' + returns[0] + '<br><strong>{{trans("file.reference")}}: </strong>' + returns[1] + '<br><strong>{{trans("file.Warehouse")}}: </strong>' + returns[2] + '<br><br><div class="row"><div class="col-md-6"><strong>{{trans("file.From")}}:</strong><br>' + returns[3] + '<br>' + returns[4] + '<br>' + returns[5] + '<br>' + returns[6] + '<br>' + returns[7] + '<br>' + returns[8] + '</div><div class="col-md-6"><div class="float-right"><strong>{{trans("file.To")}}:</strong><br>' + returns[9] + '<br>' + returns[10] + '<br>' + returns[11] + '<br>' + returns[12] + '</div></div></div>';
            var htmltext = '<div style="float: right;padding: 20px 0px">' 
                            + 'Customer:' + returns[9] + '<br>' 
                            + 'Mobile:' + returns[10] + '<br>' 
                            + 'Address:' + returns[11] + '<br>' 
                            + '</div><div style="float: left;padding: 20px 0px">' 
                            + 'Date:' + returns[0] + '<br>' 
                            + 'Reference:' + returns[1] + '<br>' + '</div>';
            $.get('return-sale/product_return/'+returns[13], function (data) {
                console.log(data);
                $(".product-return-list tbody").remove();
                var name_code = data[0];
                var qty = data[1];
                var unit_code = data[2];
                var tax = data[3];
                var tax_rate = data[4];
                var discount = data[5];
                var subtotal = data[6];
                var size = data[7];
                var grade = data[8];
                var brand = data[9];
                var category = data[14];
                var perBox = data[10];
                var box = data[11];
                var pcs = data[12];
                var unit_price = data[13];
                var newBody = $("<tbody>");
                $.each(name_code, function (index) {
                    var newRow = $("<tr>");
                    var cols = '';
                    cols += '<td><strong>' + (index + 1) + '</strong></td>';
                    cols += '<td>' + name_code[index] + '</td>';
                    cols += '<td>' + brand[index] + '</td>';
                    cols += '<td>' + category[index] + '</td>';
                    cols += '<td>' + grade[index] + '</td>';
                    cols += '<td>' + size[index] + '</td>';
                    cols += '<td>' + perBox[index] + '</td>';
                    cols += '<td>' + box[index] + '</td>';
                    cols += '<td>' + pcs[index] + '</td>';
                    cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                    cols += '<td>' + unit_price[index] + '</td>';
                    cols += '<td>' + subtotal[index] + '</td>';
                    newRow.append(cols);
                    newBody.append(newRow);
                });

                var newRow = $("<tr>");
                cols = '';
                cols += '<td style="text-align:right" colspan=11><strong>{{trans("file.Total")}}:</strong></td>';
                cols += '<td>' + returns[15] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);

                if(returns[21] > 0){
                    var newRow = $("<tr>");
                    cols = '';
                    cols += '<td style="text-align:right" colspan=11><strong>Return Charge (' + returns[21] + ')%</strong></td>';
                    cols += '<td>' + returns[22] + '</td>';
                    newRow.append(cols);
                    newBody.append(newRow);
                }

                var newRow = $("<tr>");
                cols = '';
                cols += '<td style="text-align:right" colspan=11><strong>{{trans("file.grand total")}}:</strong></td>';
                cols += '<td>' + returns[16] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);

                $("table.product-return-list").append(newBody);
            });
            
            var htmlfooter = '<div style="border-bottom: 1px solid rgba(0,0,0,0.07);"><p class="text-center"><b>In Words: ৳ ' + withDecimal(returns[16]) + '</b></p></div>';
                htmlfooter += '<p>';
                if(returns[17] != "")
                    htmlfooter += '{{trans("file.Return Note")}}: ' + returns[17] + '<br>';
                if(returns[18] != "")
                    htmlfooter += '{{trans("file.Staff Note")}}: ' + returns[18];
                htmlfooter += '</p>';
                htmlfooter += '<br><br>';
                htmlfooter += '<p style="float: left;border-top: 1px dashed;padding: 0 30px">Customer signature</p>';
                htmlfooter += '<p style="float: right;border-top: 1px dashed;padding: 0 30px">Item received by</p>';
                htmlfooter += '<div style="clear: both"></div>';

            $('#return-content').html(htmltext);
            $('#return-footer').html(htmlfooter);
            $('#return-details').modal('show');
        }

        function numberToWords(n) {
            if (n < 0)
                return false;

            single_digit = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
            double_digit = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
            below_hundred = ['Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
            
            if (n === 0) return 'Zero';
            function translate(n) {
                word = "";
                if (n < 10) {
                    word = single_digit[n] + ' ';
                }
                else if (n < 20) {
                    word = double_digit[n - 10] + ' ';
                }
                else if (n < 100) {
                    rem = translate(n % 10);
                    word = below_hundred[(n - n % 10) / 10 - 2] + ' ' + rem;
                }
                else if (n < 1000) {
                    word = single_digit[Math.trunc(n / 100)] + ' Hundred ' + translate(n % 100);
                }
                else if (n < 1000000) {
                    word = translate(parseInt(n / 1000)).trim() + ' Thousand ' + translate(n % 1000);
                }
                else if (n < 1000000000) {
                    word = translate(parseInt(n / 1000000)).trim() + ' Million ' + translate(n % 1000000);
                }
                else {
                    word = translate(parseInt(n / 1000000000)).trim() + ' Billion ' + translate(n % 1000000000);
                }
                return word;
            }
            result = translate(n); 
            return result.trim();
        }

        function withDecimal(n) {
            var nums = (Math.round(n * 100) / 100).toFixed(2);
                nums = nums.toString().split('.');
                console.log(nums);
            var taka = numberToWords(nums[0]);
            

            if (nums[1] != "00") {
                var fraction = nums[1];
                
                if(fraction[0] == "0") {
                    fraction = fraction[1];
                }

                var paisa = numberToWords(fraction);
                    
                return taka + ' Taka and ' + paisa + ' Paisa';
            } else {
                return taka + ' Taka';
            }
        }

        if (all_permission.indexOf("returns-delete") == -1)
            $('.buttons-delete').addClass('d-none');
    </script>
@endsection('content')
