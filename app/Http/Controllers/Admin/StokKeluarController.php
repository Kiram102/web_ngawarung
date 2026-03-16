<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller
{
    public function index(Request $request){
        $start = $request->input('start');
        $end = $request->input('end');

        $stokKeluar = StokKeluar::query()
                    ->when($start && $end, function ($builder) use ($start,$end) {
                        $tmulai = Carbon::parse($start);
                        $takhir = Carbon::parse($end);
                        $builder->wherebetween('tanggal_keluar',[$tmulai,$takhir]);
                    })->paginate(5);
        return view('admin.stok_keluar.index',compact('stokKeluar'));
    }

    public function create(){
        $produk = Produk::all();
        return view('admin.stok_keluar.create',compact('produk'));
    }

    public function store(Request $request){
        DB::transaction(function () use ($request){
            $validated = $request->validate([
                'produk_id' => 'required',
                'tanggal_keluar' => 'date|required',
                'quantity' => 'numeric|required|min:0',
                'jenis_keluar' => 'required',
                'keterangan' => 'string',
            ]);
            $produk = Produk::find($request->produk_id);

            $produk->decrement('stok',$request->quantity);
            $stokKeluar = new StokKeluar();
            $stokKeluar->produk_id = $request->produk_id;
            $stokKeluar->quantity = $request->quantity;
            $stokKeluar->jenis_keluar = $request->jenis_keluar;
            $stokKeluar->tanggal_keluar = $request->tanggal_keluar;
            $stokKeluar->keterangan = $request->keterangan;
            $stokKeluar->save();
        });
        return redirect()->route('admin.stokk.index')->with('success','Stok Keluar Berhasil Dibuat');
    }

    public function edit(StokKeluar $stokKeluar){
        $produk = Produk::all();
        return view('admin.stok_keluar.edit',compact('stokKeluar','produk'));
    }

    public function update(StokKeluar $stokKeluar, Request $request){
        DB::transaction(function () use ($stokKeluar, $request) {
            $validated = $request->validate([
                'produk_id' => 'required',
                'tanggal_keluar' => 'date|required',
                'quantity' => 'numeric|required|min:0',
                'jenis_keluar' => 'required',
                'keterangan' => 'string',
            ]);
            $produk = Produk::find($request->produk_id);
            $quantitylama = $stokKeluar->quantity;
            $quantitybaru = $request->quantity;
            $quantityfix = $quantitybaru - $quantitylama;

            if ($quantityfix != 0) {
                $produk->decrement('stok',$quantityfix);
            }


            $stokKeluar->produk_id = $request->produk_id;
            $stokKeluar->quantity = $request->quantity;
            $stokKeluar->jenis_keluar = $request->jenis_keluar;
            $stokKeluar->tanggal_keluar = $request->tanggal_keluar;
            $stokKeluar->keterangan = $request->keterangan;
            $stokKeluar->save();
        });
        return redirect()->route('admin.stokk.index')->with('success','Stok Keluar Berhasil Diubah');
    }

    public function destroy(StokKeluar $stokKeluar){
        DB::transaction(function () use ($stokKeluar) {
            $produk = Produk::find($stokKeluar->produk_id);
            $oldQuantity = $stokKeluar->quantity;
            $produk->increment('stok',$oldQuantity);
            $stokKeluar->delete();
        });
         return redirect()->route('admin.stokk.index')->with('success','Stok Keluar Berhasil Dihapus');
    }

    public function allpdf(Request $request){
        $start = $request->input('start');
        $end = $request->input('end');

        $stokKeluar = StokKeluar::query()
                    ->when($start && $end, function ($builder) use ($start,$end) {
                        $tmulai = Carbon::parse($start);
                        $takhir = Carbon::parse($end);
                        $builder->wherebetween('tanggal_keluar',[$tmulai,$takhir]);
                    })->get();
                    
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML(view('admin.stok_keluar.all_pdf',compact('stokKeluar'))->render());
        return $mpdf->Output('barcode-stok_masuk.pdf', 'D');
    }
}
