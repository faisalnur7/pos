<?php

namespace App\Http\Controllers;

use App\Size;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lims_size_all = Size::all();
        return view('size.create',compact('lims_size_all'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Size::create($request->all());

        return redirect('size');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $lims_size_data = Size::findOrFail($id);
        return $lims_size_data;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $lims_size_data = Size::findOrFail($request->size_id);
        $lims_size_data->size = $request->size;
        $lims_size_data->sqft = $request->sqft;
        $lims_size_data->save();
        return redirect('size');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $lims_size_data = Size::findOrFail($id);
        $lims_size_data->delete();
        return redirect('size')->with('not_permitted', 'Size deleted successfully!');
    }

    public function importSize(Request $request)
    {
        //get file
        $upload=$request->file('file');
        $ext = pathinfo($upload->getClientOriginalName(), PATHINFO_EXTENSION);
        if($ext != 'csv')
            return redirect()->back()->with('not_permitted', 'Please upload a CSV file');
        $filename =  $upload->getClientOriginalName();
        $filePath=$upload->getRealPath();
        //open and read
        $file=fopen($filePath, 'r');
        $header= fgetcsv($file);
        $escapedHeader=[];
        //validate
        foreach ($header as $key => $value) {
            $lheader=strtolower($value);
            $escapedItem=preg_replace('/[^a-z]/', '', $lheader);
            array_push($escapedHeader, $escapedItem);
        }
        //looping through othe columns
        while($columns=fgetcsv($file))
        {
            if($columns[0]=="")
                continue;
            foreach ($columns as $key => $value) {
                $value=preg_replace('/\D/','',$value);
            }
            $data= array_combine($escapedHeader, $columns);

            $size = Size::firstOrNew([ 'size'=>$data['size'], 'sqft'=>$data['sqft'] ]);
            $size->size = $data['size'];
            $size->sqft = $data['sqft'];
            $size->save();
        }
        return redirect('size')->with('message', 'Sizes imported successfully');
    }

    public function deleteBySelection()
    {
        $size_id = $request['sizeIdArray'];
        foreach ($size_id as $id) {
            $lims_size_data = Size::findOrFail($id);
            $lims_size_data->save();
        }
        return 'Size deleted successfully!';
    }

    public function limsSizeSearch(Request $request)
    {
        $lims_size_data = $request['sizeArray'];
        $csvData=array('Size Title, Image');
        foreach ($lims_size_data as $size) {
            if($size > 0) {
                $data = Size::where('id', $size)->first();
                $csvData[]=$data->size.','.$data->sqft;
            }
        }
        $filename=date('Y-m-d').".csv";
        $file_path=public_path().'/downloads/'.$filename;
        $file_url=url('/').'/downloads/'.$filename;
        $file = fopen($file_path,"w+");
        foreach ($csvData as $exp_data){
            fputcsv($file,explode(',',$exp_data));
        }
        fclose($file);
        return $file_url;
    }

    public function get_sqft_value($id)
    {
        $size = Size::find($id);
        return response()->json($size);
    }
}
