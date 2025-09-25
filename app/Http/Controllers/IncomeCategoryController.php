<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\IncomCategory;
use Carbon\Carbon;
use Session;
use Auth;

use Illuminate\Support\Facades\Auth as FacadesAuth;

class IncomeCategoryController extends Controller{
     public function __construct(){
       $this->middleware('auth');
    }

     
    
    public function index(){
        $allData = IncomCategory::where('incate_status',1)->orderBy('incate_id','DESC')->get();
        // dd($allData);
        return view('admin.income.category.all',compact('allData'));
    }

    
    
    public function add(){
        return view('admin.income.category.add');
    }

    
    
    public function view($slug){
        
        $data = IncomCategory::where('incate_status',1)->where('incate_slug',$slug)->firstOrFail();/*->findOrFail($id);*/
        
        return view('admin.income.category.view',compact('data'));
    }

     
    
    public function edit($slug){
       $update = IncomCategory::where('incate_status',1)->where('incate_slug',$slug)->firstOrFail();/*->findOrFail($id);*/
        
        return view('admin.income.category.edit',compact('update'));
    }

    
    
    public function insert(Request $request){
        $this->validate($request,[
           'name' => 'required|max:50|unique:incom_categories,incate_name',
           'remarks' => 'required|max:50',

        ],[
            'name.required'=>'Please Enter Income Category Name',

        ]) ;

        // $slug='IC'.uniqid(20);
        $slug=Str::slug($request['name'], '-');
        $creator=Auth::user()->id;
         
        $insert=incomCategory::insert([
            // one wey
            // 'incate_name'=>$_POST['name'],
            // 'incate_remarks'=>$_POST['remarks'],

            // second way
             'incate_name'=>$request['name'],
             'incate_remarks'=>$request['remarks'],
             'incate_creator'=>$creator,
             'incate_slug'=>$slug,
             'created_at'=>carbon::now(/*config Dhaka zoon diaci*/)->toDateTimeString(),

            // thard way
            // 'incate_name'=>$request->name,
            // 'incate_remarks'=>$request->remarks,
        ]) ; 
        
        if ($insert) {
            session::flash('success',"Successfully Add Income Category Information");
            return redirect('dashboard/income/category/add');
        }else{
             session::flash('error',"Opps! Operation Failed");
            return redirect('dashboard/income/category/add');
        }
    }

    
    
    public function update(Request $request){
        $id=$request['id'];
         $this->validate($request,[
           'name' => 'required|max:50|unique:incom_categories,incate_name,'.$id.',incate_id',
           'remarks' => 'required|max:50',

        ],[
            'name.required'=>'Please Enter Income Category Name',

        ]) ;

        
        $slug=Str::slug($request['name'], '-');
        $editor=Auth::user()->id;
         
        $update=incomCategory::where('incate_status',1)->where('incate_id',$id)->update([
             'incate_name'=>$request['name'],
             'incate_remarks'=>$request['remarks'],
             'incate_editor'=>$editor,
             'incate_slug'=>$slug,
             'updated_at'=>carbon::now(/*config Dhaka zoon diaci*/)->toDateTimeString(),
        ]) ; 
        
        if ($update) {
            session::flash('success',"Successfully Update Income Category Information");
            return redirect('dashboard/income/category/view/'.$slug);
        }else{
             session::flash('error',"Opps! Operation Failed");
            return redirect('dashboard/income/category/edit/'. $slug);
        }
    }


    public function softdelete(){
        $id = $_POST['smodal_id'];
        $soft=IncomCategory::where('incate_status',1)->where('incate_id',$id)->update([
            'incate_status'=>0,
            'updated_at'=>carbon::now(/*config Dhaka zoon diaci*/)->toDateTimeString(),
        ]);
         if ($soft) {
            session::flash('success',"Successfully Soft Delete Income Category Information");
            return redirect('dashboard/income/category');
        }else{
             session::flash('error',"Opps! Operation Failed");
            return redirect('dashboard/income/category');
        }
    }

     
    
    public function restore(){
         $id = $_POST['rmodal_id'];
        $restore=IncomCategory::where('incate_status',0)->where('incate_id',$id)->update([
            'incate_status'=>1,
            'updated_at'=>carbon::now(/*config Dhaka zoon diaci*/)->toDateTimeString(),
        ]);
         if ($restore) {
            session::flash('success',"Successfully Restored Income Category Information");
            return redirect('dashboard/recycle/income/category');
        }else{
             session::flash('error',"Opps! Operation Failed");
            return redirect('dashboard/recycle/income/category');
        }
    }

     
    public function delete(){
         $id = $_POST['pmodal_id'];
        $pdelete=IncomCategory::where('incate_status',0)->where('incate_id',$id)->delete();
         if ($pdelete) {
            session::flash('success',"Income Category Information Successfully Deleted ");
            return redirect('dashboard/recycle/income/category');
        }else{
             session::flash('error',"Opps! Operation Failed");
            return redirect('dashboard/recycle/income/category');
        }
    }

}
