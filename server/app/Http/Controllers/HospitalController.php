<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use App\Models\Hospital;
use App\Http\Requests\HospitalStoreRequest;
use App\Htpp\Requests\HospitalUpdateRequest;
use Throwable;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():JsonResponse
    {
        try{

          $hospitals=Hospital::query()->latest()->paginate(15);

          return response()->json([
            'status'=> "success",
            'data'=>$hospitals,
          ],200);



        }catch(Throwable $e){
            Log:error("Hospital index Failed",[$e=>getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HospitalStoreRequest $request)
    {
        try{

          $data = $request->validated();

          $exists = Hospital::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
                ->whereRaw('LOWER(city) = ?', [mb_strtolower($data['city'])])
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hospital already exists',
                ], 409);
            }
          $hospital=Hospital::create($data);

          return response()->json([
            'status'=> "success",
            "message" => "Hospial Created Successfully",
            'data'=>$hospital,
          ],201);



        }catch(Throwable $e){
            Log:error("Hospital Store Failed",[$e=>getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,string $id)
    {
        try
        {
            $hospital=Hospital::find($id);
            if(!$hospital){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hospital not found',
                ], 404);
            }
             return response()->json([
                'status' => 'success',
                'data' => $hospital
            ], 200);

        }
        catch(Throwable $e){
            Log:error("hospital show Failed",[$e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);

        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HospitalUpdateRequest $request, string $id): JsonResponse
    {
        try 
        {
            $hospital = Hospital::find($id);

            if (! $hospital) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hospital not found',
                ], 404);
            }

            $hospital->update($request->validated());
            $hospital->refresh();

            return response()->json([
                'status' => 'success',
                'message' => 'Hospital updated successfully',
                'data' => $hospital,
            ], 200);
        } 
        catch (Throwable $e) {
            Log::error('Hospital update failed', [
                'hospital_id' => $id,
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
            $hospital = Hospital::find($id);

            if (! $hospital) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hospital not found',
                ], 404);
            }
            $hospital->delete();

            return response()->json([
                'status' => 'success',
                
            ], 203);
        } 
        catch (Throwable $e) {
            Log::error('Hospital Delete Failed', [
                'hospital_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }
    
}
