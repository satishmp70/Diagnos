<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return response()->json(Test::all());
    }

    public function store(Request $request)
    {
        // Admin only check is done via Middleware or Policy (omitted for brevity)
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:tests,code',
            'base_price' => 'required|numeric',
        ]);

        $test = Test::create($validated);

        return response()->json($test, 201);
    }

    public function import(Request $request)
    {
        // Placeholder for Excel Import
        // TODO: Install maatwebsite/excel and implement import logic
        return response()->json(['message' => 'Import feature pending library installation'], 501);
    }
}
