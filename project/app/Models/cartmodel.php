<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cartmodel extends Model
{
    use HasFactory;
    protected $table = 'cart_tb';
    protected $fillable = ['uid','pid','title','cover','quantity','price','total'];
}
