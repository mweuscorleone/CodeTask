<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{   use hasFactory;
    
    protected $fillable = ['name', 'product_type', 'balance', 'price','status'];


    public function orders(){
        return $this->hasMany(Order::class);
    }
}
