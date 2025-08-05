<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order1model extends Model
{
    use HasFactory;
    protected $table = 'order1_tb';
    protected $fillable = ['uid','address','pin','post','housename','landmark','total'];
}
