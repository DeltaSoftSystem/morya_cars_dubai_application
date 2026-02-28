<?php

namespace App\Http\Controllers\workshop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\jobcard;
use App\Models\jobs;
use App\Models\jobImage;


class JobController extends Controller
{
    
    public function index()
    {

       
    }

    
    public function create($id)
    {
        $jobcard=jobcard::find($id);
         return view('workshop.jobs.create',compact('jobcard'));
    }

   
    public function store(Request $request)
    {
        
         $request->validate([
            'jobworks'=> 'required',
            'jobworks.*'  => 'required|string|distinct|min:3',
            'img.*' =>  'required|mimes:jpeg,jpg,png',
            
        ]);

         for($i=0; $i<count($request->jobworks); $i++)
         {

             $jobs=new jobs();
             $jobs->job_no=$request->job_no;
             $jobs->work=$request->jobworks[$i];
             if(isset($request->approve[$i]))
                $jobs->approved=$request->approve[$i];
            if(isset($request->done[$i]))
                $jobs->done=$request->done[$i];
            
             $jobs->save();
         }
        

        if($request->file('img'))
         {
            foreach($request->file('img') as $file)
            {
                
                
                $filename = $file->getClientOriginalName();
                $file->move(public_path('/jobcard'), $filename);
                
                $jobimage= new jobImage();
                $jobimage->job_no=$request->job_no;
                $jobimage->img = $filename;
                $jobimage->save();
            }
         }
  
         

        $request->session()->flash('alert-success', 'New Jobs created successfully!');
        return redirect('/workshop/manage-job-card');
    }

   
    public function show($id)
    {
        $jobcard=jobcard::find($id);
        $jobs=jobs::where('job_no',$jobcard->job_card_id)->get();
        $jobimage=jobImage::where('job_no',$jobcard->job_card_id)->get();
        return view('workshop.jobs.show',compact('jobcard','jobs','jobimage'));
    }

   
  
    public function edit($id)
    {
        $jobcard=jobcard::find($id);
        $jobs=jobs::where('job_no',$jobcard->job_card_id)->get();
        $jobimage=jobImage::where('job_no',$jobcard->job_card_id)->get();
        return view('workshop.jobs.edit',compact('jobcard','jobs','jobimage'));
    }

   
    public function update(Request $request)
    {
        $request->validate([
            'jobworks'=> 'required',
            'jobworks.*'  => 'required|string|distinct|min:3',
            'img.*' =>  'mimes:jpeg,jpg,png',
            
        ]);

        
        jobs::where('job_no', $request->job_no)->delete();
        for($i=0; $i<count($request->jobworks);$i++)
        {
            $jobs=new jobs();
            $jobs->job_no=$request->job_no;
            $jobs->work=$request->jobworks[$i];
           if(isset($request->approve[$i]))
                $jobs->approved=$request->approve[$i];
            if(isset($request->done[$i]))
                $jobs->done=$request->done[$i];
            
            $jobs->save();
        }

         if($request->file('img'))
         {
            for($i=0; $i<count($request->img_id); $i++)
            {
                $jobimage=jobImage::find($request->img_id[$i]);
                $path=public_path('/jobcard');
                 if($jobimage->img != ''  && $jobimage->img != null){
                       $file_old = $path.$jobimage->img;
                       if(file_exists($file_old))
                       {
                         unlink($file_old);
                        }
                  }
                
                $file= $request->file('img');
                $filename = $file[$i]->getClientOriginalName();
                $file[$i]->move(public_path('/jobcard'), $filename);
                
                $jobimage->job_no=$request->job_no;
                $jobimage->img = $filename;
                $jobimage->save();
            }
         }
        
         $request->session()->flash('alert-success', 'Jobs updated successfully!');
        return redirect('/workshop/manage-job-card');

    }

    
    public function destroy($id)
    {
        //
    }
}
