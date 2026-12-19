<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\UpdateUserRoleRequest;
use Illuminate\Models\User;
use Throwable;

class UserController extends Controller
{
    public function index():jsonResponse{
        try{

          $users=User::query()->latest()->paginate(15);

          return response()->json([
            'status'=> "success",
            'data'=>$users,
          ],200);



        }catch(Throwable $e){
            Log:error("User index Failed",[$e=>getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
    }
    
    public function updateRole(UpdateUserRoleRequest $request, string $id):jsonResponse
    {
        try
        {
            $user=User::find($id);

            if(!$user){
                return response()->json([
                    'status'=>'error',
                    "message"=>"user not found",
                ],404);
            }


            if($user->id===$request->user()->id){
                return response()->json([
                    'status'=>'error',
                    "message"=>"you cannot change your own role",
                ],403);

            }

            $user->forceFill([
                'role' => UserRole::from($request->validated('role')),
            ])->save();


            $user->tokens()->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'User role updated successfully',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'username' => $user->username,
                        'email' => $user->email,
                        'role' => $user->role,
                    ],
                ],
            ], 200);

        }catch(Throwable $e){
            Log:error("Update User Role failed",[
                'admin_id' => optional($request->user())->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
           
        }
    }

    public function destroy(string $id):JsonResponse
    {
        try {
            $user = User::find($id);

            if (! $user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'user not found',
                ], 404);
            }

           

            if ($user->id === $request->user()->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You cannot delete your own account',
                ], 403);
            }

            $user->tokens()->delete();
            $user->delete();

            return response()->json([
                'status' => 'success',
                
            ], 203);
        } 
        catch (Throwable $e) {
            Log:error("User delete Failed",[$e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'user'=>$id,
                'message' => 'Internal server error',
            ], 500);
        }
    }
}
