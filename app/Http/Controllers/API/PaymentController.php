<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Payment::with(['house', 'resident'])->latest('tanggal_bayar');
        return response()->json($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'house_id' => 'required|exists:houses,id',
            'resident_id' => 'required|exists:residents,id',
            'jenis_iuran' => 'required|in:kebersihan,satpam',
            'jumlah' => 'required|numeric|min:0',
            'tahun' => 'required|integer',
            'tipe_pembayaran' => 'required|in:bulanan,tahunan',
            'bulan' => 'nullable|required_if:tipe_pembayaran,bulanan|integer|min:1|max:12',
            'tanggal_bayar' => 'required|date'
        ]);

        $payments = [];

        if ($request->tipe_pembayaran === 'tahunan') {
            // ALOKASI: Jumlah total dibagi 12 bulan
            $jumlahPerBulan = $request->jumlah / 12;

            // LOGIC CHECK: Tentukan status tiap bulan berdasarkan nilai bagi tersebut
            $status = Payment::determineStatus($request->jenis_iuran, $jumlahPerBulan);

            for ($i = 1; $i <= 12; $i++) {
                $payments[] = [
                    'house_id' => $request->house_id,
                    'resident_id' => $request->resident_id,
                    'jenis_iuran' => $request->jenis_iuran,
                    'bulan' => $i,
                    'tahun' => $request->tahun,
                    'jumlah' => $jumlahPerBulan, // Simpan nominal per bulan
                    'status' => $status,
                    'tanggal_bayar' => $request->tanggal_bayar,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Payment::insert($payments);
            $message = 'Pembayaran 1 tahun berhasil dicatat';
        } else {
            // LOGIC CHECK: Untuk pembayaran 1 bulan biasa
            $status = Payment::determineStatus($request->jenis_iuran, $request->jumlah);

            Payment::create([
                'house_id' => $request->house_id,
                'resident_id' => $request->resident_id,
                'jenis_iuran' => $request->jenis_iuran,
                'bulan' => $request->bulan,
                'tahun' => $request->tahun,
                'jumlah' => $request->jumlah,
                'status' => $status,
                'tanggal_bayar' => $request->tanggal_bayar,
            ]);
            $message = 'Pembayaran bulanan berhasil dicatat';
        }

        return response()->json(['message' => $message], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payment = Payment::with(['house', 'resident'])->find($id);
        if (!$payment) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan'], 404);
        }

        // Validasi data perubahan jumlah iuran
        $request->validate([
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'sometimes|required|date'
        ]);

        // LOGIC CHECK BARU: Hitung ulang status berdasarkan jumlah iuran baru yang di-update
        $newStatus = Payment::determineStatus($payment->jenis_iuran, $request->jumlah);

        // Lakukan pembaruan ke database
        $payment->update([
            'jumlah' => $request->jumlah,
            'status' => $newStatus,
            'tanggal_bayar' => $request->tanggal_bayar ?? $payment->tanggal_bayar
        ]);

        return response()->json([
            'message' => 'Data jumlah iuran dan status berhasil diperbarui',
            'data' => $payment
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payment = Payment::find($id);
        if (!$payment) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $payment->delete();
        return response()->json(['message' => 'Data pembayaran berhasil dihapus']);
    }
}