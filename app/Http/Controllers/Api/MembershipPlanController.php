<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class MembershipPlanController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::with('memberships')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data paket membership berhasil ditampilkan',
            'data' => $plans
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $plan = MembershipPlan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Paket membership berhasil ditambahkan',
            'data' => $plan
        ], 201);
    }

    public function show(string $id)
    {
        $plan = MembershipPlan::with('memberships')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail paket membership berhasil ditampilkan',
            'data' => $plan
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $plan = MembershipPlan::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'duration' => 'sometimes|required|integer|min:1',
            'price' => 'sometimes|required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $plan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Paket membership berhasil diperbarui',
            'data' => $plan
        ], 200);
    }

    public function destroy(string $id)
    {
        $plan = MembershipPlan::findOrFail($id);

        $plan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket membership berhasil dihapus'
        ], 200);
    }
}
