<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hutang;
use App\Models\ManajemenKeuangan;
use App\Models\Pelanggan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class HutangController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start');
        $end = $request->input('end');
        $search = $request->input('search');

        $hutang = Hutang::query()
            ->when($start && $end, function ($builder) use ($start, $end) {
                $tanggal_mulai = Carbon::parse($start)->startOfDay();
                $tanggal_akhir = Carbon::parse($end)->endOfDay();
                $builder->whereBetween('tanggal_hutang', [$tanggal_mulai, $tanggal_akhir]);
            })
            ->when($search, function ($builder) use ($search) {
                $builder->whereHas('pelanggan', function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                });
            })
            ->paginate(5);
        return view('admin.hutang.index', compact('hutang'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $produk = Produk::where('stok', '>', 0)->get();
        return view('admin.hutang.create', compact('pelanggan', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'produk_id' => 'required|array|min:1',
            'produk_id.*' => 'required|exists:produks,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|numeric|min:1',
            'harga_produk' => 'required|array|min:1',
            'harga_produk.*' => 'required|numeric|min:0',
            'total_hutang_value' => 'required|numeric|min:0',
            'tanggal_hutang' => 'required|date',
            'keterangan' => 'string|nullable'
        ]);

        foreach ($request->produk_id as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $quantity = $request->quantity[$index];

            if ($produk->stok < $quantity) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Stok produk '{$produk->nama_produk}' tidak mencukupi. Stok tersedia: {$produk->stok}");
            }
        }

        try {
            DB::beginTransaction();

            $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);

            foreach ($request->produk_id as $index => $produkId) {
                $produk = Produk::findOrFail($produkId);
                $quantity = $request->quantity[$index];
                $hargaProduk = $request->harga_produk[$index];

                $produk->decrement('stok', $quantity);

                $hutang = Hutang::create([
                    'pelanggan_id' => $request->pelanggan_id,
                    'produk_id' => $produkId,
                    'quantity' => $quantity,
                    'nama_produk' => $produk->nama_produk,
                    'harga_produk' => $hargaProduk,
                    'total_hutang' => $hargaProduk * $quantity,
                    'tanggal_hutang' => $request->tanggal_hutang,
                    'keterangan' => $request->keterangan,
                ]);

                ManajemenKeuangan::create([
                    'uang' => $hargaProduk * $quantity,
                    'type' => 'keluar',
                    'keterangan' => 'Meminjam Produk ' . $produk->nama_produk . ', dengan quantity ' . $quantity,
                    'tanggal' => $request->tanggal_hutang,
                    'hutang_id' => $hutang->id,
                ]);
            }

            $pelanggan->increment('total_hutang', $request->total_hutang_value);

            DB::commit();

            return redirect()->route('admin.hutang.index')
                ->with('success', 'Hutang berhasil dibuat dengan ' . count($request->produk_id) . ' produk');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Hutang $hutang)
    {
        DB::transaction(function () use ($hutang) {
            $produk = Produk::find($hutang->produk_id);
            $pelanggan = Pelanggan::find($hutang->pelanggan_id);
            $manajemen = ManajemenKeuangan::where('hutang_id', $hutang->id)->first();

            $produk->increment('stok', $hutang->quantity);

            $pelanggan->decrement('total_hutang', $hutang->total_hutang);

            $manajemen->delete();

            $hutang->delete();
        });

        return redirect()->route('admin.hutang.index')->with('success', 'Hutang Berhasil Dihapus');
    }

    public function edit(Hutang $hutang)
    {
        $produk = Produk::all();
        $pelanggan = Pelanggan::all();
        return view('admin.hutang.edit', compact('hutang', 'pelanggan', 'produk'));
    }

    public function update(Request $request, Hutang $hutang)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'produk_id' => 'required',
            'quantity' => 'min:0|required|numeric',
            'harga_produk' => 'min:0|required|numeric',
            'total_hutang' => 'min:0|required|numeric',
            'tanggal_hutang' => 'required|date',
            'keterangan' => 'string|nullable'
        ]);

        $produk = Produk::find($request->produk_id);
        $pelanggan = Pelanggan::find($request->pelanggan_id);
        $manajemen = ManajemenKeuangan::where('hutang_id', $hutang->id)->first();

        $quantitylama = $hutang->quantity;
        $quantitybaru = $request->quantity;
        $quantityfix = $quantitybaru - $quantitylama;

        if ($quantityfix > 0 && $quantityfix > $produk->stok) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Stok produk '{$produk->nama_produk}' tidak mencukupi. Stok tersedia: {$produk->stok}");
        }

        DB::transaction(function () use ($hutang, $manajemen, $request, $produk, $pelanggan, $quantityfix) {
            $uanglama = $hutang->total_hutang;
            $uangbaru = $request->total_hutang;
            $uangfix = $uangbaru - $uanglama;

            if ($quantityfix != 0) {
                $produk->decrement('stok', $quantityfix);
            }

            if ($uangfix > 0) {
                $pelanggan->increment('total_hutang', $uangfix);
            } elseif ($uangfix < 0) {
                $pelanggan->decrement('total_hutang', abs($uangfix));
            }

            $hutang->pelanggan_id = $request->pelanggan_id;
            $hutang->produk_id = $request->produk_id;
            $hutang->quantity = $request->quantity;
            $hutang->nama_produk = $produk->nama_produk;
            $hutang->harga_produk = $request->harga_produk;
            $hutang->total_hutang = $request->total_hutang;
            $hutang->tanggal_hutang = $request->tanggal_hutang;
            $hutang->keterangan = $request->keterangan;
            $hutang->save();

            $manajemen->update([
                'uang' => $request->total_hutang,
                'type' => 'keluar',
                'keterangan' => 'Meminjam Produk ' . $produk->nama_produk . ', dengan quantity ' . $request->quantity,
                'tanggal' => $request->tanggal_hutang,
            ]);
        });

        return redirect()->route('admin.hutang.index')->with('success', 'Hutang Berhasil Diubah');
    }
}
