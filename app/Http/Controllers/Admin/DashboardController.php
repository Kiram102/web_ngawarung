<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManajemenKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

use function Symfony\Component\Clock\now;

class DashboardController extends Controller
{
    public function index(){
        $data = [
           'masukH' => ManajemenKeuangan::where('type','masuk')->whereDay('created_at',now())->sum('uang'),
           'masukB' => ManajemenKeuangan::where('type','masuk')->whereMonth('created_at',now())->sum('uang'),
           'masukT' => ManajemenKeuangan::where('type','masuk')->whereYear('created_at',now())->sum('uang'),
           'keluarH' => ManajemenKeuangan::where('type','keluar')->whereDay('created_at',now())->sum('uang'),
           'keluarB' => ManajemenKeuangan::where('type','keluar')->whereMonth('created_at',now())->sum('uang'),
           'keluarT' => ManajemenKeuangan::where('type','keluar')->whereYear('created_at',now())->sum('uang'),
        ];
        return view('admin.dashboard', compact('data'));
    }


public function getChartData(Request $request)
{
    $filter = $request->filter ?? 'bulan';
    $bulan = $request->bulan ?? now()->format('Y-m');
    $tahun = $request->tahun ?? now()->format('Y');

    $labels = [];
    $uangMasukData = [];
    $uangKeluarData = [];

    switch ($filter) {
        case 'bulan':
            $startDate = Carbon::parse($bulan . '-01')->startOfMonth();
            $endDate = Carbon::parse($bulan . '-01')->endOfMonth();
            $daysInMonth = $endDate->day;

            // Labels per tanggal
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $labels[] = $i;
            }

            // Query per hari
            $uangMasuk = ManajemenKeuangan::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'masuk')
                ->selectRaw('DAY(created_at) as day, SUM(uang) as total')
                ->groupBy('day')
                ->pluck('total', 'day');

            $uangKeluar = ManajemenKeuangan::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'keluar')
                ->selectRaw('DAY(created_at) as day, SUM(uang) as total')
                ->groupBy('day')
                ->pluck('total', 'day');

            // Fill data per hari
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $uangMasukData[] = $uangMasuk->get($i, 0);
                $uangKeluarData[] = $uangKeluar->get($i, 0);
            }
            break;

        case 'tahun':
            $startDate = Carbon::parse($tahun . '-01-01')->startOfYear();
            $endDate = Carbon::parse($tahun . '-12-31')->endOfYear();

            // Labels per bulan
            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            // Query per bulan
            $uangMasuk = ManajemenKeuangan::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'masuk')
                ->selectRaw('MONTH(created_at) as month, SUM(uang) as total')
                ->groupBy('month')
                ->pluck('total', 'month');

            $uangKeluar = ManajemenKeuangan::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'keluar')
                ->selectRaw('MONTH(created_at) as month, SUM(uang) as total')
                ->groupBy('month')
                ->pluck('total', 'month');

            // Fill data per bulan
            for ($i = 1; $i <= 12; $i++) {
                $uangMasukData[] = $uangMasuk->get($i, 0);
                $uangKeluarData[] = $uangKeluar->get($i, 0);
            }
            break;
    }

    return response()->json([
        'labels' => $labels,
        'uangMasuk' => $uangMasukData,
        'uangKeluar' => $uangKeluarData,
    ]);
}
}
