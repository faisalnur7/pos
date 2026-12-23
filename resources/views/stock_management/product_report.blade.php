@extends('layout.main') @section('content')
    @if(session()->has('not_permitted'))
        <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
    @endif

    <section class="panel">
        <div class="row">
            <div class="col-md-12">
                <h3 class="text-center">Product Details</h3>
                <hr>
                <div class="row">
                    <div class="col-md-4">

                    </div>
                    <div class="col-md-4">
                        <p>Product Name: <strong> {{ $product->name }} </strong></p>
                        <p>Model: <strong> {{ $product->code }} </strong> </p>
                        <p>Category: <strong> {{ $product->category->name }} </strong></p>
                        <p>Brand: <strong> {{ $product->brand->title }} </strong></p>
                        <p>Size: <strong> {{ $product->size->size }} </strong></p>
                        <p>Grade: <strong> {{ $product->grade->name }} </strong></p>
                        <p>Qty: <strong> {{ $product->qty }} sqft </strong></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                <div class="panel panel-body">
                    <div class="colored-box">
                        <i class="fa fa-shopping-cart"></i>
                        <h3>Purchase</h3>
                        <table class="table purchase-report">
                            <tr>
                                <td>Total Purchased</td>
                                <td>{{ $total_purchase->count() }} times</td>
                            </tr>
                            <tr>
                                <td>Total Purchased Qty</td>
                                <td>{{ $total_purchase->sum('qty') }} sqft</td>
                            </tr>
                            <tr>
                                <td>Total Purchased Amount</td>
                                <td>{{ $total_purchase->sum('total') }} Taka</td>
                            </tr>
                        </table>
                    </div>

                    <table class="table table-striped table-sm table-bordered purchase-list">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Qty (sqft)</th>
                            <th>Net Unit Cost</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($total_purchase as $purchased)
                            <tr>
                                <td>{{ $purchased->created_at }}</td>
                                <td>{{ $purchased->reference_no }}</td>
                                <td>{{ $purchased->qty }}</td>
                                <td>{{ $purchased->net_unit_cost }}</td>
                                <td>{{ $purchased->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">
                                    No Data
                                </td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel">
                    <div class="colored-box">
                        <i class="fa fa-shopping-cart"></i>
                        <h3>Purchase Return</h3>
                        <table class="table purchase-return-report">
                            <tr>
                                <td>Total Purchased Return</td>
                                <td class="text-right" id="total_purchased_return">{{ $total_purchase_return->count() }}</td>
                            </tr>
                            <tr>
                                <td>Total Purchased Return Qty</td>
                                <td class="text-right" id="total_purchased_return_qty">{{ $total_purchase_return->sum('qty') }} sqft</td>
                            </tr>
                            <tr>
                                <td>Total Purchased Return Amount</td>
                                <td class="text-right" id="total_purchased_return_amount">{{ $total_purchase_return->sum('total') }} Taka</td>
                            </tr>
                        </table>
                    </div>

                </div>
                <table class="table table-striped table-sm table-bordered purchase-return-list">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ref</th>
                        <th>Qty</th>
                        <th>Cost</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
@forelse($total_purchase_return as $purchase_return)
    <tr>
        <td>{{ $purchase_return->created_at }}</td>
        <td>{{ $purchase_return->purchaseReturn->reference_no }}</td>
        <td>{{ $purchase_return->qty }}</td>
        <td>{{ $purchase_return->net_unit_cost }}</td>
        <td>{{ $purchase_return->total }}</td>
    </tr>
@empty
@endforelse
                    </tbody>
                </table>
            </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                <div class="panel panel-body">
                    <div class="colored-box">
                        <i class="fa fa-shopping-cart"></i>
                        <h3>Sale</h3>
                        <table class="table sold-report">
                            <tr>
                                <td>Total Sold</td>
                                <td>{{ $total_sold->count() }} times</td>
                            </tr>
                            <tr>
                                <td>Total Sold Qty</td>
                                <td>{{ $total_sold->sum('qty') }} sqft</td>
                            </tr>
                            <tr>
                                <td>Total Sold Amount</td>
                                <td>{{ $total_sold->sum('total') }} Taka</td>
                            </tr>
                        </table>
                    </div>
                    <table class="table table-striped table-sm table-bordered sold-list">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Qty (sqft)</th>
                            <th>Net Unit Price</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($total_sold as $sold)
                            <tr>
                                <td>{{ $sold->created_at }}</td>
                                <td>{{ $sold->reference_no }}</td>
                                <td>{{ $sold->qty }}</td>
                                <td>{{ $sold->net_unit_price }}</td>
                                <td>{{ $sold->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">
                                    No Data
                                </td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel">
                    <div class="colored-box">
                        <i class="fa fa-shopping-cart"></i>
                        <h3>Sale Return</h3>
                        <table class="table sold-return-report">
                            <tr>
                                <td>Total Sold Return</td>
                                <td class="text-right" id="total_sold_return">{{ $total_sale_return->count() }}</td>
                            </tr>
                            <tr>
                                <td>Total Sold Return Qty</td>
                                <td class="text-right" id="total_sold_return_qty">{{ $total_sale_return->sum('qty') }} sqft</td>
                            </tr>
                            <tr>
                                <td>Total Sold Return Amount</td>
                                <td class="text-right" id="total_sold_return_amount">{{ $total_sale_return->sum('total') }} Taka</td>
                            </tr>
                        </table>
                    </div>


                </div>
                <table class="table table-striped table-sm table-bordered sold-return-list">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ref</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($total_sale_return as $sale_return)
                        <tr>
                            <td>{{ $sale_return->created_at }}</td>
                            <td>{{ $sale_return->saleReturn->reference_no }}</td>
                            <td>{{ $sale_return->qty }}</td>
                            <td>{{ $sale_return->net_unit_price }}</td>
                            <td>{{ $sale_return->total }}</td>
                        </tr>
                    @empty
                    @endforelse
                    </tbody>
                </table>
            </div>
                </div>
            </div>
            
        </div>
        
    </section>

    <script>
        $('.purchase-list').DataTable( {
            "order": [],
            "searching": false,
            'language': {
                'lengthMenu': '_MENU_ {{trans("file.records per page")}}',
                "info":      '<small>{{trans("file.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
                'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
                }
            },
            'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
            dom: '<"row"lf>rtip'
        } );

        $('.sold-list').DataTable( {
            "order": [],
            "searching": false,
            'language': {
                'lengthMenu': '_MENU_ {{trans("file.records per page")}}',
                "info":      '<small>{{trans("file.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
                'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
                }
            },
            'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
            dom: '<"row"lf>rtip'
        } );
    </script>
@endsection

