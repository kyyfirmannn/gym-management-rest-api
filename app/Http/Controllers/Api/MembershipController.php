<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index()
    {
        $memberships = Membership::with([
            'member',
            'membershipPlan',
            'payments'
        ])->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data membership berhasil ditampilkan',
            'data' => $memberships
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'sometimes|in:active,expired,cancelled'
        ]);

        $membership = Membership::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Membership berhasil ditambahkan',
            'data' => $membership->load([
                'member',
                'membershipPlan'
            ])
        ], 201);
    }

    public function show(string $id)
    {
        $membership = Membership::with([
            'member',
            'membershipPlan',
            'payments'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail membership berhasil ditampilkan',
            'data' => $membership
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $membership = Membership::findOrFail($id);

        $validated = $request->validate([
            'member_id' => 'sometimes|required|exists:members,id',
            'membership_plan_id' => 'sometimes|required|exists:membership_plans,id',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'status' => 'sometimes|required|in:active,expired,cancelled'
        ]);

        $membership->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Membership berhasil diperbarui',
            'data' => $membership
        ], 200);
    }

    public function destroy(string $id)
    {
        $membership = Membership::findOrFail($id);

        $membership->delete();

        return response()->json([
            'success' => true,
            'message' => 'Membership berhasil dihapus'
        ], 200);
    }
}
