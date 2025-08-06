<?php

namespace App\Http\Controllers\Api;

use App\Models\Medication;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Medication::all()
        ]);
    }

    public function show($id)
    {
        $medication = Medication::find($id);
        
        return $medication 
            ? response()->json(['status' => 'success', 'data' => $medication])
            : response()->json(['status' => 'error', 'message' => 'Not found'], 404);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'form' => 'required|string',
            'strength' => 'required|string',
            'price' => 'required|numeric'
        ]);

        $medication = Medication::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $medication
        ], 201);
    }
}