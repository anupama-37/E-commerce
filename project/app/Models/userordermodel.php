<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userordermodel extends Model
{
    use HasFactory;
    protected $table='userorder_tb';
    protected $fillable=['title','cover','quantity','price','total','status'];
}
