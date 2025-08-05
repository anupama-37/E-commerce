<?php

namespace App\Http\Controllers;
use App\Models\adminordermodel;
use App\Models\order2model;
use App\Models\adminmodel;
use App\Models\categorymodel;
use App\Models\productmodel;
use App\Models\usermodel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;

class admincontroller extends Controller
{
    public function frmreg(){
        return view('admin.adform');
    }
    public function addd(Request $request){

        $request->validate([
            'name'=>'required',
            'age'=>'required',
            'gender'=>'required',
            'phone'=>'required',
            'email'=>'required',
            'password'=>'required',
            'profile'=>'required'
        ]);

        $name=$request->input('name');
        $age=$request->input('age');
        $gender=$request->input('gender');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $hash=Hash::make($password);
        $profile=$request->file('profile');
        $fname=time().'.'. $profile->getClientOriginalExtension();
        $profile->move('images',$fname);
        $data=array('name'=>$name,'age'=>$age,'gender'=>$gender,'phone'=>$phone,'email'=>$email,'password'=>$hash,'profile'=>$fname);
        adminmodel::create($data);
        return redirect('adform');

    }

    public function adminview(){
        return view('admin.adminprofile');
    }

    public function admindetail(){
        $id=session('id');
        $data=adminmodel::find($id);
        return view('admin.adminprofile',['res'=>$data]);
    }

    public function admineditpage(){
        $id=session('id');
        $data=adminmodel::find($id);
        return view('admin.adminedit',['res'=>$data]);
    }

    public function adminget($id,Request $request){
        $profile=$request->file('profile');

        $name=$request->input('name');
        $age=$request->input('age');
        $gender=$request->input('gender');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $hash=Hash::make($password);
        
        if($profile){
            $fname=time().'.'. $profile->getClientOriginalExtension();
            $profile->move('images',$fname);
            $data=array('profile'=>$fname,'name'=>$name,'age'=>$age,'gender'=>$gender,'phone'=>$phone,'email'=>$email,'password'=>$hash);
        }
       else{
            $data=array('name'=>$name,'age'=>$age,'gender'=>$gender,'phone'=>$phone,'email'=>$email,'password'=>$hash);
        }
        adminmodel::where('id',$id)->update($data);
        return redirect('adminprofile');
    }

    public function addcat(){
        return view('admin.addcategory');
    }
    public function catadd(Request $request){
        $category=$request->input('category');
        $data=array('category'=>$category);
        categorymodel::create($data);
        return redirect('addcategory')->with('message','Category added successfully!!');

            // return redirect('allprod')->with('message','Item added to cart ');
    }
    public function admincategoryview(){
        $data=categorymodel::all();
        return view('admin.viewadmincategory',['res'=>$data]);
    }

    public function admincatdele($id){
        categorymodel::where ('id',$id)->delete();
        return redirect('viewadmincategory')->with('message','Category Deleted!!');
    }

    public function admincatedit($id){
       $data=categorymodel::find($id);
       return view('admin.admincategoryedit',['res'=>$data]);
    }

    public function admincatupdate($id,Request $request){
        $category=$request->input('category');
        $data=array('category'=>$category);
        categorymodel::where ('id',$id)->update($data);
        return redirect('viewadmincategory');

    }
    public function adminprodview(){
        $data = productmodel::join('category_tb', 'product_tb.category', '=', 'category_tb.id')->select
        (
        'product_tb.id',
        'product_tb.sid',
        'product_tb.productname',
        'product_tb.price',
        'product_tb.description',
        'category_tb.category as categoryname',
        'product_tb.nos',
        'product_tb.cover'
    )->get();
        return view('admin.adminviewproduct',['res'=>$data]);
    }
    public function adminviewusers(){
        $data=usermodel::all();
        return view('admin.adviewusers',['res'=>$data]);
    }

  public function adminvieworder()
{
    $orders =order2model::join('order1_tb','order2_tb.oid', '=', 'order1_tb.id')
        ->select(
            'order2_tb.oid',
            'order2_tb.pid',
            'order1_tb.uid',
            'order2_tb.title',
            'order2_tb.cover',
            'order2_tb.quantity',
            'order2_tb.price',
            'order2_tb.total'
        )
        ->get();

    return view('admin.adminorder',['res' => $orders]);
}
}

