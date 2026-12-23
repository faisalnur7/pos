@extends('layout.main') 
@section('content')
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible text-center">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            {!! session()->get('message') !!}
        </div>
    @endif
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
        <h3 class="text-center mb-20">Size-wise Stock Value Create</h3>
        <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
        {!! Form::open(['route' => 'bank_size_wise_stock_value.store', 'method' => 'post', 'files' => true]) !!}
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 mb-20">
                        <label for="size" class="control-label">Size : *</label>
                        <select id="size" name="size" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" >
                            <option value="">Select a Size</option>
                            @foreach($lims_sizes_list as $sizes)
                            <option 
                                @if(old('size') == $sizes->size) 
                                    selected="selected"
                                @endif 
                                value="{{$sizes->size}}">{{$sizes->size}}</option>
                            @endforeach
                        </select>
                        @if($errors->has('size'))
                        <span>
                            <strong>{{ $errors->first('size') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 mb-20">
                        <label for="qty" class="control-label">Stock in SFT : *</label>
                        <input type="number" id="qty" class="form-control" name="qty" required value="{{ old('qty') }}" placeholder="Stock in SFT" />
                        @if($errors->has('qty'))
                        <span>
                            <strong>{{ $errors->first('qty') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 mb-20">
                        <label for="stock_value" class="control-label">Stock Value in BDT : *</label>
                        <input type="number" id="stock_value" class="form-control" name="stock_value" required value="{{ old('stock_value') }}"placeholder="Stock Value in BDT" />
                        @if($errors->has('stock_value'))
                        <span>
                            <strong>{{ $errors->first('stock_value') }}</strong>
                        </span>
                        @endif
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
        
        $('.selectpicker').selectpicker('refresh');
        
    </script>
@endsection('content')