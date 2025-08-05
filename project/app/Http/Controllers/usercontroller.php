<?php

namespace App\Http\Controllers;

use App\Models\adminmodel;
use App\Models\cartmodel;
use App\Models\categorymodel;
use App\Models\order1model;
use App\Models\order2model;
use App\Models\productmodel;
use App\Models\sellermodel;
use App\Models\usermodel;
use App\Models\userordermodel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class usercontroller extends Controller
{
    public function reg()
    {
        return view('users.userform');
    }

    public function useradd(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'age' => 'required',
            'gender' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'password' => 'required',
            'profile' => 'required'
        ]);

        $name = $request->input('name');
        $age = $request->input('age');
        $gender = $request->input('gender');
        $address = $request->input('address');
        $phone = $request->input('phone');
        $email = $request->input('email');
        $password = $request->input('password');
        $hash = Hash::make($password);
        $profile = $request->file('profile');
        $fname = time() . '.' . $profile->getClientOriginalExtension();
        $profile->move('images', $fname);
        $data = array('name' => $name, 'age' => $age, 'gender' => $gender, 'address' => $address, 'phone' => $phone, 'email' => $email, 'password' => $hash, 'profile' => $fname);
        usermodel::create($data);
        return redirect('log');
    }

    //LOGIN PAGE
    public function logpg()
    {
        return view('log');
    }

    public function userlog()
    {
        return view('users.userdb');
    }

    public function adminlog()
    {
        return view('admin.admindb');
    }

    public function sellerlog()
    {
        return view('seller.sellerdb');
    }




    public function logad(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        $user = usermodel::where('email', $email)->first();
        if ($user) {
            if (Hash::check($password, $user->password)) {
                $request->session()->put('id', $user->id);
                $request->session()->put('name', $user->name);
                return redirect('userdb');
            }
        }

        $admin = adminmodel::where('email', $email)->first();
        if ($admin) {
            if (Hash::check($password, $admin->password)) {
                $request->session()->put('id', $admin->id);
                $request->session()->put('name', $admin->name);
                return redirect('admindb');
            }
        }

        $seller = sellermodel::where('email', $email)->first();
        if ($seller) {
            if (Hash::check($password, $seller->password) && $seller->status == 'approved') {
                $request->session()->put('id', $seller->id);
                $request->session()->put('name', $seller->name);
                return redirect('sellerdb');
            } else {
                return redirect('log');
            }
        }
    }
    //LOGIN PAGE END

    public function pswd()
    {
        return view('forgot');
    }

    public function forgotpage()
    {
        return view('reset');
    }
    public function checkforgot(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'phone'=>'required',
        ]);

        $email = $request->input('email');
        $phone = $request->input('phone');

        $user = usermodel::where('email', $email)->where('phone', $phone)->first();
        if ($user) {
            $request->session()->put(['id' => $user->id, 'type' => 'user']);

            return redirect('reset');
        } else if (!$user) {
            $admin = adminmodel::where('email', $email)->where('phone', $phone)->first();

            if ($admin) {
                $request->session()->put(['id' => $admin->id, 'type' => 'admin']);
                return redirect('reset');
            } else {
                $seller = sellermodel::where('email', $email)->where('phone', $phone)->first();
                if ($seller) {
                    $request->session()->put(['id' => $seller->id, 'type' => 'seller']);
                    return redirect('reset');
                }
            }
        } else {
            $seller = sellermodel::where('email', $email)->where('phone', $phone)->first();
            if ($seller) {
                $request->session()->put('id', $seller->id);
                return redirect('reset');
            }
        }
    }
    public function newpas(Request $request)
    {
        $password = $request->input('password');
        $confirmpassword = $request->input('confirmpassword');

        if ($password !== $confirmpassword) {
            return redirect('reset');
        }

        $id = session('id');
        $type = session('type');
        $hash = Hash::make($password);
        $data = ['password' => $hash];




        if ($type == "user") {
            usermodel::where('id', $id)->update($data);
        } else if ($type == "admin") {
            adminmodel::where('id', $id)->update($data);
        } else {
            sellermodel::where('id', $id)->update($data);
        }
        return redirect('log');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('log');
    }

    public function userview()
    {
        return view('users.userprofile');
    }
    public function profiledetail()
    {
        $id = session('id');
        $data = usermodel::find($id);
        return view('users.userprofile', ['res' => $data]);
    }
    public function usereditpage()
    {
        $id = session('id');
        $data = usermodel::find($id);
        return view('users.useredit', ['res' => $data]);
    }

    public function userdetails($id, Request $request)
    {
        $profile = $request->file('profile');

        $name = $request->input('name');
        $age = $request->input('age');
        $gender = $request->input('gender');
        $address = $request->input('address');
        $phone = $request->input('phone');
        $email = $request->input('email');
        $password = $request->input('password');
        $hash = Hash::make($password);

        if ($profile) {
            $fname = time() . '.' . $profile->getClientOriginalExtension();
            $profile->move('images', $fname);
            $data = array('profile' => $fname, 'name' => $name, 'age' => $age, 'gender' => $gender, 'address' => $address, 'phone' => $phone, 'email' => $email, 'password' => $hash);
        } else {
            $data = array('name' => $name, 'age' => $age, 'gender' => $gender, 'address' => $address, 'phone' => $phone, 'email' => $email, 'password' => $hash);
        }
        usermodel::where('id', $id)->update($data);
        return redirect('userprofile');
    }

    public function userdb()
    {
        $data = productmodel::all();
        return view('users.userdb', ['res' => $data]);
    }



    public function userdb1()
    {

        $data = categorymodel::all();
        $data2 = productmodel::all();
        return view('users.userdb', ['res' => $data, 'res2' => $data2]);
    }



    public function viewByCategory($name)
    {
        $data = productmodel::join('category_tb', 'product_tb.category', '=', 'category_tb.id')
            ->where('category_tb.category', $name)
            ->select(
                'product_tb.id',
                'product_tb.productname',
                'product_tb.price',
                'product_tb.description',
                'product_tb.cover'
            )
            ->get();
        $data2 = categorymodel::all();


        return view('users.categoryview', ['res' => $data, 'catname' => $name, 'res2' => $data2]);
    }

    public function addcart($pid)
    {
        $uid = session('id');
        $exists = cartmodel::where('uid', $uid)->where('pid', $pid)->first();

        if ($exists) {
            return redirect('userdb')->with('message', 'Item already exists in cart!');
        }

        $product = productmodel::find($pid);


        if ($product) {

            $title = $product->productname;
            $cover = $product->cover;
            $quantity = 1;
            $price = $product->price;
            $data = array('uid' => $uid, 'pid' => $pid, 'title' => $title, 'cover' => $cover, 'quantity' => $quantity, 'price' => $price, 'total' => $price);
            cartmodel::create($data);



            return redirect('userdb')->with('message', 'Added to cart successfully!');
        }
    }

    public function cartview()
    {
        return view('users.usercart');
    }

    public function cartdata()
    {
        $data = cartmodel::all();
        return view('users.usercart', ['res' => $data]);
    }


    public function decrementaction($id)
    {
        $cart = cartmodel::find($id);
        $quant = $cart->quantity - 1;
        if ($quant == 0) {
            cartmodel::where('id', $id)->delete();
            return redirect('usercart');
        } else {
            $price = $cart->price * $quant;
            $data = ['quantity' => $quant, 'total' => $price];
            cartmodel::where('id', $id)->update($data);
            return redirect('usercart');
        }
    }



    public function incrementaction($id)
    {
        $cart = cartmodel::find($id);
        $quant = $cart->quantity + 1;
        $price = $cart->price * $quant;
        $data = ['quantity' => $quant, 'total' => $price];

        cartmodel::where('id', $id)->update($data);
        return redirect('usercart');
    }



    public function deletecart($id)
    {
        cartmodel::where('id', $id)->delete();
        return redirect('usercart');
    }

    public function order2()
    {
        $data = cartmodel::all();
        $sum = $data->sum('total');
        return view('users.checkout', ['res' => $data, 'sum' => $sum]);
    }

    // public function order1(Request $request){
    //     $uid=$request->input('uid');
    //     $address=$request->input('address');
    //     $pin=$request->input('pin');
    //     $post=$request->input('post');
    //     $housename=$request->input('housename');
    //     $landmark=$request->input('landmark');
    //     $total=$request->input('total');
    //     $data=array('uid'=>$uid,'address'=>$address,'pin'=>$pin,'post'=>$post,'housename'=>$housename,'landmark'=>$landmark,'total'=>$total);
    //     cartmodel::create($data);
    //     return redirect('checkout');

    // }



    public function placeOrder(Request $request)
    {
        $uid = session('id');
        $address = $request->input('address');
        $pin = $request->input('pin');
        $post = $request->input('post');
        $housename = $request->input('housename');
        $landmark = $request->input('landmark');

        $cartItems = cartmodel::where('uid', $uid)->get();
        $total = $cartItems->sum('total');

        $order1 = order1model::create([
            'uid' => $uid,
            'address' => $address,
            'pin' => $pin,
            'post' => $post,
            'housename' => $housename,
            'landmark' => $landmark,
            'total' => $total,
        ]);

        $oid = $order1->id;


        foreach ($cartItems as $item) {
            order2model::create([
                'oid' => $oid,
                'pid' => $item->pid,
                'title' => $item->title,
                'cover' => $item->cover,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'total' => $item->total,
            ]);
        }

        cartmodel::where('uid', $uid)->delete();
        return redirect('userdb');
    }


    public function uservieworder(Request $request)
    {
        $uid = session('id');

        $orders = order2model::join('order1_tb', 'order2_tb.oid', '=', 'order1_tb.id')
            ->where('order1_tb.uid', $uid)
            ->select(
                'order2_tb.id',
                'order2_tb.title',
                'order2_tb.cover',
                'order2_tb.quantity',
                'order2_tb.price',
                'order2_tb.total'
            )
            ->get();



        return view('users.vieworders', ['res' => $orders]);
    }
}
