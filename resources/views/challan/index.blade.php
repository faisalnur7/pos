@extends('layout.main')
@section('content')
    <div class="panel">
        <div class="panel-heading">
            <h2 class="panel-title text-center bg-info">Create Sale Challan</h2>
            <p class="text-center">Reference No: <strong>{{ $ref }}</strong> </p>
        </div>
        <div class="panel-body">
            <form action="{{ route('challan.store') }}" method="post">
                @csrf
                <input type="hidden" name="created_by" value="{{\Illuminate\Support\Facades\Auth::user()->id}}">
            <table class="table table-striped" id="challan-list">
                <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>Product</th>
                    <th>Model</th>
                    <th>Size</th>
                    <th>Grade</th>
                    <th>Box</th>
                    <th>Pc</th>
                    <th>Pc(s)</th>
                    <th>Qty</th>
                </tr>
                </thead>

                    @foreach($sale_products as $product)
                        <?php
                        $p = \App\Product::with('size','grade')->where('id',$product->product_id)->first();
                        $challan_product = \App\Challan::where([
                            'sale_id'=> $product->sale_id,
                            'product_id' => $product->product_id
                        ])->get();
                        $total_qty = $challan_product->count()>0? $challan_product->sum('qty'): '0';
                        $total_pcs = $challan_product->count()>0? $challan_product->sum('pcs'): $product->pcs;
                        $max_pcs =  $product->pcs>$total_pcs? $product->pcs - $total_pcs: '0';
                        $max_value = ($product->qty>$total_qty) ? ($product->qty-$total_qty):'0';
                        $pcs = $max_value/$p->size->sqft;

                        ?>
                        @if($max_value>0)
                                <tr>
                                    <input type="hidden" name="sale_id" id="sale_id" value="{{ $product->sale_id }}">
                                    <input type="hidden" name="product_id[]" id="product_id" value="{{$product->product_id}}">
                                    <td><input type="checkbox" name="checked_product_id[]"  id="product_id" value="{{$product->product_id}}"></td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->code }}</td>
                                    <td>
                                        <?php
                                        $size = \App\Size::where('id',$p->size_id)->first();
                                        ?>
                                        <input type="hidden" name="size" value="{{$size->sqft}}" class="size">
                                        <input type="hidden" name="per_box" value="{{$p->per_box}}"  class="per_box">
                                        {{ $p->size->size }}
                                    </td>
                                    <td>
                                        {{ $p->grade->name }}
                                    </td>
                                    <td>
                                        <input type="number" class="form-control tiles_box" name="tiles_box[]"  value="{{ (int)($total_pcs/$p->per_box) }}" readonly>
                                        <input type="hidden" name="checked_tiles_box[]"  value="{{ (int)($total_pcs/$p->per_box) }}">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control tiles_pc" name="tiles_pc[]"  value="{{ (int)($total_pcs%$p->per_box) }}" readonly>
                                        <input type="hidden" name="checked_tiles_pc[]"  value="{{ (int)($total_pcs%$p->per_box) }}">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control tiles_pcs" name="tiles_pcs[]"  value="{{ $total_pcs }}" readonly>
                                        <input type="hidden" name="checked_tiles_pcs[]"  value="{{ $total_pcs }}">
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]"  class="perProductSft form-control" value="{{$max_value}}"  step="any" min="0" max="{{$max_value}}">
                                        <input type="hidden" name="checked_qty[]" value="{{$max_value}}">
                                    </td>
                                </tr>
                            @endif
                    @endforeach


            </table>
            <button type="submit" class="btn btn-primary">Create Challan</button>
            </form>
        </div>
    </div>
    <script>
        $(document).on('input', 'table#challan-list tbody .perProductSft', function () {
            rowindex = $(this).closest('tr').index();
            console.log(rowindex+1);
            var product_size_sqft = $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find('.size').val();
            var total_sqft = $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find('.perProductSft').val();
            var per_box = $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find('.per_box').val();
            var qty = Math.round(total_sqft / product_size_sqft);
           // var price = total_sqft * sqft_price;
            var box = qty / per_box;
            var pcs = qty % per_box;
            console.log(parseInt(box)+"box"+pcs+"pcs");
            // console.log(box);
            //$("#product_qty").val(qty);
            //$("#price").val(price);
            $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find(".tiles_pcs").val(qty);
            $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find(".tiles_box").val(parseInt(box));
            $('table tbody tr:nth-child(' + (rowindex + 1) + ')').find(".tiles_pc").val(pcs);
        });
    </script>
@endsection
