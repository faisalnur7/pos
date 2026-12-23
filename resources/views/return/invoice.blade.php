<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/png" href="{{url('public/logo', $general_setting->site_logo)}}" />
    <title>{{$general_setting->site_title}}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css'>
    <link href="{{asset('public/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/css/nifty.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/css/demo/nifty-demo-icons.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/plugins/pace/pace.min.css')}}" rel="stylesheet">
    <script src="{{asset('public/plugins/pace/pace.min.js')}}"></script>
    <link href="{{asset('public/css/demo/nifty-demo.min.css')}}" rel="stylesheet">
    <style type="text/css">
        * {
            font-size: 10px;
            text-transform: capitalize;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #fff;

        }
        .table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th {
            border: 1px solid #000;
        }
        .btn {
            padding: 7px 10px;
            text-decoration: none;
            border: none;
            display: block;
            text-align: center;
            margin: 7px;
            cursor:pointer;
        }

        .btn-info {
            background-color: #999;
            color: #FFF;
        }

        .btn-primary {
            background-color: #6449e7;
            color: #FFF;
            width: 100%;
        }
        td,
        th,
        tr,
        table {
            border-collapse: collapse;
        }
        tr {border-bottom: 1px dotted #ddd;}
        td,th {padding: 2px 0;
        }
        th{
            vertical-align: top !important;
        }
        table.table-data tr{
            text-align: center;
        }
        table.table-data th{
            vertical-align: middle;
        }

        table {width: 100%;}
        tfoot tr th:first-child {text-align: left;}

        .centered {
            text-align: center;
            align-content: center;
        }
        small{font-size:11px;}

        /*div#receipt-data {
            display: flex;
            justify-content: space-between;
            flex-direction: column;
        }*/


       /* .page {

            width: 21cm;
            min-height: 29.7cm;
            padding: 1cm .5cm;
            margin: 1cm auto;
            border: 1px #D3D3D3 solid;
            border-radius: 5px;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }*/
        /*@page {
            size: A4;
            margin: 0;
            padding: 0;
        }*/
        .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
            padding: 2px 8px;
            line-height: 1.42857143;
            vertical-align: middle;
            border-top: 1px solid #ddd;
        }
        @media print {
            * {
                font-size:12px;
                line-height: 20px;
            }

            /*.bottom-section{
                position: absolute;
                bottom: 0 !important;
                width: 95% !important;

            }
            .top-section{
                overflow: hidden !important;
            }*/
           /* .page {
                margin: 0;
                border: initial;
                border-radius: initial;
                width: initial;
                min-height: initial;
                box-shadow: initial;
                background: initial;
                page-break-after: always;

            }*/

            td,th {padding: 5px 0;}
            .hidden-print {
                display: none !important;
            }
            @page { margin: 0; } body { margin: 0.5cm; }
            /*tbody::after {
                content: '';
                display: block;
                page-break-after: always;
                page-break-before: avoid;
            }*/
            .table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th {
                border: 1px solid #000 !important;}
        }
    </style>
</head>
<body>

<div style="max-width:960px;margin:0 auto">
    @if(preg_match('~[0-9]~', url()->previous()))
        @php $url = '../../return'; @endphp
    @else
        @php $url = url()->previous(); @endphp
    @endif
    <div class="hidden-print">
        <table>
            <tr>
                <td><a href="{{$url}}" class="btn btn-info"><i class="fa fa-arrow-left"></i> {{trans('file.Back')}}</a> </td>
                <td><button onclick="window.print();" class="btn btn-primary"><i class="dripicons-print"></i> {{trans('file.Print')}}</button></td>
            </tr>
        </table>
        <br>
    </div>

    <div id="receipt-data" class="page">
        <div class="top-section">
            <div class="centered">
                @if($lims_warehouse_data->logo)
                    <img src="{{url('public/logo', $lims_warehouse_data->logo)}}" width="50" style="margin:10px 0;">
                @endif

                <h2>{{$lims_warehouse_data->name}}</h2>

                <p>{{trans('file.Address')}}: {{$lims_warehouse_data->address}}
                    <br>{{trans('file.Phone Number')}}: {{$lims_warehouse_data->phone}}
                </p>
                <h4 class="text-center" style="border: 3px solid #ccc;display: inline-block;padding: 5px 10px">Return Invoice</h4>
            </div>
            <div style="float: right;padding: 20px 0px">{{trans('file.Date')}}: {{$lims_return_data->created_at}}<br>
                {{trans('file.reference')}}: {{$lims_return_data->reference_no}}<br>
                @if($lims_biller_data)
                    Biller Name: {{$lims_biller_data->name}}<br>
                @endif
            </div>
            <div style="float: left;padding: 20px 0px">
                {{trans('file.customer')}}: {{$lims_customer_data->name}} <br>
                Mobile: {{$lims_customer_data->phone_number}} <br>
                Address: {{$lims_customer_data->address}}
            </div>

            <div style="clear: both"></div>

            <table class="table table-sm table-bordered table-data">
                <thead>
                <tr style="border-top:1px solid #000">
                    <th></th>
                    <th style="text-align: center">Product</th>
                    <!--  <th style="text-align: center">Model</th> -->
                    <th style="text-align: center">Brand</th>
                    <th style="text-align: center">Category</th>
                    <th style="text-align: center">Grade</th>
                    <th style="text-align: center">Size</th>
                
                    <th style="text-align: center">PCS <br>(per box)</th>
                    <th style="text-align: center">Box</th>
                    <th style="text-align: center">PCS</th>
                    <th style="text-align: center">Sqft</th>
                    <th style="text-align: center">Price <br>(per sqft)</th>
                    <th style="text-align: right">SubTotal</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                ?>
                @foreach($lims_product_return_data as $key => $product_return_data)
                    <?php
                    $lims_product_data = \App\Product::with('size','grade','brand','category')->find($product_return_data->product_id);
                    $product_name = $lims_product_data->name;
                    $size = $lims_product_data->size->size;
                    $box = $product_return_data->box;
                    $pcs = $product_return_data->pcs;
                    $per_box = $lims_product_data->per_box;
                    $price = $product_return_data->net_unit_price;
                    $total_price = $product_return_data->total;
                    ?>
                    <tr>
                        <td style="text-align: left">
                            {{$i++}}.
                        </td>
                        <td style="text-align: left">
                            {{$product_name}}
                        </td>
                       {{-- <td>{{$lims_product_data->code}}</td> --}}
                        <td>{{ $lims_product_data->brand->title }}</td>
                        <td>{{ $lims_product_data->category->name }}</td>
                        <td>{{  $lims_product_data->grade->name }}</td>
                        <td>{{  $size }}</td>
                        
                        <td>{{ $per_box }}</td>
                        <td>
                            {{number_format($box, 3)}}
                        </td>
                        <td>{{ $pcs }}</td>
                        <td>
                            {{$product_return_data->qty}}
                        </td>
                        <td> {{ $price }}</td>
                        <td style="text-align: right">{{ $total_price }}</td>

                    </tr>
                @endforeach
                <tr>
                    <th colspan="11" style="text-align:right">{{trans('file.Total')}}</th>
                    <th style="text-align:right">{{number_format((float)$lims_return_data->total_price, 2, '.', '')}}</th>
                </tr>

                @if($lims_return_data->carrying_charge)
                    <tr>
                        <th colspan="11" style="text-align:right">Carrying & Loading Charge</th>
                        <th style="text-align:right">{{number_format((float)$lims_return_data->carrying_charge, 2, '.', '')}}</th>
                    </tr>
                @endif
                @if($lims_return_data->vat_charge)
                    <tr>
                        <th colspan="11" style="text-align:right">Vat Charge</th>
                        <th style="text-align:right">{{number_format((float)$lims_return_data->vat_charge, 2, '.', '')}}</th>
                    </tr>
                @endif
                @if($lims_return_data->order_discount)
                    <tr>
                        <th colspan="11" style="text-align:right">{{trans('file.Order Discount')}}</th>
                        <th style="text-align:right">{{number_format((float)$lims_return_data->order_discount, 2, '.', '')}}</th>
                    </tr>
                @endif

                @if($lims_return_data->others)
                    <tr>
                        <th colspan="11" style="text-align:right">Others</th>
                        <th style="text-align:right">{{number_format((float)$lims_return_data->others, 2, '.', '')}}</th>
                    </tr>
                @endif

                @if($lims_return_data->return_penalty_percentage > 0)
                    <tr>
                        <th colspan="11" style="text-align:right">Return Charge ({{ number_format((float)$lims_return_data->return_penalty_percentage, 2, '.', '') }})%</th>
                        <th style="text-align:right">{{number_format((float)$lims_return_data->return_penalty_charge, 2, '.', '')}}</th>
                    </tr>
                @endif
                <tr>
                    <th colspan="11" style="text-align:right">{{trans('file.grand total')}}</th>
                    <th style="text-align:right">{{number_format((float)$lims_return_data->grand_total, 2, '.', '')}}</th>
                </tr>

                </tbody>
            </table>
            
            <table>
                <!-- <tfoot> -->
    
                <tr>
                    @if($general_setting->currency_position == 'prefix')
                        <th class="centered" colspan="3">{{trans('file.In Words')}}: <span>{{$currency->code}}</span> <span>{{str_replace("-"," ",$numberInWords)}}</span></th>
                    @else
                        <th class="centered" colspan="3">{{trans('file.In Words')}}: <span>{{str_replace("-"," ",$numberInWords)}}</span> <span>{{$currency->code}}</span></th>
                    @endif
                </tr>
                <!-- </tfoot> -->
            </table>
            @isset($lims_payment_data)
            <table>
                <tbody>
                @foreach($lims_payment_data as $payment_data)
                    <tr style="background-color:#ddd;">
                        <td style="padding: 5px;width:30%">{{trans('file.Paid By')}}: {{$payment_data->paying_method}}</td>
                        <td style="padding: 5px;width:40%">{{trans('file.Amount')}}: {{number_format((float)$payment_data->amount, 2, '.', '')}}</td>
                        <td style="padding: 5px;width:30%">Due: {{number_format((float)$payment_data->change, 2, '.', '')}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @endisset
    
            @if($lims_return_data->return_note !="")
            
               <p>Payment Note: {{$lims_return_data->return_note}}</p>
            
            @endif
            @if($lims_return_data->sale_note !="")
            
               <p>Sale Note: {{$lims_return_data->sale_note}}</p>
            
            @endif
            @if($lims_return_data->staff_note !="")
            
               <p>Staff Note: {{$lims_return_data->staff_note}}</p>
            @endif
            <br><br>
            <p style="float: left;border-top: 1px dashed;padding: 0 30px">Customer signature</p>
            <p style="float: right;border-top: 1px dashed;padding: 0 30px">Item received by</p>
            <div style="clear: both"></div>
            <p style="text-align: center">{{$lims_return_data->customer_note}}</p>
        </div>
        <div class="bottom-section">
            
        </div>
    {{--   {{trans('file.Thank you for shopping with us. Please come again')}}--}}
    <!-- <div class="centered" style="margin:30px 0 50px">
            <small>{{trans('file.Invoice Generated By')}} {{$general_setting->site_title}}.
            {{trans('file.Developed By')}} Themezone</strong></small>
        </div> -->
    </div>
</div>

<script type="text/javascript">
    localStorage.clear();
    function auto_print() {
        window.print()
    }
    setTimeout(auto_print, 1000);
</script>

</body>
</html>
