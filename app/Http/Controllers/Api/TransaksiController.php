<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\ManajemenKeuangan;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransaksiController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'uang_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'nullable|string|in:tunai,midtrans',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->uang_bayar < $request->total) {
            return response()->json([
                'success' => false,
                'message' => 'Uang tidak cukup!'
            ], 422);
        }

        if (empty($request->items)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong!'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Validasi stok dulu
            foreach ($request->items as $item) {
                $produk = Produk::find($item['produk_id']);

                if (!$produk) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Produk dengan ID {$item['produk_id']} tidak ditemukan"
                    ], 404);
                }

                if ($produk->stok < $item['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Stok {$produk->nama_produk} tidak mencukupi! Stok tersedia: {$produk->stok}"
                    ], 422);
                }
            }

            // Buat kode transaksi berdasarkan metode pembayaran
            $kodePrefix = $request->metode_pembayaran === 'midtrans' ? 'MID' : 'CSH';

            $transaksi = Transaksi::create([
                'tanggal_transaksi' => now(),
                'kode_transaksi' => $kodePrefix . '-' . time(),
                'total' => $request->total,
                'uang_bayar' => $request->uang_bayar,
                'kembalian' => $request->uang_bayar - $request->total,
                'status_pembayaran' => 'sukses',
                'metode_pembayaran' => $request->metode_pembayaran ?? 'tunai',
            ]);

            // Catat ke manajemen keuangan
            ManajemenKeuangan::create([
                'uang' => $transaksi->total,
                'type' => 'masuk',
                'keterangan' => $request->metode_pembayaran === 'midtrans' ? 'Pembelian Online' : 'Pembelian',
                'transaksi_id' => $transaksi->id,
                'tanggal' => now()
            ]);

            // Proses setiap item
            foreach ($request->items as $item) {
                $produk = Produk::find($item['produk_id']);

                // Buat detail transaksi
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'harga' => $item['harga'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['harga'] * $item['qty']
                ]);

                // Kurangi stok produk
                $produk->decrement('stok', $item['qty']);

                // Catat stok keluar
                StokKeluar::create([
                    'produk_id' => $produk->id,
                    'quantity' => $item['qty'],
                    'jenis_keluar' => 'terjual',
                    'keterangan' => $request->metode_pembayaran === 'midtrans' ? 'Barang Terjual Online' : 'Barang Terjual',
                    'tanggal_keluar' => now()
                ]);
            }

            DB::commit();

            // Load relasi untuk response
            $transaksi->load('detailTransaksis.produk');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'data' => [
                    'transaksi_id' => $transaksi->id,
                    'kode_transaksi' => $transaksi->kode_transaksi,
                    'total' => $transaksi->total,
                    'uang_bayar' => $transaksi->uang_bayar,
                    'kembalian' => $transaksi->kembalian,
                    'tanggal' => $transaksi->tanggal_transaksi->format('Y-m-d H:i:s'),
                    'metode_pembayaran' => $transaksi->metode_pembayaran,
                    'status_pembayaran' => $transaksi->status_pembayaran,
                    'items' => $transaksi->detailTransaksis->map(function ($detail) {
                        return [
                            'nama_produk' => $detail->nama_produk,
                            'qty' => $detail->qty,
                            'harga' => $detail->harga,
                            'subtotal' => $detail->subtotal,
                        ];
                    })
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $transaksi = Transaksi::with('detailTransaksis.produk')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'transaksi_id' => $transaksi->id,
                    'kode_transaksi' => $transaksi->kode_transaksi,
                    'tanggal' => $transaksi->tanggal_transaksi->format('d/m/Y H:i:s'),
                    'total' => $transaksi->total,
                    'uang_bayar' => $transaksi->uang_bayar,
                    'kembalian' => $transaksi->kembalian,
                    'metode_pembayaran' => $transaksi->metode_pembayaran,
                    'items' => $transaksi->detailTransaksis->map(function ($detail) {
                        return [
                            'nama_produk' => $detail->nama_produk,
                            'qty' => $detail->qty,
                            'harga' => $detail->harga,
                            'subtotal' => $detail->subtotal,
                        ];
                    })
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }
    }

    public function createSnapToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'total' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.serverKey');
            \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $kodeTrx = 'MID-' . time();

            $params = [
                'transaction_details' => [
                    'order_id' => $kodeTrx,
                    'gross_amount' => (int) $request->total,
                ],
                'customer_details' => [
                    'first_name' => $request->customer_name ?? 'Pelanggan',
                    'last_name' => 'Kasir',
                ],
                'enabled_payments' => [
                    'qris',
                    'gopay',
                    'shopeepay'
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'order_id' => $kodeTrx,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function verifyPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.serverKey');
            \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');

            $status = \Midtrans\Transaction::status($request->order_id);

            // Cast ke object untuk menghindari error static analysis
            $statusObj = (object) $status;
            $transactionStatus = $statusObj->transaction_status ?? '';

            // Cek apakah pembayaran berhasil
            if (in_array($transactionStatus, ['settlement', 'capture', 'pending'])) {

                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil diverifikasi',
                    'transaction_status' => $transactionStatus,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran belum selesai',
                'transaction_status' => $transactionStatus,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
