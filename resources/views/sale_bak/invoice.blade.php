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

    <style type="text/css">
        * {
            font-size: 14px;
            line-height: 24px;
            font-family: 'Ubuntu', sans-serif;
            text-transform: capitalize;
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
        td,th {padding: 7px 10px;}
       table.table-data tr{
            text-align: center;
        }
        table.table-data th{
            vertical-align: top;
        }

        table {width: 100%;}
        tfoot tr th:first-child {text-align: left;}

        .centered {
            text-align: center;
            align-content: center;
        }
        small{font-size:11px;}

        @media print {
            * {
                font-size:12px;
                line-height: 20px;
            }
            td,th {padding: 5px 0;}
            .hidden-print {
                display: none !important;
            }
            @page { margin: 0; } body { margin: 0.5cm; margin-bottom:1.6cm; }
            tbody::after {
                content: '';
                display: block;
                page-break-after: always;
                page-break-inside: always;
                page-break-before: avoid;
            }
        }
    </style>
</head>
<body>

<div style="max-width:960px;margin:0 auto">
    @if(preg_match('~[0-9]~', url()->previous()))
        @php $url = '../../sales'; @endphp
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

    <div id="receipt-data">
        <div class="centered">


            <h2>{{$lims_warehouse_data->name}}</h2>

            <p>{{trans('file.Address')}}: {{$lims_warehouse_data->address}}
                <br>{{trans('file.Phone Number')}}: {{$lims_warehouse_data->phone}}
            </p>
        </div>
        <div style="float: left;padding: 20px 0px">{{trans('file.Date')}}: {{$lims_sale_data->created_at}}<br>
            {{trans('file.reference')}}: {{$lims_sale_data->reference_no}}<br>
            Biller Name: {{$lims_biller_data->name}}<br>
        </div>
        <div style="float: right;padding: 20px 0px">
            {{trans('file.customer')}}: {{$lims_customer_data->name}} <br>
            Mobile: {{$lims_customer_data->phone_number}} <br>
            Address: {{$lims_customer_data->address}}
        </div>

        <div style="clear: both"></div>

        <table class="table-data" style="border: 1px solid #ddd">
            <thead>
            <tr>
                <th style="text-align: left"></th>
                <th style="text-align: left">Product</th>
                <th>Size</th>
                <th>Grade</th>
                <th>Brand</th>
                <th>Sqft</th>
                <th>Pcs <br><span style="font-size: 10px">(per box)</span></th>
                <th>Box</th>
                <th>Pcs</th>
                <th>Price <br><span style="font-size: 10px">(per sqft)</span></th>
                <th style="text-align: right">SubTotal</th>
            </tr>
            </thead>
            <tbody>
            <?php
                $i = 1;
            ?>
            @foreach($lims_product_sale_data as $key => $product_sale_data)
                <?php
                $lims_product_data = \App\Product::with('size','grade','brand')->find($product_sale_data->product_id);
                $product_name = $lims_product_data->name;
                $size = $lims_product_data->size->size;
                $box = $product_sale_data->box;
                $pcs = $product_sale_data->pcs;
                $per_box = $lims_product_data->per_box;
                $price = $product_sale_data->net_unit_price;
                $total_price = $product_sale_data->total;
                ?>
                <tr>
                    <td style="text-align: left">
                       {{$i++}}.
                    </td>
                    <td style="text-align: left">
                        {{$product_name}}
                    </td>
                    <td>{{  $size }}</td>
                    <td>{{  $lims_product_data->grade->name }}</td>
                    <td>{{  $lims_product_data->brand->title }}</td>
                    <td>
                        {{$product_sale_data->qty}}
                    </td>
                    <td>{{ $per_box }}</td>
                    <td>{{ $box }}</td>
                    <td>{{ $pcs }}</td>
                    <td> {{ $price }}</td>
                    <td style="text-align: right">{{ $total_price }}</td>

                </tr>
            @endforeach
            <tr>
                <th colspan="10" style="text-align:right">{{trans('file.Total')}}</th>
                <th style="text-align:right">{{number_format((float)$lims_sale_data->total_price, 2, '.', '')}}</th>
            </tr>

            @if($lims_sale_data->carrying_charge)
            <tr>
                <th colspan="10" style="text-align:right">Carrying & Loading Charge</th>
                <th style="text-align:right">{{number_format((float)$lims_sale_data->carrying_charge, 2, '.', '')}}</th>
            </tr>
@endif
            @if($lims_sale_data->vat_charge)
            <tr>
                <th colspan="10" style="text-align:right">Vat Charge</th>
                <th style="text-align:right">{{number_format((float)$lims_sale_data->vat_charge, 2, '.', '')}}</th>
            </tr>
@endif
            @if($lims_sale_data->order_discount)
                <tr>
                    <th colspan="10" style="text-align:right">{{trans('file.Order Discount')}}</th>
                    <th style="text-align:right">{{number_format((float)$lims_sale_data->order_discount, 2, '.', '')}}</th>
                </tr>
            @endif


            <tr>
                <th colspan="10" style="text-align:right">{{trans('file.grand total')}}</th>
                <th style="text-align:right">{{number_format((float)$lims_sale_data->grand_total, 2, '.', '')}}</th>
            </tr>

            @if($due_amount>0)
                <tr>
                    <th colspan="10" style="text-align:right">Due</th>
                    <th style="text-align:right">{{number_format((float)$due_amount, 2, '.', '')}}</th>
                </tr>
            @endif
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
        <table>
            <tbody>
            @foreach($lims_payment_data as $payment_data)
                <tr style="background-color:#ddd;">
                    <td style="padding: 5px;width:30%">{{trans('file.Paid By')}}: {{$payment_data->paying_method}}</td>
                    <td style="padding: 5px;width:40%">{{trans('file.Amount')}}: {{number_format((float)$payment_data->amount, 2, '.', '')}}</td>
                    <td style="padding: 5px;width:30%">Due: {{number_format((float)$payment_data->change, 2, '.', '')}}</td>
                </tr>
            @endforeach

<!--            <tr>
                <td class="centered" colspan="3">
                    <?php echo '<img style="margin-top:10px;" src="data:image/png;base64,' . DNS1D::getBarcodePNG($lims_sale_data->reference_no, 'C128') . '" width="300" alt="barcode"   />';?>
                    <br>
                    <?php echo '<img style="margin-top:10px;" src="data:image/png;base64,' . DNS2D::getBarcodePNG($lims_sale_data->reference_no, 'QRCODE') . '" alt="barcode"   />';?>
                </td>
            </tr>-->
            </tbody>
        </table>
        @if($lims_sale_data->payment_note !="")

            <p>Payment Note: {{$lims_sale_data->payment_note}}</p>

        @endif
        @if($lims_sale_data->sale_note !="")

                <p>Sale Note: {{$lims_sale_data->sale_note}}</p>

        @endif
        @if($lims_sale_data->staff_note !="")

                <p>Staff Note: {{$lims_sale_data->staff_note}}</p>
    @endif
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
