<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class productmodel extends Model
{
    use HasFactory;
    protected $table="product_tb";
    protected $fillable=['sid','productname','price','description','category','nos','cover'];
}
