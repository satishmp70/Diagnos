<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|string|unique:tenants,id|regex:/^[a-z0-9]+$/', // Alpha-numeric ID
            'domain' => 'required|string|unique:domains,domain',
            'email' => 'required|email',
        ]);

        $tenant = null;

        DB::transaction(function () use ($validated, &$tenant) {
            $tenant = Tenant::create([
                'id' => $validated['id'],
                // Add meta data here if needed
                'ready' => false, // Mark as pending until migration
            ]);

            $tenant->domains()->create([
                'domain' => $validated['domain'],
            ]);
        });

        return response()->json([
            'message' => 'Tenant created successfully',
            'tenant' => $tenant,
            'domain' => $validated['domain']
        ], 201);
    }

    public function index()
    {
        return response()->json(Tenant::with('domains')->get());
    }
}
