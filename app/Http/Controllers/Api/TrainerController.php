<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    // Menampilkan seluruh data trainer
    public function index()
    {
        $trainers = Trainer::with('members')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data trainer berhasil ditampilkan',
            'data' => $trainers
        ], 200);
    }

    // Menambahkan data trainer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:trainers,phone',
            'email' => 'required|email|unique:trainers,email'
        ]);

        $trainer = Trainer::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Trainer berhasil ditambahkan',
            'data' => $trainer
        ], 201);
    }

    // Menampilkan detail trainer
    public function show(string $id)
    {
        $trainer = Trainer::with('members')->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail trainer berhasil ditampilkan',
            'data' => $trainer
        ], 200);
    }

    // Memperbarui data trainer
    public function update(Request $request, string $id)
    {
        $trainer = Trainer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'specialization' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20|unique:trainers,phone,' . $id,
            'email' => 'sometimes|required|email|unique:trainers,email,' . $id
        ]);

        $trainer->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Trainer berhasil diperbarui',
            'data' => $trainer
        ], 200);
    }

    // Menghapus data trainer
    public function destroy(string $id)
    {
        $trainer = Trainer::findOrFail($id);

        $trainer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trainer berhasil dihapus'
        ], 200);
    }
}
