<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');


        $kategori = Kategori::when($search, function ($query, $search) {
            $query->where('nama_kategori', 'LIKE', '%' . $search . '%');
        })->paginate(5);

        return view('admin.kategori.index', compact('kategori', 'search'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori'
        ]);

        $kategori = new Kategori();
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->save();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori Berhasil Dibuat');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Kategori $kategori, Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required'
        ]);

        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->save();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori Berhasil Diubah');
    }

    public function destroy(Kategori $kategori)
    {
        try {
            $kategori->delete();
            return redirect()->route('admin.kategori.index')->with('success', 'Kategori Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.kategori.index')->with('error', $e->getMessage());
        }
    }
}
