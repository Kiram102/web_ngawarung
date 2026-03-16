<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManajemenKeuangan;
use App\Models\Produk;
use App\Models\StokMasuk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Symfony\Component\Clock\now;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        $end = $request->input('end');
        $start = $request->input('start');


        $stokMasuk = StokMasuk::query()
            ->when($start && $end, function ($builder) use ($end, $start) {
                $tmulai = Carbon::parse($start);
                $takhir = Carbon::parse($end);
                $builder->whereBetween('tanggal_masuk', [$tmulai, $takhir]);
            })->paginate(5);
        return view('admin.stok_masuk.index', compact('stokMasuk'));
    }

    public function create()
    {
        $produk = Produk::all();
        return view('admin.stok_masuk.create', compact('produk'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $validated = $request->validate([
                'product_id' => 'required',
                'tanggal_masuk' => 'date|required',
                'quantity' => 'numeric|required|min:0',
                'harga_beli' => 'numeric|required|min:0',
                'total_harga' => 'numeric|required|min:0',
                'keterangan' => 'string',
            ]);

            // $tanggal_masuk =  Carbon::createFromFormat('d/m/Y', $request->tanggal_masuk)->format('Y-m-d');
            $produk = Produk::find($request->product_id);
            $produk->increment('stok', $request->quantity);


            $stokMasuk = StokMasuk::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'total_harga' => $request->total_harga,
                'harga_beli' => $request->harga_beli,
                'tanggal_masuk' => $request->tanggal_masuk,
                'keterangan' => $request->keterangan,
            ]);

            ManajemenKeuangan::create([
                'uang' => $request->total_harga,
                'type' => 'keluar',
                'keterangan' => 'Membeli Produk ' . $produk->nama_produk . ', dengan quantity ' . $request->quantity,
                'tanggal' => $request->tanggal_masuk,
                'stok_masuk_id' => $stokMasuk->id,
            ]);
        });


        return redirect()->route('admin.stokm.index')->with('success', 'Stok Masuk Behasil Dibuat');
    }

    public function edit(StokMasuk $stokMasuk)
    {
        $produk = Produk::all();
        return view('admin.stok_masuk.edit', compact('produk', 'stokMasuk'));
    }

    public function update(Request $request, StokMasuk $stokMasuk)
    {
        DB::transaction(function () use ($request, $stokMasuk) {
            $validated = $request->validate([
                'product_id' => 'required',
                'tanggal_masuk' => 'date|required',
                'quantity' => 'numeric|required|min:0',
                'harga_beli' => 'numeric|required|min:0',
                'total_harga' => 'numeric|required|min:0',
                'keterangan' => 'string',
            ]);

            // $tanggal_masuk =  Carbon::createFromFormat('d/m/Y', $request->tanggal_masuk)->format('Y-m-d');

            $produk = Produk::find($request->product_id);
            $manajemen = ManajemenKeuangan::where('stok_masuk_id', $stokMasuk->id)->first();
            $manajemen->update([
                'uang' => $request->total_harga,
                'type' => 'keluar',
                'keterangan' => 'Membeli Produk ' . $produk->nama_produk . ', dengan quantity ' . $request->quantity,
                'tanggal' => $request->tanggal_masuk,
            ]);
            $quantitylama = $stokMasuk->quantity;
            $quantitybaru = $request->quantity;
            $quantityfix = $quantitybaru - $quantitylama;

            if ($quantityfix != 0) {
                $produk->increment('stok', $quantityfix);
            }

            $stokMasuk->product_id = $request->product_id;
            $stokMasuk->quantity = $request->quantity;
            $stokMasuk->total_harga = $request->total_harga;
            $stokMasuk->harga_beli = $request->harga_beli;
            $stokMasuk->tanggal_masuk = $request->tanggal_masuk;
            $stokMasuk->keterangan = $request->keterangan;
            $stokMasuk->save();
        });


        return redirect()->route('admin.stokm.index')->with('success', 'Stok Masuk Behasil Diubah');
    }

    public function destroy(StokMasuk $stokMasuk)
    {
        DB::transaction(function () use ($stokMasuk) {
            $produk = Produk::find($stokMasuk->product_id);



            $quantity = $stokMasuk->quantity;
            $manajemen = ManajemenKeuangan::where('stok_masuk_id', $stokMasuk->id)->first();
            $produk->decrement('stok', $quantity);
            $manajemen->delete();
            $stokMasuk->delete();
        });
        return redirect()->route('admin.stokm.index')->with('success', 'Stok Masuk Behasil Dihapus');
    }

    public function allpdf(Request $request){
        $end = $request->input('end');
        $start = $request->input('start');


        $stokMasuk = StokMasuk::query()
            ->when($start && $end, function ($builder) use ($end, $start) {
                $tmulai = Carbon::parse($start);
                $takhir = Carbon::parse($end);
                $builder->whereBetween('tanggal_masuk', [$tmulai, $takhir]);
            })->get();

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML(view('admin.stok_masuk.all_pdf',compact('stokMasuk'))->render());
        return $mpdf->Output('barcode-stok_masuk.pdf', 'D');
    }
}
