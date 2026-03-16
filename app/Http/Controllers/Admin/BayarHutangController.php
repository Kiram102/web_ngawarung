<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BayarHutang;
use App\Models\ManajemenKeuangan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BayarHutangController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start');
        $end = $request->input('end');
        $search = $request->input('search');

        $bayar = BayarHutang::with('pelanggan')
            ->select('pelanggan_id', DB::raw('MAX(tanggal_bayar) as tanggal_terakhir'), DB::raw('SUM(bayar) as total_masuk'))
            ->when($search, function ($builder) use ($search) {
                $builder->whereHas('pelanggan', function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                });
            })
            ->groupBy('pelanggan_id')
            ->paginate(5);


        return view('admin.bayar.index', compact('bayar'));
    }


    public function create()
    {
        $pelanggan = Pelanggan::where('total_hutang', '>', 0)->get();
        return view('admin.bayar.create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_bayar' => 'required|date',
            'bayar' => 'required|numeric|min:1',
            'sisa_hutang' => 'required|numeric|min:0',
            'type' => 'required|in:lunas,menyicil',
        ]);
        DB::transaction(function () use ($request) {
            $pelanggan = Pelanggan::find($request->pelanggan_id);
            if ($pelanggan->total_hutang < $request->bayar) {
                return redirect()->back()->with('error', 'Uang Melebihi Pembayaran');
            }

            $pelanggan->decrement('total_hutang', $request->bayar);
            $sisaHutang = $request->sisa_hutang;

            $type = ($sisaHutang <= 0) ? 'lunas' : 'menyicil';

            $bayar = BayarHutang::create([
                'pelanggan_id' => $request->pelanggan_id,
                'type' => $type,
                'bayar' => $request->bayar,
                'tanggal_bayar' => $request->tanggal_bayar,
                'sisa_hutang' => max(0, $sisaHutang),
            ]);

            ManajemenKeuangan::create([
                'uang' => $request->bayar,
                'type' => 'masuk',
                'keterangan' => 'Pembayaran Hutang ' . $pelanggan->nama,
                'tanggal' => $request->tanggal_bayar,
                'bayar_id' => $bayar->id,
            ]);



            if ($pelanggan->total_hutang == 0) {
                $pelanggan->hutangs()->where('status', 'belum_lunas')
                    ->update(['status' => 'lunas']);
            }
        });
        return redirect()->route('admin.bayar.index')->with('success', 'Bayar Hutang Sudah Dibuat');
    }

    public function edit(BayarHutang $bayar)
    {
        $pelanggan = Pelanggan::all();
        return view('admin.bayar.edit', compact('bayar', 'pelanggan'));
    }

    public function update(Request $request, BayarHutang $bayar)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_bayar' => 'required|date',
            'bayar' => 'required|numeric|min:1',
            'sisa_hutang' => 'required|numeric|min:0',
            'type' => 'required|in:lunas,menyicil',
        ]);


        DB::transaction(function () use ($request, $bayar) {
            $pelanggan = Pelanggan::find($request->pelanggan_id);
            $manajemen = ManajemenKeuangan::where('bayar_id', $bayar->id)->first();

            $totalHutangSaatBayar = $bayar->bayar + $bayar->sisa_hutang;

            if ($request->bayar > $totalHutangSaatBayar) {
                return redirect()->back()->with('error', 'Jumlah bayar melebihi total hutang')->withInput();
            }

            $selisihBayar = $request->bayar - $bayar->bayar;

            $sisaHutangBaru = ($bayar->bayar + $bayar->sisa_hutang) - $request->bayar;

            $type = ($sisaHutangBaru <= 0) ? 'lunas' : 'menyicil';

            $bayar->update([
                'bayar' => $request->bayar,
                'tanggal_bayar' => $request->tanggal_bayar,
                'sisa_hutang' => max(0, $sisaHutangBaru),
                'type' => $type,
            ]);

            $manajemen->update([
                'uang' => $request->bayar,
                'type' => 'masuk',
                'keterangan' => 'Pembayaran Hutang ' . $pelanggan->nama,
                'tanggal' => $request->tanggal_bayar,
            ]);

            if ($selisihBayar > 0) {
                $pelanggan->decrement('total_hutang', $selisihBayar);
            } elseif ($selisihBayar < 0) {

                $pelanggan->increment('total_hutang', abs($selisihBayar));
            }

            if ($pelanggan->total_hutang == 0) {
                $pelanggan->hutangs()->where('status', 'belum_lunas')
                    ->update(['status' => 'lunas']);
            }
        });

        return redirect()->route('admin.bayar.show', $request->pelanggan_id)
            ->with('success', 'Pembayaran Berhasil Diupdate');
    }

    public function destroy(BayarHutang $bayar)
    {
        $pelangganId = $bayar->pelanggan_id;
        DB::transaction(function () use ($bayar) {
            $pelanggan = Pelanggan::find($bayar->pelanggan_id);
            $pelanggan->increment('total_hutang', $bayar->bayar);
            $manajemen = ManajemenKeuangan::where('bayar_id', $bayar->id)->first();
            if ($pelanggan->total_hutang > 0) {
                $pelanggan->hutangs()
                    ->where('status', 'lunas')
                    ->update(['status' => 'belum_lunas']);
            }
            $bayar->delete();
            $manajemen->delete();
        });
        return redirect()->route('admin.bayar.show', $pelangganId)
            ->with('success', 'Pembayaran Berhasil Dihapus');
    }

    public function show($pelangganId)
    {
        session(['bayar_show_url' => url()->current()]);

        $bayarList = BayarHutang::where('pelanggan_id', $pelangganId)
            ->orderBy('tanggal_bayar', 'desc')
            ->paginate(5);

        $pelanggan = Pelanggan::with(['hutangs' => function ($query) {
            $query->where('status', 'belum_lunas')
                ->orderBy('tanggal_hutang', 'desc');
        }])->findOrFail($pelangganId);

        $totalBayar = $bayarList->sum('bayar');

        $hutangGrouped = $pelanggan->hutangs->groupBy('produk_id')->map(function ($items) {
            return [
                'nama_produk' => $items->first()->nama_produk,
                'total_quantity' => $items->sum('quantity'),
                'total_hutang' => $items->sum('total_hutang'),
                'tanggal_terakhir' => $items->max('tanggal_hutang'),
                'jumlah_transaksi' => $items->count()
            ];
        });

        return view('admin.bayar.show', compact('bayarList', 'pelanggan', 'totalBayar', 'hutangGrouped'));
    }
}
