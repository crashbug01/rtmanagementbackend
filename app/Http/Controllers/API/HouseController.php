<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\HouseHistory;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua rumah beserta data penghuni SAAT INI (jika ada)
        $houses = House::with('currentResident.resident')->get();
        return response()->json($houses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(['kode_rumah' => 'required|unique:houses']);
        $house = House::create(['kode_rumah' => $validated['kode_rumah'], 'status' => 'tidak dihuni']);

        return response()->json(['message' => 'Rumah ditambahkan', 'data' => $house], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Menampilkan detail rumah beserta seluruh HISTORY penghuninya (Kriteria 2.c)
        $house = House::with(['histories.resident', 'currentResident.resident'])->findOrFail($id);
        return response()->json($house);
    }

    /**
     * Update the specified resource in storage.
     * Fitur: Mengubah informasi / nama kode rumah warga
     */
    public function update(Request $request, string $id)
    {
        $house = House::findOrFail($id);

        // Validasi kode_rumah harus diisi dan harus unik, kecuali untuk ID rumah ini sendiri
        $validated = $request->validate([
            'kode_rumah' => 'required|string|max:50|unique:houses,kode_rumah,' . $id,
        ]);

        // Eksekusi perubahan nama/kode rumah
        $house->update([
            'kode_rumah' => $validated['kode_rumah']
        ]);

        return response()->json([
            'message' => 'Kode rumah berhasil diperbarui',
            'data' => $house
        ], 200);
    }

    /**
     * Assign a resident to the specified house.
     */
    public function assignResident(Request $request, $id)
    {
        $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'tanggal_mulai' => 'required|date'
        ]);

        $house = House::findOrFail($id);

        // 1. Jika rumah sedang dihuni, 'tutup' histori penghuni lama
        if ($house->status == 'dihuni') {
            $currentHistory = HouseHistory::where('house_id', $id)->whereNull('tanggal_selesai')->first();
            if ($currentHistory) {
                $currentHistory->update(['tanggal_selesai' => $request->tanggal_mulai]);
            }
        }

        // 2. Buat histori penghuni baru
        HouseHistory::create([
            'house_id' => $house->id,
            'resident_id' => $request->resident_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => null
        ]);

        // 3. Ubah status rumah
        $house->update(['status' => 'dihuni']);

        return response()->json(['message' => 'Penghuni berhasil ditetapkan ke rumah']);
    }

    public function emptyHouse($id)
    {
        $house = House::findOrFail($id);

        // Cari history yang masih aktif (tanggal_selesai null)
        $activeHistory = $house->histories()->whereNull('tanggal_selesai')->first();

        if ($activeHistory) {
            $activeHistory->update(['tanggal_selesai' => now()]);
        }

        $house->update(['status' => 'tidak dihuni']);

        return response()->json(['message' => 'Rumah berhasil dikosongkan']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $house = House::findOrFail($id);
        $house->delete();

        return response()->json(['message' => 'Data rumah berhasil dihapus']);
    }
}