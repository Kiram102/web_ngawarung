<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\ManajemenKeuangan;
use App\Models\Produk;
use App\Models\StokKeluar;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use function Illuminate\Support\now;

class Kasir extends Component
{
    use WithPagination;

    #[Layout('components.layouts.app')]

    public $selectedKategori = null;
    public $search = '';
    public $barcode = '';
    public $openModal = false;
    public $scannerActive = false;
    public $uangBayar = 0;
    public $kembalian = 0;
    public $total = 0;

    public function selectKategori($kategoriId)
    {
        $this->selectedKategori = $kategoriId;
    }

    public function updatedUangBayar()
    {
        $uangBayar = is_numeric($this->uangBayar) ? (float) $this->uangBayar : 0;
        $this->kembalian = $uangBayar - $this->total;
    }



    #[On('barcodeScanned')]
    public function handleBarcodeScanned($barcode)
    {
        $this->AddByBarcode($barcode);
        
    }

    private function AddByBarcode($barcode)
    {
        $produk = Produk::where('barcode', $barcode)->first();

        if ($produk) {
            $this->addToCart($produk->id);
            $this->barcode = '';
            session()->flash('success', 'Produk ditambahkan: ' . $produk->nama_produk);
        } else {
            session()->flash('error', 'Barcode tidak ditemukan: ' . $barcode);
        }
    }

    public function CloseModal()
    {
        $this->openModal = false;
        $this->reset(['uangBayar', 'kembalian', 'total']);
    }

    public function checkout()
    {
        $cart = Cart::all();


        $this->total = (float) $cart->sum('subtotal');
        $this->uangBayar = 0;
        $this->kembalian = 0;
        $this->openModal = true;
    }

    public function Pay()
    {
        if ($this->uangBayar < $this->total) {
            session()->flash('error', 'Uang tidak cukup!');
            return;
        }

        $cart = Cart::all();

        if ($cart->isEmpty()) {
            session()->flash('error', 'Keranjang kosong!');
            $this->CloseModal();
            return;
        }

        try {
            $transaksi = Transaksi::create([
                'tanggal_transaksi' => now(),
                'kode_transaksi' => 'CSH-' . time(),
                'total' => $this->total,
                'uang_bayar' => $this->uangBayar,
                'kembalian' => $this->kembalian,
                'status_pembayaran' => 'sukses',
                'metode_pembayaran' => 'tunai',
            ]);

            ManajemenKeuangan::create([
                'uang' => $transaksi->total,
                'type' => 'masuk',
                'keterangan' => 'Pembelian',
                'transaksi_id' => $transaksi->id,
                'tanggal' => now()
            ]);

            foreach ($cart as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item->produk_id,
                    'nama_produk' => $item->nama_produk,
                    'harga' => $item->harga,
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal
                ]);

                $produk = Produk::find($item->produk_id);
                if ($produk) {
                    $produk->decrement('stok', $item->qty);
                }

                StokKeluar::create([
                    'produk_id' => $item->produk_id,
                    'quantity' => $item->qty,
                    'jenis_keluar' => 'terjual',
                    'keterangan' => "Barang Terjual",
                    'tanggal_keluar' => now()
                ]);
            }

            Cart::truncate();

            $this->CloseModal();
            
            session()->flash('success', 'Transaksi berhasil!');
        } catch (\Exception $e) {
            session()->flash('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

    public function payOnline()
    {
        $cart = Cart::all();
        if ($cart->isEmpty()) {
            session()->flash('error', 'Keranjang kosong!');
            return;
        }

        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.serverKey');
            \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            if (empty(\Midtrans\Config::$serverKey)) {
                throw new \Exception("Server Key kosong. Cek .env, services.php, dan jalankan php artisan config:clear");
            }

            $kodeTrx = 'MID-' . time();

            $transaksi = Transaksi::create([
                'tanggal_transaksi' => now(),
                'kode_transaksi' => $kodeTrx,
                'total' => $this->total,
                'uang_bayar' => 0,
                'kembalian' => 0,
                'status_pembayaran' => 'pending',
                'metode_pembayaran' => 'midtrans',
            ]);


            foreach ($cart as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item->produk_id,
                    'nama_produk' => $item->nama_produk,
                    'harga' => $item->harga,
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal
                ]);
            }


            $params = [
                'transaction_details' => [
                    'order_id' => $kodeTrx,
                    'gross_amount' => (int) $this->total,
                ],
                'customer_details' => [
                    'first_name' => 'Pelanggan',
                    'last_name' => 'Kasir',
                ],

                'enabled_payments' => [
                    'qris',
                    'gopay',
                    'shopeepay'
                ],

            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $this->dispatch('openMidtrans', snapToken: $snapToken);
            

            $this->CloseModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses pembayaran online: ' . $e->getMessage());
        }
    }

    public function clearCartAfterPayment()
    {
        \App\Models\Cart::truncate();
        
        $this->CloseModal();
        session()->flash('success', 'Pembayaran Berhasil dan Pesanan Diproses!');
    }

    public function addToCart($produkId)
    {
        $produks = Produk::find($produkId);

        if (!$produks || $produks->stok <= 0) {
            session()->flash('error', 'Stok Habis!');
            
            return;
        }

        $cart = Cart::where('produk_id', $produkId)->first();

        if ($cart) {
            if ($cart->qty >= $produks->stok) {
                session()->flash('error', 'Stok tidak mencukupi! Stok tersedia: ' . $produks->stok);
                
                return;
            }

            $newQty = $cart->qty + 1;
            $cart->update([
                'qty' => $newQty,
                'subtotal' => $cart->harga * $newQty
            ]);
            session()->flash('success', 'Jumlah produk berhasil ditambah!');
        } else {
            Cart::create([
                'produk_id' => $produks->id,
                'nama_produk' => $produks->nama_produk,
                'harga' => $produks->harga,
                'user_id' => Auth::user()->id,
                'qty' => 1,
                'subtotal' => $produks->harga,
            ]);
            session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        }
        
    }

    public function updateQty($cartId, $action)
    {
        $cart = Cart::find($cartId);

        if (!$cart) {
            session()->flash('error', 'Item tidak ditemukan!');
            return;
        }

        $produk = Produk::find($cart->produk_id);

        if ($action == 'increment') {
            if ($cart->qty + 1 > $produk->stok) {
                session()->flash('error', 'Stok tidak cukup! Stok tersedia: ' . $produk->stok);
                return;
            }
            $cart->qty++;
        } elseif ($action == 'decrement') {
            if ($cart->qty <= 1) {
                $cart->delete();
                session()->flash('success', 'Item dihapus dari keranjang!');
                return;
            }

            $cart->qty--;
        }
        $cart->subtotal = $cart->harga * $cart->qty;
        $cart->save();
        
    }

    public function removeFromCart($cartId)
    {
        $cart = Cart::find($cartId);
        $cart->delete();
        session()->flash('success', 'Item dihapus dari keranjang!');
    }

    #[On('updateCart')]
    public function refreshCart() {}

    public function render()
    {
        $produks = Produk::query()
            ->when($this->selectedKategori, function ($query) {
                $query->where('kategori_id', $this->selectedKategori);
            })
            ->when($this->search, function ($query) {
                $query->where('nama_produk', 'like', '%' . $this->search . '%');
            })
            ->when($this->barcode, function ($query) {
                $query->where('barcode', 'like', '%' . $this->barcode . '%');
            })
            ->paginate(10);

        $kategori = Kategori::all();
        $cart = Cart::with('produk')->get();

        return view('livewire.kasir', [
            'produk' => $produks,
            'kategori' => $kategori,
            'cart' => $cart
        ]);
    }
}
