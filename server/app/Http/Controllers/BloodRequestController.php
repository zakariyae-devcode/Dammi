<?php

namespace App\Http\Controllers;

use App\Http\Requests\BloodRequestRequest;
use App\Http\Requests\UpdateBloodRequestStatusRequest;
use App\Models\BloodRequest;
use App\Enums\RequestStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

use Illuminate\Http\Request;

class BloodRequestController extends Controller
{
    // الطلبات الخاص التي يمكن لمسؤل رؤيتها سواء كانت مقبولة او مرفوضة او منتهية....
    public function index():JsonResponse
    {
        try{

            $status = $request->query('status');

            if ($status !== null && RequestStatus::tryFrom($status) === null) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid status',
                ], 422);
            }
            $request=BloodRequest::query()
            ->with(['hospital:id,name,city','requester:id,username,email'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20);
            return response()->json([
                'status' => 'success',
                'data' => $requests,
            ], 200);
        }
        catch(Throwable $e){
            Log::error('Admin blood requests index failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    // دلة انشاء الطلبات الخاصة بطلب الدم فقط الاشخاص الدين لديهم حساب
    public function store(BloodRequestRequest $request):JsonResponse
    {
        try {
            $data = $request->validated();

            $name = trim($data['hospital_name']);
            $escaped = addcslashes($name, '%_\\');

            $matches = Hospital::where('name', 'ilike', $escaped)->limit(5)->get(['id', 'name', 'city']);

            if ($matches->isEmpty()) {
                $matches = Hospital::where('name', 'ilike', "%{$escaped}%")->limit(5)->get(['id', 'name', 'city']);
            }

            if ($matches->isEmpty()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hospital not found',
                ], 422);
            }

            if ($matches->count() > 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'More than one hospital matches, please write the full name',
                    'suggestions' => $matches,
                ], 422);
            }

            unset($data['hospital_name']);
            $hospitalId = $matches->first()->id;
            $requesterId = $request->user()->id;

            $existingQuery = BloodRequest::where('requester_id', $requesterId)
                ->where('hospital_id', $hospitalId)
                ->whereIn('status', [
                    RequestStatus::PENDING->value,
                    RequestStatus::APPROVED->value,
                ]);

            if (isset($data['blood_type'])) {
                $existingQuery->where('blood_type', $data['blood_type']);
            }

            $existingRequest = $existingQuery->first();

            if ($existingRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'A matching blood request already exists',
                    'data' => [
                        'blood_request' => $existingRequest->load('hospital:id,name'),
                    ],
                ], 409);
            }

            $data['hospital_id'] = $hospitalId;
            $data['requester_id'] = $requesterId;

            $bloodRequest = BloodRequest::create($data);
            $bloodRequest->refresh()->load('hospital:id,name');

            return response()->json([
                'status' => 'success',
                'message' => 'Blood request created and waiting for admin review',
                'data' => [
                    'blood_request' => $bloodRequest,
                ],
            ], 201);
        } 
        catch (Throwable $e) 
        {
            Log::error('Blood request creation failed', [
                'user_id' => optional($request->user())->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    // دلة من خلالها يمكن لمستخدمين والمترعين رؤية الطلبات المتاحة
    public function open():JsonResponse
    {
      try{
        $requests =BloodRequest::query()
        ->with('hostpital:id,name,city')
        ->where('status',RequestStatus:APPROVED)
        ->latest()
        ->paginate(20);


        return response()->json([
            "status"=>'success',
            'data'=>$requests
        ]);

      }
      catch(Trhowable $e){
        Log::error('Open blood requests failed', ['error' => $e->getMessage()]);

        return response()->json([
            'status' => 'error',
            'message' => 'Internal server error',
        ], 500);
      }
    }
    // دلة خاص فقط بي الشخص الدي قام بإيداع الطب حيث يمكن ان يشهاد جميع طلباته الخاص
    public function show(Request $request, string $id): JsonResponse
    {
        try {
            $bloodRequest = BloodRequest::with('hospital:id,name,city')
                ->where('requester_id', $request->user()->id)
                ->find($id);

            if (! $bloodRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Blood request not found',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'blood_request' => $bloodRequest,
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Blood request show failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    // دلة تجديد طلب الدم
    public function renew(Request $request, BloodRequest $bloodRequest): JsonResponse
    {
        try {
            if ($bloodRequest->requester_id !== $request->user()->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ], 403);
            }

            if ($bloodRequest->status !== RequestStatus::APPROVED->value) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only approved blood requests can be renewed',
                ], 422);
            }

            if ($bloodRequest->renewal_count >= 2) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Maximum renewal limit reached',
                ], 422);
            }

            $hours = (int) config('blood_requests.expires_after_hours', 168);

            $bloodRequest = DB::transaction(function () use ($bloodRequest, $hours) {
                $locked = BloodRequest::whereKey($bloodRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $locked->update([
                    'renewal_count' => $locked->renewal_count + 1,
                    'expires_at' => now()->addHours($hours),
                ]);

                return $locked->refresh()->load('hospital:id,name');
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Blood request renewed successfully',
                'data' => [
                    'blood_request' => $bloodRequest,
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Blood request renewal failed', [
                'user_id' => optional($request->user())->id,
                'blood_request_id' => $bloodRequest->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    //   دلة يقوم المسؤل  من خلالها بتغير حالة الطلب
    public function update(UpdateBloodRequestStatusRequest $request, string $id): JsonResponse
    {
        try {
            $bloodRequest = BloodRequest::find($id);

            if (! $bloodRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Blood request not found',
                ], 404);
            }

            if ($bloodRequest->status !== RequestStatus::PENDING) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only pending requests can be reviewed',
                ], 409);
            }

            $newStatus = RequestStatus::from($request->validated('status'));

            $bloodRequest->status = $newStatus;

            if ($newStatus === RequestStatus::APPROVED) {
                $bloodRequest->approved_by = $request->user()->id;
                $bloodRequest->approved_at = now();
                $bloodRequest->expires_at = now()->addHours(config('app.blood_request_expires_after_hours'));
            }

            $bloodRequest->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Blood request updated successfully',
                'data' => [
                    'blood_request' => $bloodRequest->fresh('hospital:id,name,city'),
                ],
            ], 200);
        } catch (Throwable $e) {
            Log::error('Blood request update failed', [
                'admin_id' => optional($request->user())->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    // دلة يقوم من خلالها المستخدم من حدف الطلبات فقط في حالة الطلب ان يكون في الحالة المعالجة
    public function destroy(Request $request, string $id): JsonResponse
    {
        try 
        {
            $bloodRequest = BloodRequest::where('requester_id', $request->user()->id)->find($id);

            if (!$bloodRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Blood request not found',
                ], 404);
            }

            if ($bloodRequest->status !== RequestStatus::PENDING) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only pending requests can be deleted',
                ], 409);
            }

            $bloodRequest->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Blood request deleted successfully',
            ], 200);
        } 
        catch (Throwable $e) {
            Log::error('Blood request destroy failed', [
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
