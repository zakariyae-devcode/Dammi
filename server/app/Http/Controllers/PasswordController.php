<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

class PasswordController extends Controller
{

    //password forgot
    public function forgot(ForgotPasswordRequest $request):JsonResponse{
        try{
            Password::sendResetLink($request->only('email'));

            return response()->json([
                'status' => 'success',
                'message' => 'If the email exists, a reset link has been sent',
            ], 200);

        }
        catch(Throwable $e){
            Log::error('Forgot password failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }

    //password reset
    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, string $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();

                    // نلغيو كل الـ tokens القديمة (خروج من كل الأجهزة)
                    $user->tokens()->delete();

                    event(new PasswordReset($user));
                }
            );

            if ($status !== Password::PASSWORD_RESET) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid or expired reset link',
                ], 422);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Password reset successfully',
            ], 200);
        } catch (Throwable $e) {
            Log::error('Reset password failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    // password-change

    public function change(ChangePasswordRequest $request):JsonResponse
    {
        try {
            $user = $request->user();

            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Current password is incorrect',
                ], 422);
            }

            $user->forceFill([
                'password' => Hash::make($request->password),
            ])->save();

            // نمسحو الـ tokens ديال الأجهزة الأخرى، ونخليو الجهاز الحالي
            $user->tokens()
                ->where('id', '!=', $user->currentAccessToken()->id)
                ->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Password changed successfully',
            ], 200);
        } 
        catch (Throwable $e) {
            Log::error('Change password failed', [
                'user_id' => optional($request->user())->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }

    }
}
