<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['product_id', 'customer_id', 'quantity','amount', 'order_status','order_date'];

    public function products(){
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function customers(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    
}
