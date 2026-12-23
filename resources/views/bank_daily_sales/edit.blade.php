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
        <h3 class="text-center mb-20">Month-wise Daily Sales in SFT</h3>
        <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
        {!! Form::open(['route' => ['bank_daily_sales.update', $lims_bank_daily_sales_data->id], 'method' => 'put', 'files' => true]) !!}
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 mb-20">
                        <label for="year" class="control-label">Year : </label>
                        <input type="number" id="year" class="form-control" name="year" required value="{{$lims_bank_daily_sales_data->year}}" />
                        @if($errors->has('year'))
                        <span>
                            <strong>{{ $errors->first('year') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 mb-20">
                        <label for="month" class="control-label">Year : </label>
                        <input type="number" id="month" class="form-control" name="month" required value="{{$lims_bank_daily_sales_data->month}}" />
                        @if($errors->has('month'))
                        <span>
                            <strong>{{ $errors->first('month') }}</strong>
                        </span>
                        @endif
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
                                    <td><input type="number" id="d01" class="form-control" name="d01" value="{{$lims_bank_daily_sales_data->d01}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>02</td>
                                    <td><input type="number" id="d02" class="form-control" name="d02" value="{{$lims_bank_daily_sales_data->d02}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>03</td>
                                    <td><input type="number" id="d03" class="form-control" name="d03" value="{{$lims_bank_daily_sales_data->d03}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>04</td>
                                    <td><input type="number" id="d04" class="form-control" name="d04" value="{{$lims_bank_daily_sales_data->d04}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>05</td>
                                    <td><input type="number" id="d05" class="form-control" name="d05" value="{{$lims_bank_daily_sales_data->d05}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>06</td>
                                    <td><input type="number" id="d06" class="form-control" name="d06" value="{{$lims_bank_daily_sales_data->d06}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>07</td>
                                    <td><input type="number" id="d07" class="form-control" name="d07" value="{{$lims_bank_daily_sales_data->d07}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>08</td>
                                    <td><input type="number" id="d08" class="form-control" name="d08" value="{{$lims_bank_daily_sales_data->d08}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>09</td>
                                    <td><input type="number" id="d09" class="form-control" name="d09" value="{{$lims_bank_daily_sales_data->d09}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>10</td>
                                    <td><input type="number" id="d10" class="form-control" name="d10" value="{{$lims_bank_daily_sales_data->d10}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>11</td>
                                    <td><input type="number" id="d11" class="form-control" name="d11" value="{{$lims_bank_daily_sales_data->d11}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td>12</td>
                                    <td><input type="number" id="d12" class="form-control" name="d12" value="{{$lims_bank_daily_sales_data->d12}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td>13</td>
                                    <td><input type="number" id="d13" class="form-control" name="d13" value="{{$lims_bank_daily_sales_data->d13}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td>14</td>
                                    <td><input type="number" id="d14" class="form-control" name="d14" value="{{$lims_bank_daily_sales_data->d14}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td>15</td>
                                    <td><input type="number" id="d15" class="form-control" name="d15" value="{{$lims_bank_daily_sales_data->d15}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>16</td>
                                    <td>16</td>
                                    <td><input type="number" id="d16" class="form-control" name="d16" value="{{$lims_bank_daily_sales_data->d16}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td>17</td>
                                    <td><input type="number" id="d17" class="form-control" name="d17" value="{{$lims_bank_daily_sales_data->d17}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>18</td>
                                    <td>18</td>
                                    <td><input type="number" id="d18" class="form-control" name="d18" value="{{$lims_bank_daily_sales_data->d18}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>19</td>
                                    <td>19</td>
                                    <td><input type="number" id="d19" class="form-control" name="d19" value="{{$lims_bank_daily_sales_data->d19}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td>20</td>
                                    <td><input type="number" id="d20" class="form-control" name="d20" value="{{$lims_bank_daily_sales_data->d20}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>21</td>
                                    <td>21</td>
                                    <td><input type="number" id="d21" class="form-control" name="d21" value="{{$lims_bank_daily_sales_data->d21}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>22</td>
                                    <td>22</td>
                                    <td><input type="number" id="d22" class="form-control" name="d22" value="{{$lims_bank_daily_sales_data->d22}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>23</td>
                                    <td>23</td>
                                    <td><input type="number" id="d23" class="form-control" name="d23" value="{{$lims_bank_daily_sales_data->d23}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>24</td>
                                    <td>24</td>
                                    <td><input type="number" id="d24" class="form-control" name="d24" value="{{$lims_bank_daily_sales_data->d24}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>25</td>
                                    <td>25</td>
                                    <td><input type="number" id="d25" class="form-control" name="d25" value="{{$lims_bank_daily_sales_data->d25}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>26</td>
                                    <td>26</td>
                                    <td><input type="number" id="d26" class="form-control" name="d26" value="{{$lims_bank_daily_sales_data->d26}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>27</td>
                                    <td>27</td>
                                    <td><input type="number" id="d27" class="form-control" name="d27" value="{{$lims_bank_daily_sales_data->d27}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>28</td>
                                    <td>28</td>
                                    <td><input type="number" id="d28" class="form-control" name="d28" value="{{$lims_bank_daily_sales_data->d28}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>29</td>
                                    <td>29</td>
                                    <td><input type="number" id="d29" class="form-control" name="d29" value="{{$lims_bank_daily_sales_data->d29}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>30</td>
                                    <td>30</td>
                                    <td><input type="number" id="d30" class="form-control" name="d30" value="{{$lims_bank_daily_sales_data->d30}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                                <tr>
                                    <td>31</td>
                                    <td>31</td>
                                    <td><input type="number" id="d31" class="form-control" name="d31" value="{{$lims_bank_daily_sales_data->d31}}" placeholder="Sale Amount in SFT" /></td>
                                </tr>
                            </tbody>
                            <tfoot class="tfoot active">
                                <tr>
                                    <th></th>
                                    <th>Total Sales</th>
                                    <th>
                                        <input type="number" id="total" class="form-control" name="total" required value="{{$lims_bank_daily_sales_data->total}}" readonly="readonly" />
                                        @if($errors->has('total'))
                                        <span>
                                            <strong>{{ $errors->first('total') }}</strong>
                                        </span>
                                        @endif
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>  
            <div class="container-fluid">
                <div class="form-group">
                    <input type="submit" value="{{trans('file.submit')}}" class="btn btn-primary">
                </div>
            </div>
        {!! Form::close() !!}
    </section>
    <script type="text/javascript">
        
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
        
    </script>
@endsection('content')