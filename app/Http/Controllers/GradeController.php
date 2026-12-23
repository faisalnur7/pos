<?php

namespace App\Http\Controllers;

use App\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lims_grade_all = Grade::all();
        return view('grade.create',compact('lims_grade_all'));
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
        Grade::create($request->all());

        return redirect('grade');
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
        $lims_grade_data = Grade::findOrFail($id);
        return $lims_grade_data;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $lims_grade_data = Size::findOrFail($request->grade_id);
        $lims_grade_data->name = $request->name;
        $lims_grade_data->save();
        return redirect('grade');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $lims_grade_data = Grade::findOrFail($id);
        $lims_grade_data->delete();
        return redirect('size')->with('not_permitted', 'Grade deleted successfully!');
    }

    public function importGrade(Request $request)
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

            $grade = Grade::firstOrNew([ 'name'=>$data['name']]);
            $grade->name = $data['name'];
            $grade->save();
        }
        return redirect('grade')->with('message', 'Grades imported successfully');
    }

    public function deleteBySelection()
    {
        $grade_id = $request['sizeIdArray'];
        foreach ($grade_id as $id) {
            $lims_grade_data = Size::findOrFail($id);
            $lims_grade_data->save();
        }
        return 'Size deleted successfully!';
    }

    public function limsGradeSearch(Request $request)
    {
        $lims_grade_data = $request['sizeArray'];
        $csvData=array('Grade Name');
        foreach ($lims_grade_data as $grade) {
            if($grade > 0) {
                $data = Size::where('id', $grade)->first();
                $csvData[]=$data->name;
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
}
