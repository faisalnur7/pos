@extends('layout.main')
@section('styles')
    <style>
        table.challan_lists td{
            padding: 5px 15px;
        }
    </style>
@endsection
@section('content')
    <div class="panel">
        <div class="panel-body">
            <a class="btn btn-warning" href="{{url('saleChallan',$sale->id)}}">Create Challan</a>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>
                        Reference No.
                    </th>
                    <th>
                        Challans
                    </th>
                </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>{{ $sale->reference_no }}</td>
                        <td>
                            <table class="challan_lists">
                                @forelse($sale_challans as $key=>$challan)
                               <tr>
                                   <td>
                                       <a class="btn btn-sm btn-primary" href="{{url('gen_challan_invoice',$challan->id)}}">View Challan --- {{ $challan->created_at }}</a>
                                   </td>
                                   <td>
                                       <form action="{{ route('challan.destroy', $challan->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure') }}');" style="display: inline-block;">
                                           <input type="hidden" name="_method" value="DELETE">
                                           <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                               <button type="submit" class="btn btn-sm btn-danger"><span>{{__('Delete')}}</span></button>

                                       </form>
                                   </td>
                               </tr>
                                @empty
                                    <p>No challan has been created yet..</p>

                                @endforelse
                            </table>

                        </td>

                    </tr>

                </tbody>
            </table>
        </div>
    </div>
@endsection
