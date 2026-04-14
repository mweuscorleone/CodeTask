<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
//orders=>'product_id', 'customer_id', 'product_quantity', 'order_status','order_date'
//products=>'name', 'product_type',['electronics','foods','drinks','clothes'], 'balance', 'price','status'
//customers=>'name', 'location', 'phone'

class OrderController extends Controller
{
    public function orders(){

        $orders = Order::join('products', 'orders.product_id','=','products.id')
                    ->join('customers','orders.customer_id','=','customers.id')
                    ->select(
                        'products.name as Product Name',
                        'products.product_type as Product type',
                        'products.price as Price',
                        'orders.order_status as Order status',
                        'orders.order_date as Order date',
                        'customers.name as Ordered By',
                        'customers.location as Order from',
                        'customers.phone as Customer contacts'

                    )->paginate(10);

                    return response()->json($orders);


        

    }
}
