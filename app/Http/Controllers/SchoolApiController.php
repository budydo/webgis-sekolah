<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\JsonResponse;

class SchoolApiController extends Controller
{
    /**
     * Display a listing of all schools in JSON format.
     */
    public function index(): JsonResponse
    {
        $schools = School::all();
        
        return response()->json([
            'success' => true,
            'data' => $schools,
            'count' => $schools->count(),
        ]);
    }
}
