<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\http\Request\ProfileRequest;
use App\http\Request\ProfileUpdateRequest;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Http\JsonResponse;
class profileController extends Controller
{
    
    public function store(ProfileRequest $request):JsonResponse
    {
        try 
        {
            $userId = $request->user()->id;

            if (Profile::where('user_id', $userId)->exists()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User already has a profile',
                    ], 409);
                }

            $data = $request->validated();
            $data['user_id'] = $userId;

            $profile = Profile::create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Profile created successfully',
                'data' => [
                    'profile' => $profile,
                ],
            ], 201);
        } 
        catch (Throwable $e) {
            Log::error('Profile created failed', [
                'user_id' => optional($request->user())->id,
                'error' => $e->getMessage(),
            ]);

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

            if((string) $profile->user_id !==(string) $request->user()->id)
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
    public function update(UpdateProfileRequest $request, string $id):JsonResponse
    {
        try
        {
            $profile = Profile::find($id);

            if (! $profile) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profile not found',
                ], 404);
            }

            if ((string) $profile->user_id !== (string) $request->user()->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Forbidden',
                ], 403);
            }

            $profile->update($request->validated());
            $profile->refresh();

            return response()->json([
                'status' => 'success',
                'message' => 'Profile updated successfully',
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
        }catch (Throwable $e) {
            Log::error('Profile update failed', [
                'profile_id' => $id,
                'user_id' => optional($request->user())->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id):JsonResponse
    {
        try {
            $profile = Profile::find($id);

            if (! $profile) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Profile not found',
                ], 404);
            }

            if ( (string) $profile->user_id !== (string) $request->user()->id) {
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
