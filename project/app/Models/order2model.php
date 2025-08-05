<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order2model extends Model
{
    use HasFactory;
    protected $table = 'order2_tb';
    protected $fillable = ['oid','pid','title','cover','quantity','price','total'];
}

