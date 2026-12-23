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
        <h3 class="text-center mb-20">Month-wise Daily Sales in (SFT) Report</h3>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-3 mb-20">
                    <label for="year" class="control-label">Year : </label>
                    <input type="number" id="year" class="form-control" name="year" value="{{$lims_bank_daily_sales_data->year}}" readonly />
                </div>
            </div>
            
            @php
                $months = [
                        1 => "January",
                        2 => "February",
                        3 => "March",
                        4 => "April",
                        5 => "May",
                        6 => "June",
                        7 => "July",
                        8 => "August",
                        9 => "September",
                        10 => "October",
                        11 => "November",
                        12 => "December",
                    ];
            @endphp

            <div class="row">
                <div class="col-sm-3 mb-20">
                    <label for="month" class="control-label">Month : </label>
                    <input type="text" id="month" class="form-control" name="month" value="{{ $months[$lims_bank_daily_sales_data->month] }}" readonly />
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <table id="" class="table">
                        <thead>
                        <tr>
                            <th>Serial</th>
                            <th>Date</th>
                            <th>Sale Amount (SFT)</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>01</td>
                                <td><input type="number" id="d01" class="form-control" name="d01" value="{{$lims_bank_daily_sales_data->d01}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>02</td>
                                <td><input type="number" id="d02" class="form-control" name="d02" value="{{$lims_bank_daily_sales_data->d02}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>03</td>
                                <td><input type="number" id="d03" class="form-control" name="d03" value="{{$lims_bank_daily_sales_data->d03}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>04</td>
                                <td><input type="number" id="d04" class="form-control" name="d04" value="{{$lims_bank_daily_sales_data->d04}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>05</td>
                                <td><input type="number" id="d05" class="form-control" name="d05" value="{{$lims_bank_daily_sales_data->d05}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>06</td>
                                <td><input type="number" id="d06" class="form-control" name="d06" value="{{$lims_bank_daily_sales_data->d06}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>07</td>
                                <td><input type="number" id="d07" class="form-control" name="d07" value="{{$lims_bank_daily_sales_data->d07}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>08</td>
                                <td><input type="number" id="d08" class="form-control" name="d08" value="{{$lims_bank_daily_sales_data->d08}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>09</td>
                                <td><input type="number" id="d09" class="form-control" name="d09" value="{{$lims_bank_daily_sales_data->d09}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>10</td>
                                <td><input type="number" id="d10" class="form-control" name="d10" value="{{$lims_bank_daily_sales_data->d10}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>11</td>
                                <td><input type="number" id="d11" class="form-control" name="d11" value="{{$lims_bank_daily_sales_data->d11}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td>12</td>
                                <td><input type="number" id="d12" class="form-control" name="d12" value="{{$lims_bank_daily_sales_data->d12}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td>13</td>
                                <td><input type="number" id="d13" class="form-control" name="d13" value="{{$lims_bank_daily_sales_data->d13}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>14</td>
                                <td>14</td>
                                <td><input type="number" id="d14" class="form-control" name="d14" value="{{$lims_bank_daily_sales_data->d14}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>15</td>
                                <td>15</td>
                                <td><input type="number" id="d15" class="form-control" name="d15" value="{{$lims_bank_daily_sales_data->d15}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>16</td>
                                <td>16</td>
                                <td><input type="number" id="d16" class="form-control" name="d16" value="{{$lims_bank_daily_sales_data->d16}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>17</td>
                                <td>17</td>
                                <td><input type="number" id="d17" class="form-control" name="d17" value="{{$lims_bank_daily_sales_data->d17}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>18</td>
                                <td>18</td>
                                <td><input type="number" id="d18" class="form-control" name="d18" value="{{$lims_bank_daily_sales_data->d18}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>19</td>
                                <td>19</td>
                                <td><input type="number" id="d19" class="form-control" name="d19" value="{{$lims_bank_daily_sales_data->d19}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>20</td>
                                <td>20</td>
                                <td><input type="number" id="d20" class="form-control" name="d20" value="{{$lims_bank_daily_sales_data->d20}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>21</td>
                                <td>21</td>
                                <td><input type="number" id="d21" class="form-control" name="d21" value="{{$lims_bank_daily_sales_data->d21}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>22</td>
                                <td>22</td>
                                <td><input type="number" id="d22" class="form-control" name="d22" value="{{$lims_bank_daily_sales_data->d22}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>23</td>
                                <td>23</td>
                                <td><input type="number" id="d23" class="form-control" name="d23" value="{{$lims_bank_daily_sales_data->d23}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>24</td>
                                <td>24</td>
                                <td><input type="number" id="d24" class="form-control" name="d24" value="{{$lims_bank_daily_sales_data->d24}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>25</td>
                                <td>25</td>
                                <td><input type="number" id="d25" class="form-control" name="d25" value="{{$lims_bank_daily_sales_data->d25}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>26</td>
                                <td>26</td>
                                <td><input type="number" id="d26" class="form-control" name="d26" value="{{$lims_bank_daily_sales_data->d26}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>27</td>
                                <td>27</td>
                                <td><input type="number" id="d27" class="form-control" name="d27" value="{{$lims_bank_daily_sales_data->d27}}" readonly /></td>
                            </tr>
                            <tr>
                                <td>28</td>
                                <td>28</td>
                                <td><input type="number" id="d28" class="form-control" name="d28" value="{{$lims_bank_daily_sales_data->d28}}" readonly /></td>
                            </tr>
                            @if(!($lims_bank_daily_sales_data->d29 == "" || $lims_bank_daily_sales_data->d29 == null))
                            <tr>
                                <td>29</td>
                                <td>29</td>
                                <td><input type="number" id="d29" class="form-control" name="d29" value="{{$lims_bank_daily_sales_data->d29}}" readonly /></td>
                            </tr>
                            @endif
                            @if(!($lims_bank_daily_sales_data->d30 == "" || $lims_bank_daily_sales_data->d30 == null))
                            <tr>
                                <td>30</td>
                                <td>30</td>
                                <td><input type="number" id="d30" class="form-control" name="d30" value="{{$lims_bank_daily_sales_data->d30}}" readonly /></td>
                            </tr>
                            @endif
                            @if(!($lims_bank_daily_sales_data->d31 == "" || $lims_bank_daily_sales_data->d31 == null))
                            <tr>
                                <td>31</td>
                                <td>31</td>
                                <td><input type="number" id="d31" class="form-control" name="d31" value="{{$lims_bank_daily_sales_data->d31}}" readonly /></td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot class="tfoot active">
                            <tr>
                                <th></th>
                                <th>Total Sales</th>
                                <th><input type="number" id="total" class="form-control" name="" value="{{$lims_bank_daily_sales_data->total}}" readonly="readonly" /></th>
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
                                Daily Sales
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
                                <th style="text-align: left">Date</th>
                                <th style="text-align: right">Sales Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td id="d01-date"></td>
                                <td style="text-align: right" id="d01-mod"></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td id="d02-date"></td>
                                <td style="text-align: right" id="d02-mod"></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td id="d03-date"></td>
                                <td style="text-align: right" id="d03-mod"></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td id="d04-date"></td>
                                <td style="text-align: right" id="d04-mod"></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td id="d05-date"></td>
                                <td style="text-align: right" id="d05-mod"></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td id="d06-date"></td>
                                <td style="text-align: right" id="d06-mod"></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td id="d07-date"></td>
                                <td style="text-align: right" id="d07-mod"></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td id="d08-date"></td>
                                <td style="text-align: right" id="d08-mod"></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td id="d09-date"></td>
                                <td style="text-align: right" id="d09-mod"></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td id="d10-date"></td>
                                <td style="text-align: right" id="d10-mod"></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td id="d11-date"></td>
                                <td style="text-align: right" id="d11-mod"></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td id="d12-date"></td>
                                <td style="text-align: right" id="d12-mod"></td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td id="d13-date"></td>
                                <td style="text-align: right" id="d13-mod"></td>
                            </tr>
                            <tr>
                                <td>14</td>
                                <td id="d14-date"></td>
                                <td style="text-align: right" id="d14-mod"></td>
                            </tr>
                            <tr>
                                <td>15</td>
                                <td id="d15-date"></td>
                                <td style="text-align: right" id="d15-mod"></td>
                            </tr>
                            <tr>
                                <td>16</td>
                                <td id="d16-date"></td>
                                <td style="text-align: right" id="d16-mod"></td>
                            </tr>
                            <tr>
                                <td>17</td>
                                <td id="d17-date"></td>
                                <td style="text-align: right" id="d17-mod"></td>
                            </tr>
                            <tr>
                                <td>18</td>
                                <td id="d18-date"></td>
                                <td style="text-align: right" id="d18-mod"></td>
                            </tr>
                            <tr>
                                <td>19</td>
                                <td id="d19-date"></td>
                                <td style="text-align: right" id="d19-mod"></td>
                            </tr>
                            <tr>
                                <td>20</td>
                                <td id="d20-date"></td>
                                <td style="text-align: right" id="d20-mod"></td>
                            </tr>
                            <tr>
                                <td>21</td>
                                <td id="d21-date"></td>
                                <td style="text-align: right" id="d21-mod"></td>
                            </tr>
                            <tr>
                                <td>22</td>
                                <td id="d22-date"></td>
                                <td style="text-align: right" id="d22-mod"></td>
                            </tr>
                            <tr>
                                <td>23</td>
                                <td id="d23-date"></td>
                                <td style="text-align: right" id="d23-mod"></td>
                            </tr>
                            <tr>
                                <td>24</td>
                                <td id="d24-date"></td>
                                <td style="text-align: right" id="d24-mod"></td>
                            </tr>
                            <tr>
                                <td>25</td>
                                <td id="d25-date"></td>
                                <td style="text-align: right" id="d25-mod"></td>
                            </tr>
                            <tr>
                                <td>26</td>
                                <td id="d26-date"></td>
                                <td style="text-align: right" id="d26-mod"></td>
                            </tr>
                            <tr>
                                <td>27</td>
                                <td id="d27-date"></td>
                                <td style="text-align: right" id="d27-mod"></td>
                            </tr>
                            <tr>
                                <td>28</td>
                                <td id="d28-date"></td>
                                <td style="text-align: right" id="d28-mod"></td>
                            </tr>
                            <tr id="d29-view">
                                <td>29</td>
                                <td id="d29-date"></td>
                                <td style="text-align: right" id="d29-mod"></td>
                            </tr>
                            <tr id="d30-view">
                                <td>30</td>
                                <td id="d30-date"></td>
                                <td style="text-align: right" id="d30-mod"></td>
                            </tr>
                            <tr id="d31-view">
                                <td>31</td>
                                <td id="d31-date"></td>
                                <td style="text-align: right" id="d31-mod"></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">Total Sales</td>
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
        
        $("#d01, #d02, #d03, #d04, #d05, #d06, #d07, #d08, #d09, #d10, #d11, #d12, #d13, #d14, #d15, #d16, #d17, #d18, #d19, #d20, #d21, #d22, #d23, #d24, #d25, #d26, #d27, #d28, #d29, #d30, #d31").on("input", function () {
            var d01 = $('#d01').val() == '' ? 0 : $('#d01').val();
            var d02 = $('#d02').val() == '' ? 0 : $('#d02').val();
            var d03 = $('#d03').val() == '' ? 0 : $('#d03').val();
            var d04 = $('#d04').val() == '' ? 0 : $('#d04').val();
            var d05 = $('#d05').val() == '' ? 0 : $('#d05').val();
            var d06 = $('#d06').val() == '' ? 0 : $('#d06').val();
            var d07 = $('#d07').val() == '' ? 0 : $('#d07').val();
            var d08 = $('#d08').val() == '' ? 0 : $('#d08').val();
            var d09 = $('#d09').val() == '' ? 0 : $('#d09').val();
            var d10 = $('#d10').val() == '' ? 0 : $('#d10').val();
            var d11 = $('#d11').val() == '' ? 0 : $('#d11').val();
            var d12 = $('#d12').val() == '' ? 0 : $('#d12').val();
            var d13 = $('#d13').val() == '' ? 0 : $('#d13').val();
            var d14 = $('#d14').val() == '' ? 0 : $('#d14').val();
            var d15 = $('#d15').val() == '' ? 0 : $('#d15').val();
            var d16 = $('#d16').val() == '' ? 0 : $('#d16').val();
            var d17 = $('#d17').val() == '' ? 0 : $('#d17').val();
            var d18 = $('#d18').val() == '' ? 0 : $('#d18').val();
            var d19 = $('#d19').val() == '' ? 0 : $('#d19').val();
            var d20 = $('#d20').val() == '' ? 0 : $('#d20').val();
            var d21 = $('#d21').val() == '' ? 0 : $('#d21').val();
            var d22 = $('#d22').val() == '' ? 0 : $('#d22').val();
            var d23 = $('#d23').val() == '' ? 0 : $('#d23').val();
            var d24 = $('#d24').val() == '' ? 0 : $('#d24').val();
            var d25 = $('#d25').val() == '' ? 0 : $('#d25').val();
            var d26 = $('#d26').val() == '' ? 0 : $('#d26').val();
            var d27 = $('#d27').val() == '' ? 0 : $('#d27').val();
            var d28 = $('#d28').val() == '' ? 0 : $('#d28').val();
            var d29 = $('#d29').val() == '' ? 0 : $('#d29').val();
            var d30 = $('#d30').val() == '' ? 0 : $('#d30').val();
            var d31 = $('#d31').val() == '' ? 0 : $('#d31').val();
            
            var total = parseFloat(d01) + 
                        parseFloat(d02) + 
                        parseFloat(d03) + 
                        parseFloat(d04) + 
                        parseFloat(d05) + 
                        parseFloat(d06) + 
                        parseFloat(d07) + 
                        parseFloat(d08) + 
                        parseFloat(d09) + 
                        parseFloat(d10) + 
                        parseFloat(d11) + 
                        parseFloat(d12) + 
                        parseFloat(d13) + 
                        parseFloat(d14) + 
                        parseFloat(d15) + 
                        parseFloat(d16) + 
                        parseFloat(d17) + 
                        parseFloat(d18) + 
                        parseFloat(d19) + 
                        parseFloat(d20) + 
                        parseFloat(d21) + 
                        parseFloat(d22) + 
                        parseFloat(d23) + 
                        parseFloat(d24) + 
                        parseFloat(d25) + 
                        parseFloat(d26) + 
                        parseFloat(d27) + 
                        parseFloat(d28) + 
                        parseFloat(d29) + 
                        parseFloat(d30) + 
                        parseFloat(d31);
            
            $("#total").val(total);
        });
        $("#view-btn").on("click", function () {
            viewData();
        });
        
        function viewData() {
            var d01 = $('#d01').val() == '' ? 0 : $('#d01').val();
            var d02 = $('#d02').val() == '' ? 0 : $('#d02').val();
            var d03 = $('#d03').val() == '' ? 0 : $('#d03').val();
            var d04 = $('#d04').val() == '' ? 0 : $('#d04').val();
            var d05 = $('#d05').val() == '' ? 0 : $('#d05').val();
            var d06 = $('#d06').val() == '' ? 0 : $('#d06').val();
            var d07 = $('#d07').val() == '' ? 0 : $('#d07').val();
            var d08 = $('#d08').val() == '' ? 0 : $('#d08').val();
            var d09 = $('#d09').val() == '' ? 0 : $('#d09').val();
            var d10 = $('#d10').val() == '' ? 0 : $('#d10').val();
            var d11 = $('#d11').val() == '' ? 0 : $('#d11').val();
            var d12 = $('#d12').val() == '' ? 0 : $('#d12').val();
            var d13 = $('#d13').val() == '' ? 0 : $('#d13').val();
            var d14 = $('#d14').val() == '' ? 0 : $('#d14').val();
            var d15 = $('#d15').val() == '' ? 0 : $('#d15').val();
            var d16 = $('#d16').val() == '' ? 0 : $('#d16').val();
            var d17 = $('#d17').val() == '' ? 0 : $('#d17').val();
            var d18 = $('#d18').val() == '' ? 0 : $('#d18').val();
            var d19 = $('#d19').val() == '' ? 0 : $('#d19').val();
            var d20 = $('#d20').val() == '' ? 0 : $('#d20').val();
            var d21 = $('#d21').val() == '' ? 0 : $('#d21').val();
            var d22 = $('#d22').val() == '' ? 0 : $('#d22').val();
            var d23 = $('#d23').val() == '' ? 0 : $('#d23').val();
            var d24 = $('#d24').val() == '' ? 0 : $('#d24').val();
            var d25 = $('#d25').val() == '' ? 0 : $('#d25').val();
            var d26 = $('#d26').val() == '' ? 0 : $('#d26').val();
            var d27 = $('#d27').val() == '' ? 0 : $('#d27').val();
            var d28 = $('#d28').val() == '' ? 0 : $('#d28').val();

            if($('#d29').val())
                var d29 = $('#d29').val();
            else
                $('#d29-view').css('display', 'none');
            
            if($('#d30').val())
                var d30 = $('#d30').val();
            else
                $('#d30-view').css('display', 'none');
            
            if($('#d31').val())
                var d31 = $('#d31').val();
            else
                $('#d31-view').css('display', 'none');
            
            var defYear = new Date();
            var year = $('#year').val() == '' ? defYear.getFullYear() : $('#year').val();
            var month = $('#month').val();
            var total = $('#total').val() == '' ? 0 : $('#total').val();
            
            $('#d01-date').text("01-"+month+"-"+year);
            $('#d02-date').text("02-"+month+"-"+year);
            $('#d03-date').text("03-"+month+"-"+year);
            $('#d04-date').text("04-"+month+"-"+year);
            $('#d05-date').text("05-"+month+"-"+year);
            $('#d06-date').text("06-"+month+"-"+year);
            $('#d07-date').text("07-"+month+"-"+year);
            $('#d08-date').text("08-"+month+"-"+year);
            $('#d09-date').text("09-"+month+"-"+year);
            $('#d10-date').text("10-"+month+"-"+year);
            $('#d11-date').text("11-"+month+"-"+year);
            $('#d12-date').text("12-"+month+"-"+year);
            $('#d13-date').text("13-"+month+"-"+year);
            $('#d14-date').text("14-"+month+"-"+year);
            $('#d15-date').text("15-"+month+"-"+year);
            $('#d16-date').text("16-"+month+"-"+year);
            $('#d17-date').text("17-"+month+"-"+year);
            $('#d18-date').text("18-"+month+"-"+year);
            $('#d19-date').text("19-"+month+"-"+year);
            $('#d20-date').text("20-"+month+"-"+year);
            $('#d21-date').text("21-"+month+"-"+year);
            $('#d22-date').text("22-"+month+"-"+year);
            $('#d23-date').text("23-"+month+"-"+year);
            $('#d24-date').text("24-"+month+"-"+year);
            $('#d25-date').text("25-"+month+"-"+year);
            $('#d26-date').text("26-"+month+"-"+year);
            $('#d27-date').text("27-"+month+"-"+year);
            $('#d28-date').text("28-"+month+"-"+year);
            $('#d29-date').text("29-"+month+"-"+year);
            $('#d30-date').text("30-"+month+"-"+year);
            $('#d31-date').text("31-"+month+"-"+year);

            $('#d01-mod').text(d01);
            $('#d02-mod').text(d02);
            $('#d03-mod').text(d03);
            $('#d04-mod').text(d04);
            $('#d05-mod').text(d05);
            $('#d06-mod').text(d06);
            $('#d07-mod').text(d07);
            $('#d08-mod').text(d08);
            $('#d09-mod').text(d09);
            $('#d10-mod').text(d10);
            $('#d11-mod').text(d11);
            $('#d12-mod').text(d12);
            $('#d13-mod').text(d13);
            $('#d14-mod').text(d14);
            $('#d15-mod').text(d15);
            $('#d16-mod').text(d16);
            $('#d17-mod').text(d17);
            $('#d18-mod').text(d18);
            $('#d19-mod').text(d19);
            $('#d20-mod').text(d20);
            $('#d21-mod').text(d21);
            $('#d22-mod').text(d22);
            $('#d23-mod').text(d23);
            $('#d24-mod').text(d24);
            $('#d25-mod').text(d25);
            $('#d26-mod').text(d26);
            $('#d27-mod').text(d27);
            $('#d28-mod').text(d28);
            $('#d29-mod').text(d29);
            $('#d30-mod').text(d30);
            $('#d31-mod').text(d31);
            
            $('#year-mod').text(year);
            $('#total-mod').text(total);
            
            $('#report-details').modal('show');
        }
    </script>
@endsection('content')