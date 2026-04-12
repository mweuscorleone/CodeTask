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

    public function logout(Request $request){

        auth()->user()->tokens()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'logout successfully!'
        ]);

    }

    public function update(Request $request, $id){
        $user = User::find($id);

        if(!$user){
            return response()->json([
                'status' => 'error',
                'message' => 'user not found'
            ]);
        }

        $fields = $request->validate([
             'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'username' => 'sometimes|string|unique:users,username',
            'gender' => 'sometimes|in:male,female',
            'email' => 'sometimes|unique:users,email',
            'role' => 'sometimes|in:admin,editor,viewer',
            'password' => 'sometimes|min:3|max:20'
        ]);

        if(isset($fields['password'])){
            $fields['password']  = Hash::make($fields['password']);
        }

        $user->update($fields);
        $user->save();
        
    

        return response()->json([
            'status' => 'success',
            'message' => 'user updated successfully!',
            'updated fields' => array_keys($fields),
            'user' => $user
        ]); 
    }

    public function index(){
        $users = User::all();

        if(!$users){
            
            return response()->json([
                'message' => 'no user found'

            ]);

        }
        return response()->json($users);


    }
  


}
