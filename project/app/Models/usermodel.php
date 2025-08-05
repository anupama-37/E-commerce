<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class usermodel extends Model
{
    use HasFactory;
    protected $table='users_tb';
    protected $fillable=['name','age','gender','address','phone','email','password','profile'];
}
