@extends('layout.admin')

@section('content')
    <div class="w-full p-4 sm:p-6">
        <!-- Header Section -->
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800">Riwayat Pembayaran Hutang</h3>
                    <p class="text-gray-600 mt-1">Detail pembayaran untuk {{ $pelanggan->nama }}</p>
                </div>
                <a href="{{ route('admin.bayar.index') }}"
                    class="shrink-0 inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-sm focus:outline-none focus:ring-2 focus:ring-gray-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
            <!-- Total Dibayar -->
            <div class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-emerald-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative p-5 sm:p-6">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 sm:p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg group-hover:shadow-emerald-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 12V8H6a2 2 0 0 1-2-2c0-1.1.9-2 2-2h12v4" />
                                <path d="M4 6v12c0 1.1.9 2 2 2h14v-4" />
                                <path d="M18 12a2 2 0 0 0-2 2c0 1.1.9 2 2 2h4v-4h-4z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-medium text-gray-600 tracking-wide uppercase">Total Dibayar</h3>
                            <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Rp. {{ number_format($totalBayar, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sisa Hutang -->
            <div class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-500/5 to-rose-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative p-5 sm:p-6">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 sm:p-4 bg-gradient-to-br from-rose-500 to-rose-600 rounded-xl shadow-lg group-hover:shadow-rose-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                <rect x="9" y="3" width="6" height="4" rx="2" />
                                <path d="M10 14h4" /><path d="M12 12v4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-medium text-gray-600 tracking-wide uppercase">Sisa Hutang</h3>
                            <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Rp. {{ number_format($pelanggan->total_hutang, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Transaksi -->
            <div class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 sm:col-span-2 lg:col-span-1">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative p-5 sm:p-6">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 sm:p-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg group-hover:shadow-blue-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                                <polyline points="16 7 22 7 22 13" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-medium text-gray-600 tracking-wide uppercase">Total Transaksi</h3>
                            <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">{{ $bayarList->total() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Riwayat Pembayaran — Desktop -->
        <div class="hidden sm:block relative overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200 mb-8">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                <caption class="p-5 text-lg font-semibold text-left text-gray-900 bg-white">
                    Riwayat Pembayaran {{ $pelanggan->nama }}
                    <p class="mt-1 text-sm font-normal text-gray-500">Track semua pembayaran yang sudah dilakukan</p>
                </caption>
                <thead class="text-sm text-gray-700 bg-gray-50 border-b border-t border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">#</th>
                        <th scope="col" class="px-6 py-3 font-medium">Tanggal Bayar</th>
                        <th scope="col" class="px-6 py-3 font-medium">Bayar</th>
                        <th scope="col" class="px-6 py-3 font-medium">Sisa Hutang</th>
                        <th scope="col" class="px-6 py-3 font-medium">Status</th>
                        <th scope="col" class="px-6 py-3 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bayarList as $data)
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ ($bayarList->currentPage() - 1) * $bayarList->perPage() + $loop->iteration }}
                            </th>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($data->tanggal_bayar)->format('d M Y') }}</td>
                            <td class="px-6 py-4 font-semibold">
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-emerald-400">Rp.{{ number_format($data->bayar, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($data->sisa_hutang == 0)
                                    <span class="px-2 py-1 font-medium rounded-sm text-white bg-yellow-400">Tidak Ada Sisa</span>
                                @else
                                    <span class="px-2 py-1 font-medium rounded-sm text-white bg-red-400">Rp.{{ number_format($data->sisa_hutang, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($data->type == 'lunas')
                                    <span class="px-2 py-1 font-semibold rounded-sm text-white bg-green-500">Lunas</span>
                                @else
                                    <span class="px-2 py-1 font-semibold rounded-sm text-white bg-purple-500">Menyicil</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.bayar.edit', $data->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.bayar.destroy', $data->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus pembayaran ini?')" class="font-medium text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center px-6 py-8">
                                <span class="text-gray-500 text-base">Belum ada riwayat pembayaran</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($bayarList->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $bayarList->links() }}
                </div>
            @endif
        </div>

        <!-- Card Riwayat Pembayaran — Mobile -->
        <div class="sm:hidden mb-8">
            <div class="bg-white shadow-md rounded-lg border border-gray-200 p-4 mb-3">
                <p class="text-base font-semibold text-gray-900">Riwayat Pembayaran {{ $pelanggan->nama }}</p>
                <p class="text-sm text-gray-500 mt-0.5">Track semua pembayaran yang sudah dilakukan</p>
            </div>
            <div class="space-y-3">
                @forelse ($bayarList as $data)
                    <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-xs text-gray-400 block mb-0.5">#{{ ($bayarList->currentPage() - 1) * $bayarList->perPage() + $loop->iteration }} · {{ \Carbon\Carbon::parse($data->tanggal_bayar)->format('d M Y') }}</span>
                                <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-emerald-400">Rp.{{ number_format($data->bayar, 0, ',', '.') }}</span>
                            </div>
                            <div class="shrink-0">
                                @if ($data->type == 'lunas')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-sm text-white bg-green-500">Lunas</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-sm text-white bg-purple-500">Menyicil</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2">
                            @if ($data->sisa_hutang == 0)
                                <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-yellow-400">Tidak Ada Sisa</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-red-400">Sisa: Rp.{{ number_format($data->sisa_hutang, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                            <a href="{{ route('admin.bayar.edit', $data->id) }}" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.bayar.destroy', $data->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus pembayaran ini?')" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-8 text-center">
                        <span class="text-gray-500 text-base">Belum ada riwayat pembayaran</span>
                    </div>
                @endforelse
            </div>
            @if ($bayarList->hasPages())
                <div class="mt-4">{{ $bayarList->links() }}</div>
            @endif
        </div>

        <!-- Card Barang yang Masih Dihutang -->
        @if ($hutangGrouped->isNotEmpty())
            <div class="mb-6">
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-white">Barang Yang Masih Dihutang</h3>
                                <p class="text-amber-100 text-sm">Daftar produk yang belum lunas</p>
                            </div>
                        </div>
                    </div>

                    <!-- Table — Desktop -->
                    <div class="p-6 hidden sm:block">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b-2 border-gray-200">
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">#</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">Nama Barang</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">Total Qty</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">Total Hutang</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">Transaksi</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">Tgl Terakhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hutangGrouped as $hutang)
                                        <tr class="border-b border-gray-100 hover:bg-amber-50/50 transition-colors duration-150">
                                            <td class="py-3 px-4 text-gray-600">{{ $loop->iteration }}</td>
                                            <td class="py-3 px-4"><span class="font-medium text-gray-800">{{ $hutang['nama_produk'] }}</span></td>
                                            <td class="py-3 px-4">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">{{ $hutang['total_quantity'] }} pcs</span>
                                            </td>
                                            <td class="py-3 px-4"><span class="font-semibold text-red-600">Rp {{ number_format($hutang['total_hutang'], 0, ',', '.') }}</span></td>
                                            <td class="py-3 px-4"><span class="text-gray-600 text-sm">{{ $hutang['jumlah_transaksi'] }}x</span></td>
                                            <td class="py-3 px-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($hutang['tanggal_terakhir'])->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gradient-to-r from-amber-50 to-orange-50 font-semibold border-t-2 border-gray-200">
                                        <td colspan="3" class="py-3 px-4 text-right text-gray-700">Grand Total:</td>
                                        <td class="py-3 px-4 text-red-600 text-lg">Rp {{ number_format($hutangGrouped->sum('total_hutang'), 0, ',', '.') }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Card — Mobile -->
                    <div class="p-4 sm:hidden space-y-3">
                        @foreach ($hutangGrouped as $hutang)
                            <div class="bg-white rounded-lg border border-gray-200 p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="text-xs text-gray-400">#{{ $loop->iteration }}</span>
                                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $hutang['nama_produk'] }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($hutang['tanggal_terakhir'])->format('d M Y') }}</p>
                                    </div>
                                    <span class="shrink-0 font-semibold text-sm text-red-600">Rp {{ number_format($hutang['total_hutang'], 0, ',', '.') }}</span>
                                </div>
                                <div class="mt-2 flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">{{ $hutang['total_quantity'] }} pcs</span>
                                    <span class="text-xs text-gray-500">{{ $hutang['jumlah_transaksi'] }}x transaksi</span>
                                </div>
                            </div>
                        @endforeach
                        <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-lg border border-amber-200 p-4 text-right">
                            <span class="text-sm font-semibold text-gray-700">Grand Total: </span>
                            <span class="text-base font-bold text-red-600">Rp {{ number_format($hutangGrouped->sum('total_hutang'), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-6">
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl p-8 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-green-800 mb-2">Semua Hutang Sudah Lunas! 🎉</h3>
                    <p class="text-green-600">Tidak ada barang yang masih dihutang oleh {{ $pelanggan->nama }}</p>
                </div>
            </div>
        @endif
    </div>
@endsection
