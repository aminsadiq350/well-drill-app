<?php

namespace App\Http\Controllers;

use App\Models\Well;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\WellDataPointsImport;

class WellController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Well::all();
    }

    /**
     * Display the specified resource.
     */
    public function show(Well $well)
    {
        // Eager load the well data points to avoid the N+1 problem.
        return $well->load('wellDataPoints');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        DB::beginTransaction();

        try {
            $well = Well::create(['name' => $request->input('name')]);
            $file = $request->file('file');

            // For parsing, we'll use a dedicated import class.
            // This keeps the controller clean.
            Excel::import(new WellDataPointsImport($well->id), $file);

            DB::commit();

            return response()->json([
                'message' => 'Well data uploaded successfully.',
                'well' => $well,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('File upload failed: ' . $e->getMessage());

            return response()->json([
                'message' => 'File upload failed. Please check the file format and try again.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}