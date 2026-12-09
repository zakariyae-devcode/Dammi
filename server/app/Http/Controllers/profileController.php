<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\http\Request\ProfileRequest;
use Illuminate\Support\Facades\Log;
use Throwable;
class profileController extends Controller
{
    
    public function store(ProfileRequest $request)
    {
        try{
            $profile=Profile::create([
                "first_name"=>$request->first_name,
                "last_name"=>$request->last_name,
                "cin"=>$request->cin,
                "phone"=>$request->phone,
                "city"=>$request->city,
                "address"=>$request->address
            ]);

            return response()->json([
                status=>"Success",
                message=>"profile create successfully"

            ],201);
        }
        catch(Throwable $e){
            Log:error("Profile Created Failed",[$e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,  string $id)
    {
        try{
            $profile=Profile::find($id);

            if(!$profile){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profile not found',
                ], 404);
            }

            if($profile->user_id !==$request->user()->id)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Forbidden',
                ], 403);
            }
            return response()->json([
                'status' => 'success',
                'data' => [
                    'profile' => [
                        'id' => $profile->id,
                        'first_name' => $profile->first_name,
                        'last_name' => $profile->last_name,
                        'cin' => $profile->cin,
                        'phone' => $profile->phone,
                        'city' => $profile->city,
                        'address' => $profile->address,
                    ],
                ],
            ], 200);

        }catch(Throwable $e){
            Log:error("Profile show Failed",[$e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       try{
            $profile=Profile::find($id);

            if(!$profile){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profile not found',
                ], 404);
            }

            if($profile->user_id !==$request->user()->id)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Forbidden',
                ], 403);
            }
            $profile->update($request->validated());

            return response()->json([
                'status' => 'success',
                'message'=>"profile update Successfully",
                'data' => [
                    'profile' => [
                        'id' => $profile->id,
                        'first_name' => $profile->first_name,
                        'last_name' => $profile->last_name,
                        'cin' => $profile->cin,
                        'phone' => $profile->phone,
                        'city' => $profile->city,
                        'address' => $profile->address,
                    ],
                
                ]
            ], 201);

        }catch(Throwable $e){
            Log:error("Profile update Failed",[$e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
        

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $profile = Profile::find($id);

            if (! $profile) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profile not found',
                ], 404);
            }

            if ( $profile->user_id !==  $request->user()->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Forbidden',
                ], 403);
            }

            $profile->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Profile deleted successfully',
            ], 200);
        } 
        catch (Throwable $e) {
            Log:error("Profile update Failed",[$e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    
}
