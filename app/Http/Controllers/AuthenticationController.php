<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function store(Request $request){
        $fields = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'username' => 'required|string|unique:users,username',
            'gender' => 'required|in:male,female',
            'email' => 'required|unique:users,email',
            'role' => 'required|in:admin,editor,viewer',
            'password' => 'required|min:3|max:20'
        ]);

        $user = User::create($fields);

        return response()->json([
            'status' => 'success',
            'message' => 'user created successfully!',
            'user' => $user
        ]);
    }

    public function login(Request $request){
        $fields = $request->validate([
            'username' => 'required|string',
            'password' => 'required|min:3|max:20'
        ]);
        $user = User::where('username', $fields['username'])->first();  
        
        if(!$user || !Hash::check($fields['password'], $user->password)){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Credentials'
            ]);
        
        }
        $name = $fields['username'];
        $token = $user->createToken('login-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'loggin successfully as '. $name,
            'token' => $token
        ]);

    }
  


}
