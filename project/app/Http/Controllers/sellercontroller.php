<?php

namespace App\Http\Controllers;

use App\Models\categorymodel;
use App\Models\productmodel;
use Illuminate\Http\Request;
use App\Models\sellermodel;
use Illuminate\Support\Facades\Hash;

class sellercontroller extends Controller
{
    public function sell(){
        return view('seller.sellerform');
    }
    public function selladd(Request $request){

        $request->validate([
            'name'=>'required',
            'age'=>'required',
            'gender'=>'required',
            'address'=>'required',
            'phone'=>'required',
            'email'=>'required',
            'password'=>'required',
            'profile'=>'required'
        ]);

        $name=$request->input('name');
        $age=$request->input('age');
        $gender=$request->input('gender');
        $address=$request->input('address');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $hash=Hash::make($password);
        $profile=$request->file('profile');
        $fname=time().'.'. $profile->getClientOriginalExtension();
        $profile->move('images',$fname);
        $status = 'pending';
        $data=array('name'=>$name,'age'=>$age,'gender'=>$gender,'address'=>$address,'phone'=>$phone,'email'=>$email,'password'=>$hash,'profile'=>$fname,'status'=>$status);
        sellermodel::create($data);
        return redirect('sellerform');
    }

    public function sellview(){
        return view('seller.viewseller');
    }
    public function sellgets(){
        $data=sellermodel::all();
        return view('seller.viewseller',['res'=>$data]);
    }

    public function approveseller($id){
        sellermodel::where('id',$id)->update(['status'=>'approved']);
        return redirect('viewseller');
    }
    public function rejectseller($id){
        sellermodel::where('id',$id)->update(['status'=>'rejected']);
        return redirect('viewseller');
    }
    public function sellerview(){
        return view('seller.sellerprofile');
    }

    public function sellerdetail(){
        $id=session('id');
        $data=sellermodel::find($id);
        return view('seller.sellerprofile',['res'=>$data]);
    }

    public function sellereditpage(){
        $id=session('id');
        $data=sellermodel::find($id);
        return view('seller.selleredit',['res'=>$data]);
    }

     public function sellerget($id,Request $request){
        $profile=$request->file('profile');
        
        $name=$request->input('name');
        $age=$request->input('age');
        $gender=$request->input('gender');
        $address=$request->input('address');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $hash=Hash::make($password);

        if($profile){
            $fname=time().'.'. $profile->getClientOriginalExtension();
            $profile->move('images',$fname);
            $data=array('profile'=>$fname,'name'=>$name,'age'=>$age,'gender'=>$gender,'address'=>$address,'phone'=>$phone,'email'=>$email,'password'=>$hash);
        }
        else{
            $data=array('name'=>$name,'age'=>$age,'gender'=>$gender,'address'=>$address,'phone'=>$phone,'email'=>$email,'password'=>$hash);
        }
        sellermodel::where('id',$id)->update($data);
        return redirect('sellerprofile');

    }
    public function prodpage(){
        $cat = categorymodel::all();
        return view('seller.addproduct', ['cat' => $cat]);
    }

    public function products(Request $request){
        $request->validate([
            'productname'=>'required',
            'price'=>'required',
            'description'=>'required',
            'category'=>'required',
            'nos'=>'required',
            'cover'=>'required',
            
        ]);
    $productname = $request->input('productname');
    $price = $request->input('price');
    $description = $request->input('description');
    $category = $request->input('category');
    $nos = $request->input('nos');
    $cover = $request->file('cover');
    $sid = session('id');



    if ($cover) {
        $fname = time() .'.'. $cover->getClientOriginalExtension();
        $cover->move('images', $fname);
    } else {
        $fname = null;
    }

    $data = array('sid'=>$sid,'productname' => $productname,'price' => $price,'description' => $description,'category' => $category,'nos' => $nos,'cover' => $fname);

    productmodel::create($data);
    return redirect('sellerdb');
}

public function catview(){
    $data=categorymodel::all();
    return view('seller.viewcategory',['res'=>$data]);
}
public function prodview(){
    $sid = session('id');

  $data = productmodel::join('category_tb', 'product_tb.category', '=', 'category_tb.id')
    ->where('product_tb.sid', $sid) 
    ->select(
        'product_tb.id',
        'product_tb.sid',
        'product_tb.productname as product',
        'product_tb.price',
        'product_tb.description',
        'category_tb.category as categoryname',
        'product_tb.nos',
        'product_tb.cover'
    )
    ->get();;
    return view('seller.viewproduct',['res'=>$data]);
}




public function editprod($id){
    $data=productmodel::find($id);
    $category=categorymodel::all();
    return view('seller.productedit',['res'=>$data,'cat' => $category]);
}

public function deleteprod($id){
    productmodel::where ('id',$id)->delete();
    return redirect('viewproduct');
}

public function productupdate($id,Request $request){
    $sid = session('id');
    $product=$request->input('productname');
    $price=$request->input('price');
    $description=$request->input('description');
    $category=$request->input('category');
    $nos=$request->input('nos');
    $cover=$request->file('cover');

    if($cover){
        $fname=time().'.'. $cover->getClientOriginalExtension();
        $cover->move('images',$fname);
        $data=array('sid'=>$sid,'productname'=>$product,'price'=>$price,'description'=>$description,'category'=>$category,'nos'=>$nos,'cover'=>$fname);
    }
    else{
        $data=array('sid'=>$sid,'productname'=>$product,'price'=>$price,'description'=>$description,'category'=>$category,'nos'=>$nos);
    }
    productmodel::where('id',$id)->update($data);
    return redirect('viewproduct');

}

   


}
