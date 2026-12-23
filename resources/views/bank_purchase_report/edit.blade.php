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
        <h3 class="text-center mb-20">Edit Month-wise Yearly Purchase Report</h3>
        <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
        {!! Form::open(['route' => ['bank_purchase_report.update', $lims_bank_purchase_data->id], 'method' => 'put', 'files' => true]) !!}
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 mb-20">
                        <label for="year" class="control-label">Year : </label>
                        <input type="number" id="year" class="form-control" name="year" required value="{{$lims_bank_purchase_data->year}}" />
                        @if($errors->has('year'))
                        <span>
                            <strong>{{ $errors->first('year') }}</strong>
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
                                <th>Month</th>
                                <th>Purchase Amount (BDT)</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>January</td>
                                    <td><input type="number" id="jan" class="form-control" name="january" value="{{$lims_bank_purchase_data->january}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>February</td>
                                    <td><input type="number" id="feb" class="form-control" name="february" value="{{$lims_bank_purchase_data->february}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>March</td>
                                    <td><input type="number" id="mar" class="form-control" name="march" value="{{$lims_bank_purchase_data->march}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>April</td>
                                    <td><input type="number" id="apr" class="form-control" name="april" value="{{$lims_bank_purchase_data->april}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>May</td>
                                    <td><input type="number" id="may" class="form-control" name="may" value="{{$lims_bank_purchase_data->may}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>June</td>
                                    <td><input type="number" id="jun" class="form-control" name="june" value="{{$lims_bank_purchase_data->june}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>July</td>
                                    <td><input type="number" id="jul" class="form-control" name="july" value="{{$lims_bank_purchase_data->july}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>August</td>
                                    <td><input type="number" id="aug" class="form-control" name="august" value="{{$lims_bank_purchase_data->august}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>September</td>
                                    <td><input type="number" id="sep" class="form-control" name="september" value="{{$lims_bank_purchase_data->september}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>October</td>
                                    <td><input type="number" id="oct" class="form-control" name="october" value="{{$lims_bank_purchase_data->october}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>November</td>
                                    <td><input type="number" id="nov" class="form-control" name="november" value="{{$lims_bank_purchase_data->november}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td>December</td>
                                    <td><input type="number" id="dec" class="form-control" name="december" value="{{$lims_bank_purchase_data->december}}" placeholder="Purchase Amount in BDT" /></td>
                                </tr>
                            </tbody>
                            <tfoot class="tfoot active">
                                <tr>
                                    <th></th>
                                    <th>Total Purchase</th>
                                    <th>
                                        <input type="number" id="total" class="form-control" name="total" required value="{{$lims_bank_purchase_data->total}}" readonly="readonly" />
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
        
    </script>
@endsection('content')