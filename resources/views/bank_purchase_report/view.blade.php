@extends('layout.main') 
@section('content')
    @if(session()->has('not_permitted'))
        <div class="alert alert-danger alert-dismissible text-center">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            {{ session()->get('not_permitted') }}
        </div>
    @endif
    
    <style>
        .centered {
            text-align: center;
            align-content: center;
        }
    </style>

    <section class="panel panel-body">
        <h3 class="text-center mb-20">Month-wise Yearly Purchase Report</h3>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-3 mb-20">
                    <label for="year" class="control-label">Year : </label>
                    <input type="number" id="year" class="form-control" name="year" value="{{$lims_bank_purchase_data->year}}" readonly />
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <table id="" class="table">
                        <thead>
                        <tr>
                            <th>Serial</th>
                            <th>Month</th>
                            <th>Purchase Amount (BDT)</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>January</td>
                                <td><input type="number" id="jan" class="form-control" name="" value="{{$lims_bank_purchase_data->january}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>February</td>
                                <td><input type="number" id="feb" class="form-control" name="" value="{{$lims_bank_purchase_data->february}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>March</td>
                                <td><input type="number" id="mar" class="form-control" name="" value="{{$lims_bank_purchase_data->march}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>April</td>
                                <td><input type="number" id="apr" class="form-control" name="" value="{{$lims_bank_purchase_data->april}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>May</td>
                                <td><input type="number" id="may" class="form-control" name="" value="{{$lims_bank_purchase_data->may}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>June</td>
                                <td><input type="number" id="jun" class="form-control" name="" value="{{$lims_bank_purchase_data->june}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>July</td>
                                <td><input type="number" id="jul" class="form-control" name="" value="{{$lims_bank_purchase_data->july}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>August</td>
                                <td><input type="number" id="aug" class="form-control" name="" value="{{$lims_bank_purchase_data->august}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>September</td>
                                <td><input type="number" id="sep" class="form-control" name="" value="{{$lims_bank_purchase_data->september}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>October</td>
                                <td><input type="number" id="oct" class="form-control" name="" value="{{$lims_bank_purchase_data->october}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>November</td>
                                <td><input type="number" id="nov" class="form-control" name="" value="{{$lims_bank_purchase_data->november}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td>December</td>
                                <td><input type="number" id="dec" class="form-control" name="" value="{{$lims_bank_purchase_data->december}}" readonly /></td>
                            </tr>
                        </tbody>
                        <tfoot class="tfoot active">
                            <tr>
                                <th></th>
                                <th>Total Purchase</th>
                                <th><input type="number" id="total" class="form-control" name="" value="{{$lims_bank_purchase_data->total}}" readonly="readonly" /></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>  
        <div class="container-fluid">
            <button id="view-btn" type="button" class="btn btn-info">
                <i class="fa fa-eye"></i> 
                View
            </button>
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
                            
                            {{ Form::open(['route' => 'return-purchase.sendmail', 'method' => 'post', 'class' => 'sendmail-form'] ) }}
                            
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
                                Month-Wise Purchase Report
                            </h4>
                        </div>
                        <div class="col-md-12 text-center">
                            <i style="font-size: 15px;">Year-</i>
                            <i style="font-size: 15px;" id="year-mod">2021</i>
                        </div>
                    </div>

                    <div id="" class="modal-body"></div>
                    
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="text-align: left">SL.</th>
                                <th style="text-align: left">Month</th>
                                <th style="text-align: right">Purchase Amount in BDT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>January</td>
                                <td style="text-align: right" id="jan-mod"></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>February</td>
                                <td style="text-align: right" id="feb-mod"></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>March</td>
                                <td style="text-align: right" id="mar-mod"></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>April</td>
                                <td style="text-align: right" id="apr-mod"></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>May</td>
                                <td style="text-align: right" id="may-mod"></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>June</td>
                                <td style="text-align: right" id="jun-mod"></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>July</td>
                                <td style="text-align: right" id="jul-mod"></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>August</td>
                                <td style="text-align: right" id="aug-mod"></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>September</td>
                                <td style="text-align: right" id="sep-mod"></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>October</td>
                                <td style="text-align: right" id="oct-mod"></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>November</td>
                                <td style="text-align: right" id="nov-mod"></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td>December</td>
                                <td style="text-align: right" id="dec-mod"></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">Total Purchase</td>
                                <td style="text-align: right" id="total-mod"></td>
                            </tr>
                        </tfoot>
                    </table>
                    <div id="" class="modal-body"></div>
                </div>
            </div>
        </div>
    </section>
    <script type="text/javascript">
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
        
        $("#jan, #feb, #mar, #apr, #may, #jun, #jul, #aug, #sep, #oct, #nov, #dec").on("input", function () {
            var jan = $('#jan').val() == '' ? 0 : $('#jan').val();
            var feb = $('#feb').val() == '' ? 0 : $('#feb').val();
            var mar = $('#mar').val() == '' ? 0 : $('#mar').val();
            var apr = $('#apr').val() == '' ? 0 : $('#apr').val();
            var may = $('#may').val() == '' ? 0 : $('#may').val();
            var jun = $('#jun').val() == '' ? 0 : $('#jun').val();
            var jul = $('#jul').val() == '' ? 0 : $('#jul').val();
            var aug = $('#aug').val() == '' ? 0 : $('#aug').val();
            var sep = $('#sep').val() == '' ? 0 : $('#sep').val();
            var oct = $('#oct').val() == '' ? 0 : $('#oct').val();
            var nov = $('#nov').val() == '' ? 0 : $('#nov').val();
            var dec = $('#dec').val() == '' ? 0 : $('#dec').val();
            
            var total = parseFloat(jan) + 
                        parseFloat(feb) + 
                        parseFloat(mar) + 
                        parseFloat(apr) + 
                        parseFloat(may) + 
                        parseFloat(jun) + 
                        parseFloat(jul) + 
                        parseFloat(aug) + 
                        parseFloat(sep) + 
                        parseFloat(oct) + 
                        parseFloat(nov) + 
                        parseFloat(dec);
            
            $("#total").val(total);
        });
        $("#view-btn").on("click", function () {
            viewData();
        });
        
        function viewData() {
            var jan = $('#jan').val() == '' ? 0 : $('#jan').val();
            var feb = $('#feb').val() == '' ? 0 : $('#feb').val();
            var mar = $('#mar').val() == '' ? 0 : $('#mar').val();
            var apr = $('#apr').val() == '' ? 0 : $('#apr').val();
            var may = $('#may').val() == '' ? 0 : $('#may').val();
            var jun = $('#jun').val() == '' ? 0 : $('#jun').val();
            var jul = $('#jul').val() == '' ? 0 : $('#jul').val();
            var aug = $('#aug').val() == '' ? 0 : $('#aug').val();
            var sep = $('#sep').val() == '' ? 0 : $('#sep').val();
            var oct = $('#oct').val() == '' ? 0 : $('#oct').val();
            var nov = $('#nov').val() == '' ? 0 : $('#nov').val();
            var dec = $('#dec').val() == '' ? 0 : $('#dec').val();
            
            var defYear = new Date();
            var year = $('#year').val() == '' ? defYear.getFullYear() : $('#year').val();
            var total = $('#total').val() == '' ? 0 : $('#total').val();
            
            $('#jan-mod').text(jan);
            $('#feb-mod').text(feb);
            $('#mar-mod').text(mar);
            $('#apr-mod').text(apr);
            $('#may-mod').text(may);
            $('#jun-mod').text(jun);
            $('#jul-mod').text(jul);
            $('#aug-mod').text(aug);
            $('#sep-mod').text(sep);
            $('#oct-mod').text(oct);
            $('#nov-mod').text(nov);
            $('#dec-mod').text(dec);
            
            $('#year-mod').text(year);
            $('#total-mod').text(total);
            
            $('#report-details').modal('show');
        }
    </script>
@endsection('content')