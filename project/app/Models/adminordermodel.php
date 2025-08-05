<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adminordermodel extends Model
{
    use HasFactory;
    protected $table='adminorder_tb';
    protected $fillable=['oid','pid','uid','title','cover','quantity','price','total'];
}
