<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\StokKeluar;
use App\Models\ManajemenKeuangan;
use Illuminate\Support\Facades\DB;

class MidtransCallbackController extends Controller
{
    public function handleNotification(Request $request)
    {
        $serverKey = config('services.midtrans.serverKey');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }


        $transaksi = Transaksi::with('detailTransaksis')
            ->where('kode_transaksi', $request->order_id)
            ->first();

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $transactionStatus = $request->transaction_status;


        if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {

            DB::transaction(function () use ($transaksi) {

                $transaksi->update(['status_pembayaran' => 'sukses']);

                ManajemenKeuangan::create([
                    'uang' => $transaksi->total,
                    'type' => 'masuk',
                    'keterangan' => 'Pembelian Online (' . $transaksi->kode_transaksi . ')',
                    'transaksi_id' => $transaksi->id,
                    'tanggal' => now()
                ]);

                foreach ($transaksi->detailTransaksis as $item) {
                    $produk = Produk::find($item->produk_id);
                    if ($produk) {
                        $produk->decrement('stok', $item->qty);
                    }
                    StokKeluar::create([
                        'produk_id' => $item->produk_id,
                        'quantity' => $item->qty,
                        'jenis_keluar' => 'terjual',
                        'keterangan' => "Barang Terjual (Online - " . $transaksi->kode_transaksi . ")",
                        'tanggal_keluar' => now()
                    ]);
                }
            });

        } elseif ($transactionStatus == 'expire' || $transactionStatus == 'cancel' || $transactionStatus == 'deny') {
            $transaksi->update(['status_pembayaran' => 'gagal']);
        }

        return response()->json(['message' => 'Callback diproses successfully']);
    }
}
