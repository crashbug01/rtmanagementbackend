<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Resident::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string',
            'foto_ktp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'status_penghuni' => 'required|in:kontrak,tetap',
            'nomor_telepon' => 'required|string',
            'sudah_menikah' => 'required|boolean',
        ]);

        if ($request->hasFile('foto_ktp')) {
            // Simpan gambar ke storage/app/public/ktp
            $path = $request->file('foto_ktp')->store('ktp', 'public');
            $validated['foto_ktp'] = $path;
        }

        $resident = Resident::create($validated);
        return response()->json(['message' => 'Penghuni berhasil ditambahkan', 'data' => $resident], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Resident $resident)
    {
        return response()->json($resident);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'sometimes|required|string',
            'foto_ktp' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
            'status_penghuni' => 'sometimes|required|in:kontrak,tetap',
            'nomor_telepon' => 'sometimes|required|string',
            'sudah_menikah' => 'sometimes|required|boolean',
        ]);

        if ($request->hasFile('foto_ktp')) {
            // Hapus foto lama jika ada
            if ($resident->foto_ktp)
                Storage::disk('public')->delete($resident->foto_ktp);

            $path = $request->file('foto_ktp')->store('ktp', 'public');
            $validated['foto_ktp'] = $path;
        }

        $resident->update($validated);
        return response()->json(['message' => 'Data penghuni diupdate', 'data' => $resident]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
