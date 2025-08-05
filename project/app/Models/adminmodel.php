<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adminmodel extends Model
{
    use HasFactory;
    protected $table='admin_tb';
    protected $fillable=['name','age','gender','phone','email','password','profile'];
}
