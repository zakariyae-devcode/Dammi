<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;
class authController extends Controller
{
    //

    //register
    public function register(Request $request){
        $user=User::create([
            "name"=>$request->name,
            "email"=>$request->email,
            "password"=>Hash::make($request->password)
        ]);
        $message="user created successfully";
        return response()->json([
            'status'=>'Sucess',
            "message"=> $message,
            'data'=>[
                'user'=>$user
            ]

        ],201);
    }

    //login
    public function login(Request $request){

    }

    //logout
    public function logout(Request $request){

    }

    
}
