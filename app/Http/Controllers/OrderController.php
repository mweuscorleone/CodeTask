<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;


class OrderController extends Controller
{
    public function orders(Request $request){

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

                        )
                        ->orderBy('orders.order_date', 'desc')
                        ->paginate(10);

                        return response()->json($orders);

        

    }

    public function orderPerCustomer(Request $request){
        $orders = Order::join('products', 'orders.product_id', '=', 'products.id')
                ->join('customers','orders.customer_id', '=', 'customers.id')
                ->select(
                    'customers.name as customer', 
                    'products.name as Product',
                    'orders.quantity as quantity',
                    'products.price as unit price', 
                    'customers.location as customer location',
                    DB::raw('(products.price * orders.quantity) as subtotal')
                    ,'orders.order_date as order date'
                )
                ->when($request->customer_name, function($query, $customerName){
                    return $query->where('customers.name','like','%' . $customerName . '%');
                })
                
                ->orderBy('orders.order_date', 'desc')->paginate(10);


                return response()->json($orders);



    }

    public function ordersDate(Request $request){

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if(!$startDate && !$endDate){

            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();

        }
        else{
            if($startDate && !$endDate){

                $startDate = Carbon::parse($startDate)->startOfDay();
                $endDate = now()->endOfDay();
            }
            if(!$startDate && $endDate){

                $startDate = Carbon::minValue();
                $endDate = Carbon::parse($endDate)->endOfDay();
            }
            if($startDate && $endDate){

                $startDate = Carbon::parse($startDate)->startOfDay();
                $endDate = Carbon::parse($endDate)->endOfDay();
            }
        }

        $orders = Order::join('products', 'orders.product_id', '=', 'products.id')
                ->join('customers', 'orders.customer_id', '=', 'customers.id')
                ->select(
                    'orders.id as Order Id',
                    'products.name as Product Name',
                    'products.product_type as Product category',
                    'products.price as Unit Price',
                    'orders.quantity as Quantity',
                    DB::raw('(products.price * orders.quantity) as total_price'),
                    'orders.order_date as Order date'
                )->whereBetween('orders.order_date', [$startDate, $endDate])->get();

                return response()->json($orders);

    }

   

   

}
