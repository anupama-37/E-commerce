<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sellermodel extends Model
{
    use HasFactory;
    protected $table="seller_tb";
    protected $fillable=['name','age','gender','address','phone','email','password','profile','status'];
}
