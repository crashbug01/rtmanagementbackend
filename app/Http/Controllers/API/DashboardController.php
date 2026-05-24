<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getSummary(Request $request)
    {
        $year = $request->query('year', Carbon::now()->year);
        $summary = [];

        for ($month = 1; $month <= 12; $month++) {
            $pemasukan = Payment::where('tahun', $year)
                ->where('bulan', $month)
                ->where('status', 'lunas')
                ->sum('jumlah');

            $pengeluaran = Expense::whereYear('tanggal_pengeluaran', $year)
                ->whereMonth('tanggal_pengeluaran', $month)
                ->sum('jumlah');

            $summary[] = [
                'bulan' => date("M", mktime(0, 0, 0, $month, 1)), // Jan, Feb, Mar
                'pemasukan' => (float) $pemasukan,
                'pengeluaran' => (float) $pengeluaran,
                'saldo' => (float) ($pemasukan - $pengeluaran)
            ];
        }

        return response()->json([
            'year' => $year,
            'data' => $summary,
            'total_saldo_tahunan' => collect($summary)->sum('saldo')
        ]);
    }
}