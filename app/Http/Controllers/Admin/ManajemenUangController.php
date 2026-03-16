<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManajemenKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ManajemenUangController extends Controller
{
    public function index(Request $request){
        $type = $request->input('type');
        $start = $request->input('start');
        $end = $request->input('end');

        $manajemen = ManajemenKeuangan::query()
        ->when($type, function($builder,$keytype){
            $builder->where('type','LIKE','%'.$keytype.'%');

        })->when($start && $end, function($builder) use ($start,$end) {
            $tanggal_awal = Carbon::parse($start);
            $tanggal_akhir = Carbon::parse($end);
            $builder->whereBetween('tanggal',[$tanggal_awal,$tanggal_akhir]);

        })->paginate(5);

        return view('admin.ManajemenKeuangan.index',compact('manajemen','type','start','end'));
    }

    public function create(){
        return view('admin.ManajemenKeuangan.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'tanggal' => 'date|required',
            'uang' => 'required|numeric|min:0',
            'keterangan' => 'required|string',
            'type' => 'required',
        ]);

        $manajemen = new ManajemenKeuangan();
        $manajemen->tanggal = $request->tanggal;
        $manajemen->uang = $request->uang;
        $manajemen->keterangan = $request->keterangan;
        $manajemen->type = $request->type;
        $manajemen->save();

        return redirect()->route('admin.manajemen.index')->with('success','Keuangan Berhasil Dibuat');
    }

    public function edit(ManajemenKeuangan $manajemen){

        return view('admin.ManajemenKeuangan.edit', compact('manajemen'));
    }

    public function destroy($id){
        $manajemen = ManajemenKeuangan::find($id);
        $manajemen->delete();
        return redirect()->route('admin.manajemen.index')->with('success', 'Keuangan Berhasil Dihapus');
    }

    public function update(Request $request,ManajemenKeuangan $manajemen){
        $validated = $request->validate([
            'tanggal' => 'date|required',
            'uang' => 'required|numeric|min:0',
            'keterangan' => 'required|string',
            'type' => 'required',
        ]);

        $manajemen->tanggal = $request->tanggal;
        $manajemen->uang = $request->uang;
        $manajemen->keterangan = $request->keterangan;
        $manajemen->type = $request->type;
        $manajemen->save();

        return redirect()->route('admin.manajemen.index')->with('success','Keuangan Berhasil Diubah');
    }

    public function allpdf(Request $request){
        $type = $request->input('type');
        $start = $request->input('start');
        $end = $request->input('end');

        $manajemen = ManajemenKeuangan::query()
        ->when($type, function($builder,$keytype){
            $builder->where('type','LIKE','%'.$keytype.'%');

        })->when($start && $end, function($builder) use ($start,$end) {
            $tanggal_awal = Carbon::parse($start);
            $tanggal_akhir = Carbon::parse($end);
            $builder->whereBetween('tanggal',[$tanggal_awal,$tanggal_akhir]);

        })->get();

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML(view('admin.ManajemenKeuangan.all_pdf',compact('manajemen'))->render());
        return $mpdf->Output('barcode-keuangan.pdf', 'D');
    }
}
