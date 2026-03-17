<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');


        $produk = Produk::orderBy('created_at', 'desc')->when($search, function ($builder, $keyword) {
            $builder->where('nama_produk','LIKE','%'.$keyword.'%');
        })->paginate(5);
        return view('admin.produk.index', compact('produk','search'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255|unique:produks,nama_produk',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'barcode' => 'required|integer|min:0'
        ]);

        $gambarPatch = null;
        if ($request->hasFile('gambar')) {
            $gambarPatch = $request->file('gambar')->store('products', 'public');
        }

        $produk = new Produk();
        $produk->nama_produk = $request->nama_produk;
        $produk->kategori_id = $request->kategori_id;
        $produk->stok = $request->stok;
        $produk->harga = $request->harga;
        $produk->barcode = $request->barcode;
        $produk->gambar = $gambarPatch;
        $produk->save();

        return redirect()->route('admin.produk.index')->with('success', 'Produk Berhasil Dibuat');
    }

    public function destroy(Produk $produk)
    {
        try {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.produk.index')->with('error', $e->getMessage());
        }

    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::all();
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'barcode' => 'required|integer|min:0'
        ]);

        $gambarPatch = $produk->gambar;
        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $gambarPatch = $request->file('gambar')->store('products', 'public');
        }



            $produk->nama_produk = $request->nama_produk;
            $produk->kategori_id = $request->kategori_id;
            $produk->stok = $request->stok;
            $produk->harga = $request->harga;
            $produk->barcode = $request->barcode;
            $produk->gambar = $gambarPatch;
            $produk->save();

            return redirect()->route('admin.produk.index')->with('success', 'Produk Berhasil Diubah');
        }


    public function barcode_pdf($id)
    {
        $produk = Produk::find($id);

        $barcode_p = $produk->barcode;
        $barcode_generator = new BarcodeGeneratorPNG();
        $barcode = $barcode_generator->getBarcode($barcode_p, $barcode_generator::TYPE_CODE_128);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [60, 40],
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_left' => 0,
            'margin_right' => 0,
        ]);

        $mpdf->WriteHTML(view('admin.produk.single_barcode', compact('produk', 'barcode', 'barcode_p'))->render());

        return $mpdf->Output('barcode-' . $barcode_p . '.pdf', 'D');
    }

    public function all_barcode()
    {
        $produk = Produk::all();
        $barcode_generator = new BarcodeGeneratorPNG();
        $barcode = [];
        foreach ($produk as $item) {
            $barcodes[$item->id] = $barcode_generator->getBarcode($item->barcode, $barcode_generator::TYPE_CODE_128);
        }

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
        ]);

        $mpdf->WriteHTML(view('admin.produk.all_barcode', compact('produk', 'barcodes'))->render());

        return $mpdf->Output('all-barcodes.pdf', 'D');
    }


}
