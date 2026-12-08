<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with([
            'trainer',
            'memberships.membershipPlan'
        ])->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data member berhasil ditampilkan',
            'data' => $members
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'trainer_id' => 'required|exists:trainers,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female',
            'birth_date' => 'required|date',
            'address' => 'nullable|string'
        ]);

        $member = Member::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil ditambahkan',
            'data' => $member
        ], 201);
    }

    public function show(string $id)
    {
        $member = Member::with([
            'trainer',
            'memberships.membershipPlan',
            'memberships.payments'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail member berhasil ditampilkan',
            'data' => $member
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'trainer_id' => 'sometimes|required|exists:trainers,id',
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('members', 'email')->ignore($member->id)
            ],
            'phone' => 'sometimes|required|string|max:20',
            'gender' => 'sometimes|required|in:male,female',
            'birth_date' => 'sometimes|required|date',
            'address' => 'nullable|string'
        ]);

        $member->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil diperbarui',
            'data' => $member
        ], 200);
    }

    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil dihapus'
        ], 200);
    }
}
