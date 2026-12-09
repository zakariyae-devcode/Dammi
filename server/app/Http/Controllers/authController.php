<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;
use Illuminate\Http\JsonResponse;
class authController extends Controller
{
    //

    //register
    public function register(UserRequest $request):JsonResponse
    {
        try{
            $user=User::create([
                "name"=>$request->username,
                "email"=>$request->email,
                "password"=>Hash::make($request->password)
            ]);
            $message="user created successfully";
            return response()->json([
                'status'=>'Success',
                "message"=> $message,
                'data'=>[
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                ]

            ],201);

        }
        catch(Throwable $e) {
            Log::error('Register failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
        
    }

    //login
    public function login(LoginRequest $request):JsonResponse
    {
        try
        {

            $maxAttemps=4;
            $decaySeconds=60;

            $key= 'login:'. Str::lower($request->login) . '|' . $request->ip();


            if(RateLimiter::tooManyAttempts($key,$maxAttemps)){
                $seconds = RateLimiter::availableIn($key);

                return response()->json([
                    'status' => 'error',
                    'message' => "Too many attempts. Try again in {$seconds} seconds",
                    'retry_after' => $seconds,
                ], 429)->header('Retry-After', $seconds);
            }


            $field=filter_var($request->login,FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            $user= User::where($field,$request->login).first();
            
            if(!$user || !Hash::check($request->password,$user->password)){
                RateLimiter::hit($key, $decaySeconds);
                return response()->json([
                    'status' => 'error',
                    'message' => 'The information is incorrect',
                ],401);
            }
            RateLimiter::clear($key);
            $token = $user.createToken('api-Token').plainTextToken;

            return response()->json([
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ],200);
    

        }
        catch(Throwable $e){
            Log::error("Login failed",["error"=> e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);


        }
        
    }
    //logout
    public function logout(Request $request):JsonResponse
    {

        try{
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Logged out successfully',
            ], 200);

        }catch(Throwable $e){
            Log::error('Logout failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }


    }

    
}
