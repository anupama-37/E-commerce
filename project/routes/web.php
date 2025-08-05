<?php

use App\Http\Controllers\admincontroller;
use App\Http\Controllers\sellercontroller;
use App\Http\Controllers\usercontroller;
use App\Models\usermodel;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/userform',[usercontroller::class,'reg']);
Route::post('/usradd',[usercontroller::class,'useradd']);

Route::get('/adform',[admincontroller::class,'frmreg']);
Route::post('/admadd',[admincontroller::class,'addd']);

Route::get('/sellerform',[sellercontroller::class,'sell']);
Route::post('/seladd',[sellercontroller::class,'selladd']);

Route::get('/log',[usercontroller::class,'logpg']);

Route::get('/userdb',[usercontroller::class,'userlog']);
Route::get('/admindb',[usercontroller::class,'adminlog']);
Route::get('/sellerdb',[usercontroller::class,'sellerlog']);
Route::post('/logadd', [usercontroller::class, 'logad']);

Route::get('/viewseller',[sellercontroller::class,'sellview']);
Route::get('/viewseller',[sellercontroller::class,'sellgets']);

Route::get('/approveseller/{id}', [sellercontroller::class, 'approveseller']);
Route::get('/rejectseller/{id}', [sellercontroller::class, 'rejectseller']);

Route::get('/forgot',[usercontroller::class,'pswd']);
Route::get('/reset',[usercontroller::class,'forgotpage']);
Route::post('/getforgot',[usercontroller::class,'checkforgot']);

Route::post('/reset', [usercontroller::class, 'newpas']); 
Route::get('/logout',[usercontroller::class,'logout']);

Route::get('/userprofile',[usercontroller::class,'userview']);
Route::get('/userprofile',[usercontroller::class,'profiledetail']);
Route::get('/useredit',[usercontroller::class,'usereditpage']);
Route::post('/userupdate/{id}',[usercontroller::class,'userdetails']);

// Route::get('/sellerprofile',[sellercontroller::class,'sellerview']);
Route::get('/sellerprofile',[sellercontroller::class,'sellerdetail']);
Route::get('/selleredit',[sellercontroller::class,'sellereditpage']);
Route::post('/sellerupdate/{id}',[sellercontroller::class,'sellerget']);

// Route::get('/adminprofile',[admincontroller::class,'adminview']);
Route::get('/adminprofile', [admincontroller::class, 'admindetail']);
Route::get('/adminedit',[admincontroller::class,'admineditpage']);
Route::post('/adminupdate/{id}',[admincontroller::class,'adminget']);

Route::get('/addcategory',[admincontroller::class,'addcat']);
Route::post('/adding',[admincontroller::class,'catadd']);

Route::get('/addproduct',[sellercontroller::class,'prodpage']);
Route::post('/prodadd',[sellercontroller::class,'products']);
Route::get('/viewcategory',[sellercontroller::class,'catview']);
Route::get('/viewproduct',[sellercontroller::class,'prodview']);
Route::get('/prodedit/{id}',[sellercontroller::class,'editprod']);
Route::get('/deleprod/{id}',[sellercontroller::class,'deleteprod']);
Route::post('/produpdate/{id}', [sellercontroller::class, 'productupdate']);

Route::get('/viewadmincategory',[admincontroller::class,'admincategoryview']);
Route::get('/adcatdel/{id}',[admincontroller::class,'admincatdele']);
Route::get('/adcatedit/{id}',[admincontroller::class,'admincatedit']);
Route::post('/viewcatadmin/{id}',[admincontroller::class,'admincatupdate']);
Route::get('/adminviewproduct',[admincontroller::class,'adminprodview']);
Route::get('/adviewusers',[admincontroller::class,'adminviewusers']);

// Route::get('/userdb', [usercontroller::class, 'userdb']);
Route::get('/userdb',[usercontroller::class,'userdb1']);
Route::get('/category/{name}', [UserController::class, 'viewByCategory']);
Route::get('/addtocart/{pid}',[usercontroller::class,'addcart']);
Route::get('/usercart',[usercontroller::class,'cartview']);
Route::get('/usercart',[usercontroller::class,'cartdata']);
// Route::post('/updatequantity/{id}', [usercontroller::class, 'updatequantity']);

Route::get('/decrement/{id}', [usercontroller::class, 'decrementaction']);
Route::get('/increment/{id}', [usercontroller::class, 'incrementaction']);
Route::get('/delecart/{id}',[usercontroller::class,'deletecart']);
// Route::get('/checkout',[usercontroller::class,'checkoutpage']);

Route::get('/checkout',[usercontroller::class,'order2']);
Route::post('/placeorder', [usercontroller::class, 'placeOrder']);
Route::get('/vieworders',[usercontroller::class,'uservieworder']);

Route::get('/adminorder',[admincontroller::class,'adminvieworder']);
