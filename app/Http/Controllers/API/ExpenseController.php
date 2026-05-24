<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Expense::latest('tanggal_pengeluaran')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'keterangan' => 'required|string',
            'jumlah' => 'required|numeric',
            'tanggal_pengeluaran' => 'required|date',
        ]);

        $expense = Expense::create($validated);
        return response()->json(['message' => 'Pengeluaran dicatat', 'data' => $expense], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $expense = Expense::findOrFail($id);
            return response()->json($expense);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data pengeluaran tidak ditemukan'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $expense = Expense::findOrFail($id);

            $validated = $request->validate([
                'keterangan' => 'sometimes|required|string',
                'jumlah' => 'sometimes|required|numeric',
                'tanggal_pengeluaran' => 'sometimes|required|date',
            ]);

            $expense->update($validated);

            return response()->json([
                'message' => 'Data pengeluaran berhasil diperbarui',
                'data' => $expense
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data pengeluaran tidak ditemukan'], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $expense = Expense::findOrFail($id);
            $expense->delete();

            return response()->json(['message' => 'Data pengeluaran berhasil dihapus'], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data pengeluaran tidak ditemukan'], 404);
        }
    }
}