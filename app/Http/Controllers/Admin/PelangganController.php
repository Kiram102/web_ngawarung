<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $hutang = $request->input('hutang');

        $pelanggan = Pelanggan::query()
            ->when($search, function ($builder, $keytype) {
                $builder->where('nama', 'LIKE', '%' . $keytype . '%');
            })
            ->when($hutang, function ($builder, $status) {
                if ($status == 'ada') {
                    $builder->where('total_hutang', '>', 0);
                } elseif ($status == 'lunas') {
                    $builder->where('total_hutang', '=', 0);
                }
            })
            ->paginate(10);

        return view('admin.pelanggan.index', compact('pelanggan', 'search', 'hutang'));
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:3',
            'telepon' => 'numeric|required|min:0',
            'alamat' => 'required'
        ]);


        $pelanggan = new Pelanggan();
        $pelanggan->nama = $request->nama;
        $pelanggan->alamat = $request->alamat;
        $pelanggan->telepon = $request->telepon;
        $pelanggan->save();
        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan Berhasil Dibuat');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:3',
            'telepon' => 'numeric|required|min:0',
            'alamat' => 'required'
        ]);

        $pelanggan->nama = $request->nama;
        $pelanggan->alamat = $request->alamat;
        $pelanggan->telepon = $request->telepon;
        $pelanggan->save();
        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan Berhasil Diubah');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
        $pelanggan->delete();
        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.pelanggan.index')->with('error', $e->getMessage());
        }

    }

    public function allpdf(Request $request)
    {
        $search = $request->input('search');
        $hutang = $request->input('hutang');

        $pelanggan = Pelanggan::query()
        ->when($search, function($builder,$keytype){
            $builder->where('nama','LIKE','%'.$keytype.'%');
        }) ->when($hutang, function ($builder, $status) {
                if ($status == 'ada') {
                    $builder->where('total_hutang', '>', 0);
                } elseif ($status == 'lunas') {
                    $builder->where('total_hutang', '=', 0);
                }
            })->get();

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML(view('admin.pelanggan.all_pdf', compact('pelanggan'))->render());
        return $mpdf->Output('barcode-pelanggan.pdf', 'D');
    }
}
