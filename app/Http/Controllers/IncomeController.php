<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use App\Models\Income;
use Carbon\Carbon;
use Session;
use Auth;


use Illuminate\Http\Request;

class IncomeController extends Controller{
    public function __construct(){
       $this->middleware('auth');
    }

     public function index(){
        $all = Income::where('income_status',1)->orderBy('income_id','DESC')->paginate(5);//->get();
        // dd($allData);
        return view('admin.income.main.all',compact('all'));
    }
     public function add(){
        return view('admin.income.main.add');
    }
     public function view(){
        // return view('admin.dashboard.home');
    }
     public function insert(Request $request){
                $this->validate($request,[
             'title' => 'required|max:100',
             'category' => 'required',
             'date' => 'required',
             'amount' => 'required',
           

        ],[
            'title.required'=>'Please Enter Income Title',
            'category.required'=>'Please Enter Income Category',
            'date.required'=>'Please Enter Income Date',
            'amount.required'=>'Please Enter Income Amount',

        ]) ;

        $slug='I'.uniqid(20);
        // $slug=Str::slug($request['name'], '-');
        $creator=Auth::user()->id;
         
        $insert=income::insert([
            // one wey
            // 'incate_name'=>$_POST['name'],
            // 'incate_remarks'=>$_POST['remarks'],

            // second way
             'income_title'=>$request['title'],
             'incate_id'=>$request['category'],
             'income_date'=>$request['date'],
             'income_amount'=>$request['amount'],
             'income_creator'=>$creator,
             'income_slug'=>$slug,
             'created_at'=>carbon::now(/*config Dhaka zoon diaci*/)->toDateTimeString(),

            // thard way
            // 'incate_name'=>$request->name,
            // 'incate_remarks'=>$request->remarks,
        ]) ; 
        
        if ($insert) {
            session::flash('success',"Successfully Add Income Category Information");
            return redirect('dashboard/income/add');
        }else{
             session::flash('error',"Opps! Operation Failed");
            return redirect('dashboard/income/add');
        }
    }
     public function softdelete(){
        // return view('admin.dashboard.home');
    }
     public function restore(){
        // return view('admin.dashboard.home');
    }
     public function delete(){
        // return view('admin.dashboard.home');
    }
}
