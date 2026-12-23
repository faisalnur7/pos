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
            font-size: 12px;
            line-height: 24px;
            text-transform: capitalize;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #FAFAFA;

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
        .tot-bottom {
            margin-bottom: 0;
            font-weight: bold;
        }
            
        @media print {
            * {
                font-size:12px;
                line-height: 20px;
            }

            .bottom-section{
                position: absolute;
                bottom: 20px !important;
                width: 95% !important;

            }


            td,th {padding: 5px 0;}
            .hidden-print {
                display: none !important;
            }
            @page { margin: 0; } body { margin: 0.5cm; margin-bottom:1cm; }
            /*tbody::after {
                content: '';
                display: block;
                page-break-after: always;
                page-break-before: avoid;
            }*/
            .table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th {
                border: 1px solid #000 !important;}
                
            .tot-bottom {
                margin-bottom: 0;
                font-weight: bold;
            }
        }
    </style>
</head>
<body class="bg-light border">

<div style="max-width:960px;margin:0 auto">
    @if(preg_match('~[0-9]~', url()->previous()))
        @php $url = '../../pos'; @endphp
    @else
        @php $url = url()->previous(); @endphp
    @endif


    <div id="receipt-data">
        <div class="centered">
 @if($lims_warehouse_data->logo)
                    <img src="{{url('public/logo', $lims_warehouse_data->logo)}}" width="50" style="margin:10px 0;">
                @endif

            <h2>{{$lims_warehouse_data->name}}</h2>

            <p>{{trans('file.Address')}}: {{$lims_warehouse_data->address}}
                <br>{{trans('file.Phone Number')}}: {{$lims_warehouse_data->phone}}
            </p>
            <h4 class="text-center" style="border: 3px solid #ccc;display: inline-block;padding: 5px 10px">Sale Challan</h4>
        </div>
<!--        <p>{{trans('file.Date')}}: {{$lims_sale_data->created_at}}<br>
            {{trans('file.reference')}}: {{$lims_sale_data->reference_no}}<br>
            {{trans('file.customer')}}: {{$lims_customer_data->name}}
        </p>-->

        <div style="float: right;padding: 20px 0px">{{trans('file.Date')}}: {{$lims_sale_data->created_at}}<br>
            {{trans('file.reference')}}: {{$lims_sale_data->reference_no}}<br>
            Biller Name: {{$lims_biller_data->name}}<br>
        </div>
        <div style="float: left;padding: 20px 0px">
            {{trans('file.customer')}}: {{$lims_customer_data->name}} <br>
            Mobile: {{$lims_customer_data->phone_number}} <br>
            Address: {{$lims_customer_data->address}}
        </div>

        <div style="clear: both"></div>


        <table class="table table-sm table-bordered table-data">
            <thead>
            <tr>
                <th style="text-align: left"></th>
                <th style="text-align: left">Product</th>
                <th style="text-align: center">Brand</th>
                <th style="text-align: center">Category</th>
                <th style="text-align: center">Grade</th>
                <th style="text-align: center">Size</th>
                <th style="text-align: center">Qty (sqft)</th>
                <th>PCS (per box)</th>
                <th style="text-align: center">Box</th>
                <th style="text-align: center">Pc</th>
                <th style="text-align: center">Pcs</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            ?>
            @foreach($challan_data as $key => $product_sale_data)
                <?php
                $lims_product_data = \App\Product::with('size','brand','grade','category')->find($product_sale_data->product_id);
                $product_name = $lims_product_data->name;
                $size = $lims_product_data->size->size;
                $box = $product_sale_data->box;
                $pcs = $product_sale_data->pcs;
                $per_box = $lims_product_data->per_box;
                ?>
                <tr>
                    <td style="text-align: left">
                        {{$i++}}.
                    </td>
                    <td style="text-align: left">
                        {{$product_name}}
                    </td>
                    <td>{{  $lims_product_data->brand->title }}</td>
                    <td>{{  $lims_product_data->category->name }}</td>
                    <td>{{  $lims_product_data->grade->name }}</td>
                    <td>{{  $size }}</td>
                    <td>
                        {{$product_sale_data->qty}}
                    </td>
                    <td>{{ $per_box }}</td>
                    <td>{{ $box}}</td>
                    <td>{{ $product_sale_data->pc??'' }}</td>
                    <td>{{ $pcs }}</td>

                </tr>
            @endforeach

            </tbody>
        </table>
        <p class="tot-bottom">
            <span>Total Box: {{ $challan_data->sum('box') }}, </span>
            <span>Total Extra Pcs: {{ $challan_data->sum('pc') }}, </span>
            <span>Total Pcs: {{ $challan_data->sum('pcs') }}, </span>
            <span>Total SFT: {{ $challan_data->sum('qty') }}</span>
        </p>
        <!-- <h3 style="text-align: center;font-weight: 600">Total: {{ $challan_data->sum('qty') }} Sqft</h3> -->
        <br>
        <br>
        <!--<table>
            <tr>
                <td>Customer's Signature</td>
                <td>For Bismillah</td>
                <td>Trading Cash Received By</td>
            </tr>
        </table>
        <br>
        <br>
        <table>
            <tr>
                <td>
                    N.B: all ceramic products are subject to size and shade variation. Goods once sold will not be taken back or exchange.<br>
                    Head Office: 110, Noor ahmed Roead, Kazir Dewri, CTG Phone: 031-2853360, 01770568683
                </td>
            </tr>
        </table>-->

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
