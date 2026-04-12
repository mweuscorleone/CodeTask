<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(){
        $customers = Customer::all();

        return response()->json($customers);
    }

    public function addCustomer(Request $request){
        $fields =  $request->validate([
            'name' => 'required|string|unique:customers,name',
            'location' => 'required|string',
            'phone' => 'required|string|unique:customers,phone'
        ]);

        $customer = Customer::create($fields);

        return response()->json([
            'status'  => 'success',
            'message' => 'customer created successfully!'
        ],201);
    }
}
